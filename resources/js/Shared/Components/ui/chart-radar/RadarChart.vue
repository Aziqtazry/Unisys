<script setup lang="ts" generic="T extends Record<string, any>">
import type { BulletLegendItemInterface } from "@unovis/ts"
import type { Component } from "vue"
import type { BaseChartProps } from "."
import { useMounted } from "@vueuse/core"
import { computed, ref } from "vue"
import { cn } from '@/Shared/lib/utils'
import { ChartLegend, defaultColors } from '@/Shared/Components/ui/chart'

const props = withDefaults(defineProps<BaseChartProps<T> & {
  /**
   * Render custom tooltip component.
   */
  customTooltip?: Component
  /**
   * Minimum value of the radial axis.
   * @default 0
   */
  minValue?: number
  /**
   * Maximum value of the radial axis.
   * @default 100
   */
  maxValue?: number
  /**
   * Number of gridline rings to draw between `minValue` and `maxValue`.
   * @default 4
   */
  ringCount?: number
  /**
   * Tooltip formatter for the radial value.
   */
  valueFormatter?: (v: number) => string
}>(), {
  filterOpacity: 0.2,
  showXAxis: false,
  showYAxis: false,
  showTooltip: true,
  showLegend: true,
  showGridLine: true,
  minValue: 0,
  maxValue: 100,
  ringCount: 4,
  valueFormatter: (v: number) => String(v),
})

const emits = defineEmits<{
  legendItemClick: [d: BulletLegendItemInterface, i: number]
}>()

type KeyOfT = Extract<keyof T, string>

const index = computed(() => props.index as KeyOfT)
const colors = computed(() => props.colors?.length ? props.colors : defaultColors(props.categories.length))

const legendItems = ref<BulletLegendItemInterface[]>(
  props.categories.map((category, i) => ({
    name: category,
    color: colors.value[i],
    inactive: false,
  })),
)

const isMounted = useMounted()

// Geometry helpers — the SVG viewBox is `[-1.1, -1.1] x [1.1, 1.1]` so the
// outermost data point sits at radius 1, with a small margin for labels.
const axes = computed(() => props.data.length)
const range = computed(() => props.maxValue - props.minValue)

function scale(v: number): number {
  if (range.value === 0) return 0
  return Math.max(0, Math.min(1, (v - props.minValue) / range.value))
}

function angle(i: number): number {
  return (i / axes.value) * Math.PI * 2 - Math.PI / 2
}

function point(radius: number, i: number): [number, number] {
  const a = angle(i)
  return [Math.cos(a) * radius, Math.sin(a) * radius]
}

function seriesPath(category: string): string {
  if (axes.value === 0) return ''
  const pts = props.data
    .map((row, i) => {
      const raw = Number(row[category]) || 0
      const [x, y] = point(scale(raw), i)
      return `${x.toFixed(4)},${y.toFixed(4)}`
    })
    .join(' L ')
  return `M ${pts} Z`
}

function vertexPoint(category: string, i: number): [number, number] {
  const raw = Number(props.data[i]?.[category]) || 0
  return point(scale(raw), i)
}

// Build a translucent fill from a series color so overlapping polygons
// stay distinguishable. The project's --chart-* palette stores HSL
// components (e.g. `220 70% 50%`) which only work inside an hsl()
// function call — we can't append hex alpha to them. We support all
// three input shapes that we see in the wild:
//   - `#rgb` / `#rrggbb`  →  append hex alpha
//   - `H S% L%` (raw HSL components)  →  wrap in `hsl(... / alpha%)`
//   - `hsl(...)` / `rgb(...)`  →  inject alpha inside the parens
function withAlpha(color: string, alphaPercent: number): string {
  if (color.startsWith('#')) {
    const hex = color.slice(1)
    const a = Math.round((alphaPercent / 100) * 255).toString(16).padStart(2, '0')
    return `#${hex}${a}`
  }
  if (/^[\d\s%.]+$/.test(color)) {
    return `hsl(${color} / ${alphaPercent}%)`
  }
  const open = color.indexOf('(')
  if (open < 0) return color
  const innerEnd = color.lastIndexOf(')')
  return `${color.slice(0, open + 1)}${color.slice(open + 1, innerEnd)} / ${alphaPercent}%)`
}

const gridPolygons = computed(() => {
  const out: { r: number; d: string }[] = []
  for (let r = 1; r <= props.ringCount; r++) {
    const radius = r / props.ringCount
    const pts = Array.from({ length: axes.value }, (_, i) => {
      const [x, y] = point(radius, i)
      return `${x.toFixed(4)},${y.toFixed(4)}`
    })
    out.push({ r: radius, d: `M ${pts.join(' L ')} Z` })
  }
  return out
})

const axisSpokes = computed(() => {
  return Array.from({ length: axes.value }, (_, i) => {
    const [x, y] = point(1, i)
    return { x1: 0, y1: 0, x2: x, y2: y }
  })
})

const axisLabels = computed(() => {
  const pad = 1.12
  return props.data.map((row, i) => {
    const [x, y] = point(pad, i)
    return {
      id: `axis-${i}`,
      x,
      y,
      label: String(row[index.value] ?? ''),
    }
  })
})

const ringLabels = computed(() => {
  const out: { id: string; x: number; y: number; value: number }[] = []
  for (let r = 1; r <= props.ringCount; r++) {
    const radius = r / props.ringCount
    const [x, y] = point(radius, -Math.PI / 2)
    out.push({
      id: `ring-${r}`,
      x: x - 0.02,
      y,
      value: props.minValue + range.value * radius,
    })
  }
  return out
})

// Tooltip state
type HoverInfo = { axis: number; x: number; y: number }
const hover = ref<HoverInfo | null>(null)

function onVertexEnter(sIdx: number, i: number, ev: MouseEvent) {
  const [x, y] = vertexPoint(props.categories[sIdx]!, i)
  const target = ev.currentTarget as SVGElement
  const rect = (target.closest('svg') as SVGSVGElement).getBoundingClientRect()
  // Map the data coord back to screen — viewBox is `[-1.1, -1.1] x [1.1, 1.1]`,
  // preserveAspectRatio default is xMidYMid meet (so scale = min(w,h)/2.2).
  const size = Math.min(rect.width, rect.height)
  const scaleFactor = size / 2.2
  const offsetX = (rect.width - size) / 2 + 1.1 * scaleFactor
  const offsetY = (rect.height - size) / 2 + 1.1 * scaleFactor
  hover.value = {
    axis: i,
    x: rect.left + offsetX + x * scaleFactor,
    y: rect.top + offsetY + y * scaleFactor,
  }
}

function onVertexLeave() {
  hover.value = null
}

const tooltipPosition = computed(() => {
  const h = hover.value
  if (!h) return null
  const row = props.data[h.axis]
  if (!row) return null
  return {
    x: h.x,
    y: h.y,
    title: String(row[index.value] ?? ''),
    rows: props.categories.map((category, i) => ({
      name: category,
      color: colors.value[i] ?? '#ccc',
      value: props.valueFormatter(Number(row[category]) || 0),
    })),
  }
})

function isInactive(sIdx: number): boolean {
  return legendItems.value[sIdx]?.inactive ?? false
}

function polygonOpacity(sIdx: number): number {
  return isInactive(sIdx) ? props.filterOpacity : 1
}

function handleLegendItemClick(d: BulletLegendItemInterface, i: number) {
  emits('legendItemClick', d, i)
}
</script>

<template>
  <div :class="cn('w-full flex flex-col gap-3', $attrs.class ?? '')">
    <div v-if="showLegend" class="flex justify-center w-full">
      <ChartLegend
        v-model:items="legendItems"
        @legend-item-click="handleLegendItemClick"
      />
    </div>

    <div class="relative w-full mx-auto" :style="{ aspectRatio: '1 / 1', maxHeight: '100%' }">
      <svg
        viewBox="-1.1 -1.1 2.2 2.2"
        preserveAspectRatio="xMidYMid meet"
        class="block w-full h-full overflow-visible"
        role="img"
      >
        <!-- Grid rings -->
        <g v-if="showGridLine" aria-hidden="true">
          <path
            v-for="ring in gridPolygons"
            :key="`ring-${ring.r}`"
            :d="ring.d"
            fill="none"
            stroke="rgba(0,0,0,0.08)"
            stroke-width="0.005"
          />
          <line
            v-for="(spoke, i) in axisSpokes"
            :key="`spoke-${i}`"
            :x1="spoke.x1"
            :y1="spoke.y1"
            :x2="spoke.x2"
            :y2="spoke.y2"
            stroke="rgba(0,0,0,0.08)"
            stroke-width="0.005"
          />
          <text
            v-for="label in ringLabels"
            :key="label.id"
            :x="label.x"
            :y="label.y"
            fill="#64748b"
            font-size="0.062"
            text-anchor="end"
            dominant-baseline="middle"
          >
            {{ Math.round(label.value) }}
          </text>
        </g>

        <!-- Series polygons (translucent fill + stroke) -->
        <g>
          <path
            v-for="(category, sIdx) in categories"
            :key="`poly-${category}`"
            :d="seriesPath(category)"
            :fill="withAlpha(colors[sIdx] ?? '#ccc', 30)"
            :stroke="colors[sIdx] ?? '#ccc'"
            stroke-width="0.012"
            :opacity="polygonOpacity(sIdx)"
            stroke-linejoin="round"
          />
        </g>

        <!-- Series vertices (hover targets) -->
        <g v-show="isMounted">
          <template v-for="(category, sIdx) in categories" :key="`verts-${category}`">
            <circle
              v-for="(_, i) in props.data"
              :key="`v-${category}-${i}`"
              :cx="vertexPoint(category, i)[0]"
              :cy="vertexPoint(category, i)[1]"
              r="0.025"
              :fill="colors[sIdx] ?? '#ccc'"
              :opacity="polygonOpacity(sIdx)"
              stroke="#fff"
              stroke-width="0.01"
              class="cursor-pointer transition-opacity"
              @mouseenter="onVertexEnter(sIdx, i, $event)"
              @mouseleave="onVertexLeave"
            />
          </template>
        </g>

        <!-- Axis labels -->
        <g aria-hidden="true">
          <text
            v-for="label in axisLabels"
            :key="label.id"
            :x="label.x"
            :y="label.y"
            text-anchor="middle"
            dominant-baseline="middle"
            font-size="0.085"
            font-weight="600"
            fill="#475569"
          >
            {{ label.label }}
          </text>
        </g>
      </svg>

      <!-- Tooltip -->
      <div
        v-if="showTooltip && hover && tooltipPosition"
        class="pointer-events-none fixed z-50 rounded-md border border-slate-200 bg-white px-3 py-2 text-xs shadow-md"
        :style="{
          left: `${tooltipPosition.x + 12}px`,
          top: `${tooltipPosition.y - 8}px`,
        }"
      >
        <div class="mb-1.5 font-semibold text-slate-900">{{ tooltipPosition.title }}</div>
        <div class="flex flex-col gap-1">
          <div
            v-for="row in tooltipPosition.rows"
            :key="row.name"
            class="flex items-center justify-between gap-5"
          >
            <span class="inline-flex items-center gap-1.5 text-slate-500">
              <span
                class="inline-block h-2.5 w-2.5 rounded-full"
                :style="{ background: row.color }"
              />
              {{ row.name }}
            </span>
            <span class="font-semibold text-slate-900">{{ row.value }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts" generic="T extends Record<string, any>">
import type { BulletLegendItemInterface } from "@unovis/ts"
import type { Component } from "vue"
import type { BaseChartProps } from "."
import { Axis, GroupedBar, StackedBar } from "@unovis/ts"
import { VisAxis, VisGroupedBar, VisStackedBar, VisXYContainer } from "@unovis/vue"
import { useMounted } from "@vueuse/core"
import { computed, ref } from "vue"
import { cn } from '@/Shared/lib/utils'
import { ChartCrosshair, ChartLegend, defaultColors } from '@/Shared/Components/ui/chart'

const props = withDefaults(defineProps<BaseChartProps<T> & {
  /**
   * Render custom tooltip component.
   */
  customTooltip?: Component
  /**
   * Change the type of the chart
   * @default "grouped"
   */
  type?: "stacked" | "grouped"
  /**
   * Rounded bar corners
   * @default 0
   */
  roundedCorners?: number
  /**
   * Rotation angle in degrees for the X-axis tick labels. Negative values
   * tilt the labels clockwise (e.g. -30) so dense categories don't overlap.
   * @default -30
   */
  xTickAngle?: number
  /**
   * Extra margin (in pixels) below the X-axis to fit rotated labels.
   * @default 24
   */
  xLabelMargin?: number
  /**
   * Optional explicit X-axis tick values. If not provided, ticks are
   * generated for every data point (so dense categories with narrow
   * charts still get all their labels).
   */
  xTickValues?: number[]
}>(), {
  type: "grouped",
  margin: () => ({ top: 0, bottom: 0, left: 0, right: 0 }),
  filterOpacity: 0.2,
  roundedCorners: 0,
  showXAxis: true,
  showYAxis: true,
  showTooltip: true,
  showLegend: true,
  showGridLine: true,
  xTickAngle: -30,
  xLabelMargin: 24,
})
const emits = defineEmits<{
  legendItemClick: [d: BulletLegendItemInterface, i: number]
}>()

type KeyOfT = Extract<keyof T, string>
type Data = typeof props.data[number]

const index = computed(() => props.index as KeyOfT)
const colors = computed(() => props.colors?.length ? props.colors : defaultColors(props.categories.length))
const legendItems = ref<BulletLegendItemInterface[]>(props.categories.map((category, i) => ({
  name: category,
  color: colors.value[i],
  inactive: false,
})))

const isMounted = useMounted()

function handleLegendItemClick(d: BulletLegendItemInterface, i: number) {
  emits("legendItemClick", d, i)
}

const VisBarComponent = computed(() => props.type === "grouped" ? VisGroupedBar : VisStackedBar)
const selectorsBar = computed(() => props.type === "grouped" ? GroupedBar.selectors.bar : StackedBar.selectors.bar)
</script>

<template>
  <div :class="cn('w-full h-[400px] flex flex-col', $attrs.class ?? '')">
    <ChartLegend v-if="showLegend" v-model:items="legendItems" @legend-item-click="handleLegendItemClick" />

    <VisXYContainer
      :data="data"
      :style="{ height: isMounted ? '100%' : 'auto' }"
      :margin="{ ...(margin ?? {}), bottom: Math.max(margin?.bottom ?? 0, xLabelMargin + 12) }"
    >
      <ChartCrosshair v-if="showTooltip" :colors="colors" :items="legendItems" :custom-tooltip="customTooltip" :index="index" />

      <VisBarComponent
        :x="(d: Data, i: number) => i"
        :y="categories.map(category => (d: Data) => d[category]) "
        :color="colors"
        :rounded-corners="roundedCorners"
        :bar-padding="0.05"
        :attributes="{
          [selectorsBar]: {
            opacity: (d: Data, i:number) => {
              const pos = i % categories.length
              return legendItems[pos]?.inactive ? filterOpacity : 1
            },
          },
        }"
      />

      <VisAxis
        v-if="showXAxis"
        type="x"
        :tick-format="xFormatter ?? ((v: number) => data[v]?.[index] ?? '')"
        :grid-line="false"
        :tick-line="false"
        :tick-text-angle="xTickAngle"
        :tick-text-hide-overlapping="false"
        :label-margin="xLabelMargin"
        :tick-values="xTickValues ?? Array.from({ length: data.length }, (_, i) => i)"
        :num-ticks="data.length"
        tick-text-color="var(--muted-foreground)"
        tick-text-font-size="11"
      />
      <VisAxis
        v-if="showYAxis"
        type="y"
        :tick-line="false"
        :tick-format="yFormatter"
        :domain-line="false"
        :grid-line="showGridLine"
        :attributes="{
          [Axis.selectors.grid]: {
            class: 'text-muted',
          },
        }"
        tick-text-color="var(--muted-foreground)"
        tick-text-font-size="11"
      />

      <slot />
    </VisXYContainer>
  </div>
</template>

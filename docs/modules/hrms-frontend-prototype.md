# HRMS Frontend Prototype

**Status:** UI-only prototype. No database or backend business logic is wired yet.

## Purpose

Create a visual HRMS portal first so we can review layout, navigation, shared components, page naming, and user flow before implementing database tables and backend rules.

## Routes

- `/hrms/dashboard`
- `/hrms/profile`
- `/hrms/employees`
- `/hrms/organization`
- `/hrms/leave`
- `/hrms/applications/leave`
- `/hrms/applications/overtime`
- `/hrms/applications/medical-claims`
- `/hrms/applications/training`
- `/hrms/approvals`
- `/hrms/overtime`
- `/hrms/medical-claims`
- `/hrms/training`
- `/hrms/reports`
- `/hrms/settings`

## Prototype role switching

Auth and permissions are not wired yet. For UI review, use the top-right `View as` dropdown or add a query parameter:

- `/hrms/dashboard` for HR Officer mock view.
- `/hrms/dashboard?role=employee` for normal Employee mock view.
- `/hrms/dashboard?role=supervisor` for Supervisor/HOD mock view.

Role query links are preserved across HRMS sidebar navigation in the prototype.

## Shared HRMS UI components created

- `resources/js/Portals/HRMS/Layouts/HRMSLayout.vue`
- `resources/js/Portals/HRMS/Components/PageHeader.vue`
- `resources/js/Portals/HRMS/Components/StatCard.vue`
- `resources/js/Portals/HRMS/Components/ModuleCard.vue`
- `resources/js/Portals/HRMS/Components/StatusPill.vue`

## Design direction

- Sidebar-based operational dashboard
- Calm blue/slate color system
- Clear status pills for approvals and records
- Card-based overview for managers
- Tables/forms kept simple and readable
- Every page clearly labels that it is UI-only until backend wiring starts

## What is intentionally not implemented yet

- Authentication behavior
- Database tables
- Form submissions
- File uploads
- Approval actions
- Staff CRUD persistence
- Leave balance calculations
- Reports/export generation

These should only be implemented after HRMS scope and workflow rules are approved.

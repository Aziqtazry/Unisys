# Module Boundaries

## Portal folders may contain

- Controllers
- Form request classes
- Portal-specific data/view DTOs
- Vue pages
- Portal layouts
- Portal-only UI components

## Portal folders must not contain

- Core business calculations
- Shared models
- Shared policy rules
- Cross-portal services

## Domain folders may contain

- Models
- Actions
- Services
- Policies
- Enums
- Domain validation rules

Example:

- HRMS leave application page: `resources/js/Portals/HRMS/Pages/Leave/...`
- HRMS leave controller: `app/Portals/HRMS/Controllers/...`
- Actual leave rules: `app/Domains/Leave/...`

## HRMS employee domain boundary

Employee profile structure belongs in shared domain logic, not only inside HRMS pages:

- `employees` is the identity/service record.
- `employee_assignments` is the job/grade/organization/supervisor assignment history.
- Staff groups, employment types/subtypes, job grades, job titles, appointment roles, service statuses, and organization units should be domain models/settings reused by HRMS workflows and reports.
- Approval routing should resolve the employee's current assignment context before choosing a supervisor.

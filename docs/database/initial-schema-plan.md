# Initial Schema Plan

No legacy data will be migrated.

The database will be designed cleanly from scratch around new domain names, not old table names.

Early foundation tables should cover:

- users
- campuses
- employees
- employee_service_statuses
- staff_groups
- employment_types
- employment_subtypes
- job_schemes
- job_grades
- job_titles
- appointment_roles
- organization_units
- employee_assignments
- student_profiles
- roles/permissions
- audit/activity logs

HRMS employee profile design should preserve the useful old HRMS separation between identity and assignment history:

- `employees` stores personal/staff identity and service-level fields.
- `employee_assignments` stores job grade, title, staff group, employment type, organization unit, supervisor, shift, main/appointment/acting assignment history, and current assignment priority.

Do not place current grade, department, supervisor, or appointment role directly on the main employee identity record.

Detailed schema should be designed per module before migrations are written. See `docs/database/hrms-employee-profile-design.md` for the HRMS employee/assignment model.

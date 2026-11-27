# HRMS Employee Profile and Assignment Design

This note captures the old HRMS employee/profile structure and the cleaner UniSys direction.

## Old HRMS structure

Old HRMS separates employee data into two layers:

1. `employees`
   - Person/staff identity record.
   - Holds login link, staff number, staff ID, IC/passport, DOB, gender, status, nationality, contact details, statutory numbers, service dates, emergency contacts, and several capability flags.

2. `employee_positions`
   - Job assignment / appointment history.
   - Holds grade, title, staff category, faculty/division, department/unit, supervisor, shift, joined/left dates, active/used flags, and position-level teaching permission.

The main lesson is good: do not store grade, position, department, supervisor, and appointment history directly on the employee identity record.

## Old HRMS key tables and meanings

| Old table / field | Actual meaning | UniSys mental model |
| --- | --- | --- |
| `employees` | Person/staff identity | `employees` |
| `employee_positions` | Job assignment / appointment history | `employee_assignments` |
| `employee_statuses` | Service/account status | `employee_service_statuses` |
| `categories` | Staff group, e.g. Academic / Administration | `staff_groups` |
| `position_categories` | Employment type, e.g. permanent / contract | `employment_types` |
| `position_sub_categories` | Employment subtype/status detail | `employment_subtypes` |
| `job_grades` | Grade/rank code, e.g. DS45, DS53, N29 | `job_grades` |
| `job_grade_names` | Job title/name under grade | `job_titles` or `grade_titles` |
| `positions` | Appointed/admin role | `appointment_roles` |
| `faculty_divisions` + `department_units` | Organization structure | `organization_units` hierarchy |
| `employee_positions.report_to` | Supervisor for that assignment | `employee_assignments.supervisor_employee_id` |

## Old HRMS current-position rule

Old HRMS supports multiple positions per employee.

Position status constants:

- Main Position = `1`
- Appointed Position = `2`

When it needs a current used position, old HRMS effectively checks:

1. Active + used appointed position first.
2. Then active + used main position.
3. Otherwise null.

This affects approval routing because supervisor/reporting line comes from the chosen `employee_positions` record.

## Problems not to copy 1:1

1. Naming is confusing.
   - Old UI label “Position Status” often maps to employment type values like permanent/contract.

2. Job grade and title relationship is awkward.
   - Grade codes, grade titles, and appointed roles are split in a way that is hard to reason about.

3. Duplicate teaching permission.
   - `employees.can_lecture` and `employee_positions.can_lecture` both exist.

4. Access control is weak.
   - `employee_statuses.is_allow_access` exists, but old live data allowed access even for statuses like retired/resign/suspended.

5. Staff ID generation is too simple.
   - `staff_id = category code + staff number`; UniSys should use a controlled numbering rule.

6. Organization hierarchy is scattered.
   - `faculty_divisions.head_id`, `department_units.superior_id`, and `employee_positions.report_to` all express hierarchy differently.

7. Current-position logic is implicit.
   - It relies on `is_active`, `is_used`, and appointed-position priority without a clear model.

## Recommended UniSys foundation

### 1. `users`

Login account only.

### 2. `employees`

Personal/staff identity.

Recommended fields:

- `id`
- `user_id`
- `staff_no`
- `staff_code` / `full_staff_id`
- `preferred_name`
- `legal_name`
- `ic_passport`
- `date_of_birth`
- `gender_id`
- `nationality_id`
- `marital_status_id`
- `religion_id`
- `race_id`
- `employee_status_id`
- `service_start_date`
- `service_end_date`
- contact info
- emergency contact
- statutory numbers
- profile photo

Keep this table focused on identity and service-level information. Do not place current grade, department, supervisor, or appointment role here.

### 3. `employee_service_statuses`

Examples:

- Active
- Probation
- Suspended
- Resigned
- Retired
- On Paid Leave
- On Unpaid Leave

Fields should include:

- `name`
- `code`
- `allows_login`
- `counts_as_active_staff`
- `requires_end_date`
- `badge_color`

### 4. `staff_groups`

Replaces old `categories`.

Examples:

- Academic
- Administrative
- Management
- Support
- Executive

Fields:

- `name`
- `code`
- `staff_id_prefix`

### 5. `employment_types`

Replaces old `position_categories`.

Examples:

- Permanent
- Contract
- Temporary
- Part-Time
- Visiting
- Intern

### 6. `employment_subtypes`

Replaces old `position_sub_categories`.

Examples:

- Confirmed
- Probation
- Fixed-Term Contract
- FTE
- Special Scheme

### 7. Job structure

Use clearer tables:

- `job_schemes`
- `job_grades`
- `job_titles`

Examples:

- `job_grades`: DS45, DS53, N29, U32, JUSA C
- `job_titles`: Senior Lecturer, Professor, Assistant Registrar, HR Officer

A title can belong to a grade or grade range.

### 8. `organization_units`

Use one hierarchy table instead of separate faculty/division and department/unit hierarchy tables.

Recommended fields:

- `id`
- `parent_id`
- `type`
- `code`
- `name`
- `head_employee_id`

Example hierarchy:

```text
University
  Faculty of Engineering
    Department of Electrical Engineering
    Department of Mechanical Engineering
  Human Resources Division
    Recruitment Unit
    Salary & Benefits Unit
  Student Affairs Division
    Hostel Unit
    Counselling Unit
```

### 9. `employee_assignments`

Replaces old `employee_positions`.

Recommended fields:

- `employee_id`
- `assignment_type`
  - main
  - appointment
  - acting
  - secondment
- `job_grade_id`
- `job_title_id`
- `appointment_role_id` nullable
- `staff_group_id`
- `employment_type_id`
- `employment_subtype_id`
- `organization_unit_id`
- `supervisor_employee_id`
- `shift_id`
- `start_date`
- `end_date`
- `status`
  - active
  - inactive
  - future
  - ended
- `is_primary`
- `priority`
- `can_teach`
- `notes`

Mapping from old HRMS:

- Main Position -> `assignment_type = main`
- Appointed Position -> `assignment_type = appointment`
- `is_used` -> `is_primary` and/or `priority`
- `is_active` -> `status = active`
- `report_to` -> `supervisor_employee_id`

### 10. `appointment_roles`

For appointed/admin/management roles:

- Dean
- Deputy Dean
- Head of Department
- Head of Programme
- Coordinator
- Director
- Vice Chancellor

Keep this separate from job title. “Senior Lecturer” is a job title; “Head of Programme” is an appointment role.

## Recommended current context rule

Each employee can have:

- one primary main assignment
- zero or more active appointments

When the system needs current working context:

1. If the user explicitly selected an appointment context, use that.
2. Else if an active appointment has workflow priority, use that.
3. Else use the primary main assignment.

Approval routing should use the assignment context supervisor, not a flat supervisor field on `employees`.

## Employee profile UI sections

Recommended tabs for UniSys HRMS employee profile:

1. Overview
   - Name
   - Staff ID
   - Status
   - Current main position
   - Current appointment
   - Department/unit
   - Supervisor
   - Service duration
   - Contact summary

2. Personal Info
   - IC/passport
   - birth date
   - gender
   - nationality
   - religion
   - race
   - marital status

3. Employment
   - staff group
   - employment type
   - employment subtype
   - employee status
   - service start/end date
   - statutory numbers

4. Assignments
   - main job
   - appointments
   - acting roles
   - position history
   - supervisor history

5. Organization
   - faculty/division/unit
   - reporting line
   - org chart

6. Leave/Benefit Entitlement
   - generated from employment type, status, grade, and service length

7. Documents
   - appointment letter
   - contract
   - lecture permit
   - certificates

8. Audit History
   - who changed grade/position/status
   - previous values
   - effective dates

## Implementation rule

For UniSys, preserve the good old-HRMS separation:

- `employees` = personal/staff identity
- `employee_assignments` = job/grade/organization/supervisor history

But rename and normalize the confusing parts before writing migrations. Do not copy old table names blindly.

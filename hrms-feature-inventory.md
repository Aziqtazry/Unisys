# Old HRMS (eHRMS) Portal — Feature/Function Inventory

Extracted from Blade templates at `C:\laragon\www\HRMS\resources\views\pages\` via batch grep/sed analysis.

---

## SECTION 1: SSO + DASHBOARD + AUTH

### `pages/sso/home.blade.php`
**Purpose:** SSO landing/welcome portal (VM Solution Portal). Presents navigation cards to connected systems — eHRMS, HEPA (Student/Alcohol Affairs), and eAcademic based on user role/permissions. Contains organizational intro text.
- **Inputs/Actions:** None (pure landing/navigation page)
- **Data displayed:** Links to 3 portals, shown conditionally based on employee attributes

### `pages/dashboard/index.blade.php`
**Purpose:** Main dashboard with monthly summary, pending applications, teaching permit/APC management.
- **Forms/Inputs:** Year selector (monthly context)
- **Data displayed:** Warning issues list, pending application table (type, info, date, status), teaching permits (permit no, file, dates; upload/delete), teaching APCs (same structure), family info, education, career history
- **Actions:** Upload Permit, Upload APC, delete teaching documents, filter by year, monthly summary view

### `auth/login.blade.php`
**Purpose:** Authentication login page.
- **Forms/Inputs:** Email/Staff ID, password, remember me checkbox
- **Actions:** Sign in, forgot password link, account linking request message

### `layouts/partials/menu.blade.php`
**Purpose:** Full site navigation. Role-based menu hierarchy.
- **Super Admin only:** Users management
- **All logged in:** Dashboard, Leave (self-service), Training (self-service), Overtime (self-service), Medical Claim (self-service), Pay Slip, KPI, Attendance, Attendance Staff
- **HR/SV manage guard** (RP_MENU_*): Employees, Pay Slip (manage), Announcements, Audit Trail
- **HR access:** Application management submenu (Leave, Training, Overtime, Medical Claim)
- **Roles HR+ (ROLE_HR):** KPI Setting, Reporting, HEPA Access
- **Settings guard** (RP_MENU_*): Parameters (Category, Positions, Job Grade, Shift, Public Holiday, Lookup: Hospital/Clinic, Leave Type), Roles & Permission, Application Setting
- **Common:** SSO Page logout link

---

## SECTION 2: PROFILE

### `pages/profile/superadmin/show.blade.php`
**Purpose:** Super admin profile overview — personal info display and update.
- **Tabs:** Overview (name, email, avatar), Security
- **Forms/Inputs:** Name, email (update via modal PUT)
- **Actions:** Update profile, update profile picture (file upload)
- **Data:** Device info, location, recent activity log

### `pages/profile/superadmin/security.blade.php`
**Purpose:** Password management for super admin.
- **Forms/Inputs:** Current password, new password, confirm password
- **Actions:** Change password (PUT)

### `pages/profile/hr/show.blade.php`
**Purpose:** HR profile page — teaching qualifications, family management, employee position.
- **Forms/Inputs:** Family CRUD (relationship, name, IC, email, birthday, gender, contact, occupation, company name, support doc), teaching permit/APC upload
- **Tables:** Teaching permits, teaching APCs, employee families
- **Actions:** Toggle qualified/unqualified to lecture, upload permit/APC, add/edit/delete families, download family support docs

### `pages/profile/partials/profile-left-side-info.blade.php`
**Purpose:** Left sidebar profile card — avatar, active position info (job grade, category, faculty/division, department/unit, reporting line).

### `pages/profile/partials/profile-top-menu.blade.php`
**Purpose:** Profile tab navigation — Overview / Security tabs.

---

## SECTION 3: EMPLOYEES

### `pages/employees/index.blade.php`
**Purpose:** Employee list with CRUD. Main employee management hub.
- **Filters/Inputs:** Search, filter by role, year/month dropdowns
- **Tables:** Employee list (name, email, staff ID, role, updated at, actions)
- **Actions:** Add new employee (modal with full form), view, edit (via show), delete
- **Create form fields:** Name, IC/Passport, email, gender, birthday, race, religion, nationality, marital status, job grade, job grade name, position category/sub-category, faculty/division, department/unit, staff number, date joined, employee status, EPF, Socco, income tax, role, password + confirmation

### `pages/employees/create.blade.php`
**Purpose:** Multi-step employee creation wizard (3 steps: basic info, position, address).
- **Step 1 — Basic:** Name, IC/Passport, email, gender, birthday, race, religion, nationality, marital status, EPF, SOCSO, income tax number
- **Step 2 — Position:** Job grade, job grade name, position category, sub-category, faculty/division, department/unit, report to, date joined, date left, can_lecture checkbox (lecture permit file upload)
- **Step 3 — Address:** Address 1/2, city, postcode, state, country, address status
- **Actions:** Submit employee

### `pages/employees/show.blade.php`
**Purpose:** Employee detail view — combined info display.
- **Tabs/Sections:** Employee info (sidebar), employee family, education, career, settings
- **Settings actions:** Reset password, force password reset
- **Also includes:** Media management (remove own media via AJAX)

### `pages/employees/attendance.blade.php`
**Purpose:** Individual employee attendance calendar and records.
- **Inputs:** Year, month selector, calendar widget
- **Tables:** Attendance record (date, in, break, resume, out, WBP, status)
- **Actions:** Print calendar, view/edit attendance events on calendar

### `pages/employees/benefit.blade.php`
**Purpose:** Employee medical claim (benefit) overview — entitlement and transaction history.
- **Inputs:** Year selector, search
- **Tables:** Benefit balance (total, used, available), medical transactions (type, patient, billing info, remarks, actions)
- **Actions:** Add medical claim, deduct medical claim, add transaction (modal), view details, delete transaction

### `pages/employees/benefit/show.blade.php`
**Purpose:** Individual medical claim transaction detail + medical record table.
- **Data displayed:** Claim details, patient info, hospital/clinic, invoice document, medical records table (patient, info, date, applied at), application log
- **Actions:** Download supporting document

### `pages/employees/kpi.blade.php`
**Purpose:** Employee KPI records — individual performance metrics view.
- **Tables:** KPI items (pay type, name, amount, status, document)
- **Actions:** Add KPI entry (modal with pay type/job grade, amount, status)

### `pages/employees/leave.blade.php`
**Purpose:** Employee leave records with balance tracking.
- **Inputs:** Year selector, search by leave type
- **Tables:** Leave available (type, entitlement, taken, balance, actions), leave history
- **Actions:** Setup leave (if not set), info icon, add days (plus modal: remarks, days, leave type), deduct days (minus modal: remarks, days, leave type)

### `pages/employees/overtime.blade.php`
**Purpose:** Employee overtime records and settings.
- **Inputs:** Enable/disable OT toggle, overtime type selector, is_overtime_minus_one toggle
- **Tables:** OT records (pay type, name, amount, status, document)
- **Actions:** Toggle OT, add OT entry (modal: job grade, amount, status)

### `pages/employees/passport.blade.php`
**Purpose:** Employee passport / employment pass / visa management.
- **Tables:** Employment passes (pass no, issue/expiry, status, country) and other documents (ref no, issue/expiry, status, country)
- **Actions:** Add visa/passport (modal: visa number, country of issue, issue date, expiry date), edit, delete

### `pages/employees/pay-slip.blade.php`
**Purpose:** Individual employee pay slip viewer.
- **Inputs:** Year/month filter
- **Tables:** Pay slips (month, upload by, actions — view/delete)
- **Actions:** Upload pay slip (modal: year, month, PDF file)

### `pages/employees/position.blade.php`
**Purpose:** Employee position listing — shows all positions for the employee.
- **Tables:** DataTable listing positions with pagination
- **Actions:** Link to position details

### `pages/employees/position-detail.blade.php`
**Purpose:** Employee position detail view — main position + additional positions with full info (job grade, category, faculty, department, dates).

### `pages/employees/training.blade.php`
**Purpose:** Employee training records and allowance tracking.
- **Inputs:** Year filter, search
- **Sections:** Training allocation (allowance balance with add/deduct buttons), training history table (pay type, name, date, status)
- **Actions:** Add training allowance (amount), plus allowance (amount + remarks), minus allowance (amount + remarks), view training info

---

## SECTION 4: APPLICATIONS (Self-Service + Manage)

### Self-Service: Leave Application

#### `applications/leave/index.blade.php`
**Purpose:** Employee leave application list and creation.
- **Inputs:** Year filter, status filter, "Apply Leave" modal (leave type, date range, reason, support document, slot picker — half-morning/half-afternoon)
- **Tables:** Applications list (employee info, leave type, from/to slot, applied date, reason, status, action)
- **Actions:** Apply leave, cancel applied leave, download support docs

#### `applications/leave/show.blade.php`
**Purpose:** Individual leave application detail view with calendar.
- **Data displayed:** Application status badge, leave type, dates with half/day slots, total days, support document, application log timeline
- **Actions:** Cancel if pending, download document

### Self-Service: Training Application

#### `applications/training/index.blade.php`
**Purpose:** Employee training application list and creation.
- **Inputs:** Year filter, status filter, "Apply Training" modal (entitlement balance table, pay type, date, name, organizer, location, amount, multiple support documents)
- **Tables:** Applications list (employee info, pay type, training info, date, applied date, status, action)
- **Actions:** Apply training, cancel if pending, view details

#### `applications/training/show.blade.php`
**Purpose:** Individual training application detail.
- **Data displayed:** Application status, training info, support docs, application log timeline, entitlement balance
- **Actions:** Cancel if pending, download documents

### Self-Service: Overtime Application

#### `applications/overtime/index.blade.php`
**Purpose:** OT application list view.
- **Inputs:** Year filter, status filter
- **Tables:** Applications grouped by Normal Day / Rest Day / Public Holiday / Overall with totals
- **Actions:** Apply OT (links to create), view details

#### `applications/overtime/show.blade.php`
**Purpose:** Individual OT application detail.
- **Data displayed:** Status badge, OT details table (Normal Day: date/time hours; Rest Day: date/time hours per rate type A/B/C; Public Holiday same), total hours, support documents, application log, resubmit form with date/time/amount inputs
- **Actions:** Resubmit (if rejected), download docs

### Self-Service: Medical Claim (Benefit) Application

#### `applications/benefit/index.blade.php`
**Purpose:** Medical claim application list + invoice list.
- **Inputs:** Year filter, status filter
- **Tables 1:** Pay & Claim applications (employee info, type, hospital, amount, date, status, action)
- **Tables 2:** Invoice list (same columns)
- **Actions:** Apply medical claim (modal: entitlement balance, benefit type, patient, date, amount, hospital, support doc), apply GL

#### `applications/benefit/show.blade.php`
**Purpose:** Individual medical claim detail.
- **Data displayed:** Transaction status, patient info, hospital, amount, date, support document, application log timeline
- **Actions:** Cancel if pending, download docs

#### `applications/benefit/invoice.blade.php`
**Purpose:** Medical claim invoice detail view. Same structure as show but focused on invoice display.
- **Data:** Patient (relationship), info, date, applied at, support documents
- **Actions:** Download supporting documents

### Manage: Leave Applications

#### `applications/manage/leave/index.blade.php`
**Purpose:** HR/manager view of all leave applications.
- **Filters:** Staff ID, name, year, status
- **Tables:** All leave applications (employee info, type, dates/slots, applied date, reason, status, action)
- **Actions:** View details, approve/reject per entry

#### `applications/manage/leave/show.blade.php`
**Purpose:** Manage individual leave application — approve/reject by date.
- **Data displayed:** Application status, leave type, support docs, daily breakdown with per-day approve/reject buttons + day count toggle, application history (completed leaves), application log, faculty/division info
- **Actions:** Approve application (by superior, complete), reject application (by superior, per-date), download supporting document

### Manage: Training Applications

#### `applications/manage/training/index.blade.php`
**Purpose:** HR/manager training application list.
- **Filters:** Staff ID, name, year, status
- **Tables:** Applications (employee info, pay type, training info, date, applied date, status, action)

#### `applications/manage/training/show.blade.php`
**Purpose:** Manage individual training application.
- **Data displayed:** Entitlement balance, application status, training details, support docs, application log, employee info
- **Actions:** Approve/reject (two-stage: pending → approved by superior → completed)

### Manage: Overtime Applications

#### `applications/manage/overtime/index.blade.php`
**Purpose:** HR/manager OT application list.
- **Filters:** Staff ID, name, year, status
- **Tables:** OT applications grouped by Normal/Rest/Public day with totals per category

#### `applications/manage/overtime/create.blade.php`
**Purpose:** HR creates OT on behalf of employee.
- **Form:** Employee info (read-only: name, staff ID, shift, faculty/division/dept), month selector, OT entries by type:
  - A) Normal Day (date, time start/end, calculated hours)
  - B) Rest Day (date, time start/end, 3 rate columns)
  - C) Public Holiday (date, time start/end, 2 rate columns)
  - Repeater-based rows with add/delete per type
- **Actions:** Submit OT application to system

#### `applications/manage/overtime/edit.blade.php`
**Purpose:** HR edits existing OT application (same structure as create with pre-filled data).
- **Actions:** Update OT (PUT), resubmit

#### `applications/manage/overtime/show.blade.php`
**Purpose:** Manage OT application details.
- **Data displayed:** Status badge, all 3 OT category tables with hours, support docs, application log
- **Actions:** Edit, resubmit, approve, reject, cancel, download docs

### Manage: Medical Claim (Benefit) Applications

#### `applications/manage/benefit/index.blade.php`
**Purpose:** HR medical claim application list.
- **Filters:** Staff ID, name, year, status
- **Tables:** Applications (employee info, type, hospital, amount, date, status, action)
- **Actions:** Add manual claim (modal: benefit type, amount, hospital, date, patient type)

#### `applications/manage/benefit/show.blade.php`
**Purpose:** Manage individual medical claim.
- **Data displayed:** Status badge, transaction details, patient info, support doc, application log
- **Actions:** Approve/reject (2-stage workflow), download docs

### Partial: `applications/partials/employee-info.blade.php`
**Purpose:** Reusable employee info snippet — displays staff name, ID, position, faculty/division/dept. Shared across all application create/show views.

---

## SECTION 5: ATTENDANCE + KPI + PAY SLIP + ANNOUNCEMENTS + AUDIT TRAIL + HEPA ACCESS + ROLES + USERS

### `pages/attendance/index.blade.php`
**Purpose:** Self attendance calendar and records (for own user).
- **Inputs:** Year, month filter
- **Displays:** Full attendance calendar (FC), attendance record table (date, in, break, resume, out, WBP, status)
- **Actions:** Print calendar, view details

### `pages/attendance/staff.blade.php`
**Purpose:** Manager attendance — view any staff member's calendar and records.
- **Inputs:** Staff selector, year, month filter
- **Displays:** Same calendar + records for selected staff
- **Actions:** Print calendar, filter by staff

### `pages/attendance/no-staff.blade.php`
**Purpose:** Alert page shown when no staff members are available for the current supervisor to manage.

### `pages/kpis/index.blade.php`
**Purpose:** Employee KPI overview — displays submitted KPI marks by section with weights, total marks, grade calculations.
- **Tables:** KPI sections (section name, weightage, mark, total mark); overall summary (total all marks, average, grade)

### `pages/kpis/manage/show.blade.php`
**Purpose:** HR/KPI manager grading page — enter marks for employee KPI items.
- **Form/Inputs:** Editable mark inputs (pp_mark, pp_bonus_mark, auto-calculated total marks) per section, document link, submit & request for acknowledgement button
- **Data displayed:** KPI info, section breakdown with editable marks

### `pages/kpi-setting/index.blade.php`
**Purpose:** HR manages KPI year settings.
- **Tables:** KPI periods (year, expired at, status, actions)
- **Actions:** Add new KPI, edit, delete (modals)

### `pages/kpi-setting/show.blade.php`
**Purpose:** KPI category management per KPI year.
- **Data:** KPI info, list of KPI categories (category, sections list, total submit count)
- **Actions:** Add category (modal: select from dropdown)

### `pages/kpi-setting/category/show.blade.php`
**Purpose:** KPI item management per category — define sections, marks, weightage.
- **Tables:** KPI items (sequence, item name, full mark, weightage %, edit/delete buttons), employee submissions (employee info, status, marks, navigate)
- **Actions:** Add section item (modal: item name, sequence, max mark), edit item, delete items, delete all submitted

### `pages/pay-slip/index.blade.php`
**Purpose:** Employee pay slip viewer — filter by year and view monthly slips.
- **Tables:** Pay slips (month, action — view PDF)

### `pages/pay-slip/manage-index.blade.php`
**Purpose:** HR bulk pay slip upload and management.
- **Inputs:** Year, month filter, bulk upload modal (dropzone file upload for multiple PDFs)
- **Tables:** Employee list with pay slip status (employee info, category/faculty/department, pay slip download)
- **Actions:** Bulk upload, reset filter, view individual

### `pages/announcements/index.blade.php`
**Purpose:** Announcement management (CRUD).
- **Tables:** Announcements (viewed?, title, status, start date, end date, created by, actions)
- **Actions:** Add announcement (modal: title, content, status, start/end date)

### `pages/announcements/show.blade.php`
**Purpose:** Announcement detail with view tracking.
- **Data:** Announcement details (view modal), viewer list table (staff name, viewed date, resend button)
- **Actions:** Update announcement, view who has read it, resend to unread

### `pages/audit-trails/index.blade.php`
**Purpose:** Comprehensive audit log viewer (AngularJS-based).
- **Filters:** Log type (CREATE|EDIT|DELETE), table filter, date filter, user filter, company filter
- **Data displayed:** Log entries with table name, action type, row ID, old values, new values in popup detail view
- **Actions:** Filter by type/table/user, view detail, pagination

### `pages/hepa-access/index.blade.php`
**Purpose:** HEPA system access management — list of users with HEPA access toggle.
- **Tables:** Users (name, email, staff ID, role, allow access HEPA checkbox)
- **Actions:** Toggle HEPA access per user

### `pages/roles/index.blade.php`
**Purpose:** Role and permission management (CRUD).
- **Tables:** Roles list, permissions matrix checkbox grid per role (all permissions organized in table)
- **Actions:** Add new role (modal: role name, permission checkboxes), edit role permissions (modal), delete role (implied)

### `pages/users/index.blade.php`
**Purpose:** User management — list and create system users.
- **Tables:** Users (name, email, staff ID, role, updated at, deleted at, actions)
- **Actions:** Add user (modal with full employee creation form), edit, delete

### `pages/users/complete-password.blade.php`
**Purpose:** Post-created user sets their initial password.
- **Form:** Password, confirm password
- **Actions:** Set password modal

### `pages/users/complete-profile.blade.php`
**Purpose:** New user completes their employee profile during onboarding.
- **Steps:** Personal info (name, IC, email, gender, birthday, race, religion, nationality, marital), Position info (category, staff number, faculty/division, department, job grade, job grade name, position category)
- **Actions:** Submit profile

---

## SECTION 6: REPORTING

All reporting pages follow the same pattern: filter form (category/faculty/month/year/status), data table, and PDF/Excel export buttons.

### `reporting/index.blade.php` — Reporting Hub
Displays a list of all available reports with View/Generate action buttons.

### Reports by Category:

| Report | Purpose |
|--------|---------|
| `by-gender.blade.php` | Employee count breakdown by gender |
| `by-race.blade.php` | Employee count breakdown by race |
| `by-category.blade.php` | Employee count breakdown by job category (with faculty/division filter) |
| `by-age.blade.php` | Employee count by age ranges |
| `by-job-grade.blade.php` | Employee count by job grade/skim level |
| `by-education.blade.php` | Employee count by education level |
| `by-nationality.blade.php` | Employee count by nationality |
| `by-marital-status.blade.php` | Employee count by marital status |
| `by-birthday.blade.php` | Employee birthday lists (by month) |
| `by-recruitment.blade.php` | Employee recruitment/source breakdown |
| `by-teaching-permit.blade.php` | Teaching permit holding status report |
| `by-families.blade.php` | Employee family member summary |
| `by-attendance-and-leave.blade.php` | Combined attendance and leave statistics |
| `by-key-performance-indicator.blade.php` | KPI performance summary report (marked as PENDING HR ACTION) |
| `faculty-division.blade.php` | Employee distribution across faculty/divisions |
| `position-category.blade.php` | Employee count by position category |
| `contract-renewal.blade.php` | Contract renewal tracking (with date range filter) |
| `appointed-position.blade.php` | Appointed/temporary position report |
| `overtime.blade.php` | Overtime summary report |
| `medical-claim-invoice.blade.php` | Medical claim invoice report |
| `training-by-faculty-division.blade.php` | Training allocation by faculty/division |

### Special Reporting Pages:
| Report | Purpose |
|--------|---------|
| `overview/index.blade.php` | Dashboard-style analytics with charts (line-area, column, scatter, bar) — daily/monthly/yearly views |
| `headcount/index.blade.php` | Headcount analysis and statistics |
| `generate/index.blade.php` | Report template generation hub (list of templates to generate) |

### Detail Reports:
| Report | Purpose |
|--------|---------|
| `detail/by-attendance-and-leave.blade.php` | Detailed attendance and leave breakdown |
| `detail/by-key-performance-indicator.blade.php` | Detailed KPI breakdown |

### PDF Templates:
`pdf/basic.blade.php` — PDF layout wrapper
`pdf/content/*.blade.php` — Per-report PDF templates (mirrors all above reports)
`pdf/partials/layout.blade.php` — Shared PDF page header/footer

All reports support **Export PDF** (print/download) and **Export Excel** (where applicable).

---

## SECTION 7: PARAMETERS / SETTINGS

### `parameter/category/index.blade.php`
**Purpose:** Organization category management (top-level structural unit).
- **Tables:** Categories (code, name, faculty/division, actions)
- **Actions:** Add category (modal: code, name), edit

### `parameter/category/show.blade.php`
**Purpose:** Category detail — lists faculty/divisions under the category.
- **Tables:** Faculty/divisions (code, name, department/unit, actions)
- **Actions:** Add faculty/division (code, name), edit, back to category list

### `parameter/category/faculty-division/show.blade.php`
**Purpose:** Faculty/Division detail — departments, head assignment.
- **Tables:** Departments (code, name, superior, actions), Faculty head (list)
- **Actions:** Add department (code, name), assign faculty head, edit

### `parameter/category/department-unit/show.blade.php`
**Purpose:** Department/Unit detail — (subordinate unit management under faculty division).

### `parameter/positions/index.blade.php`
**Purpose:** Position parameter management — master list of positions.
- **Tables:** Positions (code, name, actions)
- **Actions:** Add (code, name), edit

### `parameter/job-grades/index.blade.php`
**Purpose:** Job grade management — master job grade definitions.
- **Tables:** Job grades (code, skim type, position list, leave setting link, medical claim setting link, training setting link, actions)
- **Actions:** Add job grade (code, skim type), edit, navigate to sub-tabs

### `parameter/job-grades/tab/grade-name.blade.php`
**Purpose:** Position names under a job grade.
- **Tables:** Position names (name, actions)
- **Actions:** Add position name, edit

### `parameter/job-grades/tab/leave.blade.php`
**Purpose:** Job-grade-level leave entitlement settings.
- **Tables:** Leave settings (leave type, position status, 3 conditions, carry forward, actions)
- **Actions:** Add leave setting per job grade + position status

### `parameter/job-grades/tab/benefit.blade.php`
**Purpose:** Job-grade-level medical claim settings.
- **Tables:** Benefit settings (medical type, position status, marital status, amount, actions)
- **Actions:** Add benefit setting

### `parameter/job-grades/tab/training.blade.php`
**Purpose:** Job-grade-level training allowance settings.
- **Tables:** Training settings (pay type, limit amount, actions)
- **Actions:** Add training setting (pay type, limit amount)

### `parameter/shifts/index.blade.php`
**Purpose:** Work shift management.
- **Tables:** Shifts (code, name, total hours, actions)
- **Actions:** Add shift (code, name, daily time slots with day/start time/end time/hours)

### `parameter/shifts/show.blade.php`
**Purpose:** Shift detail — time slot configuration per day of week.
- **Data displayed:** Shift header info, day-by-day time slots from/to/hours
- **Actions:** Edit shift, update time slots per day

### `parameter/leave/annual-leaves/index.blade.php`
**Purpose:** Annual leave type parameters — base leave entitlement settings.
- **Tables:** Annual leave entries (job grade, category, year range, entitlement amounts, actions)
- **Actions:** Add annual leave (job grade, category, year brackets with entitlements)

### `parameter/leave/other-leaves/index.blade.php`
**Purpose:** Other leave types parameters (non-annual).
- **Tables:** Other leaves (name, year brackets with entitlements, actions)
- **Actions:** Add other leave type

### `parameter/leave/public-holidays/index.blade.php`
**Purpose:** Public holiday calendar management.
- **Tables:** Holidays (description, start date, end date, total days, actions)
- **Actions:** Add holiday (name, start date, end date), filter by year

### `parameter/lookup/hospital/index.blade.php`
**Purpose:** Hospital/clinic lookup list — approved medical centers (file path exists but no grep results — likely simple CRUD table).

### `parameter/lookup/leave-type/index.blade.php`
**Purpose:** Leave type lookup — master list of leave types used across the system.

### `parameter/benefits/index.blade.php`
**Purpose:** Medical claim type definitions — benefit type parameters.
- **Tables:** Benefits (type, job grade, position status, marital status, amount, actions)
- **Actions:** Add benefit type

### `parameter/overtimes/index.blade.php`
**Purpose:** Overtime rate configuration.
- **Tables:** OT types (name, min hours, max hours, rate, actions)
- **Actions:** Add OT type (name, min/max hours, rate)

### `parameter/sections/index.blade.php`
**Purpose:** KPI section management.
- **Tables:** Sections (code, name, actions)
- **Actions:** Add section (code, name), edit

### `parameter/training-setups/index.blade.php`
**Purpose:** Training budget setup — limit amounts per job grade.
- **Tables:** Training setups (job grade, limit amount, actions)
- **Actions:** Add setup (job grade, limit amount), edit

### `application-settings/index.blade.php`
**Purpose:** Application-level settings (configuration key-value pairs). Menu item is commented out in navigation.

---

## SUMMARY STATISTICS

- **Total unique Blade files analyzed:** ~85 files across 15 top-level directories
- **Core functional modules:** 15 (SSO, Dashboard, Auth, Profile, Employees, Applications×4, Attendance, KPI×3, Pay Slip×2, Announcements×2, Audit, HEPA, Roles, Users, Reporting×25+)
- **Application types:** 4 (Leave, Training, Overtime, Medical Claim/Benefit)
- **Approval workflow:** 2-stage (Pending → Approved by Superior → Completed/Rejected) for all applications
- **Parameter/Setting categories:** 11 (Categories hierarchy, Positions, Job Grades×4tabs, Shifts×2, Annual/Others/Public holidays, Lookup×2, Benefits, Overtimes, Sections, Training setups, Application settings)
- **Report types:** 23 reports + overview analytics + headcount + templates

# HRMS Function Plan

**Status:** Draft for discussion before implementation.

**Goal:** Define the full HRMS portal scope before writing database migrations, models, controllers, or UI.

**Portal path:** `/hrms`

**Frontend folder:** `resources/js/Portals/HRMS/`

**Backend portal folder:** `app/Portals/HRMS/`

**Shared business domains likely used:**

- `app/Domains/Identity/`
- `app/Domains/Organization/`
- `app/Domains/HR/`
- `app/Domains/Staff/`
- `app/Domains/Leave/`
- `app/Domains/Audit/`
- `app/Domains/Finance/` if medical-claims/payment is included later

---

## 1. HRMS Portal Purpose

The HRMS portal is for staff and HR operations.

It should support:

- Staff self-service
- HR staff management
- Leave application and approval
- Overtime request and approval
- Claims request and approval
- Training record/application
- HR documents
- HR reports
- HR settings

The first implementation should focus on a clean MVP instead of building every HRMS feature at once.

---

## 2. Main HRMS User Roles

### 2.1 Staff

Normal employee account.

Can:

- View own profile
- Apply leave
- View leave balance
- View own application history
- Submit overtime/medical-claims/training requests when those modules are enabled
- View own HR documents
- Receive notifications

### 2.2 Lecturer

A staff member with academic teaching responsibilities.

For HRMS, lecturer behaves mostly like Staff.

Academic teaching functions should live under eACADEMIC, not HRMS.

### 2.3 Supervisor / Head of Department

Approver for staff applications.

Can:

- View pending approvals for assigned staff
- Approve/reject leave
- Approve/reject overtime
- Approve/reject medical claims/training if configured
- View relevant team leave calendar/summary

### 2.4 HR Officer

Operational HR user. An HR Officer is still also an employee, so their own applications live in the same Workspace/self-service screens as every other staff member.

Can:

- Use employee Workspace functions for own profile, leave, overtime, medical claims and training; notifications appear through the top-right header notification icon/dropdown, not a sidebar tab
- Manage staff profiles
- Manage staff employment data
- View all HRMS applications through the HR-only Application Centre
- Inspect each application detail, document/evidence status, routing, and decision history
- Adjust leave balances if permitted
- Manage HR documents
- Generate HR reports

### 2.5 HR Manager

Higher HR permission level.

Can:

- Approve sensitive HR changes
- Manage HR settings
- Manage entitlement rules
- View management reports
- Override/correct HR records if policy allows

### 2.6 System Admin

Technical/admin role.

Can:

- Manage users
- Manage roles/permissions
- Access system settings
- View audit logs

---

## 3. HRMS Modules

Recommended module list:

1. Dashboard
2. Staff Profile
3. Employee Management
4. Leave Management
5. Overtime Management
6. Medical Claims Management
7. Training Management
8. 9. Attendance, optional
10. HR Documents
11. HR Reports
12. HR Settings
13. Audit Log

---

## 4. Dashboard

### 4.1 Staff Dashboard

Functions:

- Show staff name, staff number, department, position
- Show current employment status
- Show leave balance summary
- Show recent leave applications
- Show pending own applications
- Show quick actions:
  - Apply leave
  - Submit overtime
  - Submit medical claim
  - View profile
- Show HR announcements/notifications

### 4.2 Approver Dashboard

Functions:

- Show pending approval count
- Show pending leave approvals
- Show pending overtime approvals
- Show pending medical claims/training if enabled
- Show team leave calendar or leave summary
- Show quick approval actions

### 4.3 HR Dashboard

Functions:

- Staff count by status
- Staff count by department/faculty
- Pending HR actions
- Pending leave/overtime/claim counts
- Upcoming contract expiry
- Upcoming probation end
- Upcoming birthdays, optional
- Leave usage trend
- Quick links to employee management and reports

---

## 5. Staff Profile

### 5.1 View Own Profile

Staff can view:

- Personal information
- Contact information
- Employment information
- Department/faculty/unit
- Position
- Reporting officer/supervisor
- Emergency contact
- Education/qualification
- Employment history, if available
- Uploaded documents visible to staff

Core model rule:

- Employee identity and job assignment must stay separate.
- `employees` stores personal/staff identity and service-level information.
- `employee_assignments` stores job grade, job title, appointment role, staff group, employment type, organization unit, supervisor, shift, and assignment history.
- Approval routing should use the current assignment context supervisor, not a flat supervisor field on the employee record.
- Current context priority should be explicit: selected appointment context, then active workflow-priority appointment, then primary main assignment.

### 5.2 Update Own Profile

Staff may update limited fields only.

Possible editable fields:

- Phone number
- Personal email
- Address
- Emergency contact
- Profile photo

Fields that should require HR approval or HR edit only:

- Name
- IC/passport
- Staff number
- Department
- Position
- Employment status
- Salary/payment data
- Reporting officer

### 5.3 Profile Documents

Functions:

- Upload profile photo
- View own documents
- Download allowed documents
- Upload requested documents if HR allows

---

## 6. Employee Management

Used by HR Officer, HR Manager, and System Admin.

### 6.1 Staff Records

Functions:

- Create staff profile
- Edit staff profile
- View all employee records
- Edit employee account access/login status
- Search/filter staff
- Deactivate/reactivate staff
- Assign user login
- Assign role/permissions
- Assign department/faculty/unit
- Assign position
- Assign supervisor/reporting officer
- Manage employment status
- Manage staff category
- Mark staff as lecturer if needed
- Manage contract/probation dates
- Export staff list

### 6.2 Staff Employment History

Functions:

- Record position changes
- Record department transfers
- Record employment status changes
- Record contract renewal
- Record resignation/termination/retirement

### 6.3 Staff Import

Optional but likely useful.

Functions:

- Import staff from Excel/CSV
- Validate duplicate staff number/email/IC
- Preview import errors before saving
- Generate user accounts from import if needed

---

## 7. Leave Management

This should be the first serious HRMS module after auth/profile foundation.

### 7.1 Staff Leave Functions

Functions:

- View leave balance
- View leave history
- Apply leave
- Select leave type
- Select date or date range
- Support full-day and half-day leave
- Attach supporting document when required
- Add reason/remarks
- Save draft, optional later
- Submit application
- View approval status
- View approval timeline
- Cancel pending application
- Download/print leave record

### 7.2 Approver Leave Functions

Functions:

- View pending leave applications
- View application details
- View staff leave balance
- View staff leave history
- View overlapping team leave, optional
- Approve application
- Reject application with reason
- Request correction, optional later
- View approval history

### 7.3 HR Leave Functions

Functions:

- View all leave applications
- Filter by staff/department/date/status/type
- Manage leave types
- Manage leave entitlement rules
- Manage leave balances
- Adjust leave balance with reason
- Manage public holidays
- Manage replacement leave, optional
- Generate leave reports
- Correct records if policy allows

### 7.4 Leave Rules To Clarify

Need decisions before database/schema implementation:

1. What leave types are required?
2. Does each leave type have annual entitlement?
3. Can entitlement differ by staff category or years of service?
4. Are weekends counted or excluded?
5. Are public holidays counted or excluded?
6. Is half-day leave required?
7. Is medical certificate required for medical leave?
8. Is emergency leave a separate type or a flag?
9. Is minimum advance notice needed per leave type?
10. Is leave approval one-level or multi-level?
11. Can HR override approved leave?
12. Can staff cancel approved leave?
13. Is carry-forward allowed?
14. Is unpaid leave supported?
15. Is replacement leave supported?

### 7.5 Suggested Leave Statuses

Use enums, not hardcoded strings scattered through code.

- Draft
- Pending Approval
- Approved
- Rejected
- Cancelled
- Correction Requested, optional

### 7.6 Current self-service UI prototype

The Workspace `/hrms/leave` page is structured around database-design discovery:

- Balance cards by leave type and pending count.
- Recent application history with duration, approver, and status.
- Apply form for leave type, full/half-day duration, date range, calculated days, covering officer, reason, and attachment.
- Policy check panel for balance, holiday/overlap, and routing validation.
- Routing preview explicitly uses supervisor from the current employee assignment context.

---

## 8. Overtime Management

Can be phase 2 after leave.

### 8.1 Staff Overtime Functions

Functions:

- Submit overtime request
- Select overtime date
- Enter start/end time using time input
- Enter reason/work description
- Attach document if needed
- View status/history
- Cancel pending request

### 8.2 Approver Overtime Functions

Functions:

- View pending overtime requests
- Approve/reject with reason
- View staff overtime history
- View conflict with leave/attendance if attendance exists

### 8.3 HR Overtime Functions

Functions:

- View all overtime records
- Manage overtime types/rules
- Export overtime summary
- Generate reports

### 8.4 Overtime Rules To Clarify

1. Is overtime requested before work or claimed after work?
2. Is pre-approval required?
3. Are rates calculated by system or just recorded?
4. Are weekends/public holidays different rates?
5. Is rounding needed?
6. Is maximum overtime per day/month needed?

### 8.5 Current self-service UI prototype

The Workspace `/hrms/overtime` page includes:

- Monthly submitted/approved/pending/paid hour summary cards.
- Overtime history with date, time range, task description, hours, and status.
- Request form for overtime date, overtime type, start/end time using HTML5 time inputs, calculated hours, work location, task description, and optional supporting document.
- Policy checks for overtime eligibility, shift-rule comparison, and supervisor-to-HR payroll routing.

---

## 9. Medical Claims Management

Can be phase 2 or phase 3 depending on priority.

### 9.1 Staff Claim Functions

Functions:

- Submit medical claim
- Select claim type
- Enter amount
- Enter claim date
- Attach receipt/document
- Add remarks
- View status/history
- Cancel pending claim

### 9.2 Approver / Finance Functions

Functions:

- View pending medical claims
- Verify claim details
- Approve/reject claim
- Mark as paid, if finance included
- Export payment batch, optional

### 9.3 HR/Admin Claim Functions

Functions:

- Manage claim types
- Manage claim limits
- Manage required documents
- Generate claim reports

### 9.4 Claim Types To Consider

- Travel
- Mileage
- Meal
- Accommodation
- Medical
- Professional membership
- Other

### 9.5 Current self-service UI prototype

The Workspace `/hrms/medical-claims` page includes:

- Entitlement, remaining balance, pending amount, and action-needed cards.
- Claim history with provider, treatment date, amount, receipt indicator, and status.
- Claim form for treatment date, claim category, hospital/clinic, amount, diagnosis/reason, receipt/invoice upload, and medical certificate upload.
- Entitlement preview and HR/payroll processing routing note.

---

## 10. Training Management

Can be phase 3.

### 10.1 Staff Training Functions

Functions:

- View available training
- Register/apply for training
- View training status
- Upload certificate
- View training history

### 10.2 HR Training Functions

Functions:

- Create training programme
- Manage training provider
- Manage participant list
- Track attendance
- Record completion
- Generate training report

### 10.3 Current self-service UI prototype

The Workspace `/hrms/training` page includes:

- Training hours, annual target, pending requests, and certificate cards.
- Training record history with provider, date, mode, hours, and status.
- Request form for training title, type, provider, estimated cost, start/end dates, hours, objective, and brochure/quotation upload.
- Workflow notes for supervisor relevance check, HR budget/hour validation, and certificate upload completion.

---

## 11. 
Can be phase 3.

Functions:

- Manage benefit types
- Staff benefit application
- Supporting document upload
- Approval workflow
- Status tracking
- Benefit report

Examples:

- Medical benefit
- Education benefit
- Staff welfare
- Allowance-related application

---

## 12. Attendance

Optional.

Need to decide whether UniSys owns attendance or integrates with another system.

Possible functions:

- Clock-in/out
- Daily attendance summary
- Monthly attendance report
- Late/absent tracking
- Attendance correction request
- Supervisor approval for corrections

Recommendation:

Do not include attendance in the first HRMS MVP unless it is required. Attendance can become complicated quickly, especially if biometric devices or shift rules are involved.

---

## 13. HR Documents

Functions:

- Upload staff documents
- Categorize documents
- Set visibility: HR-only or staff-visible
- Track document expiry date
- Notify expiry
- Download documents by permission

Examples:

- Contract
- Appointment letter
- IC/passport
- Certificates
- Medical documents
- Warning/disciplinary letters, HR-only

---

## 14. HR Reports

Initial reports:

- Staff list
- Staff by department/faculty
- Staff by employment status
- Leave application report
- Leave balance report
- Overtime report
- Claims report
- Training report
- Contract expiry report
- Audit log report

Export formats:

- Excel/CSV first
- PDF later when report design is stable

---

## 15. HR Settings

Some settings may be built using Filament later to reduce custom CRUD work.

Settings:

- Staff category
- Employment status
- Department/faculty/unit
- Position
- Leave type
- Leave entitlement rule
- Public holiday
- Overtime type
- Claim type
- Training type
- Benefit type
- Approval workflow

---

## 16. Shared HRMS Business Domains

### 16.1 Identity Domain

Responsible for:

- Users
- Login
- Password reset
- Role/permission assignment
- Portal access

### 16.2 Organization Domain

Responsible for:

- Campus
- Faculty
- Department
- Unit
- Position
- Reporting structure

### 16.3 Staff Domain

Responsible for:

- Staff profile
- Employment status
- Staff category
- Staff documents
- Staff history

### 16.4 Leave Domain

Responsible for:

- Leave types
- Leave applications
- Leave dates
- Leave balances
- Leave approvals
- Public holidays
- Entitlement rules

### 16.5 Audit Domain

Responsible for:

- Activity log
- Approval log
- Sensitive changes
- Login log, optional

---

## 17. Recommended HRMS MVP Scope

Build this first:

1. Authentication foundation
2. Role/permission foundation
3. Organization foundation
4. Staff profile foundation
5. HRMS dashboard skeleton
6. Employee management basic CRUD
7. Leave type setup
8. Leave entitlement/balance setup
9. Staff leave application
10. Leave approval
11. Leave reports basic
12. Audit log for leave and staff changes

Defer these until HRMS MVP is stable:

- Overtime
- Medical Claims
- Training
- Attendance
- Complex HR reports
- PDF exports
- Configurable multi-level workflow if not immediately required

---

## 18. Open Questions

These must be answered before implementation:

1. What HRMS features must be in phase 1?
2. Is leave the first functional module after auth/staff profile?
3. What exact leave types are required?
4. Are departments/faculties shared with eACADEMIC?
5. Should lecturer be just a staff flag or its own staff subtype?
6. Should HRMS handle payroll/payslip, or is that outside scope?
7. Should claims be HRMS-owned or finance-owned?
8. Is attendance required?
9. Are approval workflows fixed or configurable?
10. Should HR staff be able to impersonate/view as staff for support?
11. Should documents be stored locally first?
12. Should email notifications be included in MVP, or in-app only first?

---

## 19. Suggested Next Planning Documents

After this HRMS function plan is accepted, create:

1. `docs/modules/hrms-mvp-scope.md`
2. `docs/database/hrms-domain-model-plan.md`
3. `docs/workflows/hrms-leave-workflow.md`
4. `docs/workflows/hrms-employee-management-workflow.md`
5. `docs/plans/hrms-foundation-implementation-plan.md`

Implementation should only start after the MVP scope and domain model plan are approved.

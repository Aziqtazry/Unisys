# UniSys Feature Checklist

Complete list of features with implementation status, organized by portal and overall.
Based on comparison between old system (C:\laragon\www\HRMS) and current UniSys build.
Last updated: July 21, 2026

> STATUS LEGEND
> - `[x]` = DONE (real, working — backend + frontend if applicable)
> - `[~]` = FRONTEND PROTOTYPE ONLY (screen exists, no database/controller/auth behind it)
> - `[ ]` = NOT STARTED
>
> IMPORTANT: As of July 21, 2026, almost every item below is a **frontend prototype only**.
> The only real, end-to-end backend subsystem is **ToyyibPay student payments** (see OVERALL → Payments).
> Until backend/auth/DB are built, the `[~]` items are UI shells, not functional features.

---

## IMPLEMENTATION STATUS (July 21, 2026)

**Frontend (mature prototype)**
- 339 Vue pages total; eACADEMIC 103 (Admin 36 / Hepa 37 / Student 30), HRMS 42
- Full shadcn-vue UI kit wired (sidebar, dialog, table, select, dropdown, pagination, sheet)
- All four portals have navigable screen layouts

**Backend (early — one working subsystem)**
- Models: `User`, `Payable` only (2 of ~60+ needed)
- Migrations: users, cache, jobs, payables (4)
- 14 domain folders scaffolded (Academic, Assessment, Audit, CourseRegistration, Examination,
  Finance, Hostel, HR, Identity, Leave, OBE, Organization, Staff, Student) — ALL empty (.gitkeep)
- 0 portal controllers; only `ToyyibPayController` + 2 generic Http controllers exist
- No auth, no roles/permissions, no seeders beyond `DatabaseSeeder`/`UserFactory`

**Working backend subsystem**
- [x] ToyyibPay student payments (FPX) — HEPA creates payable → student pays via ToyyibPay
      sandbox → callback/return marks paid → receipt PDF via DomPDF. Controller 414 lines,
      routes in hepa.php / student.php / web.php, `Payable` model with status state machine.
      Verified E2E on sandbox. NOTE: `APP_URL=http://localhost` in .env must be set to the
      public host and serve restarted or callbacks silently never mark paid behind tunnel.

**What is NOT done (high level)**
- [ ] Authentication & SSO (login, forgot/reset password, cross-portal token)
- [ ] Role & permission system (spatie/permission or custom)
- [ ] Database schema for all 14 domains
- [ ] All Eloquent models, migrations, domain controllers, API/Inertia endpoints
- [ ] File upload, Excel import/export, notification system
- [ ] Every page listed per-portal below is a frontend shell unless marked `[x]`

---

## OVERALL / CROSS-CUTTING

### Authentication & SSO
- [ ] Login page (email/staff ID + password, remember me)
- [ ] Forgot password flow (email reset link)
- [ ] Reset password page
- [ ] SSO token-based authentication
- [ ] SSO landing page with conditional portal visibility (can_access_hepa, can_lecture)
- [ ] Change password (from within portal)
- [ ] First-time password setup (complete-password)
- [ ] First-time profile setup (complete-profile)
- [ ] Token-based cross-portal login (auth/{token})

### Backend (ALL portals — built from scratch)
- [ ] Database schema design (all domain tables)
- [ ] All Eloquent models
- [ ] All migrations
- [ ] All domain controllers
- [ ] All API endpoints
- [ ] All Inertia server-side props/data
- [ ] Role & permission system (spatie/permission or custom)
- [ ] File upload handling (documents, images, Excel)
- [ ] Excel import/export library integration
- [ ] PDF generation library integration
- [ ] Notification system

---

## SSO / HOME PORTAL

- [ ] Role-based portal card visibility (check employee flags)
- [ ] SSO token generation and cross-portal redirect
- [ ] Portal access control per user role

---

## eACADEMIC — ADMIN

### Settings
- [ ] AcademicCalendar — real page (currently 16L stub)
- [ ] Classrooms — real page (stub)
  - [ ] CRUD classrooms (code, name, location)
- [ ] Faculty — real page (stub)
  - [ ] CRUD faculty records
  - [ ] Assign lecturers to faculty (fakultiPensyarah)
- [ ] Programmes — real page (stub)
  - [ ] CRUD programmes
  - [ ] Programme detail sub-page (programDet / ttpn_program_det)
- [ ] SessionIntake — real page (stub)
  - [ ] Add/manage academic sessions
  - [ ] Current Year/Semester management (currYearSemester)
- [ ] UserGroups — real page (stub)
  - [ ] Assign user groups
- [ ] CourseList — real page (stub)
  - [ ] CRUD course subjects (kursusSubjek)
- [ ] CourseOfferings — real page (stub)
  - [ ] CRUD course offerings (cot / cot_details)
  - [ ] Generate course offerings
- [ ] GradingSchemes — real page (stub)
  - [ ] CRUD grading schemes (skemaMarkah)
  - [ ] Grading scheme detail items (skemaMarkah_det)
- [ ] MinMaxCredits — real page (stub)
  - [ ] CRUD min/max credit limits (kredit / minMaxKredit)
- [ ] Timetable Settings (ttpn_jadWaktu) — MISSING entirely
  - [ ] Manage timetable types
  - [ ] Min/max teaching hours
  - [ ] Teaching day exceptions
- [ ] Hostel/College management (ttpn_kolejCwgn / kolejList) — MISSING entirely
  - [ ] CRUD hostel colleges
- [ ] Roles Access (ttpn_access / admAccessRoles) — MISSING entirely
  - [ ] CRUD role permissions
  - [ ] Generate role access
  - [ ] Register/upload roles
- [ ] Course Teaching Evaluation (courseTeachingEva) — MISSING entirely
  - [ ] CRUD evaluation questions
  - [ ] Generate evaluations

### Student Management
- [ ] StudentInfo — real page (currently 16L stub)
  - [ ] Comprehensive student profile (2167L in old)
  - [ ] Timetable grid
  - [ ] Academic calendar view
  - [ ] Registration status
  - [ ] Hostel existence check
  - [ ] B40 status
  - [ ] Deferred weeks
  - [ ] Search, register, edit, upload, save, print
- [ ] Student Registration (pljr_daftar / pljr_daftarKursus / studRegList) — MISSING entirely
  - [ ] Register new students
  - [ ] Upload registration documents
  - [ ] Assign courses to students
  - [ ] Student registration list (edit/delete/upload)
- [ ] Academic Info (pljr_akademik) — MISSING entirely
  - [ ] View/edit student academic record
- [ ] Address & Phone (pljr_alamatNoTel) — MISSING entirely
  - [ ] Update student contact info
- [ ] Parents & Heirs (pljr_ibuBapaWaris) — MISSING entirely
  - [ ] Edit father/mother/guardian info (name, IC, nationality, address, phone, relationship, title)
- [ ] Sponsor & Bank (pljr_sponsorBank) — MISSING entirely
  - [ ] View/edit sponsor and bank details
- [ ] GraduationAudit — real page (stub)
  - [ ] Course-by-semester audit (pljr_auditTmtPengajian)
  - [ ] Expected semester per course
  - [ ] Session taken
  - [ ] Status
  - [ ] Edit, print
  - [ ] Audit process page (Admpljr_auditTmtPengajian)
- [ ] CECT — real page (stub)
  - [ ] Credit exemption/transfer management (adm_cect)
  - [ ] Process CE/CT applications (cect_proses)
  - [ ] Approve/reject
  - [ ] Table: Previous Course, UCMI Course, Grade, Type, Credit
  - [ ] Register, edit, save, process
  - [ ] Print CE/CT (print_cect)
- [ ] ProgrammeChange — real page (stub)
  - [ ] Process programme changes (pgmChg_proses)
  - [ ] Generate, print, process, update
  - [ ] Programme change form (tukarProgram)
- [ ] Withdrawals — real page (stub)
  - [ ] Process student withdrawals (withdraw_proses)
  - [ ] Process, save, update
- [ ] Fees/Yuran (yuran) — MISSING entirely
  - [ ] View fee records
  - [ ] Table: Intake, Semester, Year, Debit, Credit, Exemption, Balance, Status, Programme

### Lecturer Management
- [ ] Lecturers — real page (currently 16L stub)
  - [ ] CRUD lecturers (adm_lecturer)
  - [ ] Lecturer details (lecturer_details)
  - [ ] Save, print
- [ ] Lecturer-Course assignment (detLectCourse / pensyarah_ttpnKursus) — MISSING entirely
  - [ ] Assign courses to lecturers
  - [ ] Generate, upload Excel, download, edit, print
  - [ ] Table: Course, Faculty, Lecturer, Programme, Semester, Session
- [ ] Lecturer Course Students (detLectCrsStudent / detLectCrsStudentResit) — MISSING entirely
  - [ ] View students per course
  - [ ] Generate, upload, download, edit, print
  - [ ] Resit variant
- [ ] Lecturer Exam Attendance (detLectExmAtd) — MISSING entirely
  - [ ] Exam attendance management
  - [ ] Save, print
- [ ] Lecturer Timetable (detLectTimetbl) — MISSING entirely
  - [ ] Timetable with attendance marking
  - [ ] Mark attendance (status_attend, remark)
  - [ ] Upload files
- [ ] Lecturer Teaching config (pensyarah_ttpnMengajar) — MISSING entirely
  - [ ] Min/max teaching hours
  - [ ] Teaching day exceptions

### Examination
- [ ] ExamTypes — real page (stub)
  - [ ] CRUD exam types (exam_jenis)
- [ ] Timetables — real page (stub)
  - [ ] Upload/download Excel exam timetable (exam_jadualWaktu)
  - [ ] Save
- [ ] Exam Timetable Detail (detExamTimetbl / exam_jadDetail / exam_jadDetail_special) — MISSING entirely
  - [ ] CRUD exam schedule entries
  - [ ] Generate, delete
  - [ ] Special timetable variant
- [ ] ExamCenters — real page (stub)
  - [ ] CRUD exam centers (exam_pusatPeperiksaan)
- [ ] Applications — real page (stub)
  - [ ] Process exam applications (exam_borang)
  - [ ] Application detail (exam_appDetail)
  - [ ] Approve, reject, update, delete
- [ ] GenerateGPA — real page (stub)
  - [ ] Generate GPA/CGPA by programme/semester (exam_gpa)
  - [ ] Table: Student, Intake, Semester, Academic Status, CGPA
- [ ] PraSenat — real page (stub)
  - [ ] Pre-senate result release (exam_releaseResult)
  - [ ] Release results by faculty/semester
  - [ ] Table: Student, Code, Programme, Intake, Semester, Academic Status, CGPA
- [ ] Grading (exam_penggredan / ttpn_examGrade) — MISSING entirely
  - [ ] CRUD grading schemes
  - [ ] Search, delete
- [ ] Course Exam (course_Exam) — MISSING entirely
  - [ ] Register courses for exam

### Attendance & Timetable
- [ ] QRCode — real page (stub)
  - [ ] QR code generation (adm_atdQR)
  - [ ] QR detail/update (atdQR_detail)
- [ ] StudentRecords — real page (stub)
  - [ ] View student attendance (adm_atdStudent)
- [ ] Attendance marking (attendance) — MISSING entirely
  - [ ] Mark attendance with student ID + password
  - [ ] Search, save
- [ ] Attendance Print — by Course (atd_print_crs) — MISSING entirely
  - [ ] Timetable grid print
  - [ ] Search
- [ ] Attendance Print — by Intake (atd_print_intake) — MISSING entirely
- [ ] Attendance Print — by Lecturer (atd_print_lect) — MISSING entirely
- [ ] Timetable — real page (stub)
  - [ ] Upload/download Excel timetable (adm_timetable)
  - [ ] Template download
  - [ ] Timetable detail (adm_timetbl_det)
  - [ ] CRUD entries, delete, update
- [ ] Timetable Policy (timetbl_policy) — MISSING entirely
  - [ ] CRUD timetable policy

### Policies
- [ ] AttendancePolicy — real page (stub)
  - [ ] CRUD attendance rules (pol_kehadiran)
  - [ ] Warning letter thresholds
  - [ ] Activate/deactivate
  - [ ] Fields: attendance mode, warning status, thresholds
- [ ] AddDropPolicy — real page (stub)
  - [ ] CRUD add/drop rules (pol_kursus)
- [ ] CarryMarkPolicy — real page (stub)
  - [ ] CRUD carry mark rules (pol_peperiksaan)

### Reporting & Print
- [ ] Reports/Examination — real page (stub)
  - [ ] Exam timetable report (adm_reportExamTimetable)
  - [ ] Generate, export, download
- [ ] Reports/GPA — real page (stub)
  - [ ] GPA/CGPA report (adm_reportExamGPACGPA)
  - [ ] Generate, export, download
- [ ] Reports/Graduation — real page (stub)
  - [ ] Graduation audit report (adm_reportGAudit)
  - [ ] Generate, print
- [ ] Reports/StudentLists — real page (stub)
  - [ ] Student list report (adm_reportListStudent)
  - [ ] Generate
  - [ ] Student info report (adm_reportStdInfo)
  - [ ] Generate, export, download, print
- [ ] Exam Student Print (print_exmStd) — MISSING entirely
- [ ] GPA Print (print_gpa) — MISSING entirely
- [ ] Summary Print (print_summary) — MISSING entirely
  - [ ] Table: Intake, Student Count, CGPA, Academic Standing
- [ ] Timetable Print (print_timetbl) — MISSING entirely
- [ ] Student Mark Print (print_marklectstd) — MISSING entirely
- [ ] Result Analysis Report (print_result_analysis_report) — MISSING entirely
  - [ ] Print/download, save
- [ ] CLOxPLO Analysis (print_CLOxPLO_Analysis) — MISSING entirely
  - [ ] Print/download, save
- [ ] Summary Timetable Detail (print_summary_tmtdet) — MISSING entirely
- [ ] Academic Transcript (academicTranscript) — MISSING entirely
  - [ ] Full transcript with attempt, code, course, credit, grade, GPA, cumulative

---

## eACADEMIC — STUDENT

### Pages to build (stubs/missing)
- [ ] Registration/ProgrammeChange — real page (currently 27L stub)
  - [ ] Apply for programme change (tukarProgram)
  - [ ] Change, save, submit
- [ ] Hostel/Change — real page (currently 27L stub)
  - [ ] Apply for hostel change (hstl_chg_std)
  - [ ] Change, check, edit, update

### Missing entirely
- [ ] Warning Letter (pljr_warningLetter)
  - [ ] View attendance warning letters
- [ ] Student Evaluation (std_evaluate, 747L)
  - [ ] Course/teaching evaluation
  - [ ] Questions array
  - [ ] Submit evaluation
- [ ] Certificate (certificate)
  - [ ] Print certificate
- [ ] Registration Info — Document Upload (pljr_daftarInfo, 161L)
  - [ ] Upload: IC picture, birth cert, SPM, offer letter, payment receipt
  - [ ] Father IC, mother IC, introducer name
  - [ ] Payment via selection
- [ ] Address & Phone (pljr_alamatNoTel)
  - [ ] Update address and phone number
- [ ] Parents & Heirs (pljr_ibuBapaWaris, 270L)
  - [ ] Edit father info: name, IC, nationality, address, phone, relationship, title
  - [ ] Edit mother info: same fields
  - [ ] Edit guardian info
- [ ] Sponsor & Bank (pljr_sponsorBank)
  - [ ] View/edit sponsor and bank details
- [ ] Academic Info (pljr_akademik)
  - [ ] View academic record
- [ ] Complaint Report (report_std, 258L)
  - [ ] Submit/update/upload discipline complaints
- [ ] Print: Exam Student (print_ExamStudent)
- [ ] Print: Timetable (print_timetbl)
- [ ] Print: Exam Timetable (print_timetblExam)
- [ ] Print: Special Exam Timetable (print_timetblSExam)
- [ ] Print: Student Timetable (print_timetblStudent)

### Pages needing real content (have some content but may be incomplete)
- [ ] Registration/Course (89L) — verify has: add/drop courses, save
- [ ] Registration/Info (65L) — verify has: registration status, period, session info
- [ ] Registration/Timetable (53L) — verify has: registered courses, class groups, timetable
- [ ] Registration/CreditExemption (49L) — verify has: submit/track exemption requests
- [ ] Registration/Withdraw (44L) — verify has: submit withdrawal requests
- [ ] Examination/Index (50L) — verify has: exam overview
- [ ] Examination/Final (150L) — verify has: exam schedule, venue, slip requirements
- [ ] Examination/Others (145L) — verify has: other exam slips
- [ ] Discipline/Index (44L) — verify has: discipline records, notices
- [ ] Discipline/Complaint (31L) — verify has: submit/track complaints
- [ ] Counseling/Index (54L) — verify has: apply for counseling
- [ ] Graduation/Index (38L) — verify has: graduation overview, eligibility

---

## eACADEMIC — HEPA

### Missing entirely
- [ ] Hostel infrastructure management
  - [ ] Hostel Block (hostel_blok) — CRUD blocks
  - [ ] Hostel Room (hostel_room) — CRUD rooms
  - [ ] Hostel Bed (hostel_bed) — CRUD beds
  - [ ] Hostel Student (hostel_std) — manage student hostel assignments, check, change
  - [ ] Hostel History (hostel_history) — view history
- [ ] Hostel Discharge (discharge, 310L)
  - [ ] Check, delete, register, save, search, update
  - [ ] Table: Bed No, Room No, Name & Block, Status, View, Warden
- [ ] Certificate (certificate)
  - [ ] Print certificate
- [ ] Withdraw Process (hepa_Withdraw)
  - [ ] Process student withdrawals from HEPA side
- [ ] Calendar (ttpn_takwim)
  - [ ] Save, update academic calendar entries

### Pages needing real content verification
- [ ] Hostel/Settings (80L) — verify has: full hostel config (beds, rooms, blocks, baitulmal, asnaf)
- [ ] Hostel/Index (69L) — verify has: hostel overview
- [ ] Hostel/Booking (78L) — verify has: approve/reject bookings, book, check
- [ ] Hostel/CheckInOut (60L) — verify has: check in/out, generate, print, reject
- [ ] Hostel/Change (56L) — verify has: change requests, download, reject, generate
- [ ] Hostel/DamageComplaint (59L) — verify has: complain, generate, reject, upload
- [ ] Hostel/DamageComplaintType (40L) — verify has: CRUD types
- [ ] Hostel/NewStudent (74L) — verify has: register, check, delete, download, generate, print
- [ ] Discipline/Index (109L) — verify has: CRUD types, download, search, generate
- [ ] Discipline/Complaint (52L) — verify has: CRUD complaint types
- [ ] Discipline/ComplaintType (35L) — verify has: list complaint types
- [ ] Discipline/Detail (49L) — verify has: compound records, generate, export, download
- [ ] Discipline/Type (39L) — verify has: list discipline types
- [ ] Counseling/Index (117L) — verify has: apply, reject, download, export, generate
- [ ] Counseling/Application (69L) — verify has: counseling application form
- [ ] Counseling/Counselor (61L) — verify has: CRUD counselors
- [ ] Counseling/Issue (61L) — verify has: CRUD counseling issue types
- [ ] Counseling/Timetable (65L) — verify has: save, change schedule
- [ ] Activity (63L) — verify has: approve/reject, generate, download, export
- [ ] RegisterRoles (60L) — verify has: register staff roles
- [ ] Warden (63L) — verify has: CRUD wardens
- [ ] Reporting pages (all ~55-69L) — verify have: generate, download, export per report type

---

## HRMS (eHRMS)

### Missing entirely — new pages
- [ ] Audit Trail (audit-trails, 844L)
  - [ ] Filter, show detail, delete, reset
  - [ ] Activity log viewer
- [ ] HEPA Access (hepa-access)
  - [ ] Manage HEPA portal access for staff
  - [ ] Toggle can_access_hepa flag
- [ ] Users management (users/index, 182L)
  - [ ] CRUD users — name, email, password, role
  - [ ] Add new user
- [ ] Calendar view (calendar)
  - [ ] Monthly calendar with events/leaves/holidays

### Profile — massive gap
- [ ] Profile/Index — real page (currently 51L stub)
- [ ] Personal info section
  - [ ] Birthday, gender, marital status, race, religion, nationality, IC/passport
  - [ ] Update personal info
- [ ] Contact info section
  - [ ] Email, phone, alternative email/phone
  - [ ] Address (address_1, address_2, city, country, postcode)
  - [ ] Update contact info
- [ ] Emergency contact section
  - [ ] Name, relationship, phone, address
  - [ ] Update emergency info
- [ ] Family members (CRUD)
  - [ ] Name, IC, gender, birthday, relationship, occupation, company, contact, email
  - [ ] Add/edit/delete
- [ ] Education (CRUD with document upload)
  - [ ] Qualification type, university, course, achievement, year start/end
  - [ ] Support document upload
  - [ ] Add/edit/delete
- [ ] Career history (CRUD)
  - [ ] Company, department, position, job grade, start/end date
  - [ ] Add/edit/delete
- [ ] Position management
  - [ ] Category, faculty, department, job grade, date join/left
  - [ ] Can_lecture toggle
  - [ ] Teaching permit upload
  - [ ] APC upload
  - [ ] Qualified/unqualified to lecture
- [ ] Marriage document upload
- [ ] Profile picture upload
- [ ] Password change / Security
  - [ ] Old password, new password, confirm
- [ ] Recent login activity log

### Employees — detail page + sub-tabs missing
- [ ] Employee create form (374L)
  - [ ] Personal info, contact, address, category, faculty, job grade, date join, EPF, can_lecture
- [ ] Employee show/detail page (118L)
  - [ ] Force reset password
  - [ ] Reset password
- [ ] Employee Attendance sub-tab (327L)
  - [ ] Monthly attendance by staff
  - [ ] Print calendar
- [ ] Employee Benefit sub-tab (452L)
  - [ ] Add/deduct medical claims
  - [ ] Search, submit
  - [ ] Fields: amount, benefit type, hospital, patient, date
- [ ] Employee Benefit Show (detail)
- [ ] Employee KPI sub-tab (131L)
  - [ ] Assign KPI by job grade, status
- [ ] Employee Leave sub-tab (341L)
  - [ ] Add/remove leave entitlements
  - [ ] Fields: leave type, days, job grade, year
- [ ] Employee Overtime sub-tab (169L)
  - [ ] Enable/disable overtime
  - [ ] Minus-one config
- [ ] Employee Passport sub-tab (292L)
  - [ ] Visa, permit, issue/expiry dates, country of issue
- [ ] Employee Pay Slip sub-tab (166L)
  - [ ] Assign payslips by month/year
  - [ ] View, delete
- [ ] Employee Position sub-tab (694L)
  - [ ] Position management — category, faculty, department, job grade
  - [ ] Date join/left
  - [ ] Can_lecture
  - [ ] Teaching permit upload
  - [ ] APC upload
  - [ ] Qualified/unqualified to lecture
- [ ] Employee Position Detail sub-tab
- [ ] Employee Training sub-tab (322L)
  - [ ] Add/remove training allowances
  - [ ] Fields: amount, year, remarks

### Applications — self-service (apply forms + show pages)
- [ ] Leave apply form (361L)
  - [ ] Leave type, date(s), reason
  - [ ] Dynamic leave type rules (min days ahead, max days, counting, required doc)
  - [ ] Submit, reset
- [ ] Leave show/detail (545L)
  - [ ] View leave detail, approval workflow, leave time count
- [ ] Training apply form (223L)
  - [ ] Organizer, location, description, amount, pay type, support documents, reason
- [ ] Training show/detail (152L)
  - [ ] View detail, download documents
- [ ] Overtime apply form (924L)
  - [ ] Normal day + public holiday entries
  - [ ] Date, task, time start/end, total hours, minus-one flag
- [ ] Overtime show/detail (468L)
  - [ ] View detail, download, submit to superior, remove media, resubmit
- [ ] Benefit apply form (386L)
  - [ ] Amount, benefit type, hospital, patient, date, remarks
  - [ ] Apply GL (guarantee letter)
  - [ ] List of invoices
- [ ] Benefit show/detail (154L)
  - [ ] View claim detail

### Applications — manage/HR side
- [ ] Approvals — real page (currently 59L stub)
- [ ] Manage Leave list (104L)
  - [ ] List pending leave by staff/name/year
- [ ] Manage Leave show (615L)
  - [ ] Approve/reject with date_approved per detail
- [ ] Manage Training list (105L)
  - [ ] List pending training
- [ ] Manage Training show (189L)
  - [ ] Approve/reject, download documents
- [ ] Manage Overtime list (111L)
  - [ ] List pending overtime
- [ ] Manage Overtime create (773L)
  - [ ] Create overtime on behalf of staff
- [ ] Manage Overtime edit (935L)
  - [ ] Edit overtime entries
- [ ] Manage Overtime show (368L)
  - [ ] Approve/reject, download, edit, resubmit
- [ ] Manage Benefit list (194L)
  - [ ] List pending medical claims
- [ ] Manage Benefit show (170L)
  - [ ] Approve/reject

### Notifications
- [ ] Notifications/Index — real page (currently 59L stub)

### Reporting — 20+ report pages missing
- [ ] Reports/Index — real page (currently 79L stub, should be hub listing all reports)
- [ ] Overview dashboard (1165L)
  - [ ] Charts — balance, daily sales, expense ratio, revenue
- [ ] Headcount report (113L)
  - [ ] By job grade, position status
- [ ] Generate report (139L)
  - [ ] Generate report to Excel
- [ ] by-age report — age range + employee status. Export Excel, print/download
- [ ] by-attendance-and-leave report — category, department, faculty, leave type, staff. Export, print
  - [ ] Detail sub-page
- [ ] by-birthday report — age range, birth date, department, faculty. Export, print
- [ ] by-category report — category, faculty. Export, print
- [ ] by-education report — qualification type, faculty. Export, print
- [ ] by-families report — employee status. Export, print
- [ ] by-gender report — gender, faculty. Export, print
- [ ] by-job-grade report — job grade, position category. Print
- [ ] by-key-performance-indicator report — KPI report
  - [ ] Detail sub-page
- [ ] by-marital-status report — marital status, faculty. Export, print
- [ ] by-nationality report — faculty, passport issue/expiry. Export, print
- [ ] by-race report — race, religion, nationality, faculty. Export, print
- [ ] by-recruitment report — category, department, faculty, job grade, position. Export, print
- [ ] by-teaching-permit report — department, faculty. Export, print
- [ ] contract-renewal report — department, faculty, position, date range. Export, print
- [ ] faculty-division report — department, faculty, position. Export, print
- [ ] medical-claim-invoice report — benefit type, status, hospital, month/year. Export, print
- [ ] overtime report — status, faculty, month/year. Export, print
- [ ] position-category report — job grade, position. Export, print
- [ ] appointed-position report — position, faculty, date range. Export, print
- [ ] training-by-faculty-division report — faculty, job grade, month/year, balance/entitlement. Export, print

### Parameters/Settings
- [ ] Settings/Index — real page (currently 39L stub)
- [ ] Settings/Category — real page (currently 35L stub)
  - [ ] CRUD categories (code, name)
  - [ ] Category > Faculty/Division (CRUD + assign HOD)
  - [ ] Faculty/Division > Department/Unit (CRUD + assign superior)
- [ ] Settings/JobGrade — real page (currently 35L stub)
  - [ ] CRUD job grades (code, skim type)
  - [ ] Sub-tab: Grade Name (CRUD position names)
  - [ ] Sub-tab: Benefit (medical claim setting — type, amount, marital status, position)
  - [ ] Sub-tab: Leave (leave type, carry forward, entitlement conditions by year)
  - [ ] Sub-tab: Training (limit amount, pay type)
- [ ] Settings/Positions — real page (currently 35L stub)
  - [ ] CRUD positions (code, name)
- [ ] Settings/Shift — real page (currently 35L stub)
  - [ ] CRUD shifts (code, flexible by hour, day-based settings)
  - [ ] Shift detail/show page
- [ ] Settings/PublicHoliday — real page (currently 35L stub)
  - [ ] CRUD holidays (name, date)
- [ ] Settings/HospitalClinic — real page (currently 35L stub)
  - [ ] CRUD hospitals (name, address, postcode, state, allow GL)
- [ ] Settings/LeaveType — real page (currently 26L stub)
  - [ ] CRUD leave types (active, counting all day, required document, max days, min days ahead, unisex)
- [ ] Benefits parameter — MISSING entirely
  - [ ] Medical claim setup (benefit type, amount, job grade, marital status, position)
- [ ] Overtimes parameter — MISSING entirely
  - [ ] CRUD overtime types (min/max hours, rate, name)
- [ ] Sections parameter — MISSING entirely
  - [ ] CRUD sections (code, name)
- [ ] Training Setups parameter — MISSING entirely
  - [ ] Training allowance per job grade (limit amount)
- [ ] Annual Leaves parameter — MISSING entirely
  - [ ] CRUD annual leave entitlements (carry forward, entitlement by year)
- [ ] Other Leaves parameter — MISSING entirely
  - [ ] CRUD other leave types (counting all day, entitlement tiers)
- [ ] Application Settings — MISSING entirely
  - [ ] App configuration

### Pages needing real content verification
- [ ] Organization/Index (59L) — verify has: faculty/division/department hierarchy
- [ ] Approvals/Index (59L) — verify covers approval workflow
- [ ] Settings/RolesPermissions (50L) — verify has: role CRUD, permission assignment
- [ ] MedicalClaims/Index (99L) — verify has: apply form, list
- [ ] Overtime/Index (98L) — verify has: apply form, list
- [ ] Training/Index (101L) — verify has: apply form, list
- [ ] Leave/Index (121L) — verify has: apply form, list
- [ ] Notifications/Index (59L) — verify has: notification list, mark read
- [ ] Payslips/Index (57L) — verify has: view by year, search
- [ ] PayslipUploads/Index (73L) — verify has: bulk upload, month/year

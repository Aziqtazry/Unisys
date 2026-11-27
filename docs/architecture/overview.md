# Architecture Overview

UniSys is a single Laravel application organized as a modular monolith.

The visible product is split into familiar portal folders:

```text
Portals/
├── HRMS/
└── eACADEMIC/
    ├── Admin/
    ├── Hepa/
    └── Student/
```

The actual business rules are kept in shared domain folders:

```text
Domains/
├── Identity/
├── Organization/
├── HR/
├── Staff/
├── Leave/
├── Student/
├── Academic/
├── CourseRegistration/
├── Examination/
├── Assessment/
├── OBE/
├── Hostel/
├── Finance/
└── Audit/
```

Simple rule:

- Portal = who is using the system and which screen they see.
- Domain = what the system does and what rules must be enforced.
- Shared = reusable cross-portal support code.

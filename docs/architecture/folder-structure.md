# Folder Structure

```text
app/
├── Portals/
│   ├── HRMS/
│   └── eACADEMIC/
│       ├── Admin/
│       ├── Hepa/
│       └── Student/
├── Domains/
└── Shared/

resources/js/
├── Portals/
│   ├── HRMS/
│   └── eACADEMIC/
│       ├── Admin/
│       ├── Hepa/
│       └── Student/
└── Shared/

routes/
└── portals/
    ├── hrms.php
    └── eacademic/
        ├── admin.php
        ├── hepa.php
        └── student.php
```

Controllers and page-specific requests belong in `app/Portals`.
Models, services, policies, actions, and business rules belong in `app/Domains`.
Reusable UI belongs in `resources/js/Shared`.

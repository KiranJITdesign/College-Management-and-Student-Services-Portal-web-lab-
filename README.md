<div align="center">

# 🎓 JYOTHY INSTITUTE OF TECHNOLOGY
### Integrated College Management & Student Services Portal

<a href="https://developer.mozilla.org/en-US/docs/Web/HTML"><img src="https://img.shields.io/badge/Frontend-HTML5_%26_CSS3-e34f26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5 & CSS3" /></a>
<a href="https://jquery.com/"><img src="https://img.shields.io/badge/UI_Logic-JavaScript_%26_jQuery-0769ad?style=for-the-badge&logo=jquery&logoColor=white" alt="JavaScript & jQuery" /></a>
<a href="https://www.php.net/"><img src="https://img.shields.io/badge/Backend-PHP_8_PDO-777bb4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8 PDO" /></a>
<a href="https://www.mysql.com/"><img src="https://img.shields.io/badge/Database-MySQL_%2F_MariaDB-4479a1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" /></a>
<a href="https://developer.mozilla.org/en-US/docs/Web/CSS"><img src="https://img.shields.io/badge/Theme-Dark_Bento_Grid-35cbf8?style=for-the-badge" alt="Dark Bento Grid UI" /></a>

*A responsive, database-driven student services portal for **Jyothy Institute of Technology** featuring admissions, simulated fee payments, leave management, student profiles, and real-time status tracking — styled with a **Dark Bento Grid** dashboard UI.*

[Features](#-features) • [Portal Modules](#-portal-modules) • [Database & Courses](#-database--courses) • [How It Works](#-how-it-works) • [Run It](#-run-it) • [Repository Structure](#-repository-structure) • [Troubleshooting](#-troubleshooting) • [Cloud Deployment](#-cloud-deployment)

</div>

---

## ✨ Features

- 🎛️ **Dark Bento Grid Dashboard**: Deep obsidian canvas (`#0b0c10`), slate-teal cards (`#1c3941`), high-contrast off-white `Amount Paid` wave card, Electric Cyan (`#35cbf8`) accent cards, circular ring shortcuts, and a mobile floating bottom tab bar + Search Orb.
- ⚡ **Zero-Reload Experience**: jQuery AJAX handles form submissions, student switching, status updates, and modal previews seamlessly without full page reloads.
- 🔐 **Secure PHP PDO Backend**: All database reads and writes (`INSERT`, `SELECT`, `UPDATE`, `DELETE`) use prepared statements, input sanitization, and server-side validation.
- 🧾 **Dynamic Calculations & Printable Slips**: Live fee-balance calculation as you type, live leave-day counting, and printable **Admission Summaries**, **Fee Receipts**, and **Leave Details**.
- 🔍 **Instant Quick Search**: Search across modules, courses, students, and reference numbers right from the sidebar or mobile Search Orb.
- 📱 **Adaptive Desktop & Mobile Design**: Built cleanly with CSS Grid, `SF Pro` / `SF Mono` / `New York` font stacks, and offline-ready local jQuery 3.7.1.


<img width="1916" height="971" alt="image" src="https://github.com/user-attachments/assets/47dc7bbc-4e63-4e05-9b5f-c3ae5a8215ab" />

---

## 🧩 Portal Modules

| Module | What Students Can Do | Key Operations |
|---|---|---|
| **Home / Dashboard** | View admission status, total/paid/pending fees, leave counts, and recent activity | `SELECT` summary via `api/dashboard.php` |
| **Admission & Registration** | Submit the 10-field admission form and receive unique `APP-YYYY-XXXX` & `REG-YYYY-XXXX` IDs | JS + PHP validation, transactional `INSERT` |
| **Fee Payment (Simulated)** | Check pending fees, calculate remaining balance dynamically, and generate `RCPT-YYYY-XXXX` | Balance guard (`FOR UPDATE`), `INSERT` receipt |
| **Leave Application** | Apply for leave (`End Date >= Start Date`), view `Pending`/`Approved`/`Rejected`, or withdraw pending requests | `INSERT`, `UPDATE`, `DELETE` via `api/leave.php` |
| **Student Profile** | Inspect personal/course details and update email, mobile, address, guardian, and hostel info | `SELECT` & `UPDATE` across 2 tables |
| **Application Status** | Filter records (`Active Student` or `All Students`) and open printable modals for every record | `SELECT` tables + printable sheet view |

---

## 🗄️ Database & Courses

### Relational Tables (`college_portal_db`)

| Table | Purpose | Relationship |
|---|---|---|
| `Courses` | Master catalog of courses, departments, durations, and annual fees | Primary key `course_id` |
| `Students` | Registered students (`register_no`, personal/contact info, `total_fee`) | FK `course_id` → `Courses` |
| `Admissions` | Admission applications (`application_no`, exam, CGPA, `admission_status`) | FK `student_id` → `Students` (`CASCADE`) |
| `FeePayments` | Simulated payment records (`receipt_no`, `amount_paid`, `payment_method`) | FK `student_id` → `Students` (`CASCADE`) |
| `LeaveApplications` | Leave requests (`leave_ref_no`, dates, reason, `leave_status`) | FK `student_id` → `Students` (`CASCADE`) |
| `StudentProfiles` | Extended contact, blood group, guardian, hostel, and bio details | Unique FK `student_id` → `Students` (`CASCADE`) |

### Seeded Courses

| Code | Course Name | Department | Duration | Annual Fee |
|---|---|---|---|---|
| `CSE-101` | B.Tech Computer Science & Engineering | School of Computing | 4 Years | ₹85,000.00 |
| `IT-102` | B.Sc Information Technology | Department of IT | 3 Years | ₹60,000.00 |
| `BCA-103` | Bachelor of Computer Applications (BCA) | Computer Applications | 3 Years | ₹55,000.00 |
| `MCA-201` | Master of Computer Applications (MCA) | Computer Applications | 2 Years | ₹75,000.00 |
| `MBA-202` | Master of Business Administration (MBA) | School of Management | 2 Years | ₹90,000.00 |

---

## 🧱 How It Works

```mermaid
graph TD
    subgraph Browser ["Browser (index.php + assets/)"]
        UI["Liquid Glass UI (Sidebar, Topbar, Mobile Dock)"]
        Search["Quick Search & Tab Navigation"]
        JS["JavaScript Validation & Live Fee/Date Math"]
        AJAX["jQuery AJAX (No Full-Page Reload)"]
    end

    subgraph Backend ["PHP 8 Backend (api/ + config/)"]
        Bootstrap["bootstrap.php (Sanitize, Unique Refs, Summary)"]
        Endpoints["admission.php • fee_payment.php • leave.php • profile.php • status.php"]
        PDO["db.php (PDO Prepared Statements)"]
    end

    subgraph Database ["MySQL / MariaDB (college_portal_db)"]
        Tables["Courses • Students • Admissions • FeePayments • LeaveApplications • StudentProfiles"]
    end

    UI --> Search
    UI --> JS
    JS --> AJAX
    AJAX -->|"Form / Query"| Endpoints
    Endpoints --> Bootstrap
    Bootstrap --> PDO
    PDO -->|"SQL Queries"| Tables
    Tables -->|"Records"| PDO
    PDO -->|"JSON Response"| AJAX
    AJAX -->|"Update DOM & Modals"| UI
```

---

## 🚀 Run It

**Prerequisites:** XAMPP (`PHP 8+` and `MySQL / MariaDB`) installed at `C:\xampp` (or PHP 8+ and MySQL anywhere on your system).

### Option 1: One-Command Launch (VS Code Terminal)

```powershell
.\start_portal.bat
```

This automatically starts XAMPP MySQL on port `3307`, initializes `college_portal_db` via `setup.php`, starts the PHP server at `http://127.0.0.1:8000`, and opens your browser.

### Option 2: Step-by-Step in 2 VS Code PowerShell Terminals

**Terminal 1 — Start XAMPP MySQL on port `3307` (keeps any `MySQL80` on `3306` untouched):**
```powershell
& "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --port=3307 --pid-file="C:\xampp\mysql\data\mysql_3307.pid" --console
```

**Terminal 2 — Initialize Database & Start PHP Server:**
```powershell
& "C:\xampp\php\php.exe" setup.php
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000
```

Open **`http://127.0.0.1:8000`** in your browser. Press **`Ctrl + C`** in the terminal to stop the server.

---

## 📂 Repository Structure

```text
web lab/
├── api/
│   ├── admission.php        # Admission validation, transactional insert & summary fetch
│   ├── bootstrap.php        # Shared JSON helpers, input sanitization & student summary query
│   ├── dashboard.php        # Dashboard summary, courses & active student switcher data
│   ├── fee_payment.php      # Fee balances, simulated payment insert & receipt lookup
│   ├── leave.php            # Leave request creation, status update & pending withdrawal
│   ├── profile.php          # Student profile fetch & contact/guardian updates
│   └── status.php           # Admissions, payments & leaves status tables + review actions
├── assets/
│   ├── css/
│   │   └── style.css        # Apple Liquid Glass UI, responsive layout & print styles
│   ├── images/
│   │   └── jit-logo.png     # Official Jyothy Institute of Technology crest
│   └── js/
│       ├── app.js           # Form validation, live calculations, search & jQuery AJAX
│       └── jquery.min.js    # Bundled jQuery 3.7.1 (works offline)
├── config/
│   ├── db.php               # PDO database connector (supports env vars & db.local.php)
│   └── db.local.php         # Local XAMPP port 3307 settings (gitignored)
├── sql/
│   └── database.sql         # Schema DDL + sample courses, students, payments & leaves
├── .gitignore               # Excludes db.local.php, logs, OS & IDE files
├── index.php                # Single-page portal shell, 6 modules & modal sheet
├── setup.php                # One-click CLI/browser schema & sample data initializer
├── start_portal.bat         # Windows launcher for MySQL (3307) + setup + PHP (8000)
└── README.md
```

---

## 🧰 Built With

- **HTML5 & CSS3** — Semantic portal layout and Apple Liquid Glass UI
- **JavaScript & jQuery 3.7.1** — Client validation, dynamic math, search, and AJAX
- **PHP 8 (PDO)** — Server-side validation and SQL prepared statements
- **MySQL / MariaDB** — Relational storage with foreign keys and cascade rules

---

## 🛠️ Troubleshooting

| Problem | Fix |
|---|---|
| `InnoDB: 'ibdata1' must be writable` | Another XAMPP `mysqld.exe` instance is already running on `3307`. Close the existing MySQL window or run `netstat -ano \| findstr :3307` before starting again. |
| Want to use `MySQL80` on port `3306` | Update `port`, `user`, and `pass` inside `config/db.local.php`, then run `& "C:\xampp\php\php.exe" setup.php`. |
| Tables missing / `Unknown database` error | Run `& "C:\xampp\php\php.exe" setup.php` or visit `http://127.0.0.1:8000/setup.php`. |
| CSS/JS changes not visible after edit | Hard-refresh the browser with **`Ctrl + F5`**. |

---

## ☁️ Cloud Deployment

Ready for any PHP 8+ and MySQL/MariaDB host (such as **InfinityFree**, **Hostinger**, **000webhost**, **Railway**, or **Render**):

1. Create a MySQL database in your hosting panel and note its **Host, Port, Database Name, Username, and Password**.
2. Import `sql/database.sql` via phpMyAdmin (skip `CREATE DATABASE` / `USE` if your host pre-creates the DB), or upload the files and visit `https://your-domain/setup.php`.
3. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` in your host's environment variables (or update `config/db.php`).
4. Open the live URL and verify form submissions, fee receipts, leave requests, and profile updates.
#

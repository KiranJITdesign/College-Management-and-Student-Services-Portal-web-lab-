<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JYOTHY INSTITUTE OF TECHNOLOGY — Student Portal</title>
    <link rel="icon" type="image/png" href="assets/images/jit-logo.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <!-- Edge-Extending Liquid Glass Sidebar (macOS / iPadOS Adaptive Layout) -->
    <aside class="glass-sidebar no-print" id="glassSidebar" aria-label="Portal Sidebar">
        <div class="sidebar-top">
            <div class="brand">
                <div class="brand-logo">
                    <img src="assets/images/jit-logo.png" alt="Jyothy Institute of Technology Logo" class="brand-logo-img">
                </div>
                <div class="brand-copy">
                    <h1>JYOTHY INSTITUTE OF TECHNOLOGY</h1>
                    <p class="subtitle">Student Services Portal</p>
                </div>
            </div>

            <!-- Sidebar Quick Search -->
            <div class="glass-search-wrap">
                <svg class="search-icon" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.75"/>
                    <path d="M13.5 13.5L17 17"/>
                </svg>
                <input type="search" id="portalSearchInput" class="glass-search-input" placeholder="Search modules, refs, fees..." autocomplete="off" aria-label="Search portal">
                <div id="searchResultsPopover" class="search-popover hidden" role="listbox" aria-label="Search results"></div>
            </div>
        </div>

        <nav class="sidebar-nav" id="mainNav" aria-label="Portal Navigation">
            <ul class="nav-tabs" role="tablist">
                <li>
                    <button type="button" class="nav-tab active" data-tab="dashboard" role="tab" aria-selected="true">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3.5" y="3.5" width="7" height="7" rx="2"/>
                            <rect x="13.5" y="3.5" width="7" height="7" rx="2"/>
                            <rect x="3.5" y="13.5" width="7" height="7" rx="2"/>
                            <rect x="13.5" y="13.5" width="7" height="7" rx="2"/>
                        </svg>
                        <span>Home / Dashboard</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="nav-tab" data-tab="admission" role="tab" aria-selected="false">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 4L3 8.5L12 13L21 8.5L12 4Z"/>
                            <path d="M6 10.5V16C6 18 8.7 19.5 12 19.5C15.3 19.5 18 18 18 16V10.5"/>
                            <path d="M21 9.5V15.5"/>
                        </svg>
                        <span>Admission</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="nav-tab" data-tab="fees" role="tab" aria-selected="false">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2.75" y="5.25" width="18.5" height="13.5" rx="3"/>
                            <path d="M3 9.75H21"/>
                            <path d="M7 14.5H11.5"/>
                        </svg>
                        <span>Fee Payment</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="nav-tab" data-tab="leave" role="tab" aria-selected="false">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3.5" y="4.5" width="17" height="16" rx="3"/>
                            <path d="M8 2.75V6.25M16 2.75V6.25M3.5 9.5H20.5"/>
                            <path d="M8.5 14.5L10.8 16.8L15.8 12"/>
                        </svg>
                        <span>Leave Application</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="nav-tab" data-tab="profile" role="tab" aria-selected="false">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="9.5" r="2.75"/>
                            <path d="M7.2 18.2C8.3 16 10 15 12 15C14 15 15.7 16 16.8 18.2"/>
                        </svg>
                        <span>Student Profile</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="nav-tab" data-tab="status" role="tab" aria-selected="false">
                        <svg class="sf-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 12.2L11.2 14.4L15.5 9.8"/>
                            <path d="M12 3.2L14.3 4.8L17.1 4.9L18 7.6L20.2 9.4L19.5 12.1L20.2 14.8L18 16.6L17.1 19.3L14.3 19.4L12 21L9.7 19.4L6.9 19.3L6 16.6L3.8 14.8L4.5 12.1L3.8 9.4L6 7.6L6.9 4.9L9.7 4.8L12 3.2Z"/>
                        </svg>
                        <span>Application Status</span>
                    </button>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-student-card">
                <span class="sidebar-card-label">Signed-In Student</span>
                <strong id="sidebarStudentName">--</strong>
                <span id="sidebarStudentMeta" class="mono-code">--</span>
            </div>
        </div>
    </aside>

    <!-- Main Scroll Workspace -->
    <div class="workspace-column">
        <!-- Floating Liquid Glass Header with Soft Scroll-Edge Blur Boundary -->
        <header class="glass-topbar no-print" id="glassTopbar">
            <div class="topbar-inner">
                <div class="topbar-mobile-brand">
                    <div class="brand-logo brand-logo-compact">
                        <img src="assets/images/jit-logo.png" alt="Jyothy Institute of Technology Logo" class="brand-logo-img">
                    </div>
                    <div class="topbar-mobile-copy">
                        <span class="mobile-college-name">JYOTHY INSTITUTE OF TECHNOLOGY</span>
                        <span class="mobile-portal-sub">Student Services Portal</span>
                    </div>
                </div>

                <div class="topbar-context">
                    <div class="welcome-text">
                        <span class="welcome-badge">Welcome</span>
                        <span id="welcomeMessage">Loading student portal...</span>
                    </div>
                </div>

                <div class="student-switcher">
                    <label for="activeStudentSelect">Student</label>
                    <select id="activeStudentSelect" aria-label="Select active student">
                        <option value="">Loading...</option>
                    </select>
                </div>
            </div>
        </header>

        <!-- Global Alert / Confirmation Banner -->
        <div class="content-wrap no-print">
            <div id="globalAlert" class="alert hidden" role="status" aria-live="polite">
                <span id="globalAlertText"></span>
                <button type="button" id="closeGlobalAlert" class="alert-close" aria-label="Dismiss">&times;</button>
            </div>
        </div>

        <!-- Main Content Container -->
        <main class="content-wrap portal-main">

        <!-- =============================================================== -->
        <!-- 1. HOME / DASHBOARD MODULE                                      -->
        <!-- =============================================================== -->
        <section id="tab-dashboard" class="tab-panel active">
            <div class="section-header">
                <div>
                    <h2>Student Dashboard</h2>
                    <p class="section-desc">Real-time overview of admission, fees, and leave services.</p>
                </div>
                <div class="quick-actions">
                    <button type="button" class="btn btn-primary btn-sm goto-tab" data-tab="admission">+ New Admission</button>
                    <button type="button" class="btn btn-outline btn-sm goto-tab" data-tab="fees">Pay Fees</button>
                    <button type="button" class="btn btn-outline btn-sm goto-tab" data-tab="leave">Apply Leave</button>
                </div>
            </div>

            <!-- Asymmetric Bento Grid Hero (Inspired by Dark Teal + Cyan + Contrast Bento UI) -->
            <div class="bento-board">
                <!-- Tile 1: Wide Dark Teal Total Fee Card -->
                <article class="bento-card bento-dark bento-total-fee">
                    <svg class="bento-wave-line" viewBox="0 0 360 120" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 95 Q 35 65, 70 78 T 140 52 T 215 68 T 285 28 T 360 46" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1.8"/>
                    </svg>
                    <div class="bento-head">
                        <span class="bento-label">Total Course Fee</span>
                        <span class="bento-tag" id="dashCourseName">Course: --</span>
                    </div>
                    <div class="bento-hero-num" id="dashTotalFee">₹0.00</div>
                </article>

                <!-- Tile 2: Tall Off-White Contrast Amount Paid Card with Stepped Wave -->
                <article class="bento-card bento-light bento-paid-fee">
                    <svg class="bento-light-wave" viewBox="0 0 320 180" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="bentoWaveGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#2c4e59"/>
                                <stop offset="100%" stop-color="#132229"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 165 C 45 140, 50 110, 95 112 C 135 114, 140 72, 185 75 C 228 78, 232 32, 275 34 C 300 35, 310 18, 320 12 L 320 180 L 0 180 Z" fill="url(#bentoWaveGrad)"/>
                        <path d="M0 156 C 45 130, 50 100, 95 102 C 135 104, 140 62, 185 65 C 228 68, 232 22, 275 24 C 300 25, 310 10, 320 4" fill="none" stroke="rgba(44,78,89,0.22)" stroke-width="2"/>
                    </svg>
                    <div class="bento-head">
                        <span class="bento-label">Amount Paid</span>
                        <span class="bento-tag-dark" id="dashPaymentCount">0 transaction(s)</span>
                    </div>
                    <div class="bento-light-bottom">
                        <div class="bento-hero-num" id="dashAmountPaid">₹0.00</div>
                        <div class="progress-track" aria-label="Fee Payment Progress">
                            <div class="progress-fill" id="dashFeeProgress" style="width: 0%;"></div>
                        </div>
                    </div>
                </article>

                <!-- Tile 3: Right Mini Bento Stack (Admission Status + Leave Metrics) -->
                <div class="bento-right-stack">
                    <article class="bento-card bento-dark bento-mini bento-mini-1">
                        <span class="live-pill">LIVE</span>
                        <span class="bento-mini-label">Admission</span>
                        <div class="bento-mini-status" id="dashAdmissionStatus">--</div>
                        <span class="bento-mini-sub mono-code" id="dashApplicationNo">App No: --</span>
                    </article>

                    <article class="bento-card bento-dark bento-mini bento-mini-2">
                        <span class="bento-mini-label">Total Leaves</span>
                        <div class="bento-mini-stat">
                            <span class="mini-icon-ring" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 9h18"/></svg>
                            </span>
                            <strong id="dashLeaveTotal">0</strong>
                        </div>
                    </article>

                    <article class="bento-card bento-dark bento-mini bento-mini-3">
                        <span class="bento-mini-label">Approved Leaves</span>
                        <div class="bento-mini-stat">
                            <span class="mini-icon-ring" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <strong id="dashLeaveApproved">0</strong>
                        </div>
                    </article>
                </div>

                <!-- Tile 4: Electric Cyan Pending Fee Hero Card -->
                <article class="bento-card bento-cyan bento-pending-fee">
                    <div>
                        <span class="bento-cyan-label">Pending Fee Balance</span>
                        <div class="bento-cyan-num" id="dashPendingFee">₹0.00</div>
                    </div>
                    <button type="button" class="bento-cyan-cta goto-tab" data-tab="fees">Pay Pending Fee &rarr;</button>
                </article>

                <!-- Tile 5 & 6: Mid Stack (Cyan Profile Tile + Dark Status Ring Tile) -->
                <div class="bento-mid-stack">
                    <article class="bento-card bento-cyan bento-profile-tile">
                        <button type="button" class="bento-tile-btn goto-tab" data-tab="profile">
                            <span class="bento-tile-title">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="3.5"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg>
                                Profile
                            </span>
                            <span class="bento-tile-hint">Edit details &rarr;</span>
                        </button>
                    </article>

                    <article class="bento-card bento-dark bento-ring-tile bento-ring-status">
                        <button type="button" class="bento-ring-btn goto-tab" data-tab="status">
                            <span class="bento-circle-ring">Status</span>
                        </button>
                    </article>
                </div>

                <!-- Bottom Row Circular Ring Shortcuts -->
                <article class="bento-card bento-dark bento-ring-tile bento-ring-adm">
                    <button type="button" class="bento-ring-btn goto-tab" data-tab="admission">
                        <span class="bento-circle-ring">Admit</span>
                    </button>
                </article>

                <article class="bento-card bento-dark bento-ring-tile bento-ring-fee">
                    <button type="button" class="bento-ring-btn goto-tab" data-tab="fees">
                        <span class="bento-circle-ring">Fees</span>
                    </button>
                </article>

                <article class="bento-card bento-dark bento-ring-tile bento-ring-leave">
                    <button type="button" class="bento-ring-btn goto-tab" data-tab="leave">
                        <span class="bento-circle-ring">Leave</span>
                    </button>
                </article>

                <!-- Bottom Right Dark Bento Leave Summary & Wave Art -->
                <article class="bento-card bento-dark bento-leave-banner">
                    <svg class="bento-dark-wave" viewBox="0 0 420 140" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M120 140 C 160 80, 210 110, 255 62 C 295 20, 345 45, 420 0 L 420 140 Z" fill="rgba(10, 22, 27, 0.55)"/>
                    </svg>
                    <div class="bento-head">
                        <div>
                            <span class="bento-label">Leave Activity Overview</span>
                            <div class="bento-mini-counts">
                                <span>Pending: <strong id="dashLeavePending">0</strong></span>
                                <span>&bull; Rejected: <strong id="dashLeaveRejected">0</strong></span>
                            </div>
                        </div>
                        <button type="button" class="btn-link goto-tab" data-tab="leave">Manage Leaves &rarr;</button>
                    </div>
                    <div class="latest-leave-box" id="dashLatestLeave">
                        No leave requests submitted yet.
                    </div>
                </article>
            </div>

            <!-- Student Info & Recent Activity Bento Row -->
            <div class="grid-three-bento">
                <article class="card">
                    <div class="card-header">
                        <h3>Student Information</h3>
                        <button type="button" class="btn-link goto-tab" data-tab="profile">Edit &rarr;</button>
                    </div>
                    <dl class="info-list" id="dashStudentInfo">
                        <div><dt>Full Name</dt><dd id="dashName">--</dd></div>
                        <div><dt>Register No</dt><dd id="dashRegNo">--</dd></div>
                        <div><dt>Course</dt><dd id="dashCourseFull">--</dd></div>
                        <div><dt>Study Mode</dt><dd id="dashStudyMode">--</dd></div>
                        <div><dt>Email ID</dt><dd id="dashEmail">--</dd></div>
                        <div><dt>Mobile</dt><dd id="dashMobile">--</dd></div>
                    </dl>
                </article>

                <article class="card">
                    <div class="card-header">
                        <h3>Recent Fee Payments</h3>
                        <button type="button" class="btn-link goto-tab" data-tab="status">View All &rarr;</button>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Receipt No</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="dashRecentPayments">
                                <tr><td colspan="4" class="empty-cell">No recent payments.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="card">
                    <div class="card-header">
                        <h3>Recent Leave Requests</h3>
                        <button type="button" class="btn-link goto-tab" data-tab="status">View All &rarr;</button>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ref No</th>
                                    <th>Type</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="dashRecentLeaves">
                                <tr><td colspan="4" class="empty-cell">No leave applications.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- 2. STUDENT ADMISSION AND REGISTRATION MODULE                    -->
        <!-- =============================================================== -->
        <section id="tab-admission" class="tab-panel">
            <div class="section-header">
                <div>
                    <h2>Student Admission &amp; Registration</h2>
                    <p class="section-desc">Submit your admission application to generate a unique application and register number.</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" id="toggleCourseGuideBtn">Show Course Fee Guide</button>
            </div>

            <!-- Collapsible Course Guide (jQuery show/hide) -->
            <div id="courseGuidePanel" class="card info-drawer hidden">
                <h3>Available Courses &amp; Annual Fee Structure</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Duration</th>
                                <th>Total Fee</th>
                            </tr>
                        </thead>
                        <tbody id="courseGuideBody"></tbody>
                    </table>
                </div>
            </div>

            <article class="card">
                <form id="admissionForm" novalidate>
                    <fieldset class="form-section">
                        <legend>1. Personal &amp; Contact Information</legend>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="admName">Student Name <span class="req">*</span></label>
                                <input type="text" id="admName" name="student_name" placeholder="e.g., Priya Menon" required>
                                <small class="field-error" data-for="student_name"></small>
                            </div>
                            <div class="form-group">
                                <label for="admDob">Date of Birth <span class="req">*</span></label>
                                <input type="date" id="admDob" name="dob" required>
                                <small class="field-error" data-for="dob"></small>
                            </div>
                            <div class="form-group">
                                <label for="admGender">Gender <span class="req">*</span></label>
                                <select id="admGender" name="gender" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                                <small class="field-error" data-for="gender"></small>
                            </div>
                            <div class="form-group">
                                <label for="admEmail">Email ID <span class="req">*</span></label>
                                <input type="email" id="admEmail" name="email" placeholder="student@example.com" required>
                                <small class="field-error" data-for="email"></small>
                            </div>
                            <div class="form-group">
                                <label for="admMobile">Mobile Number <span class="req">*</span></label>
                                <input type="tel" id="admMobile" name="mobile" placeholder="10-digit mobile number" required>
                                <small class="field-error" data-for="mobile"></small>
                            </div>
                            <div class="form-group form-span-2">
                                <label for="admAddress">Residential Address <span class="req">*</span></label>
                                <textarea id="admAddress" name="address" rows="2" placeholder="House/Street, City, State, Postal Code" required></textarea>
                                <small class="field-error" data-for="address"></small>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>2. Academic Details &amp; Course Selection</legend>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="admExam">Qualifying Examination <span class="req">*</span></label>
                                <input type="text" id="admExam" name="qualifying_exam" placeholder="e.g., 12th CBSE / Diploma / B.Sc" required>
                                <small class="field-error" data-for="qualifying_exam"></small>
                            </div>
                            <div class="form-group">
                                <label for="admScore">Percentage / CGPA <span class="req">*</span></label>
                                <input type="text" id="admScore" name="percentage_cgpa" placeholder="e.g., 89.5% or 8.8 CGPA" required>
                                <small class="field-error" data-for="percentage_cgpa"></small>
                            </div>
                            <div class="form-group">
                                <label for="admCourse">Course Selection <span class="req">*</span></label>
                                <select id="admCourse" name="course_id" required>
                                    <option value="">-- Select Course --</option>
                                </select>
                                <small class="field-error" data-for="course_id"></small>
                            </div>
                            <div class="form-group">
                                <label for="admMode">Preferred Mode of Study <span class="req">*</span></label>
                                <select id="admMode" name="study_mode" required>
                                    <option value="">-- Select Mode --</option>
                                    <option value="Full-Time">Full-Time</option>
                                    <option value="Part-Time">Part-Time</option>
                                    <option value="Online">Online</option>
                                    <option value="Hybrid">Hybrid</option>
                                </select>
                                <small class="field-error" data-for="study_mode"></small>
                            </div>
                        </div>
                        <div id="admCoursePreview" class="preview-strip hidden"></div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-outline">Reset Form</button>
                        <button type="submit" class="btn btn-primary" id="admSubmitBtn">Submit Admission Application</button>
                    </div>
                </form>
            </article>

            <!-- Formatted Saved Application Summary -->
            <article id="admissionResultCard" class="card summary-highlight hidden"></article>
        </section>

        <!-- =============================================================== -->
        <!-- 3. FEE PAYMENT MODULE (SIMULATED)                               -->
        <!-- =============================================================== -->
        <section id="tab-fees" class="tab-panel">
            <div class="section-header">
                <div>
                    <h2>Fee Payment Portal</h2>
                    <p class="section-desc">View fee breakdown, calculate remaining balance dynamically, and record simulated payments.</p>
                </div>
                <span class="sim-badge">Simulated Mode (No Real Gateway)</span>
            </div>

            <div class="stats-grid stats-grid-3">
                <article class="stat-card">
                    <span class="stat-label">Course &amp; Total Fee</span>
                    <div class="stat-value" id="feeTotalDisplay">₹0.00</div>
                    <span class="stat-meta" id="feeCourseDisplay">--</span>
                </article>
                <article class="stat-card stat-card-success">
                    <span class="stat-label">Amount Already Paid</span>
                    <div class="stat-value" id="feePaidDisplay">₹0.00</div>
                    <span class="stat-meta" id="feeStudentDisplay">--</span>
                </article>
                <article class="stat-card stat-card-warn">
                    <span class="stat-label">Pending Balance</span>
                    <div class="stat-value" id="feePendingDisplay">₹0.00</div>
                    <span class="stat-meta" id="feeStatusText">--</span>
                </article>
            </div>

            <div class="grid-two">
                <article class="card">
                    <h3>Make a Simulated Fee Payment</h3>
                    <form id="feePaymentForm" novalidate>
                        <div class="form-group">
                            <label for="feeAmount">Payment Amount (₹) <span class="req">*</span></label>
                            <input type="number" id="feeAmount" name="amount_paid" step="0.01" min="1" placeholder="Enter amount" required>
                            <div class="quick-fill-row">
                                <button type="button" class="btn-chip" id="payHalfBtn">Pay 50%</button>
                                <button type="button" class="btn-chip" id="payFullBtn">Pay Full Pending</button>
                            </div>
                            <small class="field-error" data-for="amount_paid"></small>
                        </div>

                        <div class="calc-box">
                            <div class="calc-row">
                                <span>Current Pending Fee:</span>
                                <strong id="calcCurrentPending">₹0.00</strong>
                            </div>
                            <div class="calc-row">
                                <span>Payment Entered:</span>
                                <strong id="calcPayingNow">₹0.00</strong>
                            </div>
                            <div class="calc-row calc-total">
                                <span>Remaining Fee After Payment:</span>
                                <strong id="calcRemainingAfter">₹0.00</strong>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="feeMethod">Payment Method <span class="req">*</span></label>
                            <select id="feeMethod" name="payment_method" required>
                                <option value="">-- Select Payment Method --</option>
                                <option value="UPI">UPI (Simulated)</option>
                                <option value="Debit Card">Debit Card (Simulated)</option>
                                <option value="Credit Card">Credit Card (Simulated)</option>
                                <option value="Net Banking">Net Banking (Simulated)</option>
                                <option value="Bank Challan">Bank Challan</option>
                            </select>
                            <small class="field-error" data-for="payment_method"></small>
                        </div>

                        <div class="form-group">
                            <label for="feeNotes">Payment Remarks (Optional)</label>
                            <input type="text" id="feeNotes" name="notes" placeholder="e.g., Semester 2 Tuition Fee">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" id="feeSubmitBtn">Pay Now (Simulated)</button>
                        </div>
                    </form>
                </article>

                <article class="card">
                    <h3>Payment Transaction History</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Receipt No</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="feeHistoryBody">
                                <tr><td colspan="5" class="empty-cell">No payments recorded yet.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- 4. LEAVE APPLICATION MODULE                                     -->
        <!-- =============================================================== -->
        <section id="tab-leave" class="tab-panel">
            <div class="section-header">
                <div>
                    <h2>Leave Application</h2>
                    <p class="section-desc">Submit leave requests, track approval status, or withdraw pending applications.</p>
                </div>
            </div>

            <div class="grid-two">
                <article class="card">
                    <h3>Submit Leave Request</h3>
                    <form id="leaveForm" novalidate>
                        <div class="form-group">
                            <label for="leaveRegNo">Student / Register Number <span class="req">*</span></label>
                            <input type="text" id="leaveRegNo" name="register_no" placeholder="e.g., REG-2026-0001" required>
                            <small class="field-error" data-for="register_no"></small>
                        </div>
                        <div class="form-group">
                            <label for="leaveType">Leave Type <span class="req">*</span></label>
                            <select id="leaveType" name="leave_type" required>
                                <option value="">-- Select Leave Type --</option>
                                <option value="Medical Leave">Medical Leave</option>
                                <option value="Personal Leave">Personal Leave</option>
                                <option value="On-Duty / Academic">On-Duty / Academic</option>
                                <option value="Emergency Leave">Emergency Leave</option>
                            </select>
                            <small class="field-error" data-for="leave_type"></small>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="leaveStart">Start Date <span class="req">*</span></label>
                                <input type="date" id="leaveStart" name="start_date" required>
                                <small class="field-error" data-for="start_date"></small>
                            </div>
                            <div class="form-group">
                                <label for="leaveEnd">End Date <span class="req">*</span></label>
                                <input type="date" id="leaveEnd" name="end_date" required>
                                <small class="field-error" data-for="end_date"></small>
                            </div>
                        </div>
                        <div id="leaveDaysPreview" class="preview-strip hidden"></div>
                        <div class="form-group">
                            <label for="leaveReason">Reason for Leave <span class="req">*</span></label>
                            <textarea id="leaveReason" name="reason" rows="3" placeholder="Briefly explain the reason for leave..." required></textarea>
                            <small class="field-error" data-for="reason"></small>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" id="leaveSubmitBtn">Submit Leave Request</button>
                        </div>
                    </form>
                </article>

                <article class="card">
                    <h3>Your Leave Requests</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ref No</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="leaveListBody">
                                <tr><td colspan="5" class="empty-cell">No leave applications found.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- 5. STUDENT PROFILE MODULE                                       -->
        <!-- =============================================================== -->
        <section id="tab-profile" class="tab-panel">
            <div class="section-header">
                <div>
                    <h2>Student Profile</h2>
                    <p class="section-desc">View personal, academic, and course records and update contact or guardian information.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="toggleProfileEditBtn">Edit Profile Details</button>
            </div>

            <div class="grid-two">
                <article class="card">
                    <h3>Official Personal &amp; Academic Record</h3>
                    <dl class="info-list" id="profileReadOnlyList">
                        <div><dt>Register Number</dt><dd id="profRegNo">--</dd></div>
                        <div><dt>Application No</dt><dd id="profAppNo">--</dd></div>
                        <div><dt>Full Name</dt><dd id="profName">--</dd></div>
                        <div><dt>Date of Birth</dt><dd id="profDob">--</dd></div>
                        <div><dt>Gender</dt><dd id="profGender">--</dd></div>
                        <div><dt>Course</dt><dd id="profCourse">--</dd></div>
                        <div><dt>Department</dt><dd id="profDept">--</dd></div>
                        <div><dt>Study Mode</dt><dd id="profMode">--</dd></div>
                        <div><dt>Qualifying Exam</dt><dd id="profExam">--</dd></div>
                        <div><dt>Score / CGPA</dt><dd id="profScore">--</dd></div>
                    </dl>
                </article>

                <article class="card">
                    <h3>Contact &amp; Guardian Details</h3>
                    <div id="profileViewMode">
                        <dl class="info-list">
                            <div><dt>Email ID</dt><dd id="profViewEmail">--</dd></div>
                            <div><dt>Mobile Number</dt><dd id="profViewMobile">--</dd></div>
                            <div><dt>Address</dt><dd id="profViewAddress">--</dd></div>
                            <div><dt>Guardian Name</dt><dd id="profViewGuardian">--</dd></div>
                            <div><dt>Guardian Phone</dt><dd id="profViewGuardianPhone">--</dd></div>
                            <div><dt>Blood Group</dt><dd id="profViewBlood">--</dd></div>
                            <div><dt>Emergency Contact</dt><dd id="profViewEmergency">--</dd></div>
                            <div><dt>Hostel Required</dt><dd id="profViewHostel">--</dd></div>
                            <div><dt>Notes / Bio</dt><dd id="profViewBio">--</dd></div>
                        </dl>
                    </div>

                    <!-- jQuery Show/Hide Update Form -->
                    <form id="profileForm" class="hidden" novalidate>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="profEmail">Email ID <span class="req">*</span></label>
                                <input type="email" id="profEmail" name="email" required>
                                <small class="field-error" data-for="email"></small>
                            </div>
                            <div class="form-group">
                                <label for="profMobile">Mobile Number <span class="req">*</span></label>
                                <input type="tel" id="profMobile" name="mobile" required>
                                <small class="field-error" data-for="mobile"></small>
                            </div>
                            <div class="form-group form-span-2">
                                <label for="profAddress">Address <span class="req">*</span></label>
                                <textarea id="profAddress" name="address" rows="2" required></textarea>
                                <small class="field-error" data-for="address"></small>
                            </div>
                            <div class="form-group">
                                <label for="profGuardian">Guardian Name</label>
                                <input type="text" id="profGuardian" name="guardian_name">
                            </div>
                            <div class="form-group">
                                <label for="profGuardianPhone">Guardian Phone</label>
                                <input type="tel" id="profGuardianPhone" name="guardian_phone">
                                <small class="field-error" data-for="guardian_phone"></small>
                            </div>
                            <div class="form-group">
                                <label for="profBlood">Blood Group</label>
                                <select id="profBlood" name="blood_group">
                                    <option value="">-- Not Specified --</option>
                                    <option value="A+">A+</option><option value="A-">A-</option>
                                    <option value="B+">B+</option><option value="B-">B-</option>
                                    <option value="AB+">AB+</option><option value="AB-">AB-</option>
                                    <option value="O+">O+</option><option value="O-">O-</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="profHostel">Hostel Required</label>
                                <select id="profHostel" name="hostel_required">
                                    <option value="No">No</option>
                                    <option value="Yes">Yes</option>
                                </select>
                            </div>
                            <div class="form-group form-span-2">
                                <label for="profEmergency">Emergency Contact</label>
                                <input type="text" id="profEmergency" name="emergency_contact" placeholder="Name &amp; phone number">
                            </div>
                            <div class="form-group form-span-2">
                                <label for="profBio">Bio / Academic Notes</label>
                                <textarea id="profBio" name="bio_notes" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelProfileEditBtn">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="profSaveBtn">Save Profile Changes</button>
                        </div>
                    </form>
                </article>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- 6. APPLICATION AND REQUEST STATUS MODULE                        -->
        <!-- =============================================================== -->
        <section id="tab-status" class="tab-panel">
            <div class="section-header">
                <div>
                    <h2>Application &amp; Request Status</h2>
                    <p class="section-desc">Track admission status, fee receipts, and leave requests with printable records.</p>
                </div>
                <div class="scope-toggle" role="group" aria-label="Record Scope">
                    <button type="button" class="btn btn-sm btn-primary scope-btn active" data-scope="student">Active Student</button>
                    <button type="button" class="btn btn-sm btn-outline scope-btn" data-scope="all">All Students</button>
                </div>
            </div>

            <!-- Admissions Table -->
            <article class="card">
                <h3>Admission Applications</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Application No</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Mode</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="statusAdmissionsBody">
                            <tr><td colspan="6" class="empty-cell">No admission records found.</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- Fee Payments Table -->
            <article class="card">
                <h3>Fee Payment Records</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Receipt No</th>
                                <th>Student</th>
                                <th>Amount Paid</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="statusPaymentsBody">
                            <tr><td colspan="7" class="empty-cell">No payment records found.</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- Leave Applications Table -->
            <article class="card">
                <h3>Leave Application Records</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Leave Ref</th>
                                <th>Student</th>
                                <th>Type</th>
                                <th>Dates</th>
                                <th>Days</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="statusLeavesBody">
                            <tr><td colspan="7" class="empty-cell">No leave records found.</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
        </main>

        <footer class="portal-footer no-print">
            <div class="content-wrap">
                <p>&copy; 2026 JYOTHY INSTITUTE OF TECHNOLOGY &bull; Student Services Portal</p>
            </div>
        </footer>
    </div><!-- /.workspace-column -->
</div><!-- /.app-shell -->

    <!-- iOS-Style Floating Bottom Liquid Glass Tab Bar + Dedicated Search Area (Mobile) -->
    <div class="mobile-bottom-dock no-print" id="mobileBottomDock">
        <div id="mobileSearchDrawer" class="mobile-search-drawer hidden">
            <div class="glass-search-wrap">
                <svg class="search-icon" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.75"/>
                    <path d="M13.5 13.5L17 17"/>
                </svg>
                <input type="search" id="mobileSearchInput" class="glass-search-input" placeholder="Search modules, receipts, leaves..." autocomplete="off" aria-label="Mobile quick search">
                <button type="button" id="closeMobileSearchBtn" class="search-clear-btn" aria-label="Close search">&times;</button>
            </div>
            <div id="mobileSearchResults" class="mobile-search-results hidden"></div>
        </div>

        <div class="mobile-dock-row">
            <nav class="mobile-tab-capsule" aria-label="Mobile Tab Bar">
                <button type="button" class="mobile-tab-btn active" data-tab="dashboard" aria-label="Home / Dashboard">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="2"/><rect x="13.5" y="13.5" width="7" height="7" rx="2"/>
                    </svg>
                    <span>Home</span>
                </button>
                <button type="button" class="mobile-tab-btn" data-tab="admission" aria-label="Admission">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 4L3 8.5L12 13L21 8.5L12 4Z"/>
                        <path d="M6 10.5V16C6 18 8.7 19.5 12 19.5C15.3 19.5 18 18 18 16V10.5"/>
                    </svg>
                    <span>Admit</span>
                </button>
                <button type="button" class="mobile-tab-btn" data-tab="fees" aria-label="Fee Payment">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2.75" y="5.25" width="18.5" height="13.5" rx="3"/><path d="M3 9.75H21"/>
                    </svg>
                    <span>Fees</span>
                </button>
                <button type="button" class="mobile-tab-btn" data-tab="leave" aria-label="Leave Application">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3.5" y="4.5" width="17" height="16" rx="3"/><path d="M8 2.75V6.25M16 2.75V6.25M3.5 9.5H20.5"/>
                    </svg>
                    <span>Leave</span>
                </button>
                <button type="button" class="mobile-tab-btn" data-tab="profile" aria-label="Student Profile">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/><circle cx="12" cy="9.5" r="2.75"/><path d="M7.2 18.2C8.3 16 10 15 12 15C14 15 15.7 16 16.8 18.2"/>
                    </svg>
                    <span>Profile</span>
                </button>
                <button type="button" class="mobile-tab-btn" data-tab="status" aria-label="Application Status">
                    <svg class="sf-icon" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 12.2L11.2 14.4L15.5 9.8"/><circle cx="12" cy="12" r="9"/>
                    </svg>
                    <span>Status</span>
                </button>
            </nav>

            <button type="button" id="mobileSearchBtn" class="mobile-search-orb" aria-label="Search portal" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="6.5"/>
                    <path d="M16 16L20.5 20.5"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Reusable Detail / Receipt / Summary Modal (Liquid Glass Sheet) -->
    <div id="detailModal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-backdrop"></div>
        <div class="modal-card">
            <div class="modal-header no-print">
                <h3 id="modalTitle">Document Details</h3>
                <button type="button" id="closeModalBtn" class="alert-close" aria-label="Close">&times;</button>
            </div>
            <div id="modalBody" class="modal-body"></div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-outline" id="printModalBtn">Print / Save PDF</button>
                <button type="button" class="btn btn-primary" id="okModalBtn">Close</button>
            </div>
        </div>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>

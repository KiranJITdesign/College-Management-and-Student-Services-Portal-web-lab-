/**
 * JYOTHY INSTITUTE OF TECHNOLOGY Portal - Client-Side JavaScript & jQuery Logic
 * Covers:
 *  - jQuery tab navigation & mobile menu toggle
 *  - JavaScript client-side form validation & dynamic fee/date calculations
 *  - jQuery show/hide sections, confirmation messages, and dynamic DOM updates
 *  - jQuery AJAX integration with PHP/MySQL backend endpoints
 */

(function ($, window, document) {
    'use strict';

    const state = {
        activeStudentId: null,
        activeSummary: null,
        courses: [],
        students: [],
        statusScope: 'student',
        pendingFeeAmount: 0
    };

    // -------------------------------------------------------------------------
    // Utility Helpers
    // -------------------------------------------------------------------------
    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatCurrency(val) {
        const num = Number(val) || 0;
        return '₹' + num.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function badgeHtml(status) {
        const safe = escapeHtml(status || 'Pending');
        const cls = 'badge-' + safe.toLowerCase().replace(/[^a-z]/g, '');
        return '<span class="badge ' + cls + '">' + safe + '</span>';
    }

    function showAlert(message, type) {
        const $alert = $('#globalAlert');
        $alert.removeClass('hidden alert-success alert-danger')
            .addClass(type === 'error' ? 'alert-danger' : 'alert-success')
            .hide()
            .fadeIn(180);
        $('#globalAlertText').text(message);
    }

    function clearFormErrors($form) {
        $form.find('.field-error').text('');
        $form.find('.input-invalid').removeClass('input-invalid');
    }

    function applyFieldErrors($form, errors) {
        if (!errors) {
            return;
        }
        $.each(errors, function (field, msg) {
            $form.find('[name="' + field + '"]').addClass('input-invalid');
            $form.find('.field-error[data-for="' + field + '"]').text(msg);
        });
    }

    function setFieldError($form, fieldName, msg) {
        $form.find('[name="' + fieldName + '"]').addClass('input-invalid');
        $form.find('.field-error[data-for="' + fieldName + '"]').text(msg);
    }

    function openModal(title, htmlContent) {
        $('#modalTitle').text(title);
        $('#modalBody').html(htmlContent);
        $('body').addClass('modal-open');
        $('#detailModal').removeClass('hidden').hide().fadeIn(180);
    }

    function closeModal() {
        $('body').removeClass('modal-open');
        $('#detailModal').fadeOut(140, function () {
            $(this).addClass('hidden');
        });
    }

    function extractAjaxError(xhr, fallback) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON;
        }
        return { message: fallback || 'Server request failed.', errors: {} };
    }

    // -------------------------------------------------------------------------
    // Document Renderers (Admission Summary, Payment Receipt, Leave Details)
    // -------------------------------------------------------------------------
    function renderAdmissionSummaryHtml(a) {
        return '' +
            '<div class="doc-sheet">' +
            '  <div class="doc-sheet-head">' +
            '    <div class="doc-brand">' +
            '      <img src="assets/images/jit-logo.png" alt="Jyothy Institute of Technology Logo" class="doc-logo">' +
            '      <div>' +
            '        <h4>Admission Application Summary</h4>' +
            '        <p>JYOTHY INSTITUTE OF TECHNOLOGY</p>' +
            '      </div>' +
            '    </div>' +
            '    <div>' + badgeHtml(a.admission_status) + '</div>' +
            '  </div>' +
            '  <dl class="info-list">' +
            '    <div><dt>Application No</dt><dd><strong>' + escapeHtml(a.application_no) + '</strong></dd></div>' +
            '    <div><dt>Register No</dt><dd><strong>' + escapeHtml(a.register_no) + '</strong></dd></div>' +
            '    <div><dt>Student Name</dt><dd>' + escapeHtml(a.student_name) + '</dd></div>' +
            '    <div><dt>Date of Birth</dt><dd>' + escapeHtml(a.dob) + '</dd></div>' +
            '    <div><dt>Gender</dt><dd>' + escapeHtml(a.gender) + '</dd></div>' +
            '    <div><dt>Email / Mobile</dt><dd>' + escapeHtml(a.email) + ' | ' + escapeHtml(a.mobile) + '</dd></div>' +
            '    <div><dt>Address</dt><dd>' + escapeHtml(a.address) + '</dd></div>' +
            '    <div><dt>Qualifying Exam</dt><dd>' + escapeHtml(a.qualifying_exam) + ' (' + escapeHtml(a.percentage_cgpa) + ')</dd></div>' +
            '    <div><dt>Selected Course</dt><dd>' + escapeHtml(a.course_code + ' - ' + a.course_name) + '</dd></div>' +
            '    <div><dt>Mode of Study</dt><dd>' + escapeHtml(a.study_mode) + '</dd></div>' +
            '    <div><dt>Annual Course Fee</dt><dd><strong>' + formatCurrency(a.total_fee) + '</strong></dd></div>' +
            '    <div><dt>Applied On</dt><dd>' + escapeHtml(a.applied_at) + '</dd></div>' +
            (a.remarks ? '<div><dt>Remarks</dt><dd>' + escapeHtml(a.remarks) + '</dd></div>' : '') +
            '  </dl>' +
            '</div>';
    }

    function renderReceiptHtml(r) {
        return '' +
            '<div class="doc-sheet">' +
            '  <div class="doc-sheet-head">' +
            '    <div class="doc-brand">' +
            '      <img src="assets/images/jit-logo.png" alt="Jyothy Institute of Technology Logo" class="doc-logo">' +
            '      <div>' +
            '        <h4>Official Fee Payment Receipt (Simulated)</h4>' +
            '        <p>JYOTHY INSTITUTE OF TECHNOLOGY</p>' +
            '      </div>' +
            '    </div>' +
            '    <div>' + badgeHtml(r.payment_status) + '</div>' +
            '  </div>' +
            '  <dl class="info-list">' +
            '    <div><dt>Receipt Number</dt><dd><strong>' + escapeHtml(r.receipt_no) + '</strong></dd></div>' +
            '    <div><dt>Transaction Ref</dt><dd>' + escapeHtml(r.transaction_ref) + '</dd></div>' +
            '    <div><dt>Student Name</dt><dd>' + escapeHtml(r.student_name) + ' (' + escapeHtml(r.register_no) + ')</dd></div>' +
            '    <div><dt>Course</dt><dd>' + escapeHtml(r.course_code + ' - ' + r.course_name) + '</dd></div>' +
            '    <div><dt>Amount Paid</dt><dd><strong>' + formatCurrency(r.amount_paid) + '</strong></dd></div>' +
            '    <div><dt>Payment Method</dt><dd>' + escapeHtml(r.payment_method) + '</dd></div>' +
            '    <div><dt>Paid Date &amp; Time</dt><dd>' + escapeHtml(r.paid_at) + '</dd></div>' +
            '    <div><dt>Total Course Fee</dt><dd>' + formatCurrency(r.total_fee) + '</dd></div>' +
            '    <div><dt>Total Paid to Date</dt><dd>' + formatCurrency(r.total_paid_to_date) + '</dd></div>' +
            '    <div><dt>Remaining Balance</dt><dd><strong>' + formatCurrency(r.pending_fee) + '</strong></dd></div>' +
            (r.notes ? '<div><dt>Remarks</dt><dd>' + escapeHtml(r.notes) + '</dd></div>' : '') +
            '  </dl>' +
            '</div>';
    }

    function renderLeaveDetailHtml(l) {
        return '' +
            '<div class="doc-sheet">' +
            '  <div class="doc-sheet-head">' +
            '    <div class="doc-brand">' +
            '      <img src="assets/images/jit-logo.png" alt="Jyothy Institute of Technology Logo" class="doc-logo">' +
            '      <div>' +
            '        <h4>Leave Application Details</h4>' +
            '        <p>JYOTHY INSTITUTE OF TECHNOLOGY</p>' +
            '      </div>' +
            '    </div>' +
            '    <div>' + badgeHtml(l.leave_status) + '</div>' +
            '  </div>' +
            '  <dl class="info-list">' +
            '    <div><dt>Reference No</dt><dd><strong>' + escapeHtml(l.leave_ref_no) + '</strong></dd></div>' +
            '    <div><dt>Student</dt><dd>' + escapeHtml(l.student_name) + ' (' + escapeHtml(l.register_no) + ')</dd></div>' +
            '    <div><dt>Course</dt><dd>' + escapeHtml(l.course_name || '--') + '</dd></div>' +
            '    <div><dt>Leave Type</dt><dd>' + escapeHtml(l.leave_type) + '</dd></div>' +
            '    <div><dt>Start Date</dt><dd>' + escapeHtml(l.start_date) + '</dd></div>' +
            '    <div><dt>End Date</dt><dd>' + escapeHtml(l.end_date) + '</dd></div>' +
            '    <div><dt>Total Days</dt><dd>' + escapeHtml(l.total_days) + ' day(s)</dd></div>' +
            '    <div><dt>Reason</dt><dd>' + escapeHtml(l.reason) + '</dd></div>' +
            '    <div><dt>Submitted On</dt><dd>' + escapeHtml(l.applied_at) + '</dd></div>' +
            '  </dl>' +
            '</div>';
    }

    // -------------------------------------------------------------------------
    // Tab Navigation
    // -------------------------------------------------------------------------
    function switchTab(tabName) {
        const $target = $('#tab-' + tabName);
        if (!$target.length) {
            tabName = 'dashboard';
        }

        $('.nav-tab, .mobile-tab-btn').removeClass('active').attr('aria-selected', 'false');
        $('.nav-tab[data-tab="' + tabName + '"]').addClass('active').attr('aria-selected', 'true');
        $('.mobile-tab-btn[data-tab="' + tabName + '"]').addClass('active').attr('aria-selected', 'true');

        $('.tab-panel').removeClass('active');
        $('#tab-' + tabName).addClass('active');

        $('#searchResultsPopover, #mobileSearchDrawer').addClass('hidden');
        $('#mobileSearchBtn').attr('aria-expanded', 'false');

        if (window.location.hash !== '#' + tabName) {
            window.history.replaceState(null, '', '#' + tabName);
        }

        if (tabName === 'dashboard') {
            loadDashboard();
        } else if (tabName === 'fees') {
            loadFeeModule();
        } else if (tabName === 'leave') {
            loadLeaveModule();
        } else if (tabName === 'profile') {
            loadProfileModule();
        } else if (tabName === 'status') {
            loadStatusModule();
        }
    }

    // -------------------------------------------------------------------------
    // Data Loaders (AJAX GET)
    // -------------------------------------------------------------------------
    function populateStudentAndCourseSelectors(students, courses, activeId) {
        state.students = students || [];
        state.courses = courses || [];
        state.activeStudentId = activeId;

        const $switcher = $('#activeStudentSelect');
        $switcher.empty();
        if (!state.students.length) {
            $switcher.append('<option value="">No students registered</option>');
        } else {
            $.each(state.students, function (_, s) {
                $switcher.append(
                    $('<option>', {
                        value: s.student_id,
                        text: s.student_name + ' (' + s.register_no + ')'
                    })
                );
            });
            if (activeId) {
                $switcher.val(String(activeId));
            }
        }

        const $admCourse = $('#admCourse');
        const currentCourseVal = $admCourse.val();
        $admCourse.find('option:not(:first)').remove();
        const $guideBody = $('#courseGuideBody').empty();

        $.each(state.courses, function (_, c) {
            $admCourse.append(
                $('<option>', {
                    value: c.course_id,
                    text: c.course_code + ' - ' + c.course_name + ' (' + formatCurrency(c.total_fee) + ')'
                })
            );
            $guideBody.append(
                '<tr>' +
                '<td><strong>' + escapeHtml(c.course_code) + '</strong></td>' +
                '<td>' + escapeHtml(c.course_name) + '</td>' +
                '<td>' + escapeHtml(c.department) + '</td>' +
                '<td>' + escapeHtml(c.duration_years) + ' Years</td>' +
                '<td><strong>' + formatCurrency(c.total_fee) + '</strong></td>' +
                '</tr>'
            );
        });

        if (currentCourseVal) {
            $admCourse.val(currentCourseVal);
        }
    }

    function loadDashboard(callback) {
        $.getJSON('api/dashboard.php', { student_id: state.activeStudentId || '' })
            .done(function (res) {
                if (!res.success) {
                    showAlert(res.message, 'error');
                    return;
                }
                const d = res.data;
                populateStudentAndCourseSelectors(d.students, d.courses, d.active_student_id);
                state.activeSummary = d.summary;

                const s = d.summary;
                if (!s) {
                    $('#welcomeMessage').text('No student enrolled yet. Submit an admission application to begin.');
                    return;
                }

                $('#welcomeMessage').html(
                    'Hello, <strong>' + escapeHtml(s.student_name) + '</strong> (<span class="mono-code">' + escapeHtml(s.register_no) + '</span>)'
                );
                $('#sidebarStudentName').text(s.student_name);
                $('#sidebarStudentMeta').text(s.register_no + ' • ' + s.course_code);

                $('#dashAdmissionStatus').html(badgeHtml(s.admission_status || 'Pending'));
                $('#dashApplicationNo').text('App No: ' + (s.application_no || '--'));
                $('#dashTotalFee').text(formatCurrency(s.total_fee));
                $('#dashCourseName').text(s.course_code + ' (' + s.duration_years + ' Yrs)');
                $('#dashAmountPaid').text(formatCurrency(s.amount_paid));
                $('#dashPaymentCount').text(s.payment_count + ' transaction(s)');
                $('#dashPendingFee').text(formatCurrency(s.pending_fee));

                const totalFee = Number(s.total_fee) || 0;
                const paidFee = Number(s.amount_paid) || 0;
                const pct = totalFee > 0 ? Math.min(100, Math.round((paidFee / totalFee) * 100)) : 0;
                $('#dashFeeProgress').css('width', pct + '%');

                $('#dashName').text(s.student_name);
                $('#dashRegNo').text(s.register_no);
                $('#dashCourseFull').text(s.course_code + ' - ' + s.course_name);
                $('#dashStudyMode').text(s.study_mode);
                $('#dashEmail').text(s.email);
                $('#dashMobile').text(s.mobile);

                const ls = s.leave_summary || { total: 0, pending: 0, approved: 0, rejected: 0, latest: null };
                $('#dashLeaveTotal').text(ls.total);
                $('#dashLeavePending').text(ls.pending);
                $('#dashLeaveApproved').text(ls.approved);
                $('#dashLeaveRejected').text(ls.rejected);

                if (ls.latest) {
                    $('#dashLatestLeave').html(
                        '<strong>Latest:</strong> ' + escapeHtml(ls.latest.leave_ref_no) +
                        ' (' + escapeHtml(ls.latest.leave_type) + ', ' +
                        escapeHtml(ls.latest.start_date) + ' to ' + escapeHtml(ls.latest.end_date) + ') ' +
                        badgeHtml(ls.latest.leave_status)
                    );
                } else {
                    $('#dashLatestLeave').text('No leave requests submitted yet.');
                }

                // Auto-fill leave register number for convenience
                $('#leaveRegNo').val(s.register_no);

                const $payBody = $('#dashRecentPayments').empty();
                if (!d.recent_payments.length) {
                    $payBody.append('<tr><td colspan="4" class="empty-cell">No recent payments.</td></tr>');
                } else {
                    $.each(d.recent_payments, function (_, p) {
                        $payBody.append(
                            '<tr>' +
                            '<td>' + escapeHtml(p.receipt_no) + '</td>' +
                            '<td>' + formatCurrency(p.amount_paid) + '</td>' +
                            '<td>' + escapeHtml(p.payment_method) + '</td>' +
                            '<td>' + badgeHtml(p.payment_status) + '</td>' +
                            '</tr>'
                        );
                    });
                }

                const $leaveBody = $('#dashRecentLeaves').empty();
                if (!d.recent_leaves.length) {
                    $leaveBody.append('<tr><td colspan="4" class="empty-cell">No leave applications.</td></tr>');
                } else {
                    $.each(d.recent_leaves, function (_, l) {
                        $leaveBody.append(
                            '<tr>' +
                            '<td>' + escapeHtml(l.leave_ref_no) + '</td>' +
                            '<td>' + escapeHtml(l.leave_type) + '</td>' +
                            '<td>' + escapeHtml(l.start_date) + '</td>' +
                            '<td>' + badgeHtml(l.leave_status) + '</td>' +
                            '</tr>'
                        );
                    });
                }

                if (typeof callback === 'function') {
                    callback();
                }
            })
            .fail(function (xhr) {
                showAlert(extractAjaxError(xhr, 'Unable to load dashboard data. Verify MySQL connection.').message, 'error');
            });
    }

    // -------------------------------------------------------------------------
    // Fee Payment Module
    // -------------------------------------------------------------------------
    function updateFeeCalculator() {
        const pending = state.pendingFeeAmount;
        const enteredRaw = $('#feeAmount').val();
        const entered = enteredRaw === '' ? 0 : (parseFloat(enteredRaw) || 0);
        const remaining = Math.max(0, pending - entered);

        $('#calcCurrentPending').text(formatCurrency(pending));
        $('#calcPayingNow').text(formatCurrency(Math.max(0, entered)));
        $('#calcRemainingAfter').text(formatCurrency(remaining));

        const $err = $('#feePaymentForm .field-error[data-for="amount_paid"]');
        if (entered > pending && pending > 0) {
            $err.text('Amount exceeds pending balance of ' + formatCurrency(pending) + '.');
        } else if (enteredRaw !== '' && entered <= 0) {
            $err.text('Payment amount must be greater than zero.');
        } else {
            $err.text('');
        }
    }

    function loadFeeModule() {
        $.getJSON('api/fee_payment.php', { student_id: state.activeStudentId || '' })
            .done(function (res) {
                if (!res.success || !res.data.summary) {
                    return;
                }
                const s = res.data.summary;
                state.pendingFeeAmount = Number(s.pending_fee) || 0;

                $('#feeTotalDisplay').text(formatCurrency(s.total_fee));
                $('#feeCourseDisplay').text(s.course_code + ' - ' + s.course_name);
                $('#feePaidDisplay').text(formatCurrency(s.amount_paid));
                $('#feeStudentDisplay').text(s.student_name + ' (' + s.register_no + ')');
                $('#feePendingDisplay').text(formatCurrency(s.pending_fee));

                const fullyPaid = state.pendingFeeAmount <= 0;
                $('#feeStatusText').text(fullyPaid ? 'All fees settled' : 'Balance due');
                $('#feeSubmitBtn').prop('disabled', fullyPaid);
                $('#payHalfBtn, #payFullBtn').prop('disabled', fullyPaid);
                $('#feeAmount').attr('max', state.pendingFeeAmount);

                updateFeeCalculator();

                const $tbody = $('#feeHistoryBody').empty();
                if (!res.data.payments.length) {
                    $tbody.append('<tr><td colspan="5" class="empty-cell">No payments recorded yet.</td></tr>');
                } else {
                    $.each(res.data.payments, function (_, p) {
                        $tbody.append(
                            '<tr>' +
                            '<td><strong>' + escapeHtml(p.receipt_no) + '</strong></td>' +
                            '<td>' + formatCurrency(p.amount_paid) + '</td>' +
                            '<td>' + escapeHtml(p.payment_method) + '</td>' +
                            '<td>' + escapeHtml(p.paid_at.split(' ')[0]) + '</td>' +
                            '<td><button type="button" class="btn btn-outline btn-xs view-receipt-btn" data-id="' + p.payment_id + '">View Receipt</button></td>' +
                            '</tr>'
                        );
                    });
                }
            })
            .fail(function (xhr) {
                showAlert(extractAjaxError(xhr, 'Could not load fee details.').message, 'error');
            });
    }

    // -------------------------------------------------------------------------
    // Leave Application Module
    // -------------------------------------------------------------------------
    function updateLeaveDaysPreview() {
        const start = $('#leaveStart').val();
        const end = $('#leaveEnd').val();
        const $preview = $('#leaveDaysPreview');
        if (!start || !end) {
            $preview.addClass('hidden').text('');
            return;
        }
        const sDate = new Date(start + 'T00:00:00');
        const eDate = new Date(end + 'T00:00:00');
        const diffDays = Math.round((eDate - sDate) / (1000 * 60 * 60 * 24)) + 1;
        if (diffDays < 1) {
            $preview.removeClass('hidden').html('<span style="color:#dc2626;">End date cannot be earlier than start date.</span>');
        } else {
            $preview.removeClass('hidden').html('Total Leave Duration: <strong>' + diffDays + ' day(s)</strong>');
        }
    }

    function loadLeaveModule() {
        if (state.activeSummary && state.activeSummary.register_no && !$('#leaveRegNo').val()) {
            $('#leaveRegNo').val(state.activeSummary.register_no);
        }

        $.getJSON('api/leave.php', { student_id: state.activeStudentId || '' })
            .done(function (res) {
                if (!res.success) {
                    return;
                }
                const $tbody = $('#leaveListBody').empty();
                if (!res.data.leaves.length) {
                    $tbody.append('<tr><td colspan="5" class="empty-cell">No leave applications found.</td></tr>');
                    return;
                }

                $.each(res.data.leaves, function (_, l) {
                    const withdrawBtn = l.leave_status === 'Pending'
                        ? '<button type="button" class="btn btn-danger btn-xs withdraw-leave-btn" data-id="' + l.leave_id + '" data-ref="' + escapeHtml(l.leave_ref_no) + '">Withdraw</button>'
                        : '';

                    $tbody.append(
                        '<tr>' +
                        '<td><strong>' + escapeHtml(l.leave_ref_no) + '</strong></td>' +
                        '<td>' + escapeHtml(l.leave_type) + '</td>' +
                        '<td>' + escapeHtml(l.start_date) + ' to ' + escapeHtml(l.end_date) + ' (' + escapeHtml(l.total_days) + 'd)</td>' +
                        '<td>' + badgeHtml(l.leave_status) + '</td>' +
                        '<td><div class="action-group">' +
                        '  <button type="button" class="btn btn-outline btn-xs view-leave-btn" data-id="' + l.leave_id + '">Details</button>' +
                        withdrawBtn +
                        '</div></td>' +
                        '</tr>'
                    );
                });
            })
            .fail(function (xhr) {
                showAlert(extractAjaxError(xhr, 'Failed to load leave applications.').message, 'error');
            });
    }

    // -------------------------------------------------------------------------
    // Student Profile Module
    // -------------------------------------------------------------------------
    function loadProfileModule() {
        $.getJSON('api/profile.php', { student_id: state.activeStudentId || '' })
            .done(function (res) {
                if (!res.success || !res.data.profile) {
                    return;
                }
                const p = res.data.profile;
                $('#profRegNo').text(p.register_no);
                $('#profAppNo').text(p.application_no || '--');
                $('#profName').text(p.student_name);
                $('#profDob').text(p.dob);
                $('#profGender').text(p.gender);
                $('#profCourse').text(p.course_code + ' - ' + p.course_name);
                $('#profDept').text(p.department);
                $('#profMode').text(p.study_mode);
                $('#profExam').text(p.qualifying_exam || '--');
                $('#profScore').text(p.percentage_cgpa || '--');

                $('#profViewEmail').text(p.email);
                $('#profViewMobile').text(p.mobile);
                $('#profViewAddress').text(p.address);
                $('#profViewGuardian').text(p.guardian_name || '--');
                $('#profViewGuardianPhone').text(p.guardian_phone || '--');
                $('#profViewBlood').text(p.blood_group || '--');
                $('#profViewEmergency').text(p.emergency_contact || '--');
                $('#profViewHostel').text(p.hostel_required || 'No');
                $('#profViewBio').text(p.bio_notes || '--');

                $('#profEmail').val(p.email);
                $('#profMobile').val(p.mobile);
                $('#profAddress').val(p.address);
                $('#profGuardian').val(p.guardian_name || '');
                $('#profGuardianPhone').val(p.guardian_phone || '');
                $('#profBlood').val(p.blood_group || '');
                $('#profEmergency').val(p.emergency_contact || '');
                $('#profHostel').val(p.hostel_required || 'No');
                $('#profBio').val(p.bio_notes || '');
            })
            .fail(function (xhr) {
                showAlert(extractAjaxError(xhr, 'Failed to load student profile.').message, 'error');
            });
    }

    // -------------------------------------------------------------------------
    // Application & Request Status Module
    // -------------------------------------------------------------------------
    function loadStatusModule() {
        $.getJSON('api/status.php', {
            student_id: state.activeStudentId || '',
            scope: state.statusScope
        })
            .done(function (res) {
                if (!res.success) {
                    return;
                }
                const d = res.data;

                // Admissions Table
                const $admBody = $('#statusAdmissionsBody').empty();
                if (!d.admissions.length) {
                    $admBody.append('<tr><td colspan="6" class="empty-cell">No admission records found.</td></tr>');
                } else {
                    $.each(d.admissions, function (_, a) {
                        const reviewBtns = a.admission_status === 'Pending'
                            ? '<button type="button" class="btn btn-success btn-xs adm-status-btn" data-id="' + a.admission_id + '" data-status="Approved">Approve</button>' +
                              '<button type="button" class="btn btn-danger btn-xs adm-status-btn" data-id="' + a.admission_id + '" data-status="Rejected">Reject</button>'
                            : '';

                        $admBody.append(
                            '<tr>' +
                            '<td><strong>' + escapeHtml(a.application_no) + '</strong></td>' +
                            '<td>' + escapeHtml(a.student_name) + ' (' + escapeHtml(a.register_no) + ')</td>' +
                            '<td>' + escapeHtml(a.course_code + ' - ' + a.course_name) + '</td>' +
                            '<td>' + escapeHtml(a.study_mode) + '</td>' +
                            '<td>' + badgeHtml(a.admission_status) + '</td>' +
                            '<td><div class="action-group">' +
                            '  <button type="button" class="btn btn-outline btn-xs view-admission-btn" data-id="' + a.admission_id + '">View Summary</button>' +
                            reviewBtns +
                            '</div></td>' +
                            '</tr>'
                        );
                    });
                }

                // Payments Table
                const $payBody = $('#statusPaymentsBody').empty();
                if (!d.payments.length) {
                    $payBody.append('<tr><td colspan="7" class="empty-cell">No fee payment records found.</td></tr>');
                } else {
                    $.each(d.payments, function (_, p) {
                        $payBody.append(
                            '<tr>' +
                            '<td><strong>' + escapeHtml(p.receipt_no) + '</strong></td>' +
                            '<td>' + escapeHtml(p.student_name) + ' (' + escapeHtml(p.register_no) + ')</td>' +
                            '<td>' + formatCurrency(p.amount_paid) + '</td>' +
                            '<td>' + escapeHtml(p.payment_method) + '</td>' +
                            '<td>' + escapeHtml(p.paid_at.split(' ')[0]) + '</td>' +
                            '<td>' + badgeHtml(p.payment_status) + '</td>' +
                            '<td><button type="button" class="btn btn-outline btn-xs view-receipt-btn" data-id="' + p.payment_id + '">View Receipt</button></td>' +
                            '</tr>'
                        );
                    });
                }

                // Leaves Table
                const $leaveBody = $('#statusLeavesBody').empty();
                if (!d.leaves.length) {
                    $leaveBody.append('<tr><td colspan="7" class="empty-cell">No leave records found.</td></tr>');
                } else {
                    $.each(d.leaves, function (_, l) {
                        const actionBtns = l.leave_status === 'Pending'
                            ? '<button type="button" class="btn btn-success btn-xs leave-status-btn" data-id="' + l.leave_id + '" data-status="Approved">Approve</button>' +
                              '<button type="button" class="btn btn-danger btn-xs leave-status-btn" data-id="' + l.leave_id + '" data-status="Rejected">Reject</button>' +
                              '<button type="button" class="btn btn-outline btn-xs withdraw-leave-btn" data-id="' + l.leave_id + '" data-ref="' + escapeHtml(l.leave_ref_no) + '">Withdraw</button>'
                            : '';

                        $leaveBody.append(
                            '<tr>' +
                            '<td><strong>' + escapeHtml(l.leave_ref_no) + '</strong></td>' +
                            '<td>' + escapeHtml(l.student_name) + ' (' + escapeHtml(l.register_no) + ')</td>' +
                            '<td>' + escapeHtml(l.leave_type) + '</td>' +
                            '<td>' + escapeHtml(l.start_date) + ' to ' + escapeHtml(l.end_date) + '</td>' +
                            '<td>' + escapeHtml(l.total_days) + '</td>' +
                            '<td>' + badgeHtml(l.leave_status) + '</td>' +
                            '<td><div class="action-group">' +
                            '  <button type="button" class="btn btn-outline btn-xs view-leave-btn" data-id="' + l.leave_id + '">View Details</button>' +
                            actionBtns +
                            '</div></td>' +
                            '</tr>'
                        );
                    });
                }
            })
            .fail(function (xhr) {
                showAlert(extractAjaxError(xhr, 'Failed to load application status records.').message, 'error');
            });
    }

    // -------------------------------------------------------------------------
    // Client-Side Validation Rules
    // -------------------------------------------------------------------------
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validatePhone(phone) {
        const cleaned = phone.replace(/[\s\-().]/g, '');
        return /^\+?[0-9]{10,15}$/.test(cleaned);
    }

    function validateAdmissionForm($form) {
        clearFormErrors($form);
        let valid = true;

        const name = $.trim($('#admName').val());
        const dob = $('#admDob').val();
        const gender = $('#admGender').val();
        const email = $.trim($('#admEmail').val());
        const mobile = $.trim($('#admMobile').val());
        const address = $.trim($('#admAddress').val());
        const exam = $.trim($('#admExam').val());
        const score = $.trim($('#admScore').val());
        const courseId = $('#admCourse').val();
        const mode = $('#admMode').val();

        if (name.length < 2 || !/^[A-Za-z\s.'-]+$/.test(name)) {
            setFieldError($form, 'student_name', 'Enter a valid full name (at least 2 letters).');
            valid = false;
        }
        if (!dob) {
            setFieldError($form, 'dob', 'Date of birth is required.');
            valid = false;
        } else {
            const birthDate = new Date(dob + 'T00:00:00');
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            if (birthDate >= today || age < 14 || age > 90) {
                setFieldError($form, 'dob', 'Student age must be between 14 and 90 years.');
                valid = false;
            }
        }
        if (!gender) {
            setFieldError($form, 'gender', 'Select your gender.');
            valid = false;
        }
        if (!validateEmail(email)) {
            setFieldError($form, 'email', 'Enter a valid email address.');
            valid = false;
        }
        if (!validatePhone(mobile)) {
            setFieldError($form, 'mobile', 'Enter a valid 10 to 15 digit mobile number.');
            valid = false;
        }
        if (address.length < 5) {
            setFieldError($form, 'address', 'Enter your complete residential address.');
            valid = false;
        }
        if (exam.length < 2) {
            setFieldError($form, 'qualifying_exam', 'Enter your qualifying examination.');
            valid = false;
        }
        if (!/^\d+(\.\d{1,2})?\s*(%|CGPA)?$/i.test(score)) {
            setFieldError($form, 'percentage_cgpa', 'Enter valid Percentage or CGPA (e.g., 88.5% or 8.9 CGPA).');
            valid = false;
        }
        if (!courseId) {
            setFieldError($form, 'course_id', 'Please select a course.');
            valid = false;
        }
        if (!mode) {
            setFieldError($form, 'study_mode', 'Select preferred mode of study.');
            valid = false;
        }

        return valid;
    }

    // -------------------------------------------------------------------------
    // Liquid Glass Quick Search (Modules, Students, Courses, Recent Records)
    // -------------------------------------------------------------------------
    function buildSearchMatches(query) {
        const q = $.trim(query).toLowerCase();
        if (!q) {
            return [];
        }

        const modules = [
            { label: 'Home / Dashboard', tag: 'Module', tab: 'dashboard' },
            { label: 'Admission & Registration Form', tag: 'Module', tab: 'admission' },
            { label: 'Fee Payment & Calculator', tag: 'Module', tab: 'fees' },
            { label: 'Leave Application Request', tag: 'Module', tab: 'leave' },
            { label: 'Student Profile & Guardian Info', tag: 'Module', tab: 'profile' },
            { label: 'Application & Request Status', tag: 'Module', tab: 'status' }
        ];

        const matches = [];
        $.each(modules, function (_, m) {
            if (m.label.toLowerCase().indexOf(q) !== -1) {
                matches.push(m);
            }
        });

        $.each(state.students, function (_, st) {
            const text = st.student_name + ' ' + st.register_no + ' ' + st.course_code;
            if (text.toLowerCase().indexOf(q) !== -1) {
                matches.push({
                    label: st.student_name + ' (' + st.register_no + ')',
                    tag: 'Student',
                    studentId: st.student_id
                });
            }
        });

        $.each(state.courses, function (_, c) {
            const text = c.course_code + ' ' + c.course_name;
            if (text.toLowerCase().indexOf(q) !== -1) {
                matches.push({
                    label: c.course_code + ' - ' + c.course_name,
                    tag: 'Course',
                    tab: 'admission'
                });
            }
        });

        if (state.activeSummary && state.activeSummary.application_no &&
            state.activeSummary.application_no.toLowerCase().indexOf(q) !== -1) {
            matches.push({
                label: 'Admission ' + state.activeSummary.application_no,
                tag: 'Summary',
                admissionId: state.activeSummary.admission_id
            });
        }

        return matches.slice(0, 7);
    }

    function renderSearchPopover($container, matches) {
        $container.empty();
        if (!matches.length) {
            $container.append('<div class="search-result-item" style="cursor:default;color:#64748b;">No matching records or modules</div>');
            $container.removeClass('hidden');
            return;
        }
        $.each(matches, function (_, item) {
            const $btn = $('<button>', { type: 'button', class: 'search-result-item' })
                .append($('<span>').text(item.label))
                .append($('<span>', { class: 'search-result-tag' }).text(item.tag));

            $btn.on('click', function () {
                if (item.tab) {
                    switchTab(item.tab);
                } else if (item.studentId) {
                    $('#activeStudentSelect').val(String(item.studentId)).trigger('change');
                } else if (item.admissionId) {
                    switchTab('status');
                }
                $('#portalSearchInput, #mobileSearchInput').val('');
                $('#searchResultsPopover, #mobileSearchResults, #mobileSearchDrawer').addClass('hidden');
                $('#mobileSearchBtn').attr('aria-expanded', 'false');
            });
            $container.append($btn);
        });
        $container.removeClass('hidden');
    }

    // -------------------------------------------------------------------------
    // Document Ready & Event Bindings
    // -------------------------------------------------------------------------
    $(function () {
        // Navigation Tabs (Sidebar, Quick Actions & Mobile Liquid Glass Dock)
        $('.nav-tab, .mobile-tab-btn, .goto-tab').on('click', function () {
            switchTab($(this).data('tab'));
        });

        // Floating Header Scroll-Edge Opacity Transition
        $(window).on('scroll', function () {
            $('#glassTopbar').toggleClass('is-scrolled', $(window).scrollTop() > 10);
        });

        // Desktop Sidebar Search
        $('#portalSearchInput').on('input focus', function () {
            const val = $(this).val();
            if (!$.trim(val)) {
                $('#searchResultsPopover').addClass('hidden');
                return;
            }
            renderSearchPopover($('#searchResultsPopover'), buildSearchMatches(val));
        });

        // iOS Mobile Search Orb & Drawer
        $('#mobileSearchBtn').on('click', function () {
            const $drawer = $('#mobileSearchDrawer');
            const willOpen = $drawer.hasClass('hidden');
            $drawer.toggleClass('hidden', !willOpen);
            $(this).attr('aria-expanded', willOpen ? 'true' : 'false');
            if (willOpen) {
                $('#mobileSearchInput').trigger('focus');
            }
        });

        $('#closeMobileSearchBtn').on('click', function () {
            $('#mobileSearchInput').val('');
            $('#mobileSearchResults, #mobileSearchDrawer').addClass('hidden');
            $('#mobileSearchBtn').attr('aria-expanded', 'false');
        });

        $('#mobileSearchInput').on('input', function () {
            const val = $(this).val();
            if (!$.trim(val)) {
                $('#mobileSearchResults').addClass('hidden');
                return;
            }
            renderSearchPopover($('#mobileSearchResults'), buildSearchMatches(val));
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.glass-search-wrap').length) {
                $('#searchResultsPopover').addClass('hidden');
            }
        });

        $('#closeGlobalAlert').on('click', function () {
            $('#globalAlert').fadeOut(140, function () { $(this).addClass('hidden'); });
        });

        // Student Switcher
        $('#activeStudentSelect').on('change', function () {
            const val = $(this).val();
            state.activeStudentId = val ? Number(val) : null;
            $('#leaveRegNo').val('');
            const activeTab = $('.nav-tab.active').data('tab') || 'dashboard';
            loadDashboard(function () {
                if (activeTab === 'fees') { loadFeeModule(); }
                if (activeTab === 'leave') { loadLeaveModule(); }
                if (activeTab === 'profile') { loadProfileModule(); }
                if (activeTab === 'status') { loadStatusModule(); }
            });
        });

        // Collapsible Course Guide (jQuery show/hide)
        $('#toggleCourseGuideBtn').on('click', function () {
            const $panel = $('#courseGuidePanel');
            if ($panel.hasClass('hidden')) {
                $panel.removeClass('hidden').hide().slideDown(180);
                $(this).text('Hide Course Fee Guide');
            } else {
                $panel.slideUp(160, function () { $panel.addClass('hidden'); });
                $(this).text('Show Course Fee Guide');
            }
        });

        // Dynamic Course Preview on Admission Form
        $('#admCourse').on('change', function () {
            const id = Number($(this).val());
            const course = state.courses.find(function (c) { return Number(c.course_id) === id; });
            const $prev = $('#admCoursePreview');
            if (course) {
                $prev.removeClass('hidden').html(
                    'Selected Program: <strong>' + escapeHtml(course.course_name) + '</strong> (' +
                    escapeHtml(course.department) + ', ' + escapeHtml(course.duration_years) +
                    ' Years) &mdash; Annual Fee: <strong>' + formatCurrency(course.total_fee) + '</strong>'
                );
            } else {
                $prev.addClass('hidden').text('');
            }
        });

        // Admission Form AJAX Submit
        $('#admissionForm').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            if (!validateAdmissionForm($form)) {
                showAlert('Please correct the highlighted fields in the admission form.', 'error');
                return;
            }

            const $btn = $('#admSubmitBtn').prop('disabled', true).text('Submitting...');
            $.ajax({
                url: 'api/admission.php',
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json'
            })
                .done(function (res) {
                    if (res.success && res.data && res.data.admission) {
                        const adm = res.data.admission;
                        showAlert(res.message, 'success');
                        state.activeStudentId = adm.student_id;
                        $form[0].reset();
                        $('#admCoursePreview').addClass('hidden');
                        $('#admissionResultCard')
                            .removeClass('hidden')
                            .html(
                                '<div class="card-header">' +
                                '  <h3>Saved Admission Summary</h3>' +
                                '  <button type="button" class="btn btn-outline btn-sm print-adm-summary-btn" data-id="' + adm.admission_id + '">Open Printable Summary</button>' +
                                '</div>' +
                                renderAdmissionSummaryHtml(adm)
                            )
                            .hide()
                            .fadeIn(200);
                        loadDashboard();
                    }
                })
                .fail(function (xhr) {
                    const err = extractAjaxError(xhr, 'Failed to submit admission.');
                    applyFieldErrors($form, err.errors);
                    showAlert(err.message, 'error');
                })
                .always(function () {
                    $btn.prop('disabled', false).text('Submit Admission Application');
                });
        });

        // Fee Payment Dynamic Calculation & Submit
        $('#feeAmount').on('input change', updateFeeCalculator);

        $('#payHalfBtn').on('click', function () {
            if (state.pendingFeeAmount > 0) {
                $('#feeAmount').val((state.pendingFeeAmount / 2).toFixed(2));
                updateFeeCalculator();
            }
        });

        $('#payFullBtn').on('click', function () {
            if (state.pendingFeeAmount > 0) {
                $('#feeAmount').val(state.pendingFeeAmount.toFixed(2));
                updateFeeCalculator();
            }
        });

        $('#feePaymentForm').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErrors($form);

            const amount = parseFloat($('#feeAmount').val());
            const method = $('#feeMethod').val();
            let valid = true;

            if (isNaN(amount) || amount <= 0) {
                setFieldError($form, 'amount_paid', 'Enter a valid payment amount greater than 0.');
                valid = false;
            } else if (amount > state.pendingFeeAmount) {
                setFieldError($form, 'amount_paid', 'Payment cannot exceed pending fee (' + formatCurrency(state.pendingFeeAmount) + ').');
                valid = false;
            }
            if (!method) {
                setFieldError($form, 'payment_method', 'Select a payment method.');
                valid = false;
            }

            if (!valid) {
                showAlert('Please check the payment amount and method.', 'error');
                return;
            }

            const $btn = $('#feeSubmitBtn').prop('disabled', true).text('Processing...');
            $.ajax({
                url: 'api/fee_payment.php',
                method: 'POST',
                data: {
                    student_id: state.activeStudentId,
                    amount_paid: amount.toFixed(2),
                    payment_method: method,
                    notes: $.trim($('#feeNotes').val())
                },
                dataType: 'json'
            })
                .done(function (res) {
                    if (res.success) {
                        showAlert(res.message, 'success');
                        $form[0].reset();
                        loadFeeModule();
                        loadDashboard();
                        if (res.data && res.data.receipt) {
                            openModal('Fee Payment Receipt', renderReceiptHtml(res.data.receipt));
                        }
                    }
                })
                .fail(function (xhr) {
                    const err = extractAjaxError(xhr, 'Fee payment failed.');
                    applyFieldErrors($form, err.errors);
                    showAlert(err.message, 'error');
                })
                .always(function () {
                    $btn.prop('disabled', false).text('Pay Now (Simulated)');
                });
        });

        // Leave Application Validation & Submit
        $('#leaveStart, #leaveEnd').on('change', updateLeaveDaysPreview);

        $('#leaveForm').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErrors($form);

            const regNo = $.trim($('#leaveRegNo').val());
            const type = $('#leaveType').val();
            const start = $('#leaveStart').val();
            const end = $('#leaveEnd').val();
            const reason = $.trim($('#leaveReason').val());
            let valid = true;

            if (!regNo) {
                setFieldError($form, 'register_no', 'Student register number is required.');
                valid = false;
            }
            if (!type) {
                setFieldError($form, 'leave_type', 'Select a leave type.');
                valid = false;
            }
            if (!start) {
                setFieldError($form, 'start_date', 'Start date is required.');
                valid = false;
            }
            if (!end) {
                setFieldError($form, 'end_date', 'End date is required.');
                valid = false;
            } else if (start && end < start) {
                setFieldError($form, 'end_date', 'End date cannot be earlier than start date.');
                valid = false;
            }
            if (reason.length < 5) {
                setFieldError($form, 'reason', 'Enter a reason (minimum 5 characters).');
                valid = false;
            }

            if (!valid) {
                showAlert('Please correct the highlighted errors in the leave form.', 'error');
                return;
            }

            const $btn = $('#leaveSubmitBtn').prop('disabled', true).text('Submitting...');
            $.ajax({
                url: 'api/leave.php',
                method: 'POST',
                data: {
                    action: 'create',
                    register_no: regNo,
                    leave_type: type,
                    start_date: start,
                    end_date: end,
                    reason: reason
                },
                dataType: 'json'
            })
                .done(function (res) {
                    if (res.success) {
                        showAlert(res.message, 'success');
                        if (res.data && res.data.leave && res.data.leave.student_id) {
                            state.activeStudentId = Number(res.data.leave.student_id);
                        }
                        $('#leaveType').val('');
                        $('#leaveStart').val('');
                        $('#leaveEnd').val('');
                        $('#leaveReason').val('');
                        $('#leaveDaysPreview').addClass('hidden');
                        loadLeaveModule();
                        loadDashboard();
                    }
                })
                .fail(function (xhr) {
                    const err = extractAjaxError(xhr, 'Leave request submission failed.');
                    applyFieldErrors($form, err.errors);
                    showAlert(err.message, 'error');
                })
                .always(function () {
                    $btn.prop('disabled', false).text('Submit Leave Request');
                });
        });

        // Student Profile Toggle (jQuery show/hide) & Update
        function showProfileEdit(editing) {
            if (editing) {
                $('#profileViewMode').addClass('hidden');
                $('#profileForm').removeClass('hidden').hide().fadeIn(150);
                $('#toggleProfileEditBtn').text('View Profile Mode');
            } else {
                $('#profileForm').addClass('hidden');
                $('#profileViewMode').removeClass('hidden').hide().fadeIn(150);
                $('#toggleProfileEditBtn').text('Edit Profile Details');
            }
        }

        $('#toggleProfileEditBtn').on('click', function () {
            showProfileEdit($('#profileForm').hasClass('hidden'));
        });

        $('#cancelProfileEditBtn').on('click', function () {
            clearFormErrors($('#profileForm'));
            showProfileEdit(false);
        });

        $('#profileForm').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            clearFormErrors($form);

            const email = $.trim($('#profEmail').val());
            const mobile = $.trim($('#profMobile').val());
            const address = $.trim($('#profAddress').val());
            const gPhone = $.trim($('#profGuardianPhone').val());
            let valid = true;

            if (!validateEmail(email)) {
                setFieldError($form, 'email', 'Enter a valid email address.');
                valid = false;
            }
            if (!validatePhone(mobile)) {
                setFieldError($form, 'mobile', 'Enter a valid 10 to 15 digit mobile number.');
                valid = false;
            }
            if (address.length < 5) {
                setFieldError($form, 'address', 'Address must be at least 5 characters.');
                valid = false;
            }
            if (gPhone !== '' && !validatePhone(gPhone)) {
                setFieldError($form, 'guardian_phone', 'Enter a valid 10 to 15 digit phone number or leave blank.');
                valid = false;
            }

            if (!valid) {
                showAlert('Please fix the profile validation errors.', 'error');
                return;
            }

            const $btn = $('#profSaveBtn').prop('disabled', true).text('Saving...');
            $.ajax({
                url: 'api/profile.php',
                method: 'POST',
                data: $form.serialize() + '&student_id=' + encodeURIComponent(state.activeStudentId),
                dataType: 'json'
            })
                .done(function (res) {
                    if (res.success) {
                        showAlert(res.message, 'success');
                        showProfileEdit(false);
                        loadProfileModule();
                        loadDashboard();
                    }
                })
                .fail(function (xhr) {
                    const err = extractAjaxError(xhr, 'Failed to update profile.');
                    applyFieldErrors($form, err.errors);
                    showAlert(err.message, 'error');
                })
                .always(function () {
                    $btn.prop('disabled', false).text('Save Profile Changes');
                });
        });

        // Status Scope Toggle
        $('.scope-btn').on('click', function () {
            $('.scope-btn').removeClass('active btn-primary').addClass('btn-outline');
            $(this).addClass('active btn-primary').removeClass('btn-outline');
            state.statusScope = $(this).data('scope');
            loadStatusModule();
        });

        // Delegated Actions for Viewing Modals, Updating Demo Statuses, and Deleting Pending Leaves
        $(document).on('click', '.view-admission-btn, .print-adm-summary-btn', function () {
            const id = $(this).data('id');
            $.getJSON('api/admission.php', { admission_id: id })
                .done(function (res) {
                    if (res.success && res.data.admission) {
                        openModal('Admission Application Summary', renderAdmissionSummaryHtml(res.data.admission));
                    }
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Unable to load admission summary.').message, 'error');
                });
        });

        $(document).on('click', '.view-receipt-btn', function () {
            const id = $(this).data('id');
            $.getJSON('api/fee_payment.php', { payment_id: id })
                .done(function (res) {
                    if (res.success && res.data.receipt) {
                        openModal('Fee Payment Receipt', renderReceiptHtml(res.data.receipt));
                    }
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Unable to load payment receipt.').message, 'error');
                });
        });

        $(document).on('click', '.view-leave-btn', function () {
            const id = $(this).data('id');
            $.getJSON('api/leave.php', { leave_id: id })
                .done(function (res) {
                    if (res.success && res.data.leave) {
                        openModal('Leave Application Details', renderLeaveDetailHtml(res.data.leave));
                    }
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Unable to load leave details.').message, 'error');
                });
        });

        $(document).on('click', '.withdraw-leave-btn', function () {
            const id = $(this).data('id');
            const ref = $(this).data('ref');
            if (!window.confirm('Withdraw pending leave application ' + ref + '?')) {
                return;
            }
            $.ajax({
                url: 'api/leave.php',
                method: 'POST',
                data: { action: 'delete', leave_id: id },
                dataType: 'json'
            })
                .done(function (res) {
                    showAlert(res.message, 'success');
                    loadLeaveModule();
                    loadStatusModule();
                    loadDashboard();
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Unable to withdraw leave request.').message, 'error');
                });
        });

        $(document).on('click', '.leave-status-btn', function () {
            const id = $(this).data('id');
            const status = $(this).data('status');
            $.ajax({
                url: 'api/leave.php',
                method: 'POST',
                data: { action: 'update_status', leave_id: id, leave_status: status },
                dataType: 'json'
            })
                .done(function (res) {
                    showAlert(res.message, 'success');
                    loadStatusModule();
                    loadLeaveModule();
                    loadDashboard();
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Status update failed.').message, 'error');
                });
        });

        $(document).on('click', '.adm-status-btn', function () {
            const id = $(this).data('id');
            const status = $(this).data('status');
            $.ajax({
                url: 'api/status.php',
                method: 'POST',
                data: { action: 'update_admission_status', admission_id: id, admission_status: status },
                dataType: 'json'
            })
                .done(function (res) {
                    showAlert(res.message, 'success');
                    loadStatusModule();
                    loadDashboard();
                })
                .fail(function (xhr) {
                    showAlert(extractAjaxError(xhr, 'Admission status update failed.').message, 'error');
                });
        });

        // Modal controls
        $('#closeModalBtn, #okModalBtn, .modal-backdrop').on('click', closeModal);
        $('#printModalBtn').on('click', function () { window.print(); });
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && !$('#detailModal').hasClass('hidden')) {
                closeModal();
            }
        });

        // Initial Load
        const initialTab = window.location.hash ? window.location.hash.substring(1) : 'dashboard';
        switchTab(initialTab);
    });
})(jQuery, window, document);

<?php
// app/views/home.php

ob_start();
?>
<div class="row align-items-center g-4">
    <div class="col-lg-7">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge text-bg-secondary">Attendance</span>
            <span class="badge text-bg-secondary">Analytics</span>
            <span class="badge text-bg-secondary">Leave Tracking</span>
        </div>
        <h1 class="display-5 fw-semibold">Campus Track</h1>
        <p class="lead text-muted">A modern attendance hub designed for crisp roll-calls, fast insights, and cleaner workflows across your campus.</p>
        <p class="text-muted">Campus Track centralizes class rosters, attendance capture, leave requests, and analytics into one streamlined system for admins, teachers, and students.</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="<?= htmlspecialchars(url('/login')) ?>">Get Started</a>
            <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/login')) ?>">Admin Login</a>
        </div>
        <div class="row g-3 mt-4">
            <div class="col-6 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="h4 mb-1">98%</p>
                        <p class="text-muted mb-0">On-time attendance capture</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="h4 mb-1">3x</p>
                        <p class="text-muted mb-0">Faster daily roll calls</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="h4 mb-1">24/7</p>
                        <p class="text-muted mb-0">Access for students and staff</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-shadow">
            <div class="card-body">
                <h2 class="h5">Roles</h2>
                <ul class="mb-0">
                    <li>Admin: manage users, classes, subjects</li>
                    <li>Teacher: take attendance, edit, reports</li>
                    <li>Student: view attendance, leave requests</li>
                </ul>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <h3 class="h6">Quick Setup</h3>
                <p class="text-muted mb-0">Import classes, map subjects, and start tracking with a simple onboarding checklist.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6">Smart Attendance</h3>
                <p class="text-muted mb-0">Take attendance in seconds with subject-based lists and auto-saved history.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6">Actionable Reports</h3>
                <p class="text-muted mb-0">Track trends and defaulters with clean summaries and date filters.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6">Leave Management</h3>
                <p class="text-muted mb-0">Students can request leave and view status with one click.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">How It Works</h2>
                <p class="text-muted">A clear workflow that keeps everyone aligned.</p>
                <div class="d-grid gap-2">
                    <div class="border rounded-3 p-3">
                        <p class="fw-semibold mb-1">1. Setup once</p>
                        <p class="text-muted mb-0">Create classes, assign teachers, and link subjects with one dashboard.</p>
                    </div>
                    <div class="border rounded-3 p-3">
                        <p class="fw-semibold mb-1">2. Take attendance</p>
                        <p class="text-muted mb-0">Teachers mark presence in a focused view with automatic saves.</p>
                    </div>
                    <div class="border rounded-3 p-3">
                        <p class="fw-semibold mb-1">3. Monitor outcomes</p>
                        <p class="text-muted mb-0">Admins and students see real-time summaries and leave status updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Why Campus Track</h2>
                <p class="text-muted">Designed for the daily realities of campus operations.</p>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <p class="fw-semibold mb-1">Reliable Audit Trail</p>
                            <p class="text-muted mb-0">Every update is recorded for compliance and transparency.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <p class="fw-semibold mb-1">Mobile-Friendly</p>
                            <p class="text-muted mb-0">Works smoothly on phones, tablets, and desktops.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <p class="fw-semibold mb-1">Role-Based Views</p>
                            <p class="text-muted mb-0">Each user sees only what they need to act fast.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <p class="fw-semibold mb-1">Clean Communication</p>
                            <p class="text-muted mb-0">Notifications keep students in the loop without extra work.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-4">
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-body d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
                <div>
                    <h2 class="h5 mb-1">Ready to streamline your attendance workflow?</h2>
                    <p class="text-muted mb-0">Launch Campus Track for your department in minutes.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="<?= htmlspecialchars(url('/login')) ?>">Start Now</a>
                    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(url('/login')) ?>">View Demo</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';

<?php
session_start();

// If already logged in, send straight to the right dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: member/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymPro - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Landing-page-only additions. Built on top of the existing
           tokens/classes from style.css (colors, .btn, .card, etc.) */

        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 3rem;
            border-bottom: 1px solid var(--border-color);
        }

        .site-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-outline {
            background-color: transparent;
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .btn-outline:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        /* Hero */
        .hero {
            position: relative;
            padding: 5rem 3rem;
            overflow: hidden;
            background: radial-gradient(circle at top, var(--card-bg) 0%, var(--bg-color) 60%);
        }

        .hero-inner {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            align-items: center;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero-copy {
            text-align: left;
        }

        .hero-copy .hero-buttons {
            justify-content: flex-start;
        }

        .hero-media {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            aspect-ratio: 4 / 3;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Image placeholder: shows until real photos are added.
           Put a real image at the same src path and this box
           will be covered automatically - no code changes needed. */
        .img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(30, 41, 59, 0.9));
            color: var(--text-muted);
            font-size: 0.8rem;
            text-align: center;
            padding: 1rem;
        }

        .img-placeholder .ph-icon {
            font-size: 1.75rem;
        }

        /* Gallery strip */
        .gallery-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 3rem 5rem;
        }

        .gallery-strip .gallery-item {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid var(--border-color);
            aspect-ratio: 1;
        }

        .gallery-strip .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Equipment cards */
        .equipment-card {
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .equipment-card .equipment-media {
            aspect-ratio: 16 / 10;
            position: relative;
        }

        .equipment-card .equipment-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .equipment-card .equipment-body {
            padding: 1.25rem 1.5rem 1.5rem;
        }

        .equipment-card h3 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        .equipment-card p {
            color: var(--text-muted);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            border-radius: 9999px;
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--primary-color);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: 2.75rem;
            line-height: 1.15;
            margin-bottom: 1rem;
        }

        .hero h1 span {
            color: var(--primary-color);
        }

        .hero p.lead {
            font-size: 1.125rem;
            color: var(--text-muted);
            max-width: 500px;
            margin-bottom: 2.5rem;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .hero-buttons .btn {
            padding: 0.9rem 2rem;
            font-size: 1rem;
        }

        /* Stats strip */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            max-width: 900px;
            margin-top: 3.5rem;
            border-top: 1px solid var(--border-color);
            padding-top: 2.5rem;
        }

        .stats-strip .stat {
            text-align: left;
        }

        .stats-strip .stat-value {
            font-size: 2rem;
        }

        .stats-strip .stat-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Sections */
        .section {
            padding: 5rem 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 3rem;
        }

        .section-header .eyebrow {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .section-header p {
            color: var(--text-muted);
        }

        .feature-card {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Role cards (login split) */
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .role-card {
            text-align: left;
        }

        .role-card .badge-role {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .role-card h3 {
            margin-bottom: 0.5rem;
        }

        .role-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        /* CTA band */
        .cta-band {
            margin: 0 3rem 5rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 3rem;
            text-align: center;
        }

        .cta-band h2 {
            margin-bottom: 0.5rem;
        }

        .cta-band p {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }

        .site-footer {
            border-top: 1px solid var(--border-color);
            padding: 2rem 3rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        @media (max-width: 900px) {
            .hero-inner { grid-template-columns: 1fr; }
            .hero-copy { text-align: center; }
            .hero-copy .hero-buttons { justify-content: center; }
            .hero-copy p.lead { margin-left: auto; margin-right: auto; }
            .stats-strip .stat { text-align: center; }
            .hero-media { order: -1; max-width: 500px; margin: 0 auto; }
            .gallery-strip { grid-template-columns: repeat(2, 1fr); padding: 0 1.5rem 3.5rem; }
        }

        @media (max-width: 640px) {
            .site-header { padding: 1.25rem 1.5rem; }
            .hero { padding: 3.5rem 1.5rem; }
            .hero h1 { font-size: 2.1rem; }
            .section { padding: 3.5rem 1.5rem; }
            .cta-band { margin: 0 1.5rem 3.5rem; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="site-logo">GymPro</div>
        <nav class="site-nav">
            <a href="#features" class="text-muted" style="margin-right: 0.5rem;">Features</a>
            <a href="#equipment" class="text-muted" style="margin-right: 1rem;">Equipment</a>
            
            <a href="login.php" class="btn btn-primary">Sign In</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-inner">
            <div class="hero-copy">
                <span class="hero-eyebrow">Gym Management, Simplified</span>
                <h1>Run your gym from <span>one dashboard</span>, not ten spreadsheets</h1>
                <p class="lead">Track members, memberships, payments, and attendance in one place built for gym owners and staff who'd rather spend time on the floor than on paperwork.</p>
                <div class="hero-buttons">
                     <a href="login.php" class="btn btn-primary">Sign In to Your Account</a>
            <a href="#features" class="btn btn-outline">See What's Inside</a>
                </div>

                <div class="stats-strip">
                    <div class="stat">
                        <div class="stat-value">100%</div>
                        <div class="stat-label">Digital records</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value">2</div>
                        <div class="stat-label">Roles: Admin &amp; Member</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value">24/7</div>
                        <div class="stat-label">Access to your data</div>
                    </div>
                </div>
            </div>

            <div class="hero-media">
                <!-- Replace with your gym's own photo at this exact path -->
                <img src="assets\images\hero-gym.png" alt="Gym training floor"
                     onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>🏋️</span><span>Add assets/images/hero-gym.jpg</span>'}))">
            </div>
        </div>
    </section>

    <div class="gallery-strip">
        <div class="gallery-item">
            <img src="assets\images\gallery-1.png" alt="Gym floor"
                 onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>📷</span><span>gallery-1.jpg</span>'}))">
        </div>
        <div class="gallery-item">
            <img src="assets\images\gallery-2.png" alt="Free weights area"
                 onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>📷</span><span>gallery-2.jpg</span>'}))">
        </div>
        <div class="gallery-item">
            <img src="assets\images\gallery-3.png" alt="Cardio area"
                 onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>📷</span><span>gallery-3.jpg</span>'}))">
        </div>
        <div class="gallery-item">
            <img src="assets\images\gallery-4.png" alt="Group training session"
                 onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>📷</span><span>gallery-4.jpg</span>'}))">
        </div>
    </div>

    <section class="section" id="features">
        <div class="section-header">
            <div class="eyebrow">Features</div>
            <h2>Everything your gym needs to stay organized</h2>
            <p>A single system for the day-to-day work of running a gym.</p>
        </div>

        <div class="card-grid">
            <div class="card feature-card">
                <div class="feature-icon">👤</div>
                <h3>Member Management</h3>
                <p>Add, update, and search member profiles, plans, and contact details in seconds.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">💳</div>
                <h3>Payments &amp; Plans</h3>
                <p>Keep track of membership fees, due dates, and payment history without the guesswork.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">📅</div>
                <h3>Attendance Tracking</h3>
                <p>See who's checking in and when, so you always know how active your gym is.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Role-Based Access</h3>
                <p>Admins manage the gym; members view their own account. Everyone sees exactly what they need.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon">🏋️</div>
                <h3>Equipment Inventory</h3>
                <p>Log every machine, its condition, and service history so nothing breaks down unnoticed.</p>
            </div>
        </div>
    </section>

    <section class="section" id="equipment">
        <div class="section-header">
            <div class="eyebrow">Equipment</div>
            <h2>Know what's on the floor, at all times</h2>
            <p>Keep an inventory of every machine and its condition, so nothing breaks down without notice.</p>
        </div>

        <div class="card-grid">
            <div class="card equipment-card">
                <div class="equipment-media">
                    <img src="assets/images/equipment-cardio.png" alt="Cardio machines"
                         onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>🏃</span><span>equipment-cardio.jpg</span>'}))">
                </div>
                <div class="equipment-body">
                    <h3>Cardio Machines</h3>
                    <p>Treadmills, bikes, and rowers with usage logs and maintenance status.</p>
                </div>
            </div>

            <div class="card equipment-card">
                <div class="equipment-media">
                    <img src="assets/images/equipment-free-weights.jpg" alt="Free weights"
                         onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>🏋️</span><span>equipment-free-weights.jpg</span>'}))">
                </div>
                <div class="equipment-body">
                    <h3>Free Weights</h3>
                    <p>Dumbbells, barbells, and plates tracked by set, rack, and condition.</p>
                </div>
            </div>

            <div class="card equipment-card">
                <div class="equipment-media">
                    <img src="assets/images/equipment-strength.jpg" alt="Strength training machines"
                         onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>💪</span><span>equipment-strength.jpg</span>'}))">
                </div>
                <div class="equipment-body">
                    <h3>Strength Machines</h3>
                    <p>Cable stations and resistance machines, flagged for service when it's due.</p>
                </div>
            </div>

            <div class="card equipment-card">
                <div class="equipment-media">
                    <img src="assets/images/equipment-functional.jpg" alt="Functional training area"
                         onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'img-placeholder', innerHTML:'<span class=\'ph-icon\'>🤸</span><span>equipment-functional.jpg</span>'}))">
                </div>
                <div class="equipment-body">
                    <h3>Functional Training</h3>
                    <p>Kettlebells, bands, and mats for functional and mobility work.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <div class="eyebrow">Who It's For</div>
            <h2>Built for two kinds of users</h2>
            <p>The same system, tailored to each role.</p>
        </div>

        <div class="role-grid">
            <div class="card role-card">
                <span class="badge-role">Admin</span>
                <h3>Full control of the gym</h3>
                <p>Manage members, monitor payments, review attendance, and keep the whole gym running smoothly from one dashboard.</p>
                <a href="login.php" class="btn btn-primary">Sign In as Admin</a>
            </div>
            <div class="card role-card">
                <span class="badge-role">Member</span>
                <h3>Your account, always at hand</h3>
                <p>Check your membership status, payment history, and attendance record whenever you need to.</p>
                <a href="login.php" class="btn btn-outline">Sign In as Member</a>
            </div>
        </div>
    </section>

    <div class="cta-band">
        <h2>Ready to get started?</h2>
        <p>Sign in with your account to reach your dashboard.</p>
        <a href="login.php" class="btn btn-primary">Sign In</a>
    </div>

    <footer class="site-footer">
        &copy; <?= date('Y') ?> GymPro. All rights reserved.
    </footer>

</body>
</html>

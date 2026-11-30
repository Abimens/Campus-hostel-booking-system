<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHostel — Find &amp; Book Student Hostels</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f4c5c;
            --primary-dark: #09313c;
            --accent: #f59e0b;
            --accent-hover: #d97706;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Sticky Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(9, 49, 60, 0.94);
            backdrop-filter: blur(12px);
            padding: 1rem 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand {
            color: var(--white);
            font-size: 1.4rem;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            letter-spacing: -0.02em;
        }

        .brand i {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }

        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--white);
        }

        .btn-nav-cta {
            background: var(--accent);
            color: #1e293b !important;
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            font-weight: 700 !important;
            transition: background 0.2s, transform 0.2s !important;
        }

        .btn-nav-cta:hover {
            background: var(--accent-hover);
            color: var(--white) !important;
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(125deg, rgba(9, 49, 60, 0.92) 0%, rgba(15, 76, 92, 0.86) 55%, rgba(15, 23, 42, 0.88) 100%),
                        url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: var(--white);
            padding: 5.5rem 7% 7.5rem;
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(245, 158, 11, 0.18);
            border: 1px solid rgba(245, 158, 11, 0.45);
            color: #fde68a;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .hero h1 {
            font-size: 3.1rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.15rem;
            letter-spacing: -0.02em;
        }

        .hero h1 span {
            color: var(--accent);
        }

        .hero p {
            font-size: 1.1rem;
            color: #e2e8f0;
            margin-bottom: 2rem;
            max-width: 560px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .btn-primary {
            background: var(--accent);
            color: #1e293b;
            padding: 0.9rem 1.7rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.9rem 1.6rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Hero Quick Stats Card */
        .hero-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            padding: 1.75rem;
        }

        .hero-card h3 {
            font-size: 1.15rem;
            margin-bottom: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #fde68a;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .stat-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .stat-label {
            color: #e2e8f0;
            font-size: 0.92rem;
        }

        .stat-value {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--white);
        }

        /* Photo Showcase Strip */
        .photo-strip {
            max-width: 1200px;
            margin: -3.5rem auto 0;
            padding: 0 7%;
            position: relative;
            z-index: 10;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .photo-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.1);
            transition: transform 0.25s;
        }

        .photo-card:hover {
            transform: translateY(-5px);
        }

        .photo-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .photo-caption {
            padding: 1rem 1.25rem;
        }

        .photo-caption h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.2rem;
        }

        .photo-caption p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Section Container */
        .section {
            padding: 5rem 7%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 3.25rem;
        }

        .section-tag {
            color: var(--primary);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            display: block;
            margin-bottom: 0.5rem;
        }

        .section-header h2 {
            font-size: 2.15rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.65rem;
        }

        .section-header p {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* How It Works Grid */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.75rem;
        }

        .step-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09);
        }

        .step-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: rgba(15, 76, 92, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1.25rem;
        }

        .step-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .step-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* CTA Banner */
        .cta-band {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: var(--white);
            border-radius: 20px;
            padding: 3.25rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .cta-band h2 {
            font-size: 1.85rem;
            font-weight: 800;
            margin-bottom: 0.4rem;
        }

        .cta-band p {
            color: #cbd5e1;
            font-size: 1rem;
        }

        /* Footer */
        footer {
            background: var(--primary-dark);
            color: #cbd5e1;
            text-align: center;
            padding: 2rem 7%;
            margin-top: 2rem;
            font-size: 0.92rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
            }
            .photo-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }
            .hero h1 {
                font-size: 2.35rem;
            }
        }

        @media (max-width: 600px) {
            .nav-links {
                gap: 0.9rem;
            }
            .nav-links a {
                font-size: 0.85rem;
            }
            .brand {
                font-size: 1.15rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a class="brand" href="index.php">
            <i class="fa-solid fa-building-user"></i> CampusHostel
        </a>
        <div class="nav-links">
            <a href="#how-it-works">How It Works</a>
            <a href="hostels.php">Hostels</a>
            <a href="login.php">Login</a>
            <a class="btn-nav-cta" href="register.php">Register</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">
                    <i class="fa-solid fa-shield-halved"></i> Verified Campus Accommodation
                </div>
                <h1>Find a Hostel.<br><span>Book Your Room.</span></h1>
                <p>
                    Discover campus hostels, explore rooms, check real-time availability,
                    and submit your booking requests with ease.
                </p>
                <div class="hero-actions">
                    <a class="btn-primary" href="hostels.php">
                        <i class="fa-solid fa-magnifying-glass"></i> Browse Hostels
                    </a>
                    <a class="btn-outline" href="register.php">
                        Create Student Account
                    </a>
                </div>
            </div>

            <div class="hero-card">
                <h3><i class="fa-solid fa-sparkles"></i> Student Booking Highlights</h3>
                <div class="stat-item">
                    <span class="stat-label">Instant Room Listings</span>
                    <span class="stat-value">Live Status</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Flexible Room Options</span>
                    <span class="stat-value">Single &amp; Shared</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Booking Tracking</span>
                    <span class="stat-value">Real-Time</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Visual Showcase Strip -->
    <section class="photo-strip">
        <div class="photo-grid">
            <div class="photo-card">
                <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80" alt="Comfortable student bedroom">
                <div class="photo-caption">
                    <h4>Comfortable Living Spaces</h4>
                    <p>Clean, student-ready rooms designed for focus and rest.</p>
                </div>
            </div>
            <div class="photo-card">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80" alt="Modern hostel room interior">
                <div class="photo-caption">
                    <h4>Transparent Pricing</h4>
                    <p>Compare room types, capacities, and rates upfront.</p>
                </div>
            </div>
            <div class="photo-card">
                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80" alt="Students on campus">
                <div class="photo-caption">
                    <h4>Simple Online Reservations</h4>
                    <p>Apply in minutes and monitor approval from your dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <main class="section" id="how-it-works">
        <div class="section-header">
            <span class="section-tag">Simple Process</span>
            <h2>How It Works</h2>
            <p>Getting your campus accommodation takes just three straightforward steps.</p>
        </div>

        <div class="steps-grid">
            <article class="step-card">
                <div class="step-icon">
                    <i class="fa-solid fa-hotel"></i>
                </div>
                <h3>Explore Hostels</h3>
                <p>Search and discover available hostels around campus with clear location details.</p>
            </article>

            <article class="step-card">
                <div class="step-icon">
                    <i class="fa-solid fa-bed"></i>
                </div>
                <h3>Check Rooms</h3>
                <p>View room types, prices, capacities, and live availability before you commit.</p>
            </article>

            <article class="step-card">
                <div class="step-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3>Book a Room</h3>
                <p>Submit booking requests online and track their approval status anytime.</p>
            </article>
        </div>

        <!-- Call To Action Band -->
        <div class="cta-band" style="margin-top: 4rem;">
            <div>
                <h2>Ready to secure your room for the semester?</h2>
                <p>Browse open rooms now or sign in to manage your existing bookings.</p>
            </div>
            <a class="btn-primary" href="hostels.php">
                Explore Available Rooms <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        Campus Hostel Booking and Management System
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFix — Cellphone &amp; Device Repair, Diagnostics &amp; Gear</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #070a0f;
            --bg-surface: #0f151e;
            --bg-elevated: #161f2c;
            --bg-input: #0b1017;
            --border-subtle: #222e3f;
            --border-hover: #33465f;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-primary: #10b981;
            --accent-primary-hover: #34d399;
            --accent-secondary: #38bdf8;
            --accent-glow: rgba(16, 185, 129, 0.14);
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background-color: var(--bg-main);
            background-image:
                radial-gradient(circle at 85% 0%, rgba(56, 189, 248, 0.09), transparent 45%),
                radial-gradient(circle at 15% 0%, rgba(16, 185, 129, 0.09), transparent 42%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header & Navigation */
        header {
            background: rgba(15, 21, 30, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .phone-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(56, 189, 248, 0.12));
            border: 1px solid rgba(16, 185, 129, 0.5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-primary);
            font-size: 1.4rem;
            box-shadow: 0 0 24px rgba(16, 185, 129, 0.18);
            flex-shrink: 0;
        }

        .purpose-pill {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--accent-primary);
            background: var(--accent-glow);
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 5px;
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            line-height: 1.15;
        }

        h1 span {
            color: var(--accent-secondary);
        }

        .tagline {
            color: var(--text-secondary);
            font-size: 0.88rem;
            margin-top: 3px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
        }

        nav a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 9px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            transition: all 0.18s ease;
        }

        nav a:hover,
        nav a.active {
            border-color: var(--accent-primary);
            color: var(--text-primary);
            background: rgba(16, 185, 129, 0.12);
            transform: translateY(-1px);
        }

        /* Service Strip */
        .service-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
            margin-top: 24px;
            margin-bottom: 28px;
        }

        .service-tag {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-left: 3px solid var(--accent-primary);
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 0.85rem;
            color: var(--text-secondary);
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .service-tag:hover {
            border-color: var(--border-hover);
            border-left-color: var(--accent-secondary);
            transform: translateY(-2px);
        }

        .service-tag strong {
            display: block;
            color: var(--text-primary);
            font-size: 0.94rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 12px 0 48px;
        }

        main h2 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--accent-primary);
            display: inline-block;
        }

        main p {
            color: var(--text-secondary);
            margin-bottom: 14px;
        }

        /* Global Form Styling */
        main form:not(.filter-form) {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 24px;
            max-width: 620px;
            margin-top: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        main form:not(.filter-form) div,
        main form:not(.filter-form) p {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: 9px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-input);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.94rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button[type="submit"],
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 9px;
            border: 1px solid var(--accent-primary);
            background: var(--accent-primary);
            color: #04130d;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        button[type="submit"]:hover,
        .btn-primary:hover {
            background: var(--accent-primary-hover);
            border-color: var(--accent-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.25);
        }

        /* Filter Form (Catalog) */
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .filter-form input,
        .filter-form select {
            width: auto;
            padding: 9px 13px;
            border-radius: 8px;
            background: var(--bg-elevated);
        }

        .filter-form input {
            flex: 1 1 220px;
        }

        .filter-form a {
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-elevated);
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .filter-form a:hover {
            border-color: var(--accent-secondary);
            color: var(--accent-secondary);
        }

        /* Cards & Grids */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 20px;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            border-color: var(--accent-primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .card h3 {
            color: var(--text-primary);
            margin-bottom: 8px;
            font-size: 1.1rem;
            font-weight: 700;
        }

        /* Alerts & Status Badges */
        .alert-success,
        [role="alert"] {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.92rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            overflow: hidden;
            margin-top: 14px;
        }

        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.92rem;
        }

        th {
            background: var(--bg-elevated);
            color: var(--text-primary);
            font-weight: 700;
        }

        td {
            color: var(--text-secondary);
        }

        footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-subtle);
            padding: 20px 0;
            text-align: center;
            font-size: 0.86rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-top">
                <div class="brand-group">
                    <span class="phone-icon" aria-hidden="true">&#128241;</span>
                    <div>
                        <span class="purpose-pill">Cellphone &amp; Device Care Hub</span>
                        <h1>Tech<span>Fix</span></h1>
                        <p class="tagline">Cellphone repairs, screen &amp; battery swaps, diagnostics, and reliable tech gear.</p>
                    </div>
                </div>
            </div>

            <nav>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">Catalog</a>
                <a href="{{ route('request.create') }}" class="{{ request()->routeIs('request.create') ? 'active' : '' }}">Request Repair</a>
                <a href="{{ route('request.track') }}" class="{{ request()->routeIs('request.track', 'request.status') ? 'active' : '' }}">Track Status</a>
                <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact Us</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="service-strip">
                <div class="service-tag">
                    <strong>Cellphone Repairs</strong>
                    Cracked screens, batteries, charging ports &amp; water checks.
                </div>
                <div class="service-tag">
                    <strong>Device Diagnostics</strong>
                    Fast hardware &amp; performance testing for phones and laptops.
                </div>
                <div class="service-tag">
                    <strong>Upgrades &amp; Tech Gear</strong>
                    Storage kits, cooling care, cables, and everyday accessories.
                </div>
            </div>

            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 TechFix &bull; Cellphone Diagnostics, Repairs &amp; Tech Gear. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

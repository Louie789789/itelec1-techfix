<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFix — Cellphone &amp; Device Repair, Diagnostics &amp; Gear</title>
    <style>
        :root {
            --bg-main: #090c10;
            --bg-surface: #11161d;
            --bg-elevated: #171e28;
            --border-subtle: #242f3d;
            --text-primary: #f4f7fb;
            --text-secondary: #9aa7b8;
            --accent-primary: #10b981;
            --accent-secondary: #38bdf8;
            --accent-glow: rgba(16, 185, 129, 0.16);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: var(--bg-main);
            background-image: radial-gradient(circle at top right, rgba(56, 189, 248, 0.08), transparent 45%),
                              radial-gradient(circle at top left, rgba(16, 185, 129, 0.08), transparent 40%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 1020px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            padding: 22px 0;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .phone-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--accent-glow);
            border: 1px solid var(--accent-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-primary);
            font-size: 1.3rem;
            box-shadow: 0 0 18px rgba(16, 185, 129, 0.15);
        }

        .purpose-pill {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--accent-primary);
            background: var(--accent-glow);
            border: 1px solid rgba(16, 185, 129, 0.45);
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        h1 {
            font-size: 1.75rem;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        h1 span {
            color: var(--accent-secondary);
        }

        .tagline {
            color: var(--text-secondary);
            font-size: 0.92rem;
            margin-top: 4px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
        }

        nav a {
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 8px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            transition: all 0.15s ease;
        }

        nav a:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            transform: translateY(-1px);
        }

        .service-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-top: 22px;
            margin-bottom: 24px;
        }

        .service-tag {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-left: 3px solid var(--accent-primary);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.86rem;
            color: var(--text-secondary);
        }

        .service-tag strong {
            display: block;
            color: var(--text-primary);
            font-size: 0.92rem;
            margin-bottom: 2px;
        }

        main {
            flex: 1;
            padding: 24px 0 36px;
        }

        main h2 {
            font-size: 1.4rem;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--accent-primary);
            display: inline-block;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .filter-form input,
        .filter-form select,
        .filter-form button,
        .filter-form a {
            padding: 8px 12px;
            border-radius: 7px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-elevated);
            color: var(--text-primary);
            font-size: 0.92rem;
            text-decoration: none;
        }

        .filter-form input {
            flex: 1 1 220px;
        }

        .filter-form button {
            background: var(--accent-primary);
            color: #05140e;
            border-color: var(--accent-primary);
            font-weight: 700;
            cursor: pointer;
        }

        .filter-form button:hover {
            background: #34d399;
        }

        .filter-form a:hover {
            border-color: var(--accent-secondary);
            color: var(--accent-secondary);
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 16px;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .card:hover {
            border-color: var(--accent-primary);
            transform: translateY(-2px);
        }

        .card h3 {
            color: var(--text-primary);
            margin-bottom: 8px;
            font-size: 1.08rem;
        }

        footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-subtle);
            padding: 18px 0;
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-secondary);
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
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('catalog.index') }}">Catalog</a>
                <a href="{{ route('contact.create') }}">Contact Us</a>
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
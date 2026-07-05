<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MultiGym SaaS | Manage Your Gym Smarter</title>
    <meta name="description" content="Complete cloud-based Gym Management Software for gyms of every size." />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg: #050816;
            --panel: rgba(9, 14, 30, 0.82);
            --panel-strong: rgba(11, 18, 38, 0.96);
            --border: rgba(255, 255, 255, 0.08);
            --text: #e5eef9;
            --muted: #93a4bf;
            --accent: #22d3ee;
            --accent-2: #38bdf8;
            --accent-3: #67e8f9;
            --success: #34d399;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background:
                radial-gradient(circle at top left, rgba(34, 211, 238, 0.14), transparent 26%),
                radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 22%),
                linear-gradient(135deg, #020617 0%, #081122 45%, #030712 100%);
            color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }

        a { color: inherit; }

        .shell {
            position: relative;
            overflow: hidden;
        }

        .shell::before,
        .shell::after {
            content: '';
            position: fixed;
            inset: auto;
            width: 24rem;
            height: 24rem;
            border-radius: 999px;
            filter: blur(70px);
            opacity: 0.16;
            pointer-events: none;
        }

        .shell::before {
            top: -6rem;
            left: -6rem;
            background: var(--accent);
        }

        .shell::after {
            right: -6rem;
            top: 10rem;
            background: var(--accent-2);
        }

        .container {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(22px);
            background: rgba(2, 6, 23, 0.72);
            border-bottom: 1px solid var(--border);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }

        .brand-mark {
            width: 2.75rem;
            height: 2.75rem;
            display: grid;
            place-items: center;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #04111f;
            font-weight: 800;
            box-shadow: 0 18px 38px rgba(34, 211, 238, 0.18);
        }

        .brand-text strong,
        .brand-text span {
            display: block;
            line-height: 1.1;
        }

        .brand-text strong { font-size: 1rem; }
        .brand-text span { color: var(--muted); font-size: 0.78rem; margin-top: 0.15rem; }

        .nav {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .nav a:hover { color: #fff; }

        .actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.9rem 1.25rem;
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, opacity 0.2s ease;
        }

        .button:hover { transform: translateY(-1px); }

        .button-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #04111f;
            box-shadow: 0 18px 40px rgba(34, 211, 238, 0.18);
        }

        .button-secondary {
            border: 1px solid rgba(255,255,255,0.10);
            background: rgba(255,255,255,0.04);
            color: #fff;
        }

        .button-ghost {
            border: 1px solid rgba(34, 211, 238, 0.22);
            background: rgba(34, 211, 238, 0.06);
            color: #d9fbff;
        }

        .hero {
            padding: 5.5rem 0 4rem;
        }

        .hero-grid {
            display: grid;
            gap: 2rem;
            align-items: center;
            grid-template-columns: 1.05fr 0.95fr;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(34, 211, 238, 0.18);
            background: rgba(34, 211, 238, 0.08);
            color: #c9fbff;
            padding: 0.5rem 0.9rem;
            border-radius: 999px;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 1rem 0 0;
            font-size: clamp(3rem, 6vw, 5.6rem);
            line-height: 0.95;
            letter-spacing: -0.05em;
        }

        .hero p {
            max-width: 44rem;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .hero-meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 2.25rem;
        }

        .meta-card,
        .feature-card,
        .pricing-card,
        .info-card,
        .demo-panel,
        .contact-panel {
            border: 1px solid var(--border);
            background: var(--panel);
            backdrop-filter: blur(18px);
            box-shadow: 0 30px 80px rgba(2, 6, 23, 0.36);
        }

        .meta-card {
            border-radius: 1.35rem;
            padding: 1rem 1.1rem;
        }

        .meta-card strong {
            display: block;
            font-size: 1.5rem;
        }

        .meta-card span { color: var(--muted); font-size: 0.88rem; }

        .hero-visual {
            position: relative;
        }

        .dashboard {
            border-radius: 2rem;
            border: 1px solid rgba(255,255,255,0.08);
            background: linear-gradient(180deg, rgba(12, 18, 35, 0.95), rgba(5, 10, 24, 0.98));
            padding: 1.15rem;
            box-shadow: 0 40px 120px rgba(2, 6, 23, 0.55);
        }

        .dashboard-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.1rem;
            border-radius: 1.4rem;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.03);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .pill.live {
            background: rgba(52, 211, 153, 0.12);
            color: #b6f8dd;
            border: 1px solid rgba(52, 211, 153, 0.15);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .stat-tile,
        .feature-card,
        .pricing-card,
        .info-card,
        .contact-panel {
            border-radius: 1.5rem;
        }

        .stat-tile {
            padding: 1rem;
            background: rgba(255,255,255,0.035);
            border: 1px solid rgba(255,255,255,0.07);
        }

        .stat-tile strong {
            display: block;
            font-size: 1.4rem;
            margin-bottom: 0.35rem;
        }

        .stat-tile span { color: var(--muted); font-size: 0.85rem; }

        .section {
            padding: 4rem 0;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1.5rem;
            margin-bottom: 1.8rem;
            flex-wrap: wrap;
        }

        .section-head h2 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 3rem);
            letter-spacing: -0.04em;
        }

        .section-head p { margin: 0; color: var(--muted); max-width: 44rem; line-height: 1.75; }

        .feature-grid,
        .pricing-grid,
        .demo-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .feature-card,
        .pricing-card,
        .info-card,
        .contact-panel,
        .demo-panel {
            padding: 1.35rem;
            background: rgba(9, 14, 30, 0.86);
        }

        .feature-card h3,
        .pricing-card h3,
        .info-card h3,
        .demo-panel h3,
        .contact-panel h3 {
            margin: 0 0 0.5rem;
            font-size: 1.2rem;
        }

        .muted { color: var(--muted); line-height: 1.75; }

        .feature-list,
        .plan-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0 0;
            display: grid;
            gap: 0.7rem;
        }

        .feature-list li,
        .plan-list li {
            display: flex;
            align-items: start;
            gap: 0.55rem;
            color: #dbe7f5;
            line-height: 1.55;
        }

        .feature-list li::before,
        .plan-list li::before {
            content: '✓';
            color: var(--success);
            margin-top: 0.05rem;
            font-weight: 800;
        }

        .plan-price {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .plan-price div {
            border: 1px solid rgba(255,255,255,0.07);
            background: rgba(255,255,255,0.035);
            border-radius: 1rem;
            padding: 0.9rem;
        }

        .plan-price strong {
            display: block;
            font-size: 1.25rem;
            margin-top: 0.25rem;
        }

        .pricing-card.featured {
            border-color: rgba(34, 211, 238, 0.32);
            background: linear-gradient(180deg, rgba(11, 22, 44, 0.95), rgba(8, 14, 29, 0.96));
            transform: translateY(-6px);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.35rem 0.7rem;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #c6f7ff;
            border: 1px solid rgba(34, 211, 238, 0.18);
            background: rgba(34, 211, 238, 0.08);
        }

        .pricing-card .button { width: 100%; margin-top: 1.15rem; }

        .split {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 1rem;
            align-items: stretch;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 1rem;
        }

        .contact-grid form {
            display: grid;
            gap: 0.9rem;
        }

        .contact-grid input,
        .contact-grid textarea {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.03);
            color: #fff;
            padding: 0.95rem 1rem;
            font: inherit;
        }

        .contact-grid textarea { min-height: 140px; resize: vertical; }

        .footer {
            border-top: 1px solid var(--border);
            background: rgba(2, 6, 23, 0.78);
            margin-top: 2rem;
        }

        .footer-inner {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr 0.9fr;
            gap: 1rem;
            padding: 2rem 0;
        }

        .footer-links {
            display: grid;
            gap: 0.6rem;
        }

        .footer-links a {
            color: var(--muted);
            text-decoration: none;
        }

        .footer-links a:hover { color: #fff; }

        .footer-bottom {
            border-top: 1px solid var(--border);
            color: var(--muted);
            padding: 1rem 0 1.5rem;
            font-size: 0.9rem;
        }

        @media (max-width: 1024px) {
            .hero-grid,
            .split,
            .contact-grid,
            .feature-grid,
            .pricing-grid,
            .demo-grid,
            .footer-inner {
                grid-template-columns: 1fr;
            }

            .hero-meta,
            .dashboard-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .topbar-inner {
                align-items: start;
                flex-direction: column;
            }

            .nav { gap: 0.85rem; }

            .hero { padding-top: 3.5rem; }

            .hero-meta,
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="#home" class="brand">
                <div class="brand-mark">M</div>
                <div class="brand-text">
                    <strong>MultiGym SaaS</strong>
                    <span>Commercial gym platform</span>
                </div>
            </a>

            <nav class="nav" aria-label="Primary">
                <a href="#features">Features</a>
                <a href="#pricing">Pricing</a>
                <a href="#demo">Demo</a>
                <a href="#contact">Contact</a>
            </nav>

            <div class="actions">
                <a href="{{ route('platform.login') }}" class="button button-secondary">Login</a>
                <a href="{{ route('platform.register') }}" class="button button-primary">Start Free Trial</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">Cloud-based gym management software</span>
                    <h1>Manage Your Gym Smarter</h1>
                    <p>Complete cloud-based Gym Management Software for gyms of every size. Launch faster, onboard clients with confidence, and run member operations from one secure SaaS platform.</p>
                    <div class="hero-actions">
                        <a href="{{ route('platform.register') }}" class="button button-primary">Start Free Trial</a>
                        <a href="{{ route('platform.demo') }}" class="button button-secondary">Book Live Demo</a>
                        <a href="#pricing" class="button button-ghost">View Pricing</a>
                    </div>
                    <div class="hero-meta">
                        <div class="meta-card">
                            <strong>24/7</strong>
                            <span>Cloud access</span>
                        </div>
                        <div class="meta-card">
                            <strong>Multi-role</strong>
                            <span>Owner, trainer, manager, member</span>
                        </div>
                        <div class="meta-card">
                            <strong>Scale</strong>
                            <span>Built for thousands of gyms</span>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="dashboard">
                        <div class="dashboard-top">
                            <div>
                                <div class="badge">Platform overview</div>
                                <h2 style="margin:0.8rem 0 0;font-size:1.45rem;letter-spacing:-0.03em;">Live operations snapshot</h2>
                            </div>
                            <span class="pill live">Live</span>
                        </div>
                        <div class="dashboard-grid">
                            <div class="stat-tile">
                                <strong>Onboarding</strong>
                                <span>Gym, owner, subscription, branch and settings in one flow.</span>
                            </div>
                            <div class="stat-tile">
                                <strong>Protection</strong>
                                <span>Tenant isolation, plan locks and permission-aware dashboards.</span>
                            </div>
                            <div class="stat-tile">
                                <strong>Commerce</strong>
                                <span>Membership billing, coupons, invoices and payments.</span>
                            </div>
                            <div class="stat-tile">
                                <strong>Growth</strong>
                                <span>Analytics, reports, demo account and super admin tools.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <div class="container">
                <div class="section-head">
                    <div>
                        <div class="badge">Why MultiGym</div>
                        <h2 style="margin-top:0.8rem;">Built for SaaS onboarding, tenant isolation and role-based operations.</h2>
                    </div>
                    <p>Convert visitors into paying gym customers with a polished signup journey, then keep each tenant secure with middleware, policies and subscription-aware feature controls.</p>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <h3>Commercial onboarding</h3>
                        <p class="muted">A guided registration flow for subscription selection, gym details, owner account creation, domain choice and payment setup.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Feature locking</h3>
                        <p class="muted">Enable or disable inventory, payroll, POS, ecommerce, API and white-label capabilities by plan.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Multi-dashboard architecture</h3>
                        <p class="muted">Separate dashboards for platform admin, gym owner, manager, trainer, receptionist and member roles.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="pricing">
            <div class="container">
                <div class="section-head">
                    <div>
                        <div class="badge">Pricing</div>
                        <h2 style="margin-top:0.8rem;">Choose the plan that matches your growth stage.</h2>
                    </div>
                    <p>Each plan includes monthly and yearly pricing, clear limits, and a conversion path to /platform/register instead of member login.</p>
                </div>

                <div class="pricing-grid">
                    <article class="pricing-card">
                        <div class="badge">Starter</div>
                        <h3 style="margin-top:0.9rem;">Starter</h3>
                        <p class="muted">For small gyms that need the essentials without overhead.</p>
                        <div class="plan-price">
                            <div>
                                <span class="muted">Monthly Price</span>
                                <strong>$49</strong>
                            </div>
                            <div>
                                <span class="muted">Yearly Price</span>
                                <strong>$490</strong>
                            </div>
                        </div>
                        <ul class="plan-list">
                            <li>Up to 250 members</li>
                            <li>Up to 5 trainers</li>
                            <li>1 branch</li>
                            <li>Member management, attendance, payments and reports</li>
                            <li>Inventory, payroll, POS and ecommerce disabled</li>
                        </ul>
                        <a href="{{ route('platform.register') }}" class="button button-secondary">Choose Plan</a>
                    </article>

                    <article class="pricing-card featured">
                        <div class="badge">Popular</div>
                        <h3 style="margin-top:0.9rem;">Professional</h3>
                        <p class="muted">For growing gyms that need broader ops and smarter reporting.</p>
                        <div class="plan-price">
                            <div>
                                <span class="muted">Monthly Price</span>
                                <strong>$99</strong>
                            </div>
                            <div>
                                <span class="muted">Yearly Price</span>
                                <strong>$990</strong>
                            </div>
                        </div>
                        <ul class="plan-list">
                            <li>Up to 1,000 members</li>
                            <li>Up to 20 trainers</li>
                            <li>3 branches</li>
                            <li>Inventory, payroll and advanced reports enabled</li>
                            <li>Feature-limited API and ecommerce</li>
                        </ul>
                        <a href="{{ route('platform.register') }}" class="button button-primary">Choose Plan</a>
                    </article>

                    <article class="pricing-card">
                        <div class="badge">Enterprise</div>
                        <h3 style="margin-top:0.9rem;">Enterprise</h3>
                        <p class="muted">For multi-branch operators that need white-label scale.</p>
                        <div class="plan-price">
                            <div>
                                <span class="muted">Monthly Price</span>
                                <strong>$199</strong>
                            </div>
                            <div>
                                <span class="muted">Yearly Price</span>
                                <strong>$1,990</strong>
                            </div>
                        </div>
                        <ul class="plan-list">
                            <li>Unlimited members and trainers</li>
                            <li>Multiple branches</li>
                            <li>Full analytics and API access</li>
                            <li>Custom domain and white-label branding</li>
                            <li>Merchandise store and online sales</li>
                        </ul>
                        <a href="{{ route('platform.register') }}" class="button button-secondary">Choose Plan</a>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="demo">
            <div class="container split">
                <div class="demo-panel">
                    <div class="badge">Demo system</div>
                    <h2 style="margin:0.9rem 0 0;font-size:2rem;letter-spacing:-0.04em;">Book Demo, Watch Demo and Demo Login are all available from the public site.</h2>
                    <p class="muted" style="margin-top:0.9rem;">Demo Login safely creates or reuses demo gym records and routes users into the owner dashboard without touching production data.</p>
                    <div class="hero-actions" style="margin-top:1.5rem;">
                        <a href="{{ route('platform.demo') }}" class="button button-secondary">Book Demo</a>
                        <a href="{{ route('platform.demo') }}" class="button button-ghost">Watch Demo</a>
                        <a href="{{ route('platform.demo-login') }}" class="button button-primary">Demo Login</a>
                    </div>
                </div>
                <div class="info-card">
                    <h3>White-label ready</h3>
                    <p class="muted">Premium customers can own their domain, branding, logo, theme, login experience and email templates.</p>
                    <ul class="feature-list">
                        <li>Custom domain or free subdomain</li>
                        <li>Own login page and email templates</li>
                        <li>Own logo, theme and brand assets</li>
                        <li>Platform admin sees all tenant revenue and analytics</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="section" id="contact">
            <div class="container">
                <div class="section-head">
                    <div>
                        <div class="badge">Contact</div>
                        <h2 style="margin-top:0.8rem;">Talk to the team before you launch.</h2>
                    </div>
                    <p>Need help with pricing, onboarding, migration or a custom deployment? Reach out before you start your trial.</p>
                </div>

                <div class="contact-grid">
                    <div class="contact-panel">
                        <h3>Commercial support</h3>
                        <p class="muted">We support gym owners, franchise operators and internal platform teams with guided onboarding and implementation assistance.</p>
                        <div class="feature-list" style="margin-top:1rem;">
                            <li>sales@multigym.com</li>
                            <li>+1 (555) 123-4567</li>
                            <li>Monday to Friday, 9:00 AM - 6:00 PM</li>
                        </div>
                    </div>
                    <div class="contact-panel">
                        <form>
                            <input type="text" placeholder="Your name">
                            <input type="email" placeholder="Your email">
                            <textarea placeholder="Tell us about your gym or rollout"></textarea>
                            <button type="button" class="button button-primary" style="width:100%;">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <a href="#home" class="brand" style="margin-bottom:0.85rem; display:inline-flex;">
                        <div class="brand-mark">M</div>
                        <div class="brand-text">
                            <strong>MultiGym SaaS</strong>
                            <span>Commercial gym platform</span>
                        </div>
                    </a>
                    <p class="muted">A SaaS-first platform for gym onboarding, operations, subscriptions, analytics and white-label scale.</p>
                </div>
                <div>
                    <h3 style="margin-top:0;">Platform</h3>
                    <div class="footer-links">
                        <a href="{{ route('platform.register') }}">Start Free Trial</a>
                        <a href="{{ route('platform.demo') }}">Book Live Demo</a>
                        <a href="#pricing">View Pricing</a>
                    </div>
                </div>
                <div>
                    <h3 style="margin-top:0;">Access</h3>
                    <div class="footer-links">
                        <a href="{{ route('platform.login') }}">Platform Login</a>
                        <a href="{{ route('platform.demo-login') }}">Demo Login</a>
                        <a href="{{ route('platform.dashboard') }}">Owner Dashboard</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">© {{ date('Y') }} MultiGym. All rights reserved.</div>
        </div>
    </footer>
</div>
</body>
</html>

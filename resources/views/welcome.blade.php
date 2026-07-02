<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MultiGym - Transform Your Fitness Journey</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #ff6b35;
            --dark: #1a1a1a;
            --light: #f5f5f5;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .nav-bar {
            background: var(--dark);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 0.3rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-primary:hover {
            background: #e55a2b;
        }
        
        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.6rem 1.5rem;
            border-radius: 0.3rem;
            text-decoration: none;
            cursor: pointer;
            background: transparent;
            transition: all 0.3s;
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        .hero-section {
            background: linear-gradient(rgba(26, 26, 26, 0.7), rgba(26, 26, 26, 0.7)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%231a1a1a" width="1200" height="600"/></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 20px;
            text-align: center;
        }
        
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 2rem;
        }
        
        .hero-copy {
            text-align: left;
        }
        
        .hero-copy h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 1.5rem;
            padding: 1rem;
            box-shadow: 0 22px 90px rgba(0,0,0,0.35);
        }
        
        .hero-image {
            width: 100%;
            display: block;
        }
        
        .hero-image svg {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-start;
            flex-wrap: wrap;
        }
        
        .hero-content .highlight {
            color: var(--primary);
        }
        
        .hero-content p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .stats-section {
            display: flex;
            gap: 3rem;
            justify-content: center;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        section {
            padding: 80px 20px;
        }
        
        .section-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .section-header .breadcrumb {
            color: var(--primary);
            font-size: 0.9rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .feature-card {
            text-align: center;
            padding: 2rem;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }
        
        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .program-card {
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .program-card:hover {
            transform: translateY(-5px);
        }
        
        .program-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .program-content {
            padding: 1.5rem;
        }
        
        .program-content h3 {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .program-content p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .program-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }
        
        .pricing-section {
            background: var(--light);
        }
        
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .pricing-card {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            text-align: center;
            border: 2px solid #e0e0e0;
            transition: border 0.3s;
        }
        
        .pricing-card.featured {
            border-color: var(--primary);
            transform: scale(1.05);
        }
        
        .pricing-card:hover {
            border-color: var(--primary);
        }
        
        .price {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin: 1rem 0;
        }
        
        .price-period {
            color: #666;
            font-size: 0.9rem;
        }
        
        .pricing-features {
            list-style: none;
            margin: 2rem 0;
            text-align: left;
        }
        
        .pricing-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }
        
        .trainers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .trainer-card {
            text-align: center;
        }
        
        .trainer-image {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .trainer-card h3 {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .trainer-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .contact-section {
            background: var(--dark);
            color: white;
        }
        
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        
        .contact-info h3 {
            margin-bottom: 2rem;
        }
        
        .contact-item {
            margin-bottom: 2rem;
        }
        
        .contact-item strong {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 0.3rem;
            font-family: inherit;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .footer {
            background: #0d0d0d;
            color: #999;
            padding: 3rem 20px;
            border-top: 1px solid #333;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h4 {
            color: white;
            margin-bottom: 1rem;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links a {
            color: #999;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .footer-links a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        .about-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .about-text h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .about-highlights {
            list-style: none;
            margin-top: 1.5rem;
        }
        
        .about-highlights li {
            padding: 0.5rem 0;
            color: #666;
        }
        
        .about-highlights li:before {
            content: "✓ ";
            color: var(--primary);
            font-weight: bold;
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .section-header h2 {
                font-size: 1.8rem;
            }
            
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .about-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="nav-bar">
        <div class="nav-container">
            <div class="logo">M MULTIGYM</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#programs">Programs</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div style="display: flex; gap: 1rem;">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" style="color: white; text-decoration: none;">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-content">
            <div class="hero-copy">
                <span style="color: var(--primary); font-size: 0.9rem;">GET THE STRONGEST EXPERTISE</span>
                <h1>Stronger Body.<br><span class="highlight">Better Life.</span></h1>
                <p>Transform your body and mind with our world-class gym facilities, expert trainers and personalized programs.</p>
                <div class="hero-buttons">
                    <button class="btn-primary">Get Started</button>
                    <button class="btn-outline">Explore Programs</button>
                </div>
                <div class="stats-section">
                    <div class="stat">
                        <div class="stat-number">{{ $totalMembers }}+</div>
                        <div class="stat-label">Active Members</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">{{ $totalTrainers }}+</div>
                        <div class="stat-label">Expert Trainers</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">{{ $memberships->count() }}</div>
                        <div class="stat-label">Membership Plans</div>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-card">
                    <img src="{{ asset('images/hero-gym.svg') }}" alt="Gym man and gym" class="hero-image" />
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="section-container">
            <div class="section-header">
                <span class="breadcrumb">Home / About Us</span>
                <h2>About Us</h2>
            </div>
            <div class="about-content">
                <div class="about-image">💪 MULTIGYM</div>
                <div class="about-text">
                    <h3>We Help You Become<br>The <span style="color: var(--primary);">Best Version</span> Of You</h3>
                    <p>At MultiGym, we're dedicated to helping you achieve your fitness goals through state-of-the-art facilities, experienced trainers, and personalized coaching.</p>
                    <ul class="about-highlights">
                        <li>Expert & Certified Trainers</li>
                        <li>Personalized Training Programs</li>
                        <li>Supportive Community</li>
                        <li>Advanced Equipment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section style="background: var(--light);">
        <div class="section-container">
            <div class="section-header">
                <h2>Everything You Need to Achieve<br><span style="color: var(--primary);">Your Fitness Goals</span></h2>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚙️</div>
                    <h3>Modern Equipment</h3>
                    <p>Train with the latest and most advanced gym equipment and machines.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h3>Expert Trainers</h3>
                    <p>Get guidance from certified and experienced fitness trainers.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🥗</div>
                    <h3>Nutrition Plans</h3>
                    <p>Personalized diet plans to support your fitness goals.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Track Progress</h3>
                    <p>Track your progress and monitor your fitness journey with our app.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs">
        <div class="section-container">
            <div class="section-header">
                <span class="breadcrumb">Home / Programs</span>
                <h2>Our Programs</h2>
                <p style="color: #666; margin-top: 1rem;">Programs for every goal</p>
            </div>
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-image">💪</div>
                    <div class="program-content">
                        <h3>Strength Training</h3>
                        <p>Build muscle and increase your strength with our comprehensive strength training programs.</p>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-image">🏃</div>
                    <div class="program-content">
                        <h3>Weight Loss</h3>
                        <p>Achieve your ideal weight with our proven weight loss and fitness programs.</p>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-image">🤸</div>
                    <div class="program-content">
                        <h3>Cardio Fitness</h3>
                        <p>Improve your cardiovascular health and stamina with our cardio programs.</p>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-image">🥋</div>
                    <div class="program-content">
                        <h3>Martial Arts</h3>
                        <p>Learn self-defense and martial arts techniques from experienced instructors.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="pricing-section">
        <div class="section-container">
            <div class="section-header">
                <h2>Pricing Plans</h2>
                <p style="color: #666; margin-top: 1rem;">Choose the plan that's right for you</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Gold</h3>
                    <div class="price">$1000<span class="price-period">/year</span></div>
                    <ul class="pricing-features">
                        <li>✓ Gym Access</li>
                        <li>✓ Locker Facility</li>
                        <li>✓ Basic Equipment</li>
                        <li>✓ Standard Support</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none;">Get Started</a>
                </div>
                <div class="pricing-card featured">
                    <h3>Platinum</h3>
                    <div class="price">$2000<span class="price-period">/year</span></div>
                    <ul class="pricing-features">
                        <li>✓ All Gold Benefits</li>
                        <li>✓ Personal Training</li>
                        <li>✓ Nutrition Guidance</li>
                        <li>✓ Priority Booking</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none;">Get Started</a>
                </div>
                <div class="pricing-card">
                    <h3>Premium</h3>
                    <div class="price">$5000<span class="price-period">/year</span></div>
                    <ul class="pricing-features">
                        <li>✓ All Platinum Benefits</li>
                        <li>✓ Unlimited Classes</li>
                        <li>✓ VIP Support</li>
                        <li>✓ Exclusive Offers</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none;">Get Started</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trainers Section -->
    <section style="background: var(--light);">
        <div class="section-container">
            <div class="section-header">
                <span class="breadcrumb">Home / Trainers</span>
                <h2>Our Trainers</h2>
            </div>
            <h3 style="text-align: center; margin-bottom: 3rem; color: #666;">Meet Our Expert Trainers</h3>
            <div class="trainers-grid">
                @forelse($trainers as $trainer)
                    <div class="trainer-card">
                        <div class="trainer-image">👨‍🏫</div>
                        <h3>{{ $trainer->name }}</h3>
                        <p>{{ $trainer->specialization ?? 'Fitness Trainer' }}</p>
                        <div style="margin-top: 1rem; display: flex; gap: 1rem; justify-content: center;">
                            @if($trainer->email)
                                <a href="mailto:{{ $trainer->email }}" style="color: var(--primary);">✉️</a>
                            @endif
                            @if($trainer->phone)
                                <a href="tel:{{ $trainer->phone }}" style="color: var(--primary);">📞</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="trainer-card">
                        <div class="trainer-image">👨‍🏫</div>
                        <h3>Expert Trainers</h3>
                        <p>Coming Soon</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="section-container">
            <div class="section-header" style="color: white; margin-bottom: 3rem;">
                <span class="breadcrumb" style="color: var(--primary);">Home / Contact</span>
                <h2 style="color: white;">Contact Us</h2>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    @if($primaryGym)
                        <div class="contact-item">
                            <strong>📧 Email</strong>
                            <p>{{ $primaryGym->email ?? 'info@multigym.com' }}</p>
                        </div>
                        <div class="contact-item">
                            <strong>📞 Phone</strong>
                            <p>{{ $primaryGym->phone ?? '+1 (555) 123-4567' }}</p>
                        </div>
                        <div class="contact-item">
                            <strong>📍 Address</strong>
                            <p>{{ $primaryGym->address ?? 'Coming Soon' }}</p>
                        </div>
                    @else
                        <div class="contact-item">
                            <strong>📧 Email</strong>
                            <p>info@multigym.com</p>
                        </div>
                        <div class="contact-item">
                            <strong>📞 Phone</strong>
                            <p>+1 (555) 123-4567</p>
                        </div>
                        <div class="contact-item">
                            <strong>📍 Address</strong>
                            <p>123 Fitness Drive<br>New York, NY 10001</p>
                        </div>
                    @endif
                    <div class="contact-item">
                        <strong>⏰ Open Hours</strong>
                        <p>Mon - Fri: 6:00 AM - 10:00 PM<br>Sat - Sun: 8:00 AM - 8:00 PM</p>
                    </div>
                </div>
                <form>
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label>Your Email</label>
                        <input type="email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" placeholder="(555) 123-4567">
                    </div>
                    <div class="form-group">
                        <label>Your Message</label>
                        <textarea placeholder="Your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>MultiGym</h4>
                <p>Transform your fitness journey with us. Premium gym facilities and expert training at one place.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#programs">Programs</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Programs</h4>
                <ul class="footer-links">
                    <li><a href="#">Strength Training</a></li>
                    <li><a href="#">Weight Loss</a></li>
                    <li><a href="#">Cardio Fitness</a></li>
                    <li><a href="#">Martial Arts</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <ul class="footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Contact Support</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 MultiGym - All Rights Reserved</p>
        </div>
    </footer>

</body>
</html>

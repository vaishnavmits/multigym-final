@php
    use App\Models\Member;
    use App\Models\Trainer;
    use App\Models\Membership;
    $totalMembers = Member::count();
    $totalTrainers = Trainer::count();
    $membershipCount = Membership::where('status','active')->count();
@endphp

<nav class="nav-bar">
    <div class="nav-container">
        <div class="logo">M MULTIGYM</div>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#programs">Programs</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div style="display:flex; gap:1rem;">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" style="color: white; text-decoration: none;">Log in</a>
            @endauth
        </div>
    </div>
</nav>

<!-- Shared Hero -->
<section class="hero-section bg-cover" id="home" style="background: linear-gradient(180deg, rgba(26,26,26,0.8), rgba(26,26,26,0.8));">
    <div class="hero-content">
        <div class="hero-copy">
            <span style="color: var(--primary); font-size: 0.9rem;">GET THE STRONGEST EXPERTISE</span>
            <h1>Stronger Body.<br><span class="highlight">Better Life.</span></h1>
            <p>Transform your body and mind with our world-class gym facilities, expert trainers and personalized programs.</p>
            <div class="hero-buttons">
                <a href="#pricing" class="btn-primary">Join Now</a>
                <a href="#programs" class="btn-outline">Explore Programs</a>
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
                    <div class="stat-number">{{ $membershipCount }}</div>
                    <div class="stat-label">Membership Plans</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <img src="{{ asset('images/hero-gym.svg') }}" alt="Gym visual" class="hero-image" />
            </div>
        </div>
    </div>
</section>

<?php
$page_title = 'Welcome';
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #0e7490 0%, #0891b2 50%, #06b6d4 100%);
    padding: 8rem 8rem;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,101.3C1248,85,1344,75,1392,69.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

.hero-content {
    position: relative;
    z-index: 1;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.hero-subtitle {
    font-size: 1.5rem;
    color: rgba(255,255,255,0.95);
    margin-bottom: 2rem;
}

.hero-buttons .btn {
    padding: 15px 40px;
    font-size: 1.1rem;
    border-radius: 50px;
    margin: 0 10px;
    transition: all 0.3s ease;
}

.btn-hero-primary {
    background: white;
    color: #0891b2;
    border: none;
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    color: #0891b2 !important;
    background: white !important;
}

.btn-hero-outline {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-hero-outline:hover {
    background: white !important;
    color: #0891b2 !important;
    transform: translateY(-3px);
}

/* Features Section */
.features-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.feature-card {
    background: white;
    border-radius: 15px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 2rem;
    color: white;
}

.feature-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: #2d3748;
}

.feature-desc {
    color: #64748b;
    line-height: 1.7;
}

/* Quick Access Section */
.quick-access-section {
    padding: 80px 0;
    background: white;
}

.access-card {
    background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
    border-radius: 20px;
    padding: 50px;
    color: white;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.access-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    transition: all 0.5s ease;
}

.access-card:hover::before {
    transform: scale(1.2);
}

.access-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(8, 145, 178, 0.4);
}

.access-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.access-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.access-desc {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 25px;
}

.access-btn {
    background: white;
    color: #0891b2;
    border: none;
    padding: 12px 35px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.access-card:hover .access-btn {
    transform: scale(1.05);
}

/* Stats Section */
.stats-section {
    background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
    padding: 60px 0;
    color: white;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* CTA Section */
.cta-section {
    padding: 100px 0;
    background: #f8f9fa;
    text-align: center;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 20px;
}

.cta-subtitle {
    font-size: 1.2rem;
    color: #718096;
    margin-bottom: 40px;
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-content">
                <h1 class="hero-title">Plan Your Perfect Trip to Pakistan</h1>
                <p class="hero-subtitle">Discover amazing destinations, find the best hotels, and plan your journey with ease</p>
                <div class="hero-buttons">
                    <a href="<?php echo APP_URL; ?>/index.php?page=register" class="btn btn-hero-primary">
                        <i class="fas fa-rocket me-2"></i> Get Started Free
                    </a>
                    <a href="<?php echo APP_URL; ?>/index.php?page=login" class="btn btn-hero-outline">
                        <i class="fas fa-sign-in-alt me-2"></i> Sign In
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div style="text-align: center;">
                    <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0f/5e/84/76/count-the-jeeps-on-lake.jpg?w=2400&h=-1&s=1" 
                         alt="Beautiful Pakistan Travel" 
                         style="width: 400px; height: 400px; object-fit: cover; border-radius: 50%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 8px solid rgba(255,255,255,0.2);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Everything You Need for Your Trip</h2>
            <p class="lead text-muted">Powerful features to make trip planning effortless</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 class="feature-title">Trip Planning</h3>
                    <p class="feature-desc">Create detailed itineraries with day-by-day activities and schedules</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h3 class="feature-title">Expense Tracking</h3>
                    <p class="feature-desc">Track your spending and split costs with travel companions</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                    <h3 class="feature-title">Hotel Finder</h3>
                    <p class="feature-desc">Browse curated hotels across major Pakistani cities</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <h3 class="feature-title">Transport Info</h3>
                    <p class="feature-desc">Find the best transport options for your journey</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Access Section -->
<section class="quick-access-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Explore Without Signing Up</h2>
            <p class="lead text-muted">Browse hotels and transport options instantly</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="access-card" onclick="window.location.href='<?php echo APP_URL; ?>/index.php?page=hotels'">
                    <div class="access-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                    <h3 class="access-title">Browse Hotels</h3>
                    <p class="access-desc">Discover accommodations in Islamabad, Lahore, Karachi, Murree & more</p>
                    <button class="access-btn">
                        View Hotels <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="access-card" onclick="window.location.href='<?php echo APP_URL; ?>/index.php?page=transport'">
                    <div class="access-icon">
                        <i class="fas fa-bus-alt"></i>
                    </div>
                    <h3 class="access-title">Transport Options</h3>
                    <p class="access-desc">Find buses, trains, flights & more for your journey across Pakistan</p>
                    <button class="access-btn">
                        View Transport <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number">13+</div>
                    <div class="stat-label">Hotels Listed</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number">14+</div>
                    <div class="stat-label">Transport Options</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Major Cities</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Free to Use</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Start Planning?</h2>
        <p class="cta-subtitle">Join thousands of travelers organizing their perfect Pakistani adventure</p>
        <a href="<?php echo APP_URL; ?>/index.php?page=register" class="btn btn-hero-primary btn-lg">
            <i class="fas fa-user-plus me-2"></i> Create Free Account
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

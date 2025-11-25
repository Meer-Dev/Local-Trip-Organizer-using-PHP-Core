<?php
$page_title = 'Welcome';
require_once __DIR__ . '/includes/header.php';
?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4 animate-fade-in">
                    Plan Your Perfect
                    <span class="text-primary">Local Trip</span>
                </h1>
                <p class="lead mb-4 text-muted">
                    Organize domestic travel with ease. Create itineraries, track expenses, split costs with friends, and discover amazing destinations across Pakistan.
                </p>
                <div class="d-flex gap-3">
                    <a href="<?php echo APP_URL; ?>/index.php?page=register" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-rocket me-2"></i> Get Started Free
                    </a>
                    <a href="<?php echo APP_URL; ?>/index.php?page=login" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <img src="<?php echo APP_URL; ?>/assets/images/hero-travel.svg" alt="Travel Planning" class="img-fluid animate-float" onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Everything You Need for Trip Planning</h2>
            <p class="lead text-muted">Powerful features to make your travel planning effortless</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-route fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Smart Itinerary Planning</h4>
                        <p class="text-muted">Build day-by-day schedules with places to visit, activities, and time management.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-wallet fa-3x text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Expense Tracking</h4>
                        <p class="text-muted">Track all trip expenses by category and stay within your budget with visual analytics.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-users fa-3x text-info"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Expense Splitting</h4>
                        <p class="text-muted">Easily split costs among group members and track who owes what.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-map-marked-alt fa-3x text-danger"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Google Maps Integration</h4>
                        <p class="text-muted">Visualize your route, calculate distances, and find the best paths between destinations.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-star fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">City Recommendations</h4>
                        <p class="text-muted">Discover popular attractions, restaurants, and hotels in your destination city.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-file-pdf fa-3x text-secondary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Trip Sharing</h4>
                        <p class="text-muted">Share your itinerary via email, WhatsApp, or download as PDF for offline access.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cta-section py-5">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Ready to Start Planning?</h2>
        <p class="lead mb-4">Join thousands of travelers organizing their perfect trips</p>
        <a href="<?php echo APP_URL; ?>/index.php?page=register" class="btn btn-primary btn-lg px-5">
            Create Free Account <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

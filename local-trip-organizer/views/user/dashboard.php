<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white border-0 shadow">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">Welcome back, <?php echo $_SESSION['user_name']; ?>! 👋</h2>
                    <p class="mb-0 opacity-75">Plan your next adventure and track your travel expenses</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Trips</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['total_trips'] ?? 0; ?></h3>
                        </div>
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-suitcase"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Completed</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['completed_trips'] ?? 0; ?></h3>
                        </div>
                        <div class="stat-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Ongoing</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['ongoing_trips'] ?? 0; ?></h3>
                        </div>
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Expenses</p>
                            <h3 class="fw-bold mb-0"><?php echo formatCurrency($stats['total_expenses'] ?? 0); ?></h3>
                        </div>
                        <div class="stat-icon bg-danger">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Quick Actions</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?php echo APP_URL; ?>/index.php?page=create_trip" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i> New Trip
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Trips Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">My Trips</h5>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($trips)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-suitcase fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No trips yet</h5>
                            <p class="text-muted">Start planning your first trip!</p>
                            <a href="<?php echo APP_URL; ?>/index.php?page=create_trip" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i> Create Your First Trip
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($trips as $trip): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card trip-card border-0 shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($trip['title']); ?></h6>
                                                <span class="badge bg-<?php echo $trip['status'] === 'completed' ? 'success' : ($trip['status'] === 'ongoing' ? 'warning' : 'info'); ?>">
                                                    <?php echo ucfirst($trip['status']); ?>
                                                </span>
                                            </div>
                                            <p class="text-muted small mb-2">
                                                <i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($trip['city']); ?>
                                            </p>
                                            <p class="text-muted small mb-2">
                                                <i class="fas fa-calendar me-1"></i> 
                                                <?php echo formatDate($trip['start_date'], 'd M'); ?> - <?php echo formatDate($trip['end_date'], 'd M, Y'); ?>
                                            </p>
                                            <p class="text-muted small mb-3">
                                                <i class="fas fa-wallet me-1"></i> Budget: <?php echo formatCurrency($trip['budget']); ?>
                                            </p>
                                            <a href="<?php echo APP_URL; ?>/index.php?page=view_trip&id=<?php echo $trip['id']; ?>" class="btn btn-sm btn-outline-primary w-100">
                                                <i class="fas fa-eye me-1"></i> View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

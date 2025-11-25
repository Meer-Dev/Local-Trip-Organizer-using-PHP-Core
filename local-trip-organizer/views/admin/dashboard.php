<?php
$page_title = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin Dashboard</h2>
            <p class="text-muted">System overview and analytics</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Users</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['total_users']; ?></h3>
                        </div>
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-users"></i>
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
                            <p class="text-muted mb-1 small">Total Trips</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['total_trips']; ?></h3>
                        </div>
                        <div class="stat-icon bg-success">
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
                            <p class="text-muted mb-1 small">Active Trips</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['active_trips']; ?></h3>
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
                            <p class="text-muted mb-1 small">Completed</p>
                            <h3 class="fw-bold mb-0"><?php echo $stats['completed_trips']; ?></h3>
                        </div>
                        <div class="stat-icon bg-info">
                            <i class="fas fa-check-circle"></i>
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
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin_users" class="btn btn-primary">
                            <i class="fas fa-users me-2"></i> Manage Users
                        </a>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin_trips" class="btn btn-success">
                            <i class="fas fa-suitcase me-2"></i> View All Trips
                        </a>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin_recommendations" class="btn btn-info">
                            <i class="fas fa-star me-2"></i> Manage Recommendations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Popular Cities -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Popular Destinations</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($popular_cities)): ?>
                        <p class="text-muted text-center py-3">No data available</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($popular_cities as $city => $count): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        <span class="fw-semibold"><?php echo htmlspecialchars($city); ?></span>
                                    </div>
                                    <span class="badge bg-primary rounded-pill"><?php echo $count; ?> trips</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recent Trips -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Recent Trips</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_trips)): ?>
                        <p class="text-muted text-center py-3">No trips yet</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recent_trips as $trip): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-semibold mb-1"><?php echo htmlspecialchars($trip['title']); ?></h6>
                                            <p class="text-muted small mb-0">
                                                <?php echo htmlspecialchars($trip['user_name']); ?> • 
                                                <?php echo htmlspecialchars($trip['city']); ?> • 
                                                <?php echo formatDate($trip['start_date'], 'd M'); ?>
                                            </p>
                                        </div>
                                        <span class="badge bg-<?php echo $trip['status'] === 'completed' ? 'success' : ($trip['status'] === 'ongoing' ? 'warning' : 'info'); ?>">
                                            <?php echo ucfirst($trip['status']); ?>
                                        </span>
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

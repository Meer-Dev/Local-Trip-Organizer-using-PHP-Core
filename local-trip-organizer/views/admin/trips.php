<?php
$page_title = 'Trip Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-suitcase text-primary me-2"></i>
                    All Trips
                </h4>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin_dashboard" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($trips)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-suitcase fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No trips found</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>City</th>
                                <th>User</th>
                                <th>Dates</th>
                                <th>Budget</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trips as $trip): ?>
                                <tr>
                                    <td><?php echo $trip['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($trip['title']); ?></strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                        <?php echo htmlspecialchars($trip['city']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($trip['user_name'] ?? 'Unknown'); ?></td>
                                    <td>
                                        <small>
                                            <?php echo formatDate($trip['start_date']); ?><br>
                                            to <?php echo formatDate($trip['end_date']); ?>
                                        </small>
                                    </td>
                                    <td><?php echo formatCurrency($trip['budget']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $trip['status'] === 'completed' ? 'success' : 
                                                ($trip['status'] === 'ongoing' ? 'warning' : 
                                                ($trip['status'] === 'cancelled' ? 'danger' : 'info')); 
                                        ?>">
                                            <?php echo ucfirst($trip['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($trip['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="alert alert-info mb-0">
                                <strong>Total Trips:</strong> <?php echo count($trips); ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-warning mb-0">
                                <strong>Ongoing:</strong> <?php echo count(array_filter($trips, fn($t) => $t['status'] === 'ongoing')); ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-success mb-0">
                                <strong>Completed:</strong> <?php echo count(array_filter($trips, fn($t) => $t['status'] === 'completed')); ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-secondary mb-0">
                                <strong>Planning:</strong> <?php echo count(array_filter($trips, fn($t) => $t['status'] === 'planning')); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

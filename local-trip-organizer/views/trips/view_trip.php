<?php
$page_title = $trip['title'];
$include_maps = true;
require_once __DIR__ . '/../includes/header.php';

$days = daysBetween($trip['start_date'], $trip['end_date']);
?>

<div class="container py-4">
    <!-- Trip Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($trip['title']); ?></h2>
                    <div class="d-flex gap-3 flex-wrap">
                        <span class="text-muted">
                            <i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($trip['city']); ?>
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-calendar me-1"></i> 
                            <?php echo formatDate($trip['start_date']); ?> - <?php echo formatDate($trip['end_date']); ?>
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-clock me-1"></i> <?php echo $days; ?> days
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-<?php echo $trip['status'] === 'completed' ? 'success' : ($trip['status'] === 'ongoing' ? 'warning' : 'info'); ?> px-3 py-2">
                        <?php echo ucfirst($trip['status']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-primary mb-1"><?php echo formatCurrency($trip['budget']); ?></h4>
                    <p class="text-muted small mb-0">Budget</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-danger mb-1"><?php echo formatCurrency($total_expenses); ?></h4>
                    <p class="text-muted small mb-0">Total Expenses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-success mb-1"><?php echo formatCurrency($trip['budget'] - $total_expenses); ?></h4>
                    <p class="text-muted small mb-0">Remaining</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-info mb-1"><?php echo count($itinerary); ?></h4>
                    <p class="text-muted small mb-0">Activities</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?php echo APP_URL; ?>/index.php?page=itinerary&trip_id=<?php echo $trip['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-route me-2"></i> Manage Itinerary
                </a>
                <a href="<?php echo APP_URL; ?>/index.php?page=expenses&trip_id=<?php echo $trip['id']; ?>" class="btn btn-success">
                    <i class="fas fa-wallet me-2"></i> Track Expenses
                </a>
                <a href="<?php echo APP_URL; ?>/index.php?page=edit_trip&id=<?php echo $trip['id']; ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-edit me-2"></i> Edit Trip
                </a>
                <button class="btn btn-outline-danger" onclick="if(confirm('Delete this trip?')) window.location='<?php echo APP_URL; ?>/index.php?page=delete_trip&id=<?php echo $trip['id']; ?>'">
                    <i class="fas fa-trash me-2"></i> Delete
                </button>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Itinerary Overview -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Itinerary Overview</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($itinerary)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-route fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No itinerary items yet</p>
                            <a href="<?php echo APP_URL; ?>/index.php?page=itinerary&trip_id=<?php echo $trip['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add Activities
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($itinerary as $day => $activities): ?>
                            <div class="mb-4">
                                <h6 class="fw-bold text-primary mb-3">Day <?php echo $day; ?></h6>
                                <?php foreach ($activities as $activity): ?>
                                    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                                        <div class="flex-shrink-0">
                                            <div class="activity-icon">
                                                <i class="fas fa-map-marker-alt text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?php echo htmlspecialchars($activity['place_name']); ?></h6>
                                            <?php if ($activity['start_time']): ?>
                                                <p class="text-muted small mb-1">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?php echo date('g:i A', strtotime($activity['start_time'])); ?>
                                                    <?php if ($activity['end_time']): ?>
                                                        - <?php echo date('g:i A', strtotime($activity['end_time'])); ?>
                                                    <?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                            <?php if ($activity['description']): ?>
                                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($activity['description']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Expense Summary -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Expense Summary</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($expense_summary)): ?>
                        <p class="text-muted text-center py-3">No expenses recorded</p>
                    <?php else: ?>
                        <?php foreach ($expense_summary as $category): ?>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas <?php echo getCategoryIcon($category['category']); ?> me-2" style="color: <?php echo getCategoryColor($category['category']); ?>"></i>
                                    <span class="fw-semibold"><?php echo ucfirst($category['category']); ?></span>
                                </div>
                                <span class="fw-bold"><?php echo formatCurrency($category['total']); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary"><?php echo formatCurrency($total_expenses); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($trip['description']): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($trip['description'])); ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

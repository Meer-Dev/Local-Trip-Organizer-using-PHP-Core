<?php
$page_title = 'Recommendations Management';
$include_maps = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Recommendations List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">
                            <i class="fas fa-star text-primary me-2"></i>
                            City Recommendations
                        </h4>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin_dashboard" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($recommendations)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-star fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No recommendations yet</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>City</th>
                                        <th>Place</th>
                                        <th>Category</th>
                                        <th>Rating</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recommendations as $rec): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                                <strong><?php echo htmlspecialchars($rec['city']); ?></strong>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($rec['place_name']); ?>
                                                <?php if ($rec['description']): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars(substr($rec['description'], 0, 50)) . '...'; ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary"><?php echo ucfirst($rec['category']); ?></span>
                                            </td>
                                            <td>
                                                <?php if ($rec['rating'] > 0): ?>
                                                    <i class="fas fa-star text-warning"></i>
                                                    <?php echo number_format($rec['rating'], 1); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($rec['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="if(confirm('Delete this recommendation?')) window.location='<?php echo APP_URL; ?>/index.php?page=admin_delete_recommendation&id=<?php echo $rec['id']; ?>'">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Total Recommendations:</strong> <?php echo count($recommendations); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Add Recommendation Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-plus-circle text-success me-2"></i>
                        Add Recommendation
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo APP_URL; ?>/index.php?page=admin_add_recommendation" method="POST">
                        <div class="mb-3">
                            <label class="form-label">City *</label>
                            <input type="text" class="form-control" name="city" required placeholder="e.g., Lahore">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Place Name *</label>
                            <input type="text" class="form-control" name="place_name" required placeholder="e.g., Badshahi Mosque">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category" required>
                                <option value="">Select Category</option>
                                <option value="attraction">Attraction</option>
                                <option value="restaurant">Restaurant</option>
                                <option value="hotel">Hotel</option>
                                <option value="shopping">Shopping</option>
                                <option value="transport">Transport</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Brief description..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Full address">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Latitude</label>
                                <input type="number" class="form-control" name="latitude" step="0.00000001" placeholder="31.5925">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Longitude</label>
                                <input type="number" class="form-control" name="longitude" step="0.00000001" placeholder="74.3095">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating (0-5)</label>
                            <input type="number" class="form-control" name="rating" min="0" max="5" step="0.1" placeholder="4.5">
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i> Add Recommendation
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

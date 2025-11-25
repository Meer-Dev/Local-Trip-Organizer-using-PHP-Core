<?php
$page_title = 'Edit Trip';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow">
                <div class="card-header bg-white border-0 py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>
                        Edit Trip
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo APP_URL; ?>/index.php?page=edit_trip&action=submit" method="POST">
                        <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label fw-semibold">Trip Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required 
                                       value="<?php echo htmlspecialchars($trip['title']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label fw-semibold">Destination City *</label>
                                <input type="text" class="form-control" id="city" name="city" required 
                                       value="<?php echo htmlspecialchars($trip['city']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="budget" class="form-label fw-semibold">Budget (PKR)</label>
                                <input type="number" class="form-control" id="budget" name="budget" step="0.01" 
                                       value="<?php echo $trip['budget']; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label fw-semibold">Start Date *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required 
                                       value="<?php echo $trip['start_date']; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label fw-semibold">End Date *</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required 
                                       value="<?php echo $trip['end_date']; ?>">
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="planning" <?php echo $trip['status'] === 'planning' ? 'selected' : ''; ?>>Planning</option>
                                    <option value="ongoing" <?php echo $trip['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                    <option value="completed" <?php echo $trip['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $trip['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            
                            <div class="col-md-12 mb-4">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($trip['description'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                            <a href="<?php echo APP_URL; ?>/index.php?page=view_trip&id=<?php echo $trip['id']; ?>" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update end date minimum when start date changes
document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
});

// Set initial minimum for end date
document.getElementById('end_date').min = document.getElementById('start_date').value;
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

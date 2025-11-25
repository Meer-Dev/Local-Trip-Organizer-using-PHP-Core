<?php
$page_title = 'Create Trip';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow">
                <div class="card-header bg-white border-0 py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-plus-circle text-primary me-2"></i>
                        Create New Trip
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo APP_URL; ?>/index.php?page=create_trip&action=submit" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label fw-semibold">Trip Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required placeholder="e.g., Summer Vacation to Murree">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label fw-semibold">Destination City *</label>
                                <input type="text" class="form-control" id="city" name="city" required placeholder="e.g., Lahore, Karachi, Islamabad">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="budget" class="form-label fw-semibold">Budget (PKR)</label>
                                <input type="number" class="form-control" id="budget" name="budget" step="0.01" placeholder="50000">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label fw-semibold">Start Date *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label fw-semibold">End Date *</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required>
                            </div>
                            
                            <div class="col-md-12 mb-4">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Add notes about your trip..."></textarea>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Create Trip
                            </button>
                            <a href="<?php echo APP_URL; ?>/index.php?page=dashboard" class="btn btn-outline-secondary px-4">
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
// Set minimum date to today
document.getElementById('start_date').min = new Date().toISOString().split('T')[0];
document.getElementById('end_date').min = new Date().toISOString().split('T')[0];

// Update end date minimum when start date changes
document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
$page_title = 'Transport Options';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../models/Transport.php';

$transportModel = new Transport();

// Get filter parameters
$filter_city = $_GET['city'] ?? '';
$filter_type = $_GET['type'] ?? '';

// Get transport based on filters
if ($filter_city || $filter_type) {
    $transport_options = $transportModel->search($filter_city, $filter_type);
} else {
    $transport_options = $transportModel->getAll();
}

// Get available cities
$cities = $transportModel->getCities();

// Group by type
$transport_by_type = [];
foreach ($transport_options as $option) {
    $transport_by_type[$option['type']][] = $option;
}

// Transport type icons
function getTransportIcon($type) {
    $icons = [
        'bus' => 'fa-bus',
        'train' => 'fa-train',
        'taxi' => 'fa-taxi',
        'rental' => 'fa-car',
        'airline' => 'fa-plane',
        'other' => 'fa-route'
    ];
    return $icons[$type] ?? 'fa-route';
}
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">
                <i class="fas fa-bus text-primary me-2"></i>
                Transport Options
            </h2>
            <p class="text-muted">Find the best way to reach your destination</p>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="page" value="transport">
                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <select name="city" class="form-select">
                        <option value="">All Cities</option>
                        <?php foreach ($cities as $city): ?>
                            <option value="<?php echo $city; ?>" <?php echo $filter_city === $city ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($city); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Transport Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="bus" <?php echo $filter_type === 'bus' ? 'selected' : ''; ?>>Bus</option>
                        <option value="train" <?php echo $filter_type === 'train' ? 'selected' : ''; ?>>Train</option>
                        <option value="taxi" <?php echo $filter_type === 'taxi' ? 'selected' : ''; ?>>Taxi/Ride</option>
                        <option value="rental" <?php echo $filter_type === 'rental' ? 'selected' : ''; ?>>Car Rental</option>
                        <option value="airline" <?php echo $filter_type === 'airline' ? 'selected' : ''; ?>>Airline</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i> Search
                    </button>
                    <a href="?page=transport" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Transport Options List -->
    <?php if (empty($transport_options)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No transport options found matching your criteria.
        </div>
    <?php else: ?>
        <?php foreach ($transport_by_type as $type => $options): ?>
            <div class="mb-4">
                <h4 class="mb-3">
                    <i class="fas <?php echo getTransportIcon($type); ?> text-primary me-2"></i>
                    <?php echo ucfirst($type); ?>
                </h4>
                
                <div class="row">
                    <?php foreach ($options as $option): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($option['name']); ?></h5>
                                    
                                    <?php if ($option['rating'] > 0): ?>
                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $option['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                            <span class="text-muted ms-1">(<?php echo $option['rating']; ?>)</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['route']): ?>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-route me-1"></i>
                                            <strong>Route:</strong> <?php echo htmlspecialchars($option['route']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['price_range']): ?>
                                        <p class="text-success fw-bold mb-2">
                                            <i class="fas fa-tag me-1"></i>
                                            <?php echo htmlspecialchars($option['price_range']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['duration']): ?>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-clock me-1"></i>
                                            <strong>Duration:</strong> <?php echo htmlspecialchars($option['duration']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['schedule']): ?>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            <strong>Schedule:</strong> <?php echo htmlspecialchars($option['schedule']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['description']): ?>
                                        <p class="card-text small text-muted">
                                            <?php echo htmlspecialchars(substr($option['description'], 0, 100)) . (strlen($option['description']) > 100 ? '...' : ''); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($option['contact']): ?>
                                        <div class="mt-3">
                                            <small class="text-primary">
                                                <i class="fas fa-phone me-1"></i>
                                                <?php echo htmlspecialchars($option['contact']); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

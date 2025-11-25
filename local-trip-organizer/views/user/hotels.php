<?php
$page_title = 'Hotels & Accommodation';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../models/Hotel.php';

$hotelModel = new Hotel();

// Get filter parameters
$filter_city = $_GET['city'] ?? '';
$filter_category = $_GET['category'] ?? '';

// Get hotels based on filters
if ($filter_city || $filter_category) {
    $hotels = $hotelModel->search($filter_city, $filter_category);
} else {
    $hotels = $hotelModel->getAll();
}

// Get available cities
$cities = $hotelModel->getCities();

// Group hotels by city
$hotels_by_city = [];
foreach ($hotels as $hotel) {
    $hotels_by_city[$hotel['city']][] = $hotel;
}
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">
                <i class="fas fa-hotel text-primary me-2"></i>
                Hotels & Accommodation
            </h2>
            <p class="text-muted">Find the perfect place to stay for your trip</p>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="page" value="hotels">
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
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <option value="budget" <?php echo $filter_category === 'budget' ? 'selected' : ''; ?>>Budget</option>
                        <option value="mid-range" <?php echo $filter_category === 'mid-range' ? 'selected' : ''; ?>>Mid-Range</option>
                        <option value="luxury" <?php echo $filter_category === 'luxury' ? 'selected' : ''; ?>>Luxury</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i> Search
                    </button>
                    <a href="?page=hotels" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Hotels List -->
    <?php if (empty($hotels)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No hotels found matching your criteria.
        </div>
    <?php else: ?>
        <?php foreach ($hotels_by_city as $city => $city_hotels): ?>
            <div class="mb-4">
                <h4 class="mb-3">
                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                    <?php echo htmlspecialchars($city); ?>
                </h4>
                
                <div class="row">
                    <?php foreach ($city_hotels as $hotel): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($hotel['name']); ?></h5>
                                        <span class="badge bg-<?php echo $hotel['category'] === 'luxury' ? 'warning' : ($hotel['category'] === 'mid-range' ? 'info' : 'secondary'); ?>">
                                            <?php echo ucfirst($hotel['category']); ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($hotel['rating'] > 0): ?>
                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $hotel['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                            <span class="text-muted ms-1">(<?php echo $hotel['rating']; ?>)</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($hotel['address']): ?>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            <?php echo htmlspecialchars($hotel['address']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($hotel['price_range']): ?>
                                        <p class="text-primary fw-bold mb-2">
                                            <i class="fas fa-tag me-1"></i>
                                            <?php echo htmlspecialchars($hotel['price_range']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($hotel['amenities']): ?>
                                        <div class="mb-2">
                                            <small class="text-muted">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <?php 
                                                $amenities = explode(',', $hotel['amenities']);
                                                echo htmlspecialchars(implode(' • ', array_slice($amenities, 0, 3)));
                                                if (count($amenities) > 3) echo ' +' . (count($amenities) - 3);
                                                ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($hotel['description']): ?>
                                        <p class="card-text small text-muted">
                                            <?php echo htmlspecialchars(substr($hotel['description'], 0, 100)) . (strlen($hotel['description']) > 100 ? '...' : ''); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="mt-3 d-flex gap-2">
                                        <?php if ($hotel['phone']): ?>
                                            <a href="tel:<?php echo $hotel['phone']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-phone"></i> Call
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($hotel['website']): ?>
                                            <a href="<?php echo htmlspecialchars($hotel['website']); ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-globe"></i> Website
                                            </a>
                                        <?php endif; ?>
                                    </div>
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

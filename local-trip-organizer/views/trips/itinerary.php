<?php
$page_title = 'Itinerary Planner - ' . $trip['title'];
$include_maps = true;
require_once __DIR__ . '/../includes/header.php';

$days = daysBetween($trip['start_date'], $trip['end_date']);
?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Left Panel - Itinerary List -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-route text-primary me-2"></i>
                            <?php echo htmlspecialchars($trip['title']); ?>
                        </h5>
                        <a href="<?php echo APP_URL; ?>/index.php?page=view_trip&id=<?php echo $trip['id']; ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                    <div class="text-muted small mt-2">
                        <i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($trip['city']); ?>
                        <span class="mx-2">|</span>
                        <i class="fas fa-calendar me-1"></i> <?php echo formatDate($trip['start_date']); ?> - <?php echo formatDate($trip['end_date']); ?>
                    </div>
                </div>
                <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
                    <!-- Day Tabs -->
                    <ul class="nav nav-pills mb-3" id="dayTabs" role="tablist">
                        <?php for ($i = 1; $i <= $days; $i++): ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $i === 1 ? 'active' : ''; ?>" 
                                        id="day<?php echo $i; ?>-tab" 
                                        data-bs-toggle="pill" 
                                        data-bs-target="#day<?php echo $i; ?>" 
                                        type="button" 
                                        role="tab">
                                    Day <?php echo $i; ?>
                                </button>
                            </li>
                        <?php endfor; ?>
                    </ul>

                    <!-- Day Content -->
                    <div class="tab-content" id="dayTabsContent">
                        <?php for ($day = 1; $day <= $days; $day++): ?>
                            <div class="tab-pane fade <?php echo $day === 1 ? 'show active' : ''; ?>" 
                                 id="day<?php echo $day; ?>" 
                                 role="tabpanel">
                                
                                <button class="btn btn-primary btn-sm w-100 mb-3" onclick="showAddActivityModal(<?php echo $day; ?>)">
                                    <i class="fas fa-plus me-2"></i> Add Activity
                                </button>

                                <div id="activities-day-<?php echo $day; ?>">
                                    <?php if (isset($itinerary[$day])): ?>
                                        <?php foreach ($itinerary[$day] as $activity): ?>
                                            <div class="activity-item card mb-2" data-id="<?php echo $activity['id']; ?>">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start">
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
                                                            <?php if ($activity['place_address']): ?>
                                                                <p class="text-muted small mb-1">
                                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                                    <?php echo htmlspecialchars($activity['place_address']); ?>
                                                                </p>
                                                            <?php endif; ?>
                                                            <span class="badge bg-secondary"><?php echo ucfirst($activity['category']); ?></span>
                                                        </div>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-danger" onclick="deleteActivity(<?php echo $activity['id']; ?>)">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                                            <p>No activities planned for this day</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Map and Search -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-map text-primary me-2"></i>
                        Map & Location Search
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Search Box -->
                    <div class="mb-3">
                        <input type="text" id="searchBox" class="form-control" placeholder="Search for places in <?php echo htmlspecialchars($trip['city']); ?>...">
                    </div>

                    <!-- Map -->
                    <div id="map" style="height: 60vh; border-radius: 8px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Activity Modal -->
<div class="modal fade" id="addActivityModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Activity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addActivityForm">
                    <input type="hidden" id="trip_id" name="trip_id" value="<?php echo $trip['id']; ?>">
                    <input type="hidden" id="day_number" name="day_number">
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">
                    <input type="hidden" id="activity_date" name="activity_date">

                    <div class="mb-3">
                        <label class="form-label">Place Name *</label>
                        <input type="text" class="form-control" id="place_name" name="place_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" id="place_address" name="place_address">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time" name="start_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time" name="end_time">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="attraction">Attraction</option>
                            <option value="restaurant">Restaurant</option>
                            <option value="hotel">Hotel</option>
                            <option value="transport">Transport</option>
                            <option value="shopping">Shopping</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveActivity()">Save Activity</button>
            </div>
        </div>
    </div>
</div>

<script>
let map, searchBox, markers = [];
const tripCity = '<?php echo addslashes($trip['city']); ?>';
const tripStartDate = '<?php echo $trip['start_date']; ?>';

// Initialize map
function initMap() {
    // Default to Pakistan center
    const center = { lat: 30.3753, lng: 69.3451 };
    
    map = new google.maps.Map(document.getElementById('map'), {
        center: center,
        zoom: 6
    });

    // Geocode the city
    const geocoder = new google.maps.Geocoder();
    geocoder.geocode({ address: tripCity + ', Pakistan' }, (results, status) => {
        if (status === 'OK') {
            map.setCenter(results[0].geometry.location);
            map.setZoom(12);
        }
    });

    // Setup search box
    const input = document.getElementById('searchBox');
    searchBox = new google.maps.places.SearchBox(input);

    map.addListener('bounds_changed', () => {
        searchBox.setBounds(map.getBounds());
    });

    searchBox.addListener('places_changed', () => {
        const places = searchBox.getPlaces();
        if (places.length === 0) return;

        // Clear markers
        markers.forEach(marker => marker.setMap(null));
        markers = [];

        const bounds = new google.maps.LatLngBounds();
        places.forEach(place => {
            if (!place.geometry || !place.geometry.location) return;

            const marker = new google.maps.Marker({
                map: map,
                title: place.name,
                position: place.geometry.location
            });

            marker.addListener('click', () => {
                document.getElementById('place_name').value = place.name;
                document.getElementById('place_address').value = place.formatted_address || '';
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            });

            markers.push(marker);

            if (place.geometry.viewport) {
                bounds.union(place.geometry.viewport);
            } else {
                bounds.extend(place.geometry.location);
            }
        });
        map.fitBounds(bounds);
    });
}

function showAddActivityModal(day) {
    document.getElementById('day_number').value = day;
    
    // Calculate activity date
    const startDate = new Date(tripStartDate);
    const activityDate = new Date(startDate);
    activityDate.setDate(startDate.getDate() + (day - 1));
    document.getElementById('activity_date').value = activityDate.toISOString().split('T')[0];
    
    // Reset form
    document.getElementById('addActivityForm').reset();
    document.getElementById('trip_id').value = <?php echo $trip['id']; ?>;
    document.getElementById('day_number').value = day;
    
    new bootstrap.Modal(document.getElementById('addActivityModal')).show();
}

function saveActivity() {
    const formData = new FormData(document.getElementById('addActivityForm'));
    
    fetch('<?php echo APP_URL; ?>/index.php?page=itinerary&action=add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to add activity');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function deleteActivity(id) {
    if (!confirm('Delete this activity?')) return;
    
    fetch(`<?php echo APP_URL; ?>/index.php?page=itinerary&action=delete&id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to delete activity');
        }
    });
}
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&libraries=places&callback=initMap" async defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

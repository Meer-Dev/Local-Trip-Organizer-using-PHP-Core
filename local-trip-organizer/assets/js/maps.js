/**
 * Google Maps Integration
 * Handles map display, location search, and route planning
 */

let map;
let markers = [];
let directionsService;
let directionsRenderer;

// Initialize Google Map
function initMap(lat = 30.3753, lng = 69.3451, zoom = 5) {
    // Default center: Pakistan
    const center = { lat: lat, lng: lng };

    map = new google.maps.Map(document.getElementById('map'), {
        zoom: zoom,
        center: center,
        styles: [
            {
                featureType: 'poi',
                elementType: 'labels',
                stylers: [{ visibility: 'off' }]
            }
        ]
    });

    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({
        map: map,
        suppressMarkers: false
    });
}

// Add marker to map
function addMarker(lat, lng, title, info = '') {
    const marker = new google.maps.Marker({
        position: { lat: lat, lng: lng },
        map: map,
        title: title,
        animation: google.maps.Animation.DROP
    });

    if (info) {
        const infoWindow = new google.maps.InfoWindow({
            content: `<div class="p-2"><strong>${title}</strong><br>${info}</div>`
        });

        marker.addListener('click', () => {
            infoWindow.open(map, marker);
        });
    }

    markers.push(marker);
    return marker;
}

// Clear all markers
function clearMarkers() {
    markers.forEach(marker => marker.setMap(null));
    markers = [];
}

// Plot itinerary on map
function plotItinerary(locations) {
    clearMarkers();

    if (locations.length === 0) return;

    const bounds = new google.maps.LatLngBounds();

    locations.forEach((location, index) => {
        const marker = addMarker(
            parseFloat(location.latitude),
            parseFloat(location.longitude),
            location.place_name,
            `Day ${location.day_number || index + 1}`
        );

        bounds.extend(marker.getPosition());
    });

    map.fitBounds(bounds);

    // Draw route if multiple locations
    if (locations.length > 1) {
        calculateRoute(locations);
    }
}

// Calculate and display route
function calculateRoute(locations) {
    if (locations.length < 2) return;

    const waypoints = locations.slice(1, -1).map(loc => ({
        location: new google.maps.LatLng(
            parseFloat(loc.latitude),
            parseFloat(loc.longitude)
        ),
        stopover: true
    }));

    const request = {
        origin: new google.maps.LatLng(
            parseFloat(locations[0].latitude),
            parseFloat(locations[0].longitude)
        ),
        destination: new google.maps.LatLng(
            parseFloat(locations[locations.length - 1].latitude),
            parseFloat(locations[locations.length - 1].longitude)
        ),
        waypoints: waypoints,
        travelMode: google.maps.TravelMode.DRIVING
    };

    directionsService.route(request, (result, status) => {
        if (status === 'OK') {
            directionsRenderer.setDirections(result);

            // Display route information
            const route = result.routes[0];
            let totalDistance = 0;
            let totalDuration = 0;

            route.legs.forEach(leg => {
                totalDistance += leg.distance.value;
                totalDuration += leg.duration.value;
            });

            const distanceKm = (totalDistance / 1000).toFixed(2);
            const durationHours = (totalDuration / 3600).toFixed(1);

            $('#route-info').html(`
                <div class="alert alert-info">
                    <i class="fas fa-route me-2"></i>
                    <strong>Route:</strong> ${distanceKm} km, approximately ${durationHours} hours
                </div>
            `);
        }
    });
}

// Initialize autocomplete for place search
function initAutocomplete(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;

    const autocomplete = new google.maps.places.Autocomplete(input, {
        componentRestrictions: { country: 'pk' }, // Restrict to Pakistan
        fields: ['name', 'formatted_address', 'geometry', 'place_id']
    });

    autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();

        if (!place.geometry) {
            console.error('No details available for input: ' + place.name);
            return;
        }

        // Update hidden fields with coordinates
        if (document.getElementById('latitude')) {
            document.getElementById('latitude').value = place.geometry.location.lat();
        }
        if (document.getElementById('longitude')) {
            document.getElementById('longitude').value = place.geometry.location.lng();
        }
        if (document.getElementById('place_address')) {
            document.getElementById('place_address').value = place.formatted_address;
        }

        // Center map on selected place
        if (map) {
            map.setCenter(place.geometry.location);
            map.setZoom(15);

            clearMarkers();
            addMarker(
                place.geometry.location.lat(),
                place.geometry.location.lng(),
                place.name,
                place.formatted_address
            );
        }
    });
}

// Search nearby places
function searchNearbyPlaces(lat, lng, type = 'tourist_attraction', radius = 5000) {
    const location = new google.maps.LatLng(lat, lng);

    const request = {
        location: location,
        radius: radius,
        type: [type]
    };

    const service = new google.maps.places.PlacesService(map);

    service.nearbySearch(request, (results, status) => {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
            displayNearbyPlaces(results);
        }
    });
}

// Display nearby places
function displayNearbyPlaces(places) {
    const container = $('#nearby-places');
    container.empty();

    places.slice(0, 10).forEach(place => {
        const card = `
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">${place.name}</h6>
                        <p class="text-muted small mb-2">${place.vicinity}</p>
                        ${place.rating ? `<div class="text-warning small"><i class="fas fa-star"></i> ${place.rating}</div>` : ''}
                        <button class="btn btn-sm btn-outline-primary mt-2" onclick="addToItinerary('${place.name}', '${place.vicinity}', ${place.geometry.location.lat()}, ${place.geometry.location.lng()})">
                            <i class="fas fa-plus me-1"></i> Add to Itinerary
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.append(card);

        // Add marker to map
        addMarker(
            place.geometry.location.lat(),
            place.geometry.location.lng(),
            place.name,
            place.vicinity
        );
    });
}

// Export functions
window.initMap = initMap;
window.addMarker = addMarker;
window.clearMarkers = clearMarkers;
window.plotItinerary = plotItinerary;
window.calculateRoute = calculateRoute;
window.initAutocomplete = initAutocomplete;
window.searchNearbyPlaces = searchNearbyPlaces;

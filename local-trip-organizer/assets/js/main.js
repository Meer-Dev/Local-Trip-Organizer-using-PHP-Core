/**
 * Local Trip Organizer - Main JavaScript
 * Handles AJAX operations and dynamic interactions
 */

// Base URL for API calls
const API_URL = window.location.origin + '/local-trip-organizer/index.php?page=api';

// Utility Functions
const showToast = (message, type = 'success') => {
    const alertClass = type === 'error' ? 'danger' : type;
    const icon = type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-circle' : 'info-circle');

    const toast = `
        <div class="alert alert-${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 9999;">
            <i class="fas fa-${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    $('body').append(toast);

    setTimeout(() => {
        $('.alert').fadeOut(() => {
            $(this).remove();
        });
    }, 3000);
};

// Add Itinerary Item (AJAX)
const addItineraryItem = (formData) => {
    $.ajax({
        url: API_URL + '&endpoint=add_itinerary',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function () {
            showToast('An error occurred. Please try again.', 'error');
        }
    });
};

// Add Expense (AJAX)
const addExpense = (formData) => {
    $.ajax({
        url: API_URL + '&endpoint=add_expense',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function () {
            showToast('An error occurred. Please try again.', 'error');
        }
    });
};

// Delete Itinerary Item
const deleteItineraryItem = (id) => {
    if (!confirm('Are you sure you want to delete this activity?')) {
        return;
    }

    $.ajax({
        url: API_URL + '&endpoint=delete_itinerary&id=' + id,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function () {
            showToast('An error occurred. Please try again.', 'error');
        }
    });
};

// Delete Expense
const deleteExpense = (id) => {
    if (!confirm('Are you sure you want to delete this expense?')) {
        return;
    }

    $.ajax({
        url: API_URL + '&endpoint=delete_expense&id=' + id,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function () {
            showToast('An error occurred. Please try again.', 'error');
        }
    });
};

// Get Recommendations by City
const getRecommendations = (city, category = '') => {
    $.ajax({
        url: API_URL + '&endpoint=get_recommendations&city=' + encodeURIComponent(city) + '&category=' + category,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                displayRecommendations(response.data);
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function () {
            showToast('Failed to load recommendations', 'error');
        }
    });
};

// Display Recommendations
const displayRecommendations = (recommendations) => {
    const container = $('#recommendations-container');
    container.empty();

    if (recommendations.length === 0) {
        container.html('<p class="text-muted text-center">No recommendations found</p>');
        return;
    }

    recommendations.forEach(rec => {
        const card = `
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold mb-0">${rec.place_name}</h6>
                            <span class="badge bg-primary">${rec.category}</span>
                        </div>
                        ${rec.description ? `<p class="text-muted small mb-2">${rec.description}</p>` : ''}
                        ${rec.rating ? `<div class="text-warning small"><i class="fas fa-star"></i> ${rec.rating}</div>` : ''}
                        <button class="btn btn-sm btn-outline-primary mt-2" onclick="addToItinerary('${rec.place_name}', '${rec.address}', ${rec.latitude}, ${rec.longitude})">
                            <i class="fas fa-plus me-1"></i> Add to Itinerary
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.append(card);
    });
};

// Add recommendation to itinerary
const addToItinerary = (placeName, address, lat, lng) => {
    $('#place_name').val(placeName);
    $('#place_address').val(address);
    $('#latitude').val(lat);
    $('#longitude').val(lng);

    // Close recommendations modal if exists
    $('#recommendationsModal').modal('hide');

    showToast('Place added to form. Please complete other details.', 'info');
};

// Search Trips
const searchTrips = (keyword) => {
    if (keyword.length < 2) {
        return;
    }

    $.ajax({
        url: API_URL + '&endpoint=search_trips&q=' + encodeURIComponent(keyword),
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                displaySearchResults(response.data);
            }
        },
        error: function () {
            console.error('Search failed');
        }
    });
};

// Display Search Results
const displaySearchResults = (results) => {
    const container = $('#search-results');
    container.empty();

    if (results.length === 0) {
        container.html('<p class="text-muted">No trips found</p>');
        return;
    }

    results.forEach(trip => {
        const item = `
            <a href="index.php?page=view_trip&id=${trip.id}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">${trip.title}</h6>
                        <small class="text-muted">${trip.city} - ${trip.start_date}</small>
                    </div>
                    <span class="badge bg-${trip.status === 'completed' ? 'success' : 'primary'}">${trip.status}</span>
                </div>
            </a>
        `;
        container.append(item);
    });
};

// Form Validation
const validateForm = (formId) => {
    const form = document.getElementById(formId);
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
};

// Initialize on Document Ready
$(document).ready(function () {
    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 5000);

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function (e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });

    // Add loading state to buttons on form submit
    $('form').on('submit', function () {
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true);
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
    });

    // Number formatting for currency inputs
    $('input[type="number"][step="0.01"]').on('blur', function () {
        const value = parseFloat($(this).val());
        if (!isNaN(value)) {
            $(this).val(value.toFixed(2));
        }
    });

    // Search functionality with debounce
    let searchTimeout;
    $('#trip-search').on('keyup', function () {
        clearTimeout(searchTimeout);
        const keyword = $(this).val();
        searchTimeout = setTimeout(() => {
            searchTrips(keyword);
        }, 500);
    });
});

// Expense Chart (if Chart.js is loaded)
const renderExpenseChart = (categories, amounts) => {
    const ctx = document.getElementById('expenseChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: categories,
            datasets: [{
                data: amounts,
                backgroundColor: [
                    '#FF6B6B',
                    '#4ECDC4',
                    '#45B7D1',
                    '#FFA07A',
                    '#98D8C8',
                    '#95A5A6'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
};

// Export functions for global use
window.addItineraryItem = addItineraryItem;
window.addExpense = addExpense;
window.deleteItineraryItem = deleteItineraryItem;
window.deleteExpense = deleteExpense;
window.getRecommendations = getRecommendations;
window.addToItinerary = addToItinerary;
window.renderExpenseChart = renderExpenseChart;
window.showToast = showToast;

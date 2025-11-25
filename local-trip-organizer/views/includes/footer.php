    </main>
    
    <!-- Footer -->
    <footer class="footer bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-plane-departure me-2"></i>
                        <?php echo APP_NAME; ?>
                    </h5>
                    <p class="text-light">
                        Plan and manage your domestic trips with ease. Track expenses, build itineraries, and explore recommendations.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3 text-light text-decoration-underline">Quick Links</h6>
                    <ul class="list-unstyled">
                        <?php if (isLoggedIn()): ?>
                            <li><a href="<?php echo APP_URL; ?>/index.php?page=dashboard" class="text-light text-decoration-none">Dashboard</a></li>
                            <li><a href="<?php echo APP_URL; ?>/index.php?page=create_trip" class="text-light text-decoration-none">Create Trip</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo APP_URL; ?>/index.php?page=login" class="text-light text-decoration-none">Login</a></li>
                            <li><a href="<?php echo APP_URL; ?>/index.php?page=register" class="text-light text-decoration-none">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3 text-light text-decoration-underline">Contact</h6>
                    <p class="text-light small">
                        <i class="fas fa-envelope me-2"></i> Bc190404860@vu.edu.pk<br>
                        <i class="fas fa-user me-2"></i> Mahnoor (BC190404860)
                    </p>
                </div>
            </div>
            <hr class="my-4 bg-secondary">
            <div class="text-center">
                <small class="text-white">
                    &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.<br>
                    Developed by <strong>Mahnoor</strong> | Student ID: <strong>BC190404860</strong><br>
                    Contact: <a href="mailto:Bc190404860@vu.edu.pk" class="text-white text-decoration-none">Bc190404860@vu.edu.pk</a>
                </small>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Chart.js for expense charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
    
    <?php if (isset($include_maps) && $include_maps): ?>
    <script src="<?php echo APP_URL; ?>/assets/js/maps.js"></script>
    <?php endif; ?>
</body>
</html>

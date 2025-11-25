<?php
$page_title = 'Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow">
                <div class="card-header bg-white border-0 py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-user-circle text-primary me-2"></i>
                        My Profile
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo APP_URL; ?>/index.php?page=profile&action=update" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12 mb-4 text-center">
                                <div class="profile-image-container mb-3">
                                    <?php if ($user['profile_image']): ?>
                                        <img src="<?php echo APP_URL; ?>/uploads/<?php echo $user['profile_image']; ?>" alt="Profile" class="rounded-circle" width="120" height="120" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; font-size: 3rem;">
                                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" class="form-control" name="profile_image" accept="image/*">
                                <small class="text-muted">Upload a new profile picture</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Member Since</label>
                                <input type="text" class="form-control" value="<?php echo formatDate($user['created_at'], 'd M, Y'); ?>" disabled>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Update Profile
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
$pageTitle = 'My Profile - Product Inventory';
$currentPage = 'profile';
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0"><i class="bi bi-person"></i> My Profile</h1>
        <p class="text-muted">Manage your account settings</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="profile-header">
                <div class="text-center">
                    <?php if ($userProfilePicture): ?>
                        <img src="<?php echo htmlspecialchars($userProfilePicture); ?>" 
                             alt="Profile Picture" class="profile-picture" id="currentProfilePic">
                    <?php else: ?>
                        <div class="profile-picture-placeholder" id="currentProfilePic">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    <?php endif; ?>
                    <h4 class="mt-3 mb-1"><?php echo htmlspecialchars($userName); ?></h4>
                    <p class="mb-0"><?php echo htmlspecialchars($userEmail); ?></p>
                    <?php if ($userRole === 'admin'): ?>
                        <span class="badge bg-danger mt-2">Administrator</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body text-center">
                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#changePhotoModal">
                    <i class="bi bi-camera"></i> Change Photo
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-md-8 mb-4">
        <!-- Update Profile Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-person-lines-fill"></i> Profile Information</h5>
            </div>
            <div class="card-body">
                <form id="updateProfileForm" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($userName); ?>" required>
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($userEmail); ?>" required>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Change Password Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-lock"></i> Change Password</h5>
            </div>
            <div class="card-body">
                <form id="changePasswordForm" novalidate>
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="currentPassword" 
                                   name="current_password" required>
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePasswordVisibility('currentPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Please enter your current password.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="newPassword" 
                                   name="new_password" minlength="6" required>
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePasswordVisibility('newPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Password must be at least 6 characters.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmPassword" 
                                   name="confirm_password" required>
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePasswordVisibility('confirmPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Passwords do not match.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-shield-lock"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Change Photo Modal -->
<div class="modal fade" id="changePhotoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changePhotoForm">
                    <div class="mb-3">
                        <label for="profilePicture" class="form-label">Select New Photo</label>
                        <input type="file" class="form-control" id="profilePicture" 
                               name="profile_picture" accept="image/*" required>
                        <div class="form-text">Max file size: 5MB. Supported formats: JPG, PNG, GIF, WebP</div>
                    </div>
                    
                    <div id="photoPreview" class="text-center mb-3" style="display: none;">
                        <img id="previewImage" src="" alt="Preview" 
                             style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="uploadPhotoBtn">Upload Photo</button>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = <<<'EOT'
<script>
const changePhotoModal = new bootstrap.Modal(document.getElementById('changePhotoModal'));

// Toggle password visibility
function togglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Make it global
window.togglePasswordVisibility = togglePasswordVisibility;

// Preview profile picture
document.getElementById('profilePicture').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('photoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Upload profile picture
document.getElementById('uploadPhotoBtn').addEventListener('click', async function() {
    const fileInput = document.getElementById('profilePicture');
    
    if (!fileInput.files[0]) {
        Utils.showToast('Please select a photo', 'warning');
        return;
    }
    
    const formData = new FormData();
    formData.append('profile_picture', fileInput.files[0]);
    formData.append('name', document.getElementById('name').value);
    formData.append('email', document.getElementById('email').value);
    
    Utils.showLoader();
    const result = await API.users.updateProfile(formData);
    Utils.hideLoader();
    
    if (result.success) {
        Utils.showToast('Profile picture updated successfully!', 'success');
        changePhotoModal.hide();
        setTimeout(() => {
            location.reload();
        }, 1000);
    } else {
        Utils.showToast(result.message, 'danger');
    }
});

// Update profile form
document.getElementById('updateProfileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!this.checkValidity()) {
        e.stopPropagation();
        this.classList.add('was-validated');
        return;
    }
    
    const formData = new FormData(this);
    
    Utils.showLoader();
    const result = await API.users.updateProfile(formData);
    Utils.hideLoader();
    
    if (result.success) {
        Utils.showToast('Profile updated successfully!', 'success');
        setTimeout(() => {
            location.reload();
        }, 1500);
    } else {
        Utils.showToast(result.message, 'danger');
    }
});

// Change password form
document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    if (newPassword !== confirmPassword) {
        document.getElementById('confirmPassword').setCustomValidity('Passwords do not match');
    } else {
        document.getElementById('confirmPassword').setCustomValidity('');
    }
    
    if (!this.checkValidity()) {
        e.stopPropagation();
        this.classList.add('was-validated');
        return;
    }
    
    const currentPassword = document.getElementById('currentPassword').value;
    
    Utils.showLoader();
    const result = await API.users.changePassword(currentPassword, newPassword, confirmPassword);
    Utils.hideLoader();
    
    if (result.success) {
        Utils.showToast('Password changed successfully!', 'success');
        this.reset();
        this.classList.remove('was-validated');
    } else {
        Utils.showToast(result.message, 'danger');
    }
});

// Validate password match on input
document.getElementById('confirmPassword').addEventListener('input', function() {
    const newPassword = document.getElementById('newPassword').value;
    if (this.value !== newPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});
</script>
EOT;

include 'includes/footer.php';
?>

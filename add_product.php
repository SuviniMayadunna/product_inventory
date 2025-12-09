<?php
$pageTitle = 'Add Product - Product Inventory';
$currentPage = 'add';
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0"><i class="bi bi-plus-circle"></i> Add New Product</h1>
        <p class="text-muted">Fill in the details to add a new product to your inventory</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form id="addProductForm" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback">Please enter product name.</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="price" name="price" 
                                       step="0.01" min="0" required>
                            </div>
                            <div class="invalid-feedback">Please enter a valid price.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stock" name="stock" 
                                   min="0" required>
                            <div class="invalid-feedback">Please enter stock quantity.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="category" name="category" 
                                   list="categoryList" required>
                            <datalist id="categoryList"></datalist>
                            <div class="invalid-feedback">Please enter or select a category.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4" placeholder="Enter product description..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Images</label>
                        <div class="file-upload-area" id="dropZone">
                            <i class="bi bi-cloud-upload" style="font-size: 3rem; color: var(--primary-color);"></i>
                            <p class="mb-2">Drag & drop images here or click to browse</p>
                            <p class="text-muted small mb-0">Supported formats: JPG, PNG, GIF, WebP (Max 5MB each)</p>
                            <input type="file" class="d-none" id="images" name="images[]" 
                                   accept="image/*" multiple>
                        </div>
                        <div id="imagePreviewContainer" class="image-preview-container"></div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Add Product
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Tips</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>Product Name:</strong> Use clear, descriptive names
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>Images:</strong> First image will be the primary image
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>Stock:</strong> Set to 0 for out of stock items
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>Category:</strong> Use existing categories or create new ones
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <strong>Multiple Images:</strong> You can upload multiple images at once
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = <<<'EOT'
<script>
// Load categories
async function loadCategories() {
    const result = await API.products.getCategories();
    if (result.success) {
        const datalist = document.getElementById('categoryList');
        result.data.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            datalist.appendChild(option);
        });
    }
}

// Setup file upload
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('images');

dropZone.addEventListener('click', () => {
    fileInput.click();
});

// Preview images
fileInput.addEventListener('change', function() {
    ImageUpload.previewImages(this, 'imagePreviewContainer');
});

// Setup drag and drop
ImageUpload.setupDragDrop('dropZone', 'images');

// Form submission
document.getElementById('addProductForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validate form
    if (!this.checkValidity()) {
        e.stopPropagation();
        this.classList.add('was-validated');
        return;
    }
    
    // Create FormData
    const formData = new FormData(this);
    
    // Show loader
    Utils.showLoader();
    
    try {
        const result = await API.products.create(formData);
        
        Utils.hideLoader();
        
        if (result.success) {
            Utils.showToast('Product added successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'products.php';
            }, 1500);
        } else {
            Utils.showToast(result.message, 'danger');
        }
    } catch (error) {
        Utils.hideLoader();
        Utils.showToast('An error occurred. Please try again.', 'danger');
    }
});

// Reset form
document.getElementById('addProductForm').addEventListener('reset', function() {
    document.getElementById('imagePreviewContainer').innerHTML = '';
    this.classList.remove('was-validated');
});

// Initialize
document.addEventListener('DOMContentLoaded', loadCategories);
</script>
EOT;

include 'includes/footer.php';
?>

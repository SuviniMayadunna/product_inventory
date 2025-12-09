<?php
$pageTitle = 'Edit Product - Product Inventory';
$currentPage = 'products';
include 'includes/header.php';

$productId = $_GET['id'] ?? 0;
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0"><i class="bi bi-pencil"></i> Edit Product</h1>
        <p class="text-muted">Update product information</p>
    </div>
</div>

<div class="row" id="editProductContainer" style="display: none;">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form id="editProductForm" novalidate>
                    <input type="hidden" id="productId" name="id" value="<?php echo $productId; ?>">
                    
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
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Existing Images</label>
                        <div id="existingImagesContainer" class="image-preview-container"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Add More Images</label>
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
                            <i class="bi bi-check-circle"></i> Update Product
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
                <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Product Info</h5>
            </div>
            <div class="card-body">
                <p><strong>Created:</strong> <span id="createdAt">-</span></p>
                <p><strong>Last Updated:</strong> <span id="updatedAt">-</span></p>
                <p><strong>Created By:</strong> <span id="userName">-</span></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-images"></i> Image Management</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-trash text-danger"></i> Click trash icon to delete images
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-star text-warning"></i> First image is the primary display
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-plus-circle text-success"></i> Add more images below
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Loading State -->
<div id="loadingState" class="text-center py-5">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-2">Loading product...</p>
</div>

<!-- Error State -->
<div id="errorState" class="alert alert-danger" style="display: none;">
    <h4>Error Loading Product</h4>
    <p id="errorMessage"></p>
    <a href="products.php" class="btn btn-primary">Back to Products</a>
</div>

<?php
$extraJS = <<<EOT
<script>
const productId = {$productId};
let existingImages = [];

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

// Load product data
async function loadProduct() {
    const result = await API.products.getById(productId);
    
    if (result.success) {
        const product = result.data;
        
        // Populate form
        document.getElementById('name').value = product.name;
        document.getElementById('price').value = product.price;
        document.getElementById('stock').value = product.stock;
        document.getElementById('category').value = product.category;
        document.getElementById('status').value = product.status;
        document.getElementById('description').value = product.description || '';
        
        // Update info card
        document.getElementById('createdAt').textContent = Utils.formatDate(product.created_at);
        document.getElementById('updatedAt').textContent = Utils.formatDate(product.updated_at);
        document.getElementById('userName').textContent = product.user_name || 'Unknown';
        
        // Display existing images
        existingImages = product.images || [];
        displayExistingImages();
        
        // Show form, hide loading
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('editProductContainer').style.display = 'block';
    } else {
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('errorState').style.display = 'block';
        document.getElementById('errorMessage').textContent = result.message || 'Product not found';
    }
}

// Display existing images
function displayExistingImages() {
    const container = document.getElementById('existingImagesContainer');
    
    if (!existingImages || existingImages.length === 0) {
        container.innerHTML = '<p class="text-muted">No images uploaded yet</p>';
        return;
    }
    
    container.innerHTML = existingImages.map((image, index) => `
        <div class="image-preview" id="existing-\${image.id}">
            <img src="\${image.image_path}" alt="Product image">
            \${index === 0 ? '<span class="badge bg-warning position-absolute top-0 start-0 m-2">Primary</span>' : ''}
            <button type="button" class="remove-image" onclick="deleteExistingImage(\${image.id})">
                <i class="bi bi-x"></i>
            </button>
        </div>
    `).join('');
}

// Delete existing image
async function deleteExistingImage(imageId) {
    if (!confirm('Are you sure you want to delete this image?')) return;
    
    Utils.showLoader();
    const result = await API.products.deleteImage(imageId);
    Utils.hideLoader();
    
    if (result.success) {
        Utils.showToast('Image deleted successfully', 'success');
        document.getElementById(`existing-\${imageId}`).remove();
        existingImages = existingImages.filter(img => img.id !== imageId);
        
        if (existingImages.length === 0) {
            document.getElementById('existingImagesContainer').innerHTML = 
                '<p class="text-muted">No images uploaded yet</p>';
        }
    } else {
        Utils.showToast(result.message, 'danger');
    }
}

// Setup file upload
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('images');

dropZone.addEventListener('click', () => {
    fileInput.click();
});

fileInput.addEventListener('change', function() {
    ImageUpload.previewImages(this, 'imagePreviewContainer');
});

ImageUpload.setupDragDrop('dropZone', 'images');

// Form submission
document.getElementById('editProductForm').addEventListener('submit', async function(e) {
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
        const result = await API.products.update(formData);
        
        Utils.hideLoader();
        
        if (result.success) {
            Utils.showToast('Product updated successfully!', 'success');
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

// Make delete function global
window.deleteExistingImage = deleteExistingImage;

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadCategories();
    loadProduct();
});
</script>
EOT;

include 'includes/footer.php';
?>

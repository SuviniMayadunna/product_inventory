<?php
$pageTitle = 'View Product - Product Inventory';
$currentPage = 'products';
include 'includes/header.php';

$productId = $_GET['id'] ?? 0;
?>

<div id="productContainer" style="display: none;">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0" id="productName"></h1>
            <p class="text-muted" id="productCategory"></p>
        </div>
        <div class="col-auto">
            <a href="edit_product.php?id=<?php echo $productId; ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="products.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <!-- Image Carousel -->
            <div class="card">
                <div class="card-body">
                    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" id="carouselImages">
                            <div class="carousel-item active">
                                <img src="assets/images/no-image.png" class="d-block w-100 product-image-large" alt="No image">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                    <div class="carousel-indicators position-static mt-3" id="carouselThumbnails"></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <!-- Product Details -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h2 class="text-primary mb-0" id="productPrice"></h2>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="mb-1 text-muted">Stock Quantity</p>
                            <h5 id="productStock"></h5>
                        </div>
                        <div class="col-6">
                            <p class="mb-1 text-muted">Status</p>
                            <h5 id="productStatus"></h5>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <p class="mb-1 text-muted">Category</p>
                        <p id="productCategoryBadge"></p>
                    </div>
                    
                    <div class="mb-3">
                        <p class="mb-1 text-muted">Description</p>
                        <p id="productDescription" class="mb-0"></p>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <p class="mb-1 text-muted small">Created</p>
                            <p class="mb-0 small" id="productCreated"></p>
                        </div>
                        <div class="col-6">
                            <p class="mb-1 text-muted small">Last Updated</p>
                            <p class="mb-0 small" id="productUpdated"></p>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <p class="mb-1 text-muted small">Created By</p>
                        <p class="mb-0 small" id="productUser"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading State -->
<div id="loadingState" class="text-center py-5">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-2">Loading product details...</p>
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

// Load product data
async function loadProduct() {
    const result = await API.products.getById(productId);
    
    if (result.success) {
        const product = result.data;
        
        // Set product name and category
        document.getElementById('productName').textContent = product.name;
        document.getElementById('productCategory').innerHTML = 
            `<span class="badge bg-secondary">\${product.category}</span>`;
        
        // Set price
        document.getElementById('productPrice').textContent = Utils.formatCurrency(product.price);
        
        // Set stock with color coding
        const stock = product.stock;
        const stockBadge = stock === 0 ? 'danger' : stock < 10 ? 'warning' : 'success';
        document.getElementById('productStock').innerHTML = 
            `<span class="badge bg-\${stockBadge}">\${stock}</span>`;
        
        // Set status
        const statusClass = product.status === 'active' ? 'success' : 
                           product.status === 'out_of_stock' ? 'danger' : 'warning';
        const statusText = product.status.replace('_', ' ').toUpperCase();
        document.getElementById('productStatus').innerHTML = 
            `<span class="badge bg-\${statusClass}">\${statusText}</span>`;
        
        // Set category badge
        document.getElementById('productCategoryBadge').innerHTML = 
            `<span class="badge bg-secondary">\${product.category}</span>`;
        
        // Set description
        document.getElementById('productDescription').textContent = 
            product.description || 'No description available';
        
        // Set dates
        document.getElementById('productCreated').textContent = Utils.formatDate(product.created_at);
        document.getElementById('productUpdated').textContent = Utils.formatDate(product.updated_at);
        
        // Set user
        document.getElementById('productUser').innerHTML = 
            `<i class="bi bi-person"></i> \${product.user_name} (\${product.user_email})`;
        
        // Setup image carousel
        setupCarousel(product.images);
        
        // Show product, hide loading
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('productContainer').style.display = 'block';
    } else {
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('errorState').style.display = 'block';
        document.getElementById('errorMessage').textContent = result.message || 'Product not found';
    }
}

// Setup image carousel
function setupCarousel(images) {
    const carouselImages = document.getElementById('carouselImages');
    const carouselThumbnails = document.getElementById('carouselThumbnails');
    
    if (!images || images.length === 0) {
        carouselImages.innerHTML = `
            <div class="carousel-item active">
                <img src="assets/images/no-image.png" class="d-block w-100 product-image-large" alt="No image">
            </div>
        `;
        carouselThumbnails.innerHTML = '';
        return;
    }
    
    // Setup main carousel
    carouselImages.innerHTML = images.map((image, index) => `
        <div class="carousel-item \${index === 0 ? 'active' : ''}">
            <img src="\${image.image_path}" class="d-block w-100 product-image-large" 
                 alt="Product image \${index + 1}"
                 onerror="this.src='assets/images/no-image.png'">
        </div>
    `).join('');
    
    // Setup thumbnails
    if (images.length > 1) {
        carouselThumbnails.innerHTML = images.map((image, index) => `
            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="\${index}" 
                    class="\${index === 0 ? 'active' : ''}" 
                    style="width: 80px; height: 80px; margin: 0 5px;">
                <img src="\${image.image_path}" class="w-100 h-100" 
                     style="object-fit: cover; border-radius: 8px;"
                     alt="Thumbnail \${index + 1}"
                     onerror="this.src='assets/images/no-image.png'">
            </button>
        `).join('');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', loadProduct);
</script>
EOT;

include 'includes/footer.php';
?>

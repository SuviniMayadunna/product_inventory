<?php
$pageTitle = 'Products - Product Inventory';
$currentPage = 'products';
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0"><i class="bi bi-list-ul"></i> Product List</h1>
    </div>
    <div class="col-auto">
        <a href="add_product.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Product
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="search-filter-section">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" id="searchInput" 
                       placeholder="Search products...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="categoryFilter">
                <option value="">All Categories</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" id="statusFilter">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="out_of_stock">Out of Stock</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" id="sortBy">
                <option value="created_at">Newest First</option>
                <option value="name">Name (A-Z)</option>
                <option value="price">Price (Low-High)</option>
                <option value="stock">Stock (Low-High)</option>
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-secondary w-100" id="resetBtn" title="Reset Filters">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="productsTable">
                <thead>
                    <tr>
                        <th style="width: 80px;">Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="productsBody">
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading products...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div id="paginationInfo">Showing 0 of 0 products</div>
            <nav>
                <ul class="pagination mb-0" id="pagination"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this product?</p>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = <<<'EOT'
<script>
let currentPage = 1;
let itemsPerPage = 10;
let totalProducts = 0;
let deleteProductId = null;
let deleteModal = null;

// Load categories for filter
async function loadCategories() {
    const result = await API.products.getCategories();
    if (result.success) {
        const select = document.getElementById('categoryFilter');
        result.data.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            option.textContent = category;
            select.appendChild(option);
        });
    }
}

// Load products
async function loadProducts() {
    const filters = {
        search: document.getElementById('searchInput').value,
        category: document.getElementById('categoryFilter').value,
        status: document.getElementById('statusFilter').value,
        sort_by: document.getElementById('sortBy').value,
        sort_order: 'DESC',
        limit: itemsPerPage,
        offset: (currentPage - 1) * itemsPerPage
    };
    
    const tbody = document.getElementById('productsBody');
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border"></div></td></tr>';
    
    const result = await API.products.getAll(filters);
    
    if (result.success) {
        totalProducts = result.total;
        displayProducts(result.data);
        updatePagination();
    } else {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5">Error loading products</td></tr>';
    }
}

// Display products
function displayProducts(products) {
    const tbody = document.getElementById('productsBody');
    
    if (!products || products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5">No products found</td></tr>';
        return;
    }
    
    tbody.innerHTML = products.map(product => {
        const statusClass = product.status === 'active' ? 'success' : 
                           product.status === 'out_of_stock' ? 'danger' : 'warning';
        const statusText = product.status.replace('_', ' ').toUpperCase();
        
        // Default image if none exists
        const imageSrc = product.primary_image || 'assets/images/no-image.png';
        
        return `
            <tr class="fade-in">
                <td>
                    <img src="${imageSrc}" alt="${product.name}" 
                         class="product-image" 
                         onerror="this.src='assets/images/no-image.png'">
                </td>
                <td>
                    <strong>${product.name}</strong>
                    ${product.image_count > 0 ? '<br><small class="text-muted"><i class="bi bi-images"></i> ' + product.image_count + ' images</small>' : ''}
                </td>
                <td><span class="badge bg-secondary">${product.category}</span></td>
                <td><strong>${Utils.formatCurrency(product.price)}</strong></td>
                <td>
                    ${product.stock < 10 ? '<span class="badge bg-warning">' + product.stock + '</span>' : 
                      product.stock === 0 ? '<span class="badge bg-danger">' + product.stock + '</span>' : 
                      product.stock}
                </td>
                <td><span class="badge bg-${statusClass}">${statusText}</span></td>
                <td><small>${Utils.formatDate(product.created_at)}</small></td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="view_product.php?id=${product.id}" class="btn btn-info" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="edit_product.php?id=${product.id}" class="btn btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button class="btn btn-danger" onclick="showDeleteModal(${product.id})" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// Update pagination
function updatePagination() {
    const totalPages = Math.ceil(totalProducts / itemsPerPage);
    const pagination = document.getElementById('pagination');
    const info = document.getElementById('paginationInfo');
    
    const start = (currentPage - 1) * itemsPerPage + 1;
    const end = Math.min(currentPage * itemsPerPage, totalProducts);
    info.textContent = `Showing ${start}-${end} of ${totalProducts} products`;
    
    let html = '';
    
    // Previous button
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">Previous</a>
    </li>`;
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>`;
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    // Next button
    html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">Next</a>
    </li>`;
    
    pagination.innerHTML = html;
}

// Change page
function changePage(page) {
    if (page < 1 || page > Math.ceil(totalProducts / itemsPerPage)) return;
    currentPage = page;
    loadProducts();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Show delete modal
function showDeleteModal(productId) {
    deleteProductId = productId;
    deleteModal.show();
}

// Delete product
document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
    if (!deleteProductId) return;
    
    Utils.showLoader();
    const result = await API.products.delete(deleteProductId);
    Utils.hideLoader();
    
    if (result.success) {
        Utils.showToast('Product deleted successfully', 'success');
        deleteModal.hide();
        loadProducts();
    } else {
        Utils.showToast(result.message, 'danger');
    }
});

// Search with debounce
const debouncedSearch = Utils.debounce(() => {
    currentPage = 1;
    loadProducts();
}, 500);

document.getElementById('searchInput').addEventListener('input', debouncedSearch);

// Filter changes
document.getElementById('categoryFilter').addEventListener('change', () => {
    currentPage = 1;
    loadProducts();
});

document.getElementById('statusFilter').addEventListener('change', () => {
    currentPage = 1;
    loadProducts();
});

document.getElementById('sortBy').addEventListener('change', () => {
    currentPage = 1;
    loadProducts();
});

// Reset filters
document.getElementById('resetBtn').addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sortBy').value = 'created_at';
    currentPage = 1;
    loadProducts();
});

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Bootstrap modal
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    
    loadCategories();
    loadProducts();
});
</script>
EOT;

include 'includes/footer.php';
?>

<?php
$pageTitle = 'Dashboard - Product Inventory';
$currentPage = 'dashboard';
$extraCSS = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>';
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-3">
            Welcome back, <strong><?php echo htmlspecialchars($userName); ?>!</strong>
        </h1>
    </div>
    <div class="col-auto">
        <button class="btn btn-success" onclick="API.products.exportCSV()">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
        </button>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4" id="statsCards">
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value" id="totalProducts">0</div>
                </div>
                <div class="stat-icon text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Value</div>
                    <div class="stat-value" id="totalValue">$0</div>
                </div>
                <div class="stat-icon text-success">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Low Stock</div>
                    <div class="stat-value" id="lowStock">0</div>
                </div>
                <div class="stat-icon text-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card stat-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Out of Stock</div>
                    <div class="stat-value" id="outOfStock">0</div>
                </div>
                <div class="stat-icon text-danger">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-12 col-lg-6 mb-3 mb-lg-0">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-pie-chart"></i> Category Distribution</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px; padding: 1.5rem;">
                <div style="position: relative; width: 100%; max-width: 280px; height: 280px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-6 mb-3 mb-lg-0">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-bar-chart"></i> Stock Status</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px; padding: 1.5rem;">
                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="bi bi-clock-history"></i> Recent Products</h5>
                <a href="products.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="recentProductsTable">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentProductsBody">
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = <<<EOT
<script>
let categoryChart, stockChart;

// Load dashboard data
async function loadDashboard() {
    try {
        const result = await API.products.getStats();
        
        if (result.success) {
            const stats = result.data;
            
            // Update stat cards
            document.getElementById('totalProducts').textContent = stats.total_products;
            document.getElementById('totalValue').textContent = Utils.formatCurrency(stats.total_value);
            document.getElementById('lowStock').textContent = stats.low_stock;
            document.getElementById('outOfStock').textContent = stats.out_of_stock;
            
            // Create charts
            createCategoryChart(stats.category_distribution);
            createStockChart(stats);
            
            // Display recent products
            displayRecentProducts(stats.recent_products);
        }
    } catch (error) {
        console.error('Error loading dashboard:', error);
    }
}

// Create category distribution chart
function createCategoryChart(categories) {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    
    if (categoryChart) {
        categoryChart.destroy();
    }
    
    const labels = categories.map(c => c.category);
    const data = categories.map(c => c.count);
    const colors = [
        '#4F46E5', '#10B981', '#F59E0B', '#EF4444', 
        '#3B82F6', '#8B5CF6', '#EC4899', '#14B8A6'
    ];
    
    categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors.slice(0, labels.length),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 13
                        },
                        boxWidth: 15,
                        boxHeight: 15
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            }
        }
    });
}

// Create stock status chart
function createStockChart(stats) {
    const ctx = document.getElementById('stockChart').getContext('2d');
    
    if (stockChart) {
        stockChart.destroy();
    }
    
    // Calculate in stock: total products minus low stock minus out of stock
    const inStock = stats.total_products - stats.low_stock - stats.out_of_stock;
    
    stockChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['In Stock', 'Low Stock', 'Out of Stock'],
            datasets: [{
                label: 'Products',
                data: [inStock, stats.low_stock, stats.out_of_stock],
                backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 12
                        },
                        padding: 8
                    },
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        },
                        padding: 8
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Display recent products
function displayRecentProducts(products) {
    const tbody = document.getElementById('recentProductsBody');
    
    if (!products || products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No products found</td></tr>';
        return;
    }
    
    tbody.innerHTML = products.map(product => {
        const statusClass = product.status === 'active' ? 'success' : 
                           product.status === 'out_of_stock' ? 'danger' : 'warning';
        const statusText = product.status.replace('_', ' ').toUpperCase();
        
        return `
            <tr>
                <td>
                    <img src="\${product.primary_image || 'assets/images/no-image.png'}" 
                         alt="\${product.name}" class="product-image">
                </td>
                <td>\${product.name}</td>
                <td><span class="badge bg-secondary">\${product.category}</span></td>
                <td>\${Utils.formatCurrency(product.price)}</td>
                <td>\${product.stock}</td>
                <td><span class="badge bg-\${statusClass}">\${statusText}</span></td>
                <td>
                    <a href="view_product.php?id=\${product.id}" class="btn btn-sm btn-info" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="edit_product.php?id=\${product.id}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                </td>
            </tr>
        `;
    }).join('');
}

// Load dashboard on page load
document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
EOT;

include 'includes/footer.php';
?>

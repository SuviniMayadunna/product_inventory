<?php
/**
 * API Endpoints for Product Operations
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/FileUpload.php';

// Check if user is logged in
if (!User::isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$product = new Product();

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'category' => $_POST['category'] ?? '',
                'description' => $_POST['description'] ?? '',
                'status' => $_POST['status'] ?? 'active',
                'user_id' => User::getCurrentUserId()
            ];
            
            $result = $product->create($data);
            
            // Handle multiple image uploads
            if ($result['success'] && isset($_FILES['images'])) {
                $productId = $result['id'];
                $uploadResult = FileUpload::uploadMultiple($_FILES['images'], 'products');
                
                if ($uploadResult['success']) {
                    foreach ($uploadResult['uploads'] as $index => $upload) {
                        if ($upload['success']) {
                            $isPrimary = ($index === 0); // First image is primary
                            $product->addImage($productId, $upload['path'], $isPrimary, $index);
                        }
                    }
                }
            }
            
            echo json_encode($result);
        }
        break;
        
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Check ownership
            $existingProduct = $product->getById($id);
            if (!$existingProduct || ($existingProduct['user_id'] != User::getCurrentUserId() && !User::isAdmin())) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $data = [
                'name' => $_POST['name'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'category' => $_POST['category'] ?? '',
                'description' => $_POST['description'] ?? '',
                'status' => $_POST['status'] ?? 'active'
            ];
            
            $result = $product->update($id, $data);
            
            // Handle new image uploads
            if ($result['success'] && isset($_FILES['images'])) {
                $uploadResult = FileUpload::uploadMultiple($_FILES['images'], 'products');
                
                if ($uploadResult['success']) {
                    $existingImages = $product->getProductImages($id);
                    $startOrder = count($existingImages);
                    
                    foreach ($uploadResult['uploads'] as $index => $upload) {
                        if ($upload['success']) {
                            $isPrimary = (count($existingImages) === 0 && $index === 0);
                            $product->addImage($id, $upload['path'], $isPrimary, $startOrder + $index);
                        }
                    }
                }
            }
            
            echo json_encode($result);
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Check ownership
            $existingProduct = $product->getById($id);
            if (!$existingProduct || ($existingProduct['user_id'] != User::getCurrentUserId() && !User::isAdmin())) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $result = $product->delete($id);
            echo json_encode($result);
        }
        break;
        
    case 'get':
        $id = $_GET['id'] ?? 0;
        $productData = $product->getById($id);
        
        if ($productData) {
            $productData['images'] = $product->getProductImages($id);
            echo json_encode(['success' => true, 'data' => $productData]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        break;
        
    case 'list':
        $filters = [
            'search' => $_GET['search'] ?? '',
            'category' => $_GET['category'] ?? '',
            'status' => $_GET['status'] ?? '',
            'sort_by' => $_GET['sort_by'] ?? 'created_at',
            'sort_order' => $_GET['sort_order'] ?? 'DESC',
            'limit' => $_GET['limit'] ?? 20,
            'offset' => $_GET['offset'] ?? 0
        ];
        
        // Non-admin users can only see their own products
        if (!User::isAdmin()) {
            $filters['user_id'] = User::getCurrentUserId();
        }
        
        $products = $product->getAll($filters);
        $total = $product->getCount($filters);
        
        echo json_encode([
            'success' => true,
            'data' => $products,
            'total' => $total
        ]);
        break;
        
    case 'categories':
        $categories = $product->getCategories();
        echo json_encode(['success' => true, 'data' => $categories]);
        break;
        
    case 'delete_image':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = $_POST['image_id'] ?? 0;
            $result = $product->deleteImage($imageId);
            echo json_encode($result);
        }
        break;
        
    case 'update_image_order':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = $_POST['image_id'] ?? 0;
            $sortOrder = $_POST['sort_order'] ?? 0;
            $result = $product->updateImageOrder($imageId, $sortOrder);
            echo json_encode($result);
        }
        break;
        
    case 'stats':
        $userId = User::isAdmin() ? null : User::getCurrentUserId();
        $stats = $product->getDashboardStats($userId);
        
        if ($stats) {
            echo json_encode(['success' => true, 'data' => $stats]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to fetch statistics']);
        }
        break;
        
    case 'export_csv':
        // Export products to CSV
        $filters = ['user_id' => User::isAdmin() ? null : User::getCurrentUserId()];
        $products = $product->getAll($filters);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="products_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Name', 'Price', 'Stock', 'Category', 'Status', 'Created At']);
        
        foreach ($products as $p) {
            fputcsv($output, [
                $p['id'],
                $p['name'],
                $p['price'],
                $p['stock'],
                $p['category'],
                $p['status'],
                $p['created_at']
            ]);
        }
        
        fclose($output);
        exit;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

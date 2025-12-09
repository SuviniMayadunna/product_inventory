<?php
/**
 * Product Class
 * Handles all product-related operations
 */

require_once __DIR__ . '/Database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create new product
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO products (name, price, stock, category, description, user_id, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            
            $stmt->execute([
                $data['name'],
                $data['price'],
                $data['stock'],
                $data['category'],
                $data['description'] ?? null,
                $data['user_id'],
                $data['status'] ?? 'active'
            ]);
            
            return ['success' => true, 'message' => 'Product created successfully', 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create product: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get all products with filters
     */
    public function getAll($filters = []) {
        try {
            $sql = "SELECT p.*, u.name as user_name, 
                    (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
                    (SELECT COUNT(*) FROM product_images WHERE product_id = p.id) as image_count
                    FROM products p 
                    LEFT JOIN users u ON p.user_id = u.id 
                    WHERE 1=1";
            
            $params = [];
            
            // Filter by search
            if (!empty($filters['search'])) {
                $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.category LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            // Filter by category
            if (!empty($filters['category'])) {
                $sql .= " AND p.category = ?";
                $params[] = $filters['category'];
            }
            
            // Filter by status
            if (!empty($filters['status'])) {
                $sql .= " AND p.status = ?";
                $params[] = $filters['status'];
            }
            
            // Filter by user (non-admin users)
            if (!empty($filters['user_id'])) {
                $sql .= " AND p.user_id = ?";
                $params[] = $filters['user_id'];
            }
            
            // Sorting
            $sortColumn = $filters['sort_by'] ?? 'created_at';
            $sortOrder = $filters['sort_order'] ?? 'DESC';
            $allowedColumns = ['name', 'price', 'stock', 'category', 'created_at'];
            
            if (in_array($sortColumn, $allowedColumns)) {
                $sql .= " ORDER BY p.$sortColumn $sortOrder";
            } else {
                $sql .= " ORDER BY p.created_at DESC";
            }
            
            // Pagination
            if (!empty($filters['limit'])) {
                $sql .= " LIMIT ?";
                $params[] = (int)$filters['limit'];
                
                if (!empty($filters['offset'])) {
                    $sql .= " OFFSET ?";
                    $params[] = (int)$filters['offset'];
                }
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get product by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare(
                "SELECT p.*, u.name as user_name, u.email as user_email 
                FROM products p 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.id = ?"
            );
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * Update product
     */
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare(
                "UPDATE products 
                SET name = ?, price = ?, stock = ?, category = ?, description = ?, status = ? 
                WHERE id = ?"
            );
            
            $stmt->execute([
                $data['name'],
                $data['price'],
                $data['stock'],
                $data['category'],
                $data['description'] ?? null,
                $data['status'] ?? 'active',
                $id
            ]);
            
            return ['success' => true, 'message' => 'Product updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update product: ' . $e->getMessage()];
        }
    }
    
    /**
     * Delete product
     */
    public function delete($id) {
        try {
            // Delete product images first
            $images = $this->getProductImages($id);
            foreach ($images as $image) {
                if (file_exists(__DIR__ . '/../' . $image['image_path'])) {
                    unlink(__DIR__ . '/../' . $image['image_path']);
                }
            }
            
            // Delete product
            $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Product deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete product: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get product images
     */
    public function getProductImages($productId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, is_primary DESC");
            $stmt->execute([$productId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Add product image
     */
    public function addImage($productId, $imagePath, $isPrimary = false, $sortOrder = 0) {
        try {
            // If this is primary, unset other primary images
            if ($isPrimary) {
                $stmt = $this->db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?");
                $stmt->execute([$productId]);
            }
            
            $stmt = $this->db->prepare(
                "INSERT INTO product_images (product_id, image_path, is_primary, sort_order) 
                VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$productId, $imagePath, $isPrimary ? 1 : 0, $sortOrder]);
            
            return ['success' => true, 'message' => 'Image added successfully', 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add image: ' . $e->getMessage()];
        }
    }
    
    /**
     * Delete product image
     */
    public function deleteImage($imageId) {
        try {
            // Get image info
            $stmt = $this->db->prepare("SELECT * FROM product_images WHERE id = ?");
            $stmt->execute([$imageId]);
            $image = $stmt->fetch();
            
            if ($image) {
                // Delete file
                if (file_exists(__DIR__ . '/../' . $image['image_path'])) {
                    unlink(__DIR__ . '/../' . $image['image_path']);
                }
                
                // Delete from database
                $stmt = $this->db->prepare("DELETE FROM product_images WHERE id = ?");
                $stmt->execute([$imageId]);
                
                return ['success' => true, 'message' => 'Image deleted successfully'];
            }
            
            return ['success' => false, 'message' => 'Image not found'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete image: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update image sort order
     */
    public function updateImageOrder($imageId, $sortOrder) {
        try {
            $stmt = $this->db->prepare("UPDATE product_images SET sort_order = ? WHERE id = ?");
            $stmt->execute([$sortOrder, $imageId]);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        try {
            $stmt = $this->db->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get product count
     */
    public function getCount($filters = []) {
        try {
            $sql = "SELECT COUNT(*) as count FROM products WHERE 1=1";
            $params = [];
            
            if (!empty($filters['search'])) {
                $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            if (!empty($filters['category'])) {
                $sql .= " AND category = ?";
                $params[] = $filters['category'];
            }
            
            if (!empty($filters['status'])) {
                $sql .= " AND status = ?";
                $params[] = $filters['status'];
            }
            
            if (!empty($filters['user_id'])) {
                $sql .= " AND user_id = ?";
                $params[] = $filters['user_id'];
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch();
            
            return $result['count'];
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats($userId = null) {
        try {
            $userFilter = $userId ? " WHERE user_id = $userId" : "";
            
            // Total products
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM products" . $userFilter);
            $totalProducts = $stmt->fetch()['count'];
            
            // Total value
            $stmt = $this->db->query("SELECT SUM(price * stock) as total FROM products" . $userFilter);
            $totalValue = $stmt->fetch()['total'] ?? 0;
            
            // Active products
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'" . ($userId ? " AND user_id = $userId" : ""));
            $activeProducts = $stmt->fetch()['count'];
            
            // Low stock items (stock < 10) - for chart
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM products WHERE stock > 0 AND stock < 10" . ($userId ? " AND user_id = $userId" : ""));
            $lowStock = $stmt->fetch()['count'];
            
            // Out of stock
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM products WHERE stock = 0" . ($userId ? " AND user_id = $userId" : ""));
            $outOfStock = $stmt->fetch()['count'];
            
            // Category distribution
            $stmt = $this->db->query("SELECT category, COUNT(*) as count FROM products" . $userFilter . " GROUP BY category ORDER BY count DESC");
            $categoryDistribution = $stmt->fetchAll();
            
            // Recent products
            $stmt = $this->db->query("
                SELECT p.*, 
                       (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM products p" . $userFilter . " 
                ORDER BY p.created_at DESC 
                LIMIT 5
            ");
            $recentProducts = $stmt->fetchAll();
            
            return [
                'total_products' => $totalProducts,
                'total_value' => $totalValue,
                'active_products' => $activeProducts,
                'low_stock' => $lowStock,
                'out_of_stock' => $outOfStock,
                'category_distribution' => $categoryDistribution,
                'recent_products' => $recentProducts
            ];
        } catch (PDOException $e) {
            return null;
        }
    }
}

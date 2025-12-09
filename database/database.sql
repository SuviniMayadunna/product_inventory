-- Product Inventory Database Schema


-- Drop existing tables if they exist
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `users`;

-- Users table with role system
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('admin', 'user') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(200) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `user_id` INT NOT NULL,
  `status` ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_category` (`category`),
  INDEX `idx_status` (`status`),
  INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product Images table (multiple images per product)
CREATE TABLE `product_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_primary` BOOLEAN DEFAULT FALSE,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  INDEX `idx_product_id` (`product_id`),
  INDEX `idx_is_primary` (`is_primary`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin User', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample normal user (password: user123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('Normal User', 'user@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Insert sample categories and products (for admin user - user_id: 1)
INSERT INTO `products` (`name`, `price`, `stock`, `category`, `description`, `user_id`, `status`) VALUES
('Wireless Headphones', 89.99, 50, 'Electronics', 'High-quality wireless headphones with noise cancellation', 1, 'active'),
('Smart Watch', 199.99, 30, 'Electronics', 'Fitness tracker with heart rate monitor', 1, 'active'),
('Laptop Stand', 45.99, 100, 'Accessories', 'Adjustable aluminum laptop stand', 1, 'active'),
('USB-C Cable', 12.99, 200, 'Accessories', '6ft USB-C charging cable', 1, 'active'),
('Bluetooth Speaker', 65.99, 75, 'Electronics', 'Portable waterproof speaker', 1, 'active'),
('Desk Organizer', 24.99, 0, 'Office', 'Wooden desk organizer with multiple compartments', 1, 'out_of_stock'),
('Gaming Mouse', 79.99, 60, 'Electronics', 'RGB gaming mouse with programmable buttons', 1, 'active'),
('Notebook Set', 15.99, 150, 'Office', 'Set of 3 premium notebooks', 1, 'active');

-- Insert sample products for normal user (user_id: 2)
INSERT INTO `products` (`name`, `price`, `stock`, `category`, `description`, `user_id`, `status`) VALUES
('Wireless Keyboard', 59.99, 40, 'Electronics', 'Ergonomic wireless keyboard with long battery life', 2, 'active'),
('Phone Case', 19.99, 8, 'Accessories', 'Protective phone case with card holder', 2, 'active'),
('Water Bottle', 29.99, 100, 'Accessories', 'Insulated stainless steel water bottle', 2, 'active');

-- Create database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu items table
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NOT NULL,
    available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    notes TEXT,
    status ENUM('pending', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- Insert sample users
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@restaurant.com', '$2y$10$7YGSHnBqxI2CKvUPz8PLE.NAWtpm3uNAHVZxKMFVqgOmn4SBv7qiq', 'admin'),
('user', 'user@restaurant.com', '$2y$10$Jrbi4bzLO0LQtmI75r6EU.cqeNJ45k/URTqFeagLVJEhm6PfGhdme', 'user');

-- Insert sample categories
INSERT INTO categories (name, description) VALUES 
('Appetizers', 'Start your meal with our delicious appetizers'),
('Main Course', 'Our signature main dishes'),
('Desserts', 'Sweet treats to end your meal'),
('Beverages', 'Refreshing drinks and beverages'),
('Salads', 'Fresh and healthy salad options');

-- Insert sample menu items
INSERT INTO menu_items (name, description, price, category_id, available) VALUES 
('Caesar Salad', 'Fresh romaine lettuce with Caesar dressing and croutons', 350, 5, TRUE),
('Chicken Wings', 'Crispy wings with your choice of sauce', 550, 1, TRUE),
('Mozzarella Sticks', 'Golden fried mozzarella with marinara sauce', 400, 1, TRUE),
('Grilled Salmon', 'Fresh Atlantic salmon with vegetables and rice', 1200, 2, TRUE),
('Ribeye Steak', 'Premium 12oz ribeye with mashed potatoes', 1800, 2, TRUE),
('Chicken Alfredo', 'Creamy fettuccine pasta with grilled chicken', 650, 2, TRUE),
('Margherita Pizza', 'Classic pizza with tomato, mozzarella, and basil', 700, 2, TRUE),
('Vegetable Stir Fry', 'Mixed vegetables with tofu and brown rice', 450, 2, TRUE),
('Chocolate Cake', 'Rich chocolate layer cake with ganache', 300, 3, TRUE),
('Cheesecake', 'New York style cheesecake with berry sauce', 350, 3, TRUE),
('Tiramisu', 'Classic Italian dessert with espresso and mascarpone', 400, 3, TRUE),
('Coca Cola', 'Classic soft drink', 100, 4, TRUE),
('Iced Tea', 'Freshly brewed iced tea', 80, 4, TRUE),
('Fresh Lemonade', 'Homemade lemonade', 120, 4, TRUE),
('Coffee', 'Freshly brewed coffee', 90, 4, TRUE),
('Greek Salad', 'Tomatoes, cucumber, olives, and feta cheese', 380, 5, TRUE),
('Garden Salad', 'Mixed greens with house dressing', 250, 5, TRUE),
('Spinach Salad', 'Baby spinach with strawberries and walnuts', 320, 5, TRUE),
('Bruschetta', 'Toasted bread with tomato, garlic, and basil', 280, 1, TRUE),
('Shrimp Cocktail', 'Chilled shrimp with cocktail sauce', 850, 1, TRUE);

-- Create indexes for better performance
CREATE INDEX idx_menu_items_category ON menu_items(category_id);
CREATE INDEX idx_menu_items_available ON menu_items(available);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_order_items_order ON order_items(order_id);
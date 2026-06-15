-- Database Setup for GoFit Gamification

CREATE DATABASE IF NOT EXISTS gofit_db;
USE gofit_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL, -- In real app, hash this!
    avatar VARCHAR(255) DEFAULT 'img/hero/hero-2.jpg',
    points INT DEFAULT 0,
    tier VARCHAR(50) DEFAULT 'Rookie',
    joined_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    streak INT DEFAULT 0
);

-- 2. Rewards Table
CREATE TABLE IF NOT EXISTS rewards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    cost INT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-gift'
);

-- 3. User Rewards (Redemption History)
CREATE TABLE IF NOT EXISTS user_rewards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reward_id INT NOT NULL,
    coupon_code VARCHAR(50),
    redeemed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (reward_id) REFERENCES rewards(id)
);

-- 4. Activity Log (For History)
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    points_change INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- --- SEED DATA ---

-- Insert Mock Users (for Leaderboard)
INSERT INTO users (name, email, points, tier, avatar, password) VALUES 
('John Doe', 'john.doe@example.com', 2450, 'Elite', 'img/hero/hero-2.jpg', 'password123'),
('Sarah Connor', 'sarah@example.com', 5200, 'Legend', 'img/hero/hero-1.jpg', 'password123'),
('Mike Tyson', 'mike@example.com', 4800, 'Legend', 'img/hero/hero-2.jpg', 'password123'),
('Bruce Lee', 'bruce@example.com', 4500, 'Legend', 'img/hero/hero-3.jpg', 'password123'),
('Lara Croft', 'lara@example.com', 4100, 'Warrior', 'img/hero/hero-1.jpg', 'password123'),
('Rocky Balboa', 'rocky@example.com', 3900, 'Warrior', 'img/hero/hero-2.jpg', 'password123'),
('Wonder Woman', 'diana@example.com', 3600, 'Warrior', 'img/hero/hero-3.jpg', 'password123'),
('Thor Odinson', 'thor@example.com', 3200, 'Warrior', 'img/hero/hero-1.jpg', 'password123'),
('Hulk Hogan', 'hulk@example.com', 3000, 'Warrior', 'img/hero/hero-2.jpg', 'password123'),
('Black Widow', 'natasha@example.com', 2800, 'Elite', 'img/hero/hero-3.jpg', 'password123'),
('Captain America', 'steve@example.com', 2500, 'Elite', 'img/hero/hero-1.jpg', 'password123');

-- Insert Rewards
INSERT INTO rewards (title, description, cost, icon) VALUES
('Free Protein Shake', 'Redeem for a post-workout fuel up.', 500, 'fa-coffee'),
('10% Off Merch', 'Get a discount on your next gear purchase.', 1000, 'fa-shopping-bag'),
('Guest Pass', 'Bring a friend to train with you for a day.', 1500, 'fa-users'),
('Personal Training', 'One free session with a pro trainer.', 5000, 'fa-bolt'),
('GoFit Water Bottle', 'Stay hydrated with a premium bottle.', 2000, 'fa-tint'),
('Yoga Mat', 'High quality non-slip yoga mat.', 3500, 'fa-leaf'),
('Gym Towel', 'Microfiber towel for sweat sessions.', 800, 'fa-square'),
('1 Month Membership', 'Get a free month of access.', 12000, 'fa-id-card'),
('Massage Session', '30-minute recovery massage.', 6000, 'fa-magic'),
('Nutrition Plan', 'Customized diet plan by experts.', 4000, 'fa-cutlery'),
('Hoodie', 'Comfortable GoFit branded hoodie.', 4500, 'fa-shirtsinbulk'),
('Supplements Pack', 'Starter pack of vitamins/protein.', 5500, 'fa-medkit'),
('Locker Rental', 'Free locker rental for a month.', 1500, 'fa-lock'),
('Smart Band', 'Track your fitness stats.', 15000, 'fa-clock-o'),
('VIP Workshop', 'Access to exclusive fitness workshop.', 3000, 'fa-star');

-- Insert Initial Activity for John Doe
INSERT INTO activity_log (user_id, action, points_change, created_at) VALUES 
(1, 'Joined Challenge: Daily Step', 0, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'Workout Completed', 50, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(1, 'Class Attended', 100, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(1, 'Challenge Completed: Daily Step', 500, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'Referral Bonus', 200, DATE_SUB(NOW(), INTERVAL 1 DAY));

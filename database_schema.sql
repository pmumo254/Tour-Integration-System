-- Comprehensive Tourism Platform Database Schema
-- Database: safari_travel

-- Drop existing tables if needed (uncomment for fresh install)
-- DROP TABLE IF EXISTS payments;
-- DROP TABLE IF EXISTS bookings;
-- DROP TABLE IF EXISTS tour_guide_bookings;
-- DROP TABLE IF EXISTS accommodation_bookings;
-- DROP TABLE IF EXISTS tour_steps;
-- DROP TABLE IF EXISTS tour_guides;
-- DROP TABLE IF EXISTS accommodations;
-- DROP TABLE IF EXISTS tours;
-- DROP TABLE IF EXISTS companies;
-- DROP TABLE IF EXISTS service_providers;
-- DROP TABLE IF EXISTS users;
-- DROP TABLE IF EXISTS activity_logs;

-- Users table (tourists and service providers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    user_type ENUM('tourist', 'service_provider', 'admin') DEFAULT 'tourist',
    is_admin TINYINT(1) DEFAULT 0,
    is_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Service Providers table
CREATE TABLE IF NOT EXISTS service_providers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    business_license VARCHAR(100),
    tax_id VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Kenya',
    website VARCHAR(255),
    description TEXT,
    verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    verified_at TIMESTAMP NULL,
    verified_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_verification_status (verification_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Companies/Tour Operators table
CREATE TABLE IF NOT EXISTS companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_provider_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(50),
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_provider_id) REFERENCES service_providers(id) ON DELETE CASCADE,
    INDEX idx_service_provider_id (service_provider_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tours table
CREATE TABLE IF NOT EXISTS tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    tour_type ENUM('group', 'personal') DEFAULT 'group',
    price_kes INT NOT NULL,
    duration_days INT NOT NULL,
    available_spots INT DEFAULT 0,
    date_start DATE,
    date_end DATE,
    hero_image_url VARCHAR(500),
    description TEXT,
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    INDEX idx_company_id (company_id),
    INDEX idx_destination (destination),
    INDEX idx_tour_type (tour_type),
    INDEX idx_date_start (date_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tour Steps table (step-by-step information for tour guides)
CREATE TABLE IF NOT EXISTS tour_steps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    step_number INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    duration_hours DECIMAL(5,2),
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    INDEX idx_tour_id (tour_id),
    INDEX idx_step_number (step_number),
    UNIQUE KEY unique_tour_step (tour_id, step_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tour Guides table
CREATE TABLE IF NOT EXISTS tour_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_provider_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(50) NOT NULL,
    languages VARCHAR(255),
    specialties TEXT,
    experience_years INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    hourly_rate_kes INT DEFAULT 0,
    daily_rate_kes INT DEFAULT 0,
    is_available TINYINT(1) DEFAULT 1,
    verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    verified_at TIMESTAMP NULL,
    verified_by INT NULL,
    profile_image_url VARCHAR(500),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_provider_id) REFERENCES service_providers(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_service_provider_id (service_provider_id),
    INDEX idx_verification_status (verification_status),
    INDEX idx_is_available (is_available)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Accommodations table
CREATE TABLE IF NOT EXISTS accommodations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_provider_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    type ENUM('hotel', 'lodge', 'camp', 'resort', 'guesthouse') DEFAULT 'hotel',
    location VARCHAR(255) NOT NULL,
    city VARCHAR(100),
    description TEXT,
    amenities TEXT,
    price_per_night_kes INT NOT NULL,
    total_rooms INT DEFAULT 0,
    available_rooms INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    hero_image_url VARCHAR(500),
    contact_phone VARCHAR(50),
    contact_email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_provider_id) REFERENCES service_providers(id) ON DELETE CASCADE,
    INDEX idx_service_provider_id (service_provider_id),
    INDEX idx_location (location),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bookings table (for tours)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_id INT NOT NULL,
    num_people INT NOT NULL DEFAULT 1,
    total_amount_kes INT NOT NULL,
    customer_phone VARCHAR(50),
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    approval_status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    booking_date DATE,
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_tour_id (tour_id),
    INDEX idx_status (status),
    INDEX idx_approval_status (approval_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Accommodation Bookings table
CREATE TABLE IF NOT EXISTS accommodation_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    accommodation_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    num_rooms INT NOT NULL DEFAULT 1,
    num_guests INT NOT NULL DEFAULT 1,
    total_amount_kes INT NOT NULL,
    customer_phone VARCHAR(50),
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    approval_status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_accommodation_id (accommodation_id),
    INDEX idx_dates (check_in_date, check_out_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tour Guide Bookings table
CREATE TABLE IF NOT EXISTS tour_guide_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_guide_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    duration_hours DECIMAL(5,2),
    num_people INT NOT NULL DEFAULT 1,
    total_amount_kes INT NOT NULL,
    customer_phone VARCHAR(50),
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    approval_status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    location VARCHAR(255),
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_guide_id) REFERENCES tour_guides(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_tour_guide_id (tour_guide_id),
    INDEX idx_booking_date (booking_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    accommodation_booking_id INT,
    tour_guide_booking_id INT,
    amount_kes INT NOT NULL,
    payment_method ENUM('mpesa', 'card', 'bank_transfer', 'cash') DEFAULT 'mpesa',
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    mpesa_receipt VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    FOREIGN KEY (accommodation_booking_id) REFERENCES accommodation_bookings(id) ON DELETE SET NULL,
    FOREIGN KEY (tour_guide_booking_id) REFERENCES tour_guide_bookings(id) ON DELETE SET NULL,
    INDEX idx_booking_id (booking_id),
    INDEX idx_accommodation_booking_id (accommodation_booking_id),
    INDEX idx_tour_guide_booking_id (tour_guide_booking_id),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity Logs table (for admin monitoring)
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action_type VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Test Data

-- Admin User
INSERT INTO users (full_name, email, password_hash, phone, user_type, is_admin, is_verified) VALUES
('Administrator', 'admin@safari.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254700000000', 'admin', 1, 1)
ON DUPLICATE KEY UPDATE full_name=full_name;

-- Test Tourists
INSERT INTO users (full_name, email, password_hash, phone, user_type, is_verified) VALUES
('John Tourist', 'tourist1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254712345678', 'tourist', 1),
('Jane Traveler', 'tourist2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254723456789', 'tourist', 1),
('Mike Explorer', 'tourist3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254734567890', 'tourist', 1)
ON DUPLICATE KEY UPDATE full_name=full_name;

-- Test Service Providers
INSERT INTO users (full_name, email, password_hash, phone, user_type, is_verified) VALUES
('Safari Adventures Ltd', 'provider1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254745678901', 'service_provider', 1),
('Wildlife Tours Kenya', 'provider2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254756789012', 'service_provider', 1),
('Kenya Safari Experts', 'provider3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+254767890123', 'service_provider', 0)
ON DUPLICATE KEY UPDATE full_name=full_name;

-- Service Providers Details
INSERT INTO service_providers (user_id, company_name, business_license, tax_id, address, city, country, website, description, verification_status, verified_at, verified_by) VALUES
((SELECT id FROM users WHERE email = 'provider1@example.com'), 'Safari Adventures Ltd', 'BL-001-2024', 'TAX-001-2024', '123 Safari Street', 'Nairobi', 'Kenya', 'https://safariadventures.ke', 'Leading safari tour operator with 20+ years of experience', 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local')),
((SELECT id FROM users WHERE email = 'provider2@example.com'), 'Wildlife Tours Kenya', 'BL-002-2024', 'TAX-002-2024', '456 Wildlife Avenue', 'Mombasa', 'Kenya', 'https://wildlifetours.ke', 'Specializing in wildlife photography tours', 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local')),
((SELECT id FROM users WHERE email = 'provider3@example.com'), 'Kenya Safari Experts', 'BL-003-2024', 'TAX-003-2024', '789 Safari Road', 'Nairobi', 'Kenya', 'https://safariexperts.ke', 'New tour operator seeking verification', 'pending', NULL, NULL)
ON DUPLICATE KEY UPDATE company_name=company_name;

-- Companies/Tour Operators
INSERT INTO companies (service_provider_id, name, contact_email, contact_phone, rating, total_reviews) VALUES
((SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'Safari Adventures Tours', 'tours@safariadventures.ke', '+254745678901', 4.8, 150),
((SELECT id FROM service_providers WHERE company_name = 'Wildlife Tours Kenya'), 'Wildlife Tours', 'info@wildlifetours.ke', '+254756789012', 4.6, 89),
((SELECT id FROM service_providers WHERE company_name = 'Kenya Safari Experts'), 'Safari Experts', 'contact@safariexperts.ke', '+254767890123', 4.2, 45)
ON DUPLICATE KEY UPDATE name=name;

-- Tours
INSERT INTO tours (company_id, title, destination, tour_type, price_kes, duration_days, available_spots, date_start, date_end, hero_image_url, description, rating, total_reviews) VALUES
((SELECT id FROM companies WHERE name = 'Safari Adventures Tours'), 'Maasai Mara 3-Day Safari', 'Maasai Mara', 'group', 45000, 3, 12, '2024-06-01', '2024-06-03', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 'Experience the Great Migration in Maasai Mara. Includes game drives, accommodation, and meals.', 4.8, 120),
((SELECT id FROM companies WHERE name = 'Safari Adventures Tours'), 'Amboseli Elephant Safari', 'Amboseli', 'group', 35000, 2, 8, '2024-06-05', '2024-06-06', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 'Witness elephants with Mount Kilimanjaro backdrop. Perfect for photography enthusiasts.', 4.7, 95),
((SELECT id FROM companies WHERE name = 'Wildlife Tours'), 'Tsavo East & West Adventure', 'Tsavo', 'group', 55000, 4, 15, '2024-06-10', '2024-06-13', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 'Explore both Tsavo East and West National Parks. See the red elephants and diverse wildlife.', 4.6, 78),
((SELECT id FROM companies WHERE name = 'Wildlife Tours'), 'Lake Nakuru Bird Watching', 'Lake Nakuru', 'personal', 28000, 1, 4, '2024-06-15', '2024-06-15', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 'Personalized bird watching tour at Lake Nakuru. Perfect for bird enthusiasts.', 4.9, 45),
((SELECT id FROM companies WHERE name = 'Safari Experts'), 'Samburu Cultural Safari', 'Samburu', 'group', 42000, 3, 10, '2024-06-20', '2024-06-22', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 'Combine wildlife viewing with cultural experiences in Samburu. Meet local communities.', 4.5, 32)
ON DUPLICATE KEY UPDATE title=title;

-- Tour Steps (Step-by-step information)
INSERT INTO tour_steps (tour_id, step_number, title, description, location, duration_hours, image_url) VALUES
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 1, 'Departure from Nairobi', 'Early morning pickup from your hotel in Nairobi. Brief introduction and safari overview.', 'Nairobi', 2.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 2, 'Arrival at Maasai Mara', 'Arrive at the reserve entrance. Check-in at the lodge and lunch.', 'Maasai Mara Gate', 1.5, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 3, 'Afternoon Game Drive', 'First game drive to spot the Big Five. Witness the Great Migration if in season.', 'Maasai Mara Reserve', 3.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 4, 'Sunset & Dinner', 'Return to lodge for sunset viewing. Traditional dinner and cultural entertainment.', 'Lodge', 2.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 5, 'Full Day Game Drive', 'Early morning game drive (6 AM). Breakfast in the bush. Continue exploring the reserve.', 'Maasai Mara Reserve', 8.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 6, 'Return to Nairobi', 'Final morning game drive. Check-out and return journey to Nairobi.', 'Nairobi', 5.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),

((SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 1, 'Nairobi to Amboseli', 'Morning departure from Nairobi. Scenic drive with stops for photos.', 'Nairobi to Amboseli', 4.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 2, 'Lodge Check-in', 'Arrive at Amboseli lodge. Lunch and brief rest before afternoon activities.', 'Amboseli Lodge', 1.5, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 3, 'Afternoon Game Drive', 'Game drive focusing on elephant herds with Mount Kilimanjaro backdrop.', 'Amboseli National Park', 3.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 4, 'Sunset Photography', 'Sunset viewing point for iconic Kilimanjaro photos. Return for dinner.', 'Observation Hill', 2.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801'),
((SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 5, 'Morning Game Drive & Departure', 'Early morning game drive. Breakfast and return to Nairobi.', 'Amboseli to Nairobi', 5.0, 'https://images.unsplash.com/photo-1516426122078-c23e76319801')
ON DUPLICATE KEY UPDATE title=title;

-- Tour Guides
INSERT INTO tour_guides (service_provider_id, full_name, email, phone, languages, specialties, experience_years, rating, total_reviews, hourly_rate_kes, daily_rate_kes, is_available, verification_status, verified_at, verified_by, bio) VALUES
((SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'James Kipchoge', 'james@safariadventures.ke', '+254712345001', 'English, Swahili, Maasai', 'Big Five, Bird Watching, Photography', 15, 4.9, 200, 5000, 35000, 1, 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local'), 'Experienced guide with 15 years in the field. Expert in wildlife behavior and photography.'),
((SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'Sarah Wanjiku', 'sarah@safariadventures.ke', '+254712345002', 'English, Swahili, French', 'Cultural Tours, History, Nature Walks', 10, 4.8, 150, 4500, 30000, 1, 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local'), 'Passionate about sharing Kenyan culture and history. Fluent in multiple languages.'),
((SELECT id FROM service_providers WHERE company_name = 'Wildlife Tours Kenya'), 'David Ochieng', 'david@wildlifetours.ke', '+254712345003', 'English, Swahili, German', 'Wildlife Photography, Bird Watching', 12, 4.7, 180, 5500, 38000, 1, 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local'), 'Professional wildlife photographer and guide. Specializes in bird watching tours.'),
((SELECT id FROM service_providers WHERE company_name = 'Wildlife Tours Kenya'), 'Mary Akinyi', 'mary@wildlifetours.ke', '+254712345004', 'English, Swahili', 'Family Tours, Educational Tours', 8, 4.6, 120, 4000, 28000, 0, 'verified', NOW(), (SELECT id FROM users WHERE email = 'admin@safari.local'), 'Great with families and children. Makes learning about wildlife fun and engaging.'),
((SELECT id FROM service_providers WHERE company_name = 'Kenya Safari Experts'), 'Peter Kamau', 'peter@safariexperts.ke', '+254712345005', 'English, Swahili', 'Adventure Tours, Hiking', 5, 4.5, 60, 3500, 25000, 1, 'pending', NULL, NULL, 'Young and energetic guide. Specializes in adventure and hiking tours.')
ON DUPLICATE KEY UPDATE full_name=full_name;

-- Accommodations
INSERT INTO accommodations (service_provider_id, name, type, location, city, description, amenities, price_per_night_kes, total_rooms, available_rooms, rating, total_reviews, contact_phone, contact_email) VALUES
((SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'Mara Safari Lodge', 'lodge', 'Maasai Mara', 'Narok', 'Luxury lodge in the heart of Maasai Mara with stunning views.', 'WiFi, Pool, Restaurant, Bar, Spa', 25000, 20, 12, 4.8, 150, '+254745678901', 'lodge@safariadventures.ke'),
((SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'Amboseli View Camp', 'camp', 'Amboseli', 'Kajiado', 'Tented camp with views of Mount Kilimanjaro.', 'Restaurant, Bar, Campfire, WiFi', 15000, 15, 8, 4.6, 95, '+254745678902', 'camp@safariadventures.ke'),
((SELECT id FROM service_providers WHERE company_name = 'Wildlife Tours Kenya'), 'Tsavo Safari Resort', 'resort', 'Tsavo', 'Taita Taveta', 'Modern resort with all amenities near Tsavo National Park.', 'WiFi, Pool, Gym, Restaurant, Spa, Conference Room', 30000, 30, 18, 4.7, 120, '+254756789012', 'resort@wildlifetours.ke'),
((SELECT id FROM service_providers WHERE company_name = 'Wildlife Tours Kenya'), 'Nakuru Guesthouse', 'guesthouse', 'Lake Nakuru', 'Nakuru', 'Comfortable guesthouse near Lake Nakuru National Park.', 'WiFi, Restaurant, Parking', 8000, 10, 6, 4.5, 65, '+254756789013', 'guesthouse@wildlifetours.ke'),
((SELECT id FROM service_providers WHERE company_name = 'Kenya Safari Experts'), 'Samburu Eco Camp', 'camp', 'Samburu', 'Isiolo', 'Eco-friendly camp with sustainable practices.', 'Restaurant, Bar, Campfire, Solar Power', 12000, 12, 9, 4.4, 45, '+254767890123', 'camp@safariexperts.ke')
ON DUPLICATE KEY UPDATE name=name;

-- Sample Bookings
INSERT INTO bookings (user_id, tour_id, num_people, total_amount_kes, customer_phone, status, approval_status, booking_date) VALUES
((SELECT id FROM users WHERE email = 'tourist1@example.com'), (SELECT id FROM tours WHERE title = 'Maasai Mara 3-Day Safari'), 2, 90000, '+254712345678', 'confirmed', 'approved', '2024-06-01'),
((SELECT id FROM users WHERE email = 'tourist2@example.com'), (SELECT id FROM tours WHERE title = 'Amboseli Elephant Safari'), 1, 35000, '+254723456789', 'pending', 'pending', '2024-06-05')
ON DUPLICATE KEY UPDATE customer_phone=customer_phone;

-- Sample Accommodation Bookings
INSERT INTO accommodation_bookings (user_id, accommodation_id, check_in_date, check_out_date, num_rooms, num_guests, total_amount_kes, customer_phone, status, approval_status) VALUES
((SELECT id FROM users WHERE email = 'tourist1@example.com'), (SELECT id FROM accommodations WHERE name = 'Mara Safari Lodge'), '2024-06-01', '2024-06-03', 1, 2, 50000, '+254712345678', 'confirmed', 'approved'),
((SELECT id FROM users WHERE email = 'tourist2@example.com'), (SELECT id FROM accommodations WHERE name = 'Amboseli View Camp'), '2024-06-05', '2024-06-06', 1, 1, 15000, '+254723456789', 'pending', 'pending')
ON DUPLICATE KEY UPDATE customer_phone=customer_phone;

-- Sample Tour Guide Bookings
INSERT INTO tour_guide_bookings (user_id, tour_guide_id, booking_date, start_time, end_time, duration_hours, num_people, total_amount_kes, customer_phone, status, approval_status, location) VALUES
((SELECT id FROM users WHERE email = 'tourist1@example.com'), (SELECT id FROM tour_guides WHERE full_name = 'James Kipchoge'), '2024-06-02', '06:00:00', '18:00:00', 12.0, 2, 70000, '+254712345678', 'confirmed', 'approved', 'Maasai Mara'),
((SELECT id FROM users WHERE email = 'tourist3@example.com'), (SELECT id FROM tour_guides WHERE full_name = 'David Ochieng'), '2024-06-10', '08:00:00', '16:00:00', 8.0, 1, 44000, '+254734567890', 'pending', 'pending', 'Tsavo National Park')
ON DUPLICATE KEY UPDATE customer_phone=customer_phone;

-- Sample Payments
INSERT INTO payments (booking_id, accommodation_booking_id, tour_guide_booking_id, amount_kes, payment_method, payment_status, transaction_id) VALUES
((SELECT id FROM bookings WHERE customer_phone = '+254712345678' LIMIT 1), NULL, NULL, 90000, 'mpesa', 'completed', 'MPESA-001'),
(NULL, (SELECT id FROM accommodation_bookings WHERE customer_phone = '+254712345678' LIMIT 1), NULL, 50000, 'mpesa', 'completed', 'MPESA-002'),
(NULL, NULL, (SELECT id FROM tour_guide_bookings WHERE customer_phone = '+254712345678' LIMIT 1), 70000, 'mpesa', 'completed', 'MPESA-003')
ON DUPLICATE KEY UPDATE transaction_id=transaction_id;

-- Sample Activity Logs
INSERT INTO activity_logs (user_id, action_type, entity_type, entity_id, description, ip_address) VALUES
((SELECT id FROM users WHERE email = 'admin@safari.local'), 'user_login', 'user', (SELECT id FROM users WHERE email = 'admin@safari.local'), 'Admin logged in', '127.0.0.1'),
((SELECT id FROM users WHERE email = 'tourist1@example.com'), 'booking_created', 'booking', (SELECT id FROM bookings WHERE customer_phone = '+254712345678' LIMIT 1), 'Created tour booking', '127.0.0.1'),
((SELECT id FROM users WHERE email = 'admin@safari.local'), 'service_provider_verified', 'service_provider', (SELECT id FROM service_providers WHERE company_name = 'Safari Adventures Ltd'), 'Verified service provider', '127.0.0.1')
ON DUPLICATE KEY UPDATE description=description;

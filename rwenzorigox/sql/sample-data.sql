-- Sample data for RwenzoriGo

-- Insert sample users
INSERT INTO users (name, email, phone, password, address, user_type, status) VALUES
('John Customer', 'john@example.com', '+256700000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kampala, Uganda', 'user', 'active'),
('Sarah Customer', 'sarah@example.com', '+256700000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Entebbe, Uganda', 'user', 'active'),
('Mike Courier', 'mike@example.com', '+256700000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jinja, Uganda', 'courier', 'active'),
('Grace Courier', 'grace@example.com', '+256700000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mbarara, Uganda', 'courier', 'active');

-- Insert sample courier details
INSERT INTO couriers (user_id, vehicle_type, national_id, status, approval_date, available_balance) VALUES
(3, 'Motorcycle', 'CM123456789', 'approved', NOW(), 150.00),
(4, 'Motorcycle', 'CM987654321', 'approved', NOW(), 89.50);

-- Insert sample orders
INSERT INTO orders (order_number, user_id, courier_id, category_id, pickup_address, delivery_address, recipient_name, recipient_phone, parcel_size, parcel_weight, distance, calculated_price, payment_method, payment_status, order_status, rider_earnings) VALUES
('RG20231201001', 1, 3, 2, 'Kampala Road, Kampala', 'Nakawa Division, Kampala', 'David Smith', '+256700000011', 'medium', 3.5, 8.2, 12.50, 'cod', 'pending', 'delivered', 3.75),
('RG20231201002', 2, 4, 1, 'Entebbe Town', 'Kajjansi Town', 'Mary Johnson', '+256700000012', 'small', 0.5, 15.3, 8.00, 'pesapal', 'paid', 'in_transit', 2.40),
('RG20231201003', 1, NULL, 3, 'Kampala City Center', 'Mukono Town', 'Robert Brown', '+256700000013', 'large', 8.0, 22.7, 25.00, 'cod', 'pending', 'pending', 7.50);

-- Insert sample earnings
INSERT INTO earnings (courier_id, order_id, amount, status) VALUES
(3, 1, 3.75, 'available'),
(4, 2, 2.40, 'available');

-- Insert sample news
INSERT INTO news (title, content, image, author_id, status) VALUES
('RwenzoriGo Expands to New Cities', 'We are excited to announce that RwenzoriGo is now available in 5 new cities across Uganda. Our expansion will bring fast and reliable delivery services to more communities.', 'news1.jpg', 1, 'published'),
('New Mobile App Coming Soon', 'Stay tuned for our new mobile application that will make it even easier to send and track packages on the go. Launching next month!', 'news2.jpg', 1, 'published'),
('Holiday Delivery Schedule', 'Please note our updated delivery schedule during the holiday season. We remain committed to providing excellent service throughout the festivities.', NULL, 1, 'published');

-- Insert sample careers
INSERT INTO careers (title, description, requirements, location, job_type, status) VALUES
('Software Developer', 'We are looking for a skilled Software Developer to join our growing technology team. You will be responsible for developing and maintaining our delivery platform.', 'Bachelor''s degree in Computer Science, 2+ years experience, PHP/JavaScript skills', 'Kampala', 'Full-time', 'open'),
('Customer Support Specialist', 'Join our customer support team and help deliver exceptional service to our valued customers.', 'Excellent communication skills, customer service experience, problem-solving abilities', 'Kampala', 'Full-time', 'open'),
('Delivery Courier', 'Become a delivery courier and earn money while providing essential services to your community.', 'Valid driver''s license, smartphone, good knowledge of local areas', 'Multiple Locations', 'Part-time', 'open');

-- Insert sample gallery images
INSERT INTO gallery (title, image_path, category, status, uploaded_by) VALUES
('Fast Delivery', 'delivery1.jpg', 'deliveries', 'active', 1),
('Our Team', 'team1.jpg', 'team', 'active', 1),
('Company Event', 'event1.jpg', 'events', 'active', 1);

-- Insert sample notifications
INSERT INTO notifications (user_id, title, message, type, is_read) VALUES
(1, 'Order Delivered', 'Your order #RG20231201001 has been delivered successfully.', 'order', FALSE),
(2, 'Order In Transit', 'Your order #RG20231201002 is now in transit and on its way to you.', 'order', FALSE),
(3, 'New Order Available', 'A new delivery order is available in your area.', 'system', FALSE);
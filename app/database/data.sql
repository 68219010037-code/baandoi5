USE baandoi_db;
INSERT INTO users (username, password_hash, fullname, role) VALUES
('admin', '$2y$10$9jG9ncKOiPIRxMfoyTFBu.3GBjH0dvZz1VaNl9X3MswMkbIF2mg2O', 'ผู้ดูแลระบบ', 'admin'),
('staff', '$2y$10$7ErcOFsdWGWcbmWDfbdV5ufzbyYeS8DmK.1JJfe2GO8Q69JnKZfne', 'พนักงานหน้าร้าน', 'staff'),
('staff2', '$2y$10$7ErcOFsdWGWcbmWDfbdV5ufzbyYeS8DmK.1JJfe2GO8Q69JnKZfne', 'พนักงานกะเช้า', 'staff'),
('staff3', '$2y$10$7ErcOFsdWGWcbmWDfbdV5ufzbyYeS8DmK.1JJfe2GO8Q69JnKZfne', 'พนักงานกะบ่าย', 'staff'),
('staff4', '$2y$10$7ErcOFsdWGWcbmWDfbdV5ufzbyYeS8DmK.1JJfe2GO8Q69JnKZfne', 'พนักงานเสาร์อาทิตย์', 'staff');
INSERT INTO categories (name) VALUES ('กาแฟ'), ('ไม่มีกาแฟ'), ('เบเกอรี'), ('ชา'), ('ของหวาน');
INSERT INTO menus (name, category_id, price, is_available, image) VALUES
('เอสเปรสโซ', 1, 45, 1, 'espresso.jpg'),
('ลาเต้', 1, 55, 1, 'latte.jpg'),
('กาแฟเย็น', 1, 55, 1, 'iced-coffee.jpg'),
('โกโก้', 2, 50, 1, 'cocoa.jpg'),
('ชาเขียว', 4, 50, 0, NULL),
('ครัวซองต์', 3, 45, 1, 'croissant.jpg'),
('ไอศกรีม', 5, 40, 1, NULL);
INSERT INTO bookings (fullname, phone, booking_date, booking_time, people, zone, note, status, created_at) VALUES
('สมชาย ใจดี', '0812345678', '2026-07-05', '09:30', 2, 'ในร้าน', NULL, 'ยืนยันแล้ว', '2026-07-01 10:15:00'),
('สุดา รักเรียน', '0898765432', '2026-07-05', '13:00', 4, 'สวนวิวดอย', 'ขอโต๊ะริมระเบียง', 'รอยืนยัน', '2026-07-02 08:40:00'),
('วิชัย สอนดี', '0861112222', '2026-07-06', '10:00', 6, 'ในร้าน', 'ประชุมกลุ่มเล็ก', 'รอยืนยัน', '2026-07-03 14:05:00'),
('มานี มีสุข', '0823334444', '2026-07-07', '11:00', 3, 'สวนวิวดอย', NULL, 'ยกเลิก', '2026-07-04 09:00:00'),
('ปิติ ยินดี', '0845556666', '2026-07-08', '15:30', 5, 'ในร้าน', NULL, 'รอยืนยัน', '2026-07-05 16:20:00');

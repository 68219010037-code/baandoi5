# ระบบจองโต๊ะร้านกาแฟบ้านดอย (ใบงานที่ 5.1)

## ติดตั้ง
1. วางโฟลเดอร์ baandoi5 ใน C:\xampp\htdocs\
2. phpMyAdmin แท็บ SQL รัน app/database/schema.sql แล้วรัน app/database/data.sql
3. เปิด http://localhost/baandoi5/app/

บัญชีทดสอบ: admin / admin1234, staff / staff1234

## ฐานข้อมูล
- users(user_id PK, username, password_hash, fullname, role)
- categories(category_id PK, name)
- menus(menu_id PK, name, category_id FK -> categories, price, is_available, image)
- bookings(booking_id PK, fullname, phone, booking_date, booking_time, people, zone, note, status, created_at)

3NF: ชื่อหมวดหมู่แยกไว้ในตาราง categories จึงไม่เก็บซ้ำในตาราง menus

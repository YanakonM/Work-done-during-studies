# Web Mini Project — Social Network 🌐

เว็บ Social Network ขนาดเล็ก พัฒนาด้วย PHP และ MySQL

## เทคโนโลยี

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS

## ฟีเจอร์

- ระบบสมัครสมาชิก / ล็อกอิน / ล็อกเอาต์
- โพสต์และแสดงผลข้อความ
- ค้นหาผู้ใช้
- แก้ไขโปรไฟล์

## โครงสร้างไฟล์

| ไฟล์ | หน้าที่ |
|------|--------|
| `index.php` | หน้าล็อกอิน |
| `register.php` | หน้าสมัครสมาชิก |
| `home.php` | หน้าหลัก/ฟีด |
| `account.php` | หน้าโปรไฟล์ |
| `search.php` | ค้นหาผู้ใช้ |
| `conn.php` | เชื่อมต่อฐานข้อมูล |
| `sc_kkk.sql` | Database schema |

## การติดตั้ง

1. ติดตั้ง XAMPP หรือ WAMP
2. วางโฟลเดอร์นี้ใน `htdocs/`
3. นำเข้า `sc_kkk.sql` เข้า phpMyAdmin
4. แก้ไข `conn.php` ให้ตรงกับการตั้งค่าของคุณ
5. เปิดเบราว์เซอร์ที่ `http://localhost/Web Mini Project-social network/`

# คู่มือการนำระบบขึ้น GitHub และติดตั้งบน Server จริง

โปรเจกต์ของคุณพร้อมสำหรับการใช้งานแล้วครับ! ด้านล่างนี้คือขั้นตอนที่คุณต้องทำต่อเพื่อให้คนอื่นเข้าใช้งานได้

## 1. วิธีนำขึ้น GitHub (ครั้งแรก)

หากคุณยังไม่ได้สร้าง Repository บน GitHub ให้ไปที่ [github.com/new](https://github.com/new) แล้วสร้าง Repo ใหม่ (ตั้งชื่อว่า `grocery-inventory` ก็ได้ครับ) หลังจากนั้นรันคำสั่งเหล่านี้ใน Terminal ของคุณ:

```powershell
# 1. เชื่อมต่อกับ GitHub (แก้ <URL> เป็นลิงก์ของ GitHub คุณ)
git remote add origin <URL_จาก_GitHub>

# 2. ตั้งชื่อ Branch หลัก
git branch -M main

# 3. ส่งโค้ดขึ้น GitHub
git push -u origin main
```

---

## 2. ขั้นตอนการ Deploy บน Server (PHP Hosting / VPS)

เมื่อคุณต้องการนำไปรันบน Server จริง ให้ทำตามลำดับดังนี้:

### การเตรียมตัว (Server Requirements)
- PHP 8.2 หรือสูงกว่า
- MySQL / MariaDB
- เปิดใช้งาน Extension: `mbstring`, `gd`, `xml`, `zip`

### ขั้นตอนการติดตั้ง
1. **Clone โค้ดลงมา:**
   `git clone <URL_GitHub_ของคุณ>`

2. **ติดตั้ง Library (Backend):**
   `composer install --optimize-autoloader --no-dev`

3. **เตรียมไฟล์ Config:**
   - ก๊อปปี้ไฟล์ `.env.example` เป็น `.env`
   - รันคำสั่ง `php artisan key:generate`
   - แก้ไขค่า `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` ในไฟล์ `.env` ให้ตรงกับของ Server

4. **เตรียมฐานข้อมูล:**
   `php artisan migrate --force`

5. **ติดตั้งส่วนแสดงผล (Frontend):**
   `npm install && npm run build`

6. **ตั้งค่าสิทธิ์ (Permissions - สำหรับ Linux):**
   - `chmod -R 775 storage bootstrap/cache`
   - `chgrp -R www-data storage bootstrap/cache`

---

## ส่วนสำคัญเรื่องภาษาไทย (PDF)
- ฟอนต์ภาษาไทยถูกเก็บไว้ใน `public/fonts` และถูก Commit ขึ้นไปเรียบร้อยแล้ว
- เมื่อติดตั้งเสร็จบน Server จริง ให้รันคำสั่ง `php artisan view:clear` เพื่อรีเฟรชแคชของฟอนต์ครับ

หากติดปัญหาหน้าขาว หรือ PDF ไม่ออก ให้เช็คที่หน้า `Dashboard` ว่าไฟล์ใน `storage/logs` มี error อะไรแจ้งไว้หรือไม่ครับ

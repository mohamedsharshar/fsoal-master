<div align="center">
  <img src="public/site/assets/images/logo.png" alt="Fsoal Logo" width="200"/>
  <h1>مشروع فصول (Fsoal)</h1>
  <p>منصة تعليمية متكاملة لربط المعلمين بالطلاب وتقديم الدروس والمقررات الدراسية.</p>
</div>

## 📌 نظرة عامة
**فصول (Fsoal)** هو تطبيق ويب متطور مبني باستخدام إطار عمل **Laravel 12**، يهدف إلى توفير بيئة تعليمية تفاعلية. يوفر النظام لوحة تحكم متكاملة للإدارة باستخدام **Filament v3**، وواجهات مستخدم ديناميكية وسريعة باستخدام **Livewire v3**، مع الاعتماد على معمارية الوحدات (Modular Architecture) باستخدام `nwidart/laravel-modules` لفصل كل جزء من أجزاء النظام (Admin, Site, Auth... إلخ).

---

## ✨ المميزات الرئيسية
- **نظام مستخدمين متعدد الأدوار:** (مدير، معلم، طالب، وولي أمر).
- **إدارة المحتوى التعليمي:** إضافة المواد الدراسية، المراحل التعليمية، وتصنيفات الدروس.
- **الفصول الجماعية (Group Classes):** إمكانية إنشاء فصول جماعية وإدارتها.
- **باقات الاشتراك (Subscription Plans):** نظام متكامل للاشتراكات وتجديدها.
- **البحث المتقدم:** واجهة بحث مخصصة للطلاب للبحث عن المعلمين والمواد.
- **محفظة مالية (Wallet & Balances):** تتبع أرصدة المعلمين والطلاب.
- **نظام دعم فني (Tickets):** لاستقبال استفسارات وشكاوى المستخدمين.

---

## 🛠️ التقنيات المستخدمة
- **الخلفية (Backend):** Laravel 12, PHP 8.2+
- **لوحة التحكم (Admin Panel):** Filament v3
- **الواجهات التفاعلية (Frontend):** Livewire v3, Alpine.js, Tailwind CSS, Bootstrap
- **قاعدة البيانات:** MySQL
- **هيكلة المشروع:** `nwidart/laravel-modules`

---

## 🚀 متطلبات التشغيل
تأكد من توفر البرامج التالية على جهازك قبل البدء:
- PHP >= 8.2
- Composer >= 2.0
- Node.js & NPM
- MySQL Database

---

## ⚙️ طريقة التثبيت والتشغيل محلياً

1. **استنساخ المشروع (Clone):**
   ```bash
   git clone https://github.com/USERNAME/REPO_NAME.git
   cd fsoal-master
   ```

2. **تثبيت حزم PHP (Composer):**
   ```bash
   composer install
   ```

3. **تثبيت حزم JavaScript (NPM):**
   ```bash
   npm install
   ```

4. **إعداد ملف البيئة (.env):**
   قم بنسخ ملف `.env.example` إلى `.env` وقم بتعديل بيانات قاعدة البيانات:
   ```bash
   copy .env.example .env
   ```
   *تأكد من تعيين `APP_LOCALE=ar` و `DB_CONNECTION=mysql` و `APP_URL=http://127.0.0.1:8000`.*

5. **إنشاء مفتاح التطبيق:**
   ```bash
   php artisan key:generate
   ```

6. **تهيئة قاعدة البيانات وإضافة البيانات التجريبية:**
   ```bash
   php artisan migrate --seed
   ```

7. **توليد ملفات الواجهة الأمامية (Build Assets):**
   ```bash
   npm run build
   ```

8. **تشغيل خادم التطوير:**
   بفضل استخدام أداة `concurrently`، يمكنك تشغيل خادم Laravel وخادم Vite والـ Queue معاً بأمر واحد:
   ```bash
   npm run dev
   ```

---

## 📂 هيكلة المشروع (Modules)
يعتمد المشروع على نظام الوحدات (Modules) المتواجدة في مجلد `Modules/`. كل وحدة تعتبر تطبيقاً مصغراً مستقلاً بملفات الـ Controllers, Views, Routes, Migrations الخاصة بها.
أهم الوحدات:
- **`Admin`**: تحتوي على لوحة تحكم Filament وموارد الإدارة.
- **`Site`**: تحتوي على واجهات الموقع للمستخدمين (Livewire Components & Blade Views).

---

## 👨‍💻 المساهمة (Contributing)
للمساهمة في المشروع:
1. قم بعمل Fork للمستودع.
2. أنشئ فرع جديد (`git checkout -b feature/AmazingFeature`).
3. قم بتأكيد التغييرات (`git commit -m 'Add some AmazingFeature'`).
4. ارفع التغييرات إلى فرعك (`git push origin feature/AmazingFeature`).
5. افتح Pull Request.

---
*تم إعداد هذا الملف لتسهيل عملية تنصيب وتطوير مشروع فصول.*
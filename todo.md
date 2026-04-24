# خطة التنفيذ - نادي رياضي (Sports Club GP1)

> الخطة الحالية تغطي 5 مراحل فقط. بقية الوحدات ستُضاف لاحقًا.

---

## المرحلة 1: إصلاح الأخطاء (Cleanup) 🔧

- [x] 1.1 إصلاح Bug في `User.php` — حذف method `user()` الذاتية
- [x] 1.2 إضافة `'status'` إلى `$fillable` في `User.php`

---

## المرحلة 2: الصلاحيات (RBAC) 🔐

- [x] 2.1 تحديث `RbacSeeder` — إضافة صلاحيات members.* (وبقية الصلاحيات الحالية)
- [x] 2.2 تشغيل `php artisan db:seed --class=RbacSeeder` ✅

---

## المرحلة 3: قاعدة البيانات (Database) 🗄️

- [x] 3.1 إكمال migration `subscriptions` (إضافة الحقول)
- [x] 3.2 إكمال migration `payments` (إضافة الحقول)
- [x] 3.3 إكمال migration `attendances` (إضافة الحقول)
- [x] 3.4 تشغيل `php artisan migrate` ✅

---

## المرحلة 4: النماذج (Models) 📦

- [x] 4.1 إنشاء `Member` model مع العلاقات (user, subscriptions, attendances)
- [x] 4.2 إضافة علاقة `member()` في `User.php`
- [x] 4.3 إضافة علاقة `subscriptions()` في `SubscriptionType.php`

---

## المرحلة 5: وحدة الأعضاء (Members Module) 👥

- [x] 5.1 إنشاء `MemberController` (index, create, store, show, edit, update, destroy, toggleStatus)
- [x] 5.2 إنشاء `MembersExport` للتصدير (Excel + PDF)
- [x] 5.3 إضافة routes للأعضاء في `web.php`
- [x] 5.4 إنشاء views: index, create, edit, show, pdf
- [x] 5.5 إضافة رابط الأعضاء في الـ sidebar

---

## المراحل المؤجلة (لاحقًا) ⏳
- وحدة الاشتراكات (Subscriptions)
- وحدة المدفوعات (Payments)
- وحدة الحضور (Attendance)
- البرامج والجلسات التدريبية (Training)
- التقارير ولوحة التحكم (Reports & Dashboard)
- تحسين سجل النشاطات (Activity Logs)
- لوحة الموظف (Employee Panel)
- لوحة المدرب (Coach Panel)
- لوحة العضو (Member Panel)
- الواجهة العربية RTL

---

## ملاحظات مهمة ⚠️
- أي أمر `migrate` أو `seed` أو حذف ملف → **يحتاج موافقة المستخدم أولاً**
- يفضل تنفيذ المراحل بالترتيب لتجنب أخطاء التبعيات

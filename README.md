# نظام إدارة طلبات المطعم — Native PHP & PDO

مشروع Backend مبني بـ **Native PHP 8+** و**MySQL (PDO)** لإدارة طلبات المطعم (`index.php`, `create.php`, `edit.php`, `delete.php`) مع نظام تسجيل دخول وجلسات (`login.php`, `logout.php`).

## عرض عملي (Demo Video)
https://drive.google.com/file/d/1GNt_3K5WFKnDFlclrDezHeYsoeBa4yQ1/view?usp=drive_link
> - [مشاهدة فيديو التشغيل والتجربة](#)

## المتطلبات
- PHP 8.x مع تفعيل `pdo_mysql`
- MySQL / MariaDB
- سيرفر محلي مثل **Laragon** (Apache على المنفذ `8080` في إعدادي الحالي)

## خطوات التشغيل
1. أنشئ قاعدة البيانات `restaurant_native` واستورد ملف `database.sql` (إن وُجد).
2. راجع إعدادات الاتصال في `config/db.php`.
3. شغّل المشروع عبر Laragon على `http://localhost:8080/restaurant-native-sample/` أو عبر:
   ```bash
   php -S localhost:8000

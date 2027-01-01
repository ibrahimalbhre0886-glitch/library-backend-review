# تنظيم Backend – تطبيق استعارة الكتب

## توزيع المسؤوليات

- `app/Http/Controllers/Api/User`: استقبال طلبات المستخدم، استدعاء الخدمة المناسبة، وإرجاع Resource. لا توضع عمليات قاعدة البيانات أو منطق العمل هنا.
- `app/Http/Requests/User`: التحقق من مدخلات الطلب.
- `app/Http/Resources/User`: تحديد شكل JSON الذي يرجع إلى تطبيق Flutter.
- `app/Services`: منطق العمل والوصول إلى الموديلات وتنفيذ عمليات الإنشاء والتعديل والحذف.
- `app/QueryFilters`: البحث والفلترة والترتيب المسموح به عبر معاملات URL فقط. الإضافة والتعديل والحذف ليست مسؤولية هذا المجلد.
- `app/Models`: تمثيل جداول قاعدة البيانات والعلاقات بينها.
- `routes/api.php` و`routes/User.php`: تسجيل مسارات API وربطها بالـControllers والـMiddleware.

## الملفات الأساسية للمستخدم

### Profile
- `ProfileController` يستدعي `ProfileService` لعمليات تعديل الملف الشخصي وكلمة المرور واللغة والصورة.
- `ProfileUpdateRequest`, `ChangePasswordRequest`, `ChangeLanguageRequest`, `AvatarUploadRequest` تتحقق من البيانات.
- `ProfileResource` يرجع بيانات المستخدم ورابط الصورة عند توفرها.

### Favorites
- `FavoriteController` يستدعي `FavoriteService` لعرض المفضلة وإضافتها وحذفها.
- `FavoriteFilter` يفلتر مفضلات المستخدم الحالي فقط، ويدعم book_id وعنوان الكتاب والترتيب.
- الحذف مقيد بعلاقة المستخدم الحالي لتجنب حذف مفضلات مستخدم آخر.

### Books, Categories, Authors
- Controllers تستدعي الخدمات ولا تنفذ استعلامات قاعدة البيانات مباشرة.
- Services تستخدم QueryFilters لجلب القوائم والبحث والترتيب.
- موارد JSON مستقلة لكل نوع.

## تشغيل المشروع

1. انسخ `.env.example` إلى `.env` واضبط إعدادات قاعدة البيانات.
2. نفّذ `composer install`.
3. نفّذ `php artisan key:generate`.
4. نفّذ `php artisan migrate --seed` إذا كانت قاعدة البيانات جديدة.
5. نفّذ `php artisan storage:link` لعرض الصور المخزنة على القرص public.
6. شغّل `php artisan serve`.

> ملاحظة الفحص: تم إجراء فحص صياغة PHP باستخدام `php -l`. تعذر تشغيل اختبارات Laravel/Pint في بيئة تجهيز الملف لأن امتدادي PHP `mbstring` و`xml` غير متاحين فيها. يجب تشغيل الاختبارات بعد تفعيلهما في بيئة التطوير.

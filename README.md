# Signal-Permafrost

## نظرة عامة
تم إنشاء هذا المشروع تلقائياً باستخدام وكيل الذكاء الاصطناعي المتقدم.

## نوع المشروع
scientific research

## الوحدات الرئيسية
data_collection, signal_processing, permafrost_analysis, research_publications, team_management

## الجداول في قاعدة البيانات
module, page, permission, user, user_permission, page_permission, data_collection, signal_processing, permafrost_analysis, research_publication, team_member

## كيفية التشغيل
1. تأكد من تثبيت Docker و Docker Compose.
2. انتقل إلى مجلد المشروع:
   ```bash
   cd "Signal-Permafrost"
   ```
3. شغل الحاويات:
   ```bash
   docker-compose up -d
   ```
4. افتح المتصفح على: [http://localhost](http://localhost)

## هيكل المشروع
- `database/schema.sql` – مخطط قاعدة البيانات
- `backend/` – واجهة برمجة التطبيقات (PHP)
- `frontend/` – الواجهة الأمامية (PHP + HTML + JS)
- `docker-compose.yml` – تشغيل المشروع بضغطة واحدة

## الصلاحيات المبدئية
- الضيف: ['home', 'research_overview', 'publications']...
- المستخدم: ['home', 'research_overview', 'data_visualization']...
- المدير: ['admin_dashboard', 'data_collection_management', 'research_publications_management']...

## ملاحظات
تم إنشاء هذا المشروع بواسطة وكيل master_agent. يمكنك تعديله يدوياً حسب الحاجة.


## 📧 للتواصل
almednyakrm@gmail.com

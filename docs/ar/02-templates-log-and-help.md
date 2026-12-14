# Whats360 لـMODX - القوالب واللوج وHelp

## تاب القوالب (Templates)

تلات قوالب بتتخزن في إعداد النظام `whats360.templates`: **New order**، **Order status**، **Custom message**.

- المتغيّر بيتكتب بين أقواس: `{order_id}`، `{site_name}`، `{customer_name}`.
- أي متغيّر مش معروف بيفضل زي ما هو، فالغلط الإملائي يبان في الرسالة بدل ما يختفي.
- **Save templates** بيحفظ التلاتة.

## تاب اللوج (Log)

كل محاولة بتتكتب في جدول قاعدة البيانات `whats360_log`:

| العمود | المعنى |
| --- | --- |
| when | وقت المحاولة |
| event | text أو image أو document |
| recipient | الرقم اللي اتبعت له |
| status | success أو error |
| message | نص الرسالة |
| response | رد الـAPI، وفيه معرّف رسالة المزوّد |
| ms | زمن الرحلة بالمللي ثانية |

- **Refresh** بيعيد تحميل الجدول.
- **Clear log** بيفضّي الجدول.
- الجدول بيتعمل على التركيب وبيتمسح على الإلغاء. خد نسخة منه قبل الإلغاء لو محتاج السجل.

## تاب Help

تاب Help جوه صفحة الإدارة فيه نفس الشرح، عشان المحرّر اللي مش بيفتح GitHub يعرف كل حقل وزرار بيعمل إيه.

## أماكن الملفات

- صفحة الإدارة: Extras > Whats360 (namespace `whats360`، controller `index`)
- إعدادات النظام: مجموعة `whats360.*`
- الكور: `core/components/whats360/` (controller وservice وprocessors وtemplates وlexicon)
- الأصول: `assets/components/whats360/` (connector وCSS وJS)
- جدول قاعدة البيانات: `whats360_log`

## الإلغاء

من Extras > Installer. الـresolver بيشيل جدول `whats360_log` والإعدادات بتتشال مع الحزمة.

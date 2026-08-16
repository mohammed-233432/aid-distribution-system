from reportlab.lib.enums import TA_RIGHT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import Paragraph, SimpleDocTemplate, Spacer, PageBreak
import os

pdf_path = os.path.join(os.path.dirname(__file__), 'project-summary.pdf')
font_path = r'C:\Windows\Fonts\Arial.ttf'
if os.path.exists(font_path):
    pdfmetrics.registerFont(TTFont('Arial', font_path))
    default_font = 'Arial'
else:
    default_font = 'Helvetica'

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='RightHeading', parent=styles['Heading1'], fontName=default_font, alignment=TA_RIGHT, spaceAfter=12, fontSize=18))
styles.add(ParagraphStyle(name='SectionTitle', parent=styles['Heading2'], fontName=default_font, alignment=TA_RIGHT, spaceAfter=10, fontSize=14))
styles.add(ParagraphStyle(name='Body', parent=styles['Normal'], fontName=default_font, alignment=TA_RIGHT, fontSize=11, leading=16))
styles.add(ParagraphStyle(name='ProjectBullet', parent=styles['Normal'], fontName=default_font, alignment=TA_RIGHT, leftIndent=14, bulletIndent=8, bulletFontName=default_font, fontSize=11, leading=16))

content = []

content.append(Paragraph('ملف شرح مشروع AidDistribution', styles['RightHeading']))
content.append(Paragraph('هذا المستند يشرح البنية العامة لتطبيق AidDistribution وميزاته وطريقة عمله.', styles['Body']))
content.append(Spacer(1, 12))

content.append(Paragraph('النظرة العامة', styles['SectionTitle']))
content.append(Paragraph(
    'AidDistribution هو نظام لإدارة توزيع المساعدات بالمخازن والعائلات. التطبيق مبني باستخدام Laravel 13 و PHP 8.3، ويعتمد على قواعد بيانات MySQL أو أي قاعدة بيانات مدعومة من Laravel.',
    styles['Body']))

content.append(Paragraph('الاعتمادات الرئيسية', styles['SectionTitle']))
content.append(Paragraph('المكتبات المستخدمة عبر composer:', styles['Body']))
for item in [
    'laravel/framework ^13.8',
    'barryvdh/laravel-dompdf ^3.1',
    'mpdf/mpdf ^8.3',
    'simplesoftwareio/simple-qrcode ^4.2',
]:
    content.append(Paragraph(item, styles['ProjectBullet']))

content.append(Paragraph('الكيانات الأساسية (Models)', styles['SectionTitle']))
for item in [
    'User: مستخدمو النظام مع أدوار Manager و Storekeeper و Distributor.',
    'Warehouse: المخازن، مع علاقات إلى المخزون.',
    'Inventory: عناصر المخزون، كمية، تاريخ انتهاء صلاحية، ومخزن مرتبط.',
    'Family: العائلات المستفيدة مع بيانات الاسم والعدد والعنوان واحتياجات خاصة ورمز QR.',
    'Distribution: سجل التوزيعات مرتبط بالعائلة والعنصر والمستخدم وتاريخ التوزيع.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(Paragraph('العلاقات بين النماذج', styles['SectionTitle']))
content.append(Paragraph('العلاقات الرئيسية في التطبيق هي:', styles['Body']))
for item in [
    'Family واحد له العديد من Distributions.',
    'Warehouse واحد له العديد من Inventories.',
    'Inventory ينتمي إلى Warehouse واحد وله العديد من Distributions.',
    'Distribution ينتمي إلى Family و Inventory و User.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(Paragraph('التحكم والوصول', styles['SectionTitle']))
content.append(Paragraph(
    'النظام يستخدم التحكم بالمستخدمين عبر Auth و middleware للتأكد من الأدوار. المدير وأمين المخزن يمكنهما إدارة المخازن والمخزون والعائلات، بينما يمكن للموزع فقط عرض بيانات العائلات والتوزيعات.',
    styles['Body']))

content.append(Paragraph('تدفق الوظائف الأساسية', styles['SectionTitle']))
for item in [
    'تسجيل الدخول والخروج: AuthController تتحكم في عرض نموذج الدخول وتسجيل الدخول وتسجيل الخروج.',
    'لوحة التحكم: DashboardController يعرض إحصائيات المخازن والعائلات والعناصر والتوزيعات والإشعارات عن المخزون المنخفض والانتهاء القريب.',
    'المخازن: WarehouseController يوفر CRUD للمخازن.',
    'المخزون: InventoryController يوفر عرض وتصفية العناصر حسب المخزن والبحث وإضافة وتعديل وحذف عناصر المخزون.',
    'العائلات: FamilyController يوفر عرض القائمة، إنشاء العائلة، تعديلها، حذفها، وعرض تفاصيل العائلة، بالإضافة إلى صفحة QR مخصصة.',
    'التوزيعات: DistributionController يوفر عرض سجل التوزيعات، إنشاء توزيع جديد مع اختيار العائلة والصنف وتطبيق قيود الكمية، وإلغاء التوزيع مع إرجاع الكمية إلى المخزون.',
    'التقارير: ReportController ينشئ ملفات PDF لتقارير المخزون المنخفض والتوزيعات.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(PageBreak())

content.append(Paragraph('القيود وقواعد الأعمال', styles['SectionTitle']))
content.append(Paragraph('القواعد المهمة في التطبيق:', styles['Body']))
for item in [
    'حد التوزيع الشهري لكل عائلة قابل للتكوين في config/aid.php، افتراضياً 2 توزيعات في الشهر.',
    'عندما يتم تسجيل التوزيع، ينقص المخزون من quantity في جدول inventories.',
    'عند إلغاء التوزيع، تعود الكمية إلى المخزون تلقائياً.',
    'يوجد تحذير لعناصر المخزون المنخفضة وأخرى التي تقترب من تاريخ الانتهاء.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(Paragraph('البنية الأساسية لقاعدة البيانات', styles['SectionTitle']))
content.append(Paragraph('الجداول الرئيسية ومحتوياتها:', styles['Body']))
for item in [
    'users: id، name، email، password، role، timestamps.',
    'warehouses: id، warehouse_name، location، timestamps.',
    'inventories: id، item_name، quantity، expiry_date، warehouse_id، timestamps.',
    'families: id، family_name، members_count، address، special_needs، qr_code، timestamps.',
    'distributions: id، family_id، item_id، quantity_distributed، distribution_date، user_id، timestamps.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(Paragraph('واجهة المستخدم وقوالب العرض', styles['SectionTitle']))
content.append(Paragraph(
    'الملفات تحت resources/views تحتوي على صفحات تسجيل الدخول، لوحة التحكم، إدارة المخازن، إدارة المخزون، العائلات، التوزيعات، والتقارير. التقارير تُولَّد باستخدام قوالب HTML مخصصة ثم تُحوَّل إلى PDF عبر mPDF.',
    styles['Body']))

content.append(Paragraph('ملفات المساعدة والإعدادات', styles['SectionTitle']))
for item in [
    'config/aid.php: الإعدادات الخاصة بحد التوزيع الشهري وتنبيه انتهاء الصلاحية.',
    'app/Services/AidRules.php: يتحقق من الحد الشهري للعائلة قبل حفظ التوزيع.',
    'app/Services/PdfExport.php: يستخدم Mpdf لإنشاء ملفات PDF من قوالب Blade.',
]:
    content.append(Paragraph(item, styles['Bullet']))

content.append(Paragraph('ملاحظات إضافية', styles['SectionTitle']))
content.append(Paragraph(
    'الواجهة العربية مدعومة، ويستخدم التطبيق تخويل الأدوار عبر middleware لضمان الوصول المناسب. هناك أيضاً دعم لرموز QR في نموذج العائلة وملفات PDF، لكنه يمكن إلغاء ظهوره في واجهة قائمة العائلات حسب الطلب.',
    styles['Body']))

content.append(Spacer(1, 20))
content.append(Paragraph('انتهى شرح المشروع.', styles['Body']))

with open(pdf_path, 'wb') as f:
    doc = SimpleDocTemplate(f, pagesize=A4, rightMargin=2*cm, leftMargin=2*cm, topMargin=2*cm, bottomMargin=2*cm)
    doc.build(content)

print(f'Created PDF: {pdf_path}')

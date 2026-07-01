<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';
// هذه الصفحة عامة، لا نطلب جلسة، لكن نتحقق إن وجدت لعرض اسم المستخدم في الهيدر
include '../includes/header.php';
?>

<style>
    .about-hero {
        background: linear-gradient(135deg, #1a2a4a 0%, #2c3e6b 100%);
        color: white;
        padding: 50px 40px;
        border-radius: 20px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(26, 42, 74, 0.25);
    }
    .about-hero h1 {
        font-size: 36px;
        margin: 0 0 10px;
    }
    .about-hero h1 i {
        color: #ffd700;
    }
    .about-hero p {
        font-size: 18px;
        opacity: 0.9;
        max-width: 700px;
        margin: 0 auto;
    }
    .about-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin: 30px 0;
    }
    .about-card {
        background: white;
        padding: 30px 25px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        text-align: center;
        transition: all 0.3s ease;
        border-bottom: 5px solid #ffd700;
    }
    .about-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }
    .about-card .icon {
        font-size: 48px;
        color: #1a2a4a;
        margin-bottom: 15px;
        display: block;
    }
    .about-card h3 {
        color: #1a2a4a;
        margin: 0 0 10px;
        font-size: 20px;
    }
    .about-card p {
        color: #5a6a7a;
        line-height: 1.7;
        margin: 0;
    }
    .about-mission {
        background: #f8fafc;
        border-radius: 18px;
        padding: 35px 40px;
        border-right: 6px solid #ffd700;
        margin-top: 20px;
    }
    .about-mission h3 {
        color: #1a2a4a;
        margin-top: 0;
    }
    .about-mission p {
        color: #4a5a6a;
        line-height: 1.8;
    }
    @media (max-width: 600px) {
        .about-hero { padding: 30px 20px; }
        .about-hero h1 { font-size: 28px; }
        .about-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- قسم الترحيب -->
<div class="about-hero">
    <h1><i class="fas fa-graduation-cap"></i> نظام الإرشاد الأكاديمي</h1>
    <p>منصة متكاملة لإدارة العملية الإرشادية بين المستشارين الأكاديميين والطلاب، تهدف إلى تنظيم وتسهيل متابعة المسيرة الجامعية.</p>
</div>

<!-- بطاقات الميزات -->
<div class="about-grid">
    <div class="about-card">
        <span class="icon"><i class="fas fa-users-cog"></i></span>
        <h3>إدارة متكاملة</h3>
        <p>نظام شامل يدير الطلاب، المستشارين، الأقسام، والمقررات الدراسية في مكان واحد.</p>
    </div>
    <div class="about-card">
        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
        <h3>جلسات إرشادية</h3>
        <p>تسجيل وتوثيق جلسات الإرشاد الأكاديمي مع إمكانية إضافة الملاحظات والتوصيات.</p>
    </div>
    <div class="about-card">
        <span class="icon"><i class="fas fa-chart-line"></i></span>
        <h3>تقارير وإحصائيات</h3>
        <p>عرض تقارير فورية عن أعداد الطلاب، المقررات، والتسجيلات لاتخاذ القرارات.</p>
    </div>
    <div class="about-card">
        <span class="icon"><i class="fas fa-search"></i></span>
        <h3>بحث متقدم</h3>
        <p>إمكانية البحث في جميع بيانات النظام (طلاب، مقررات، مستشارين، تسجيلات) بسهولة.</p>
    </div>
</div>

<!-- الرؤية والرسالة -->
<div class="about-mission">
    <h3>🎯 رؤيتنا</h3>
    <p>نسعى إلى تقديم بيئة أكاديمية متطورة تعزز التواصل بين المستشارين والطلاب، وتسهم في رفع كفاءة العملية الإرشادية باستخدام أحدث تقنيات الويب.</p>
    <br>
    <h3>📌 رسالتنا</h3>
    <p>تمكين المستشارين الأكاديميين من أداء مهامهم بكفاءة عالية من خلال نظام مرن وسهل الاستخدام، يضمن دقة البيانات وسهولة الوصول إليها في أي وقت.</p>
</div>

<?php include '../includes/footer.php'; ?>

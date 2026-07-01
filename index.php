<?php
// Full Name: Ameera Ramy Abu_Mostafa
// University ID: 20211873
// هذه هي الصفحة الرئيسية (Landing Page) للنظام
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الإرشاد الأكاديمي - الرئيسية</title>
    <!-- ربط الخطوط والأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- ربط ملف CSS الأساسي للحفاظ على بعض التنسيقات العامة، لكننا سنضع التنسيقات الخاصة هنا -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ===== إعادة تعيين بعض تنسيقات الصفحة الرئيسية ===== */
        body {
            margin: 0;
            padding: 0;
            background: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== الهيدر الخاص بالصفحة الرئيسية ===== */
        .landing-header {
            background: #ffffff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
        }
        .landing-header .logo {
            font-size: 24px;
            font-weight: 800;
            color: #1a2a4a;
        }
        .landing-header .logo i {
            color: #ffd700;
            margin-left: 10px;
        }
        .landing-header .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .landing-header .nav-links a {
            text-decoration: none;
            color: #2d3748;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .landing-header .nav-links a:hover {
            background: #f0f4f9;
        }
        .landing-header .nav-links .btn-login {
            background: #1a2a4a;
            color: white !important;
            font-weight: 600;
        }
        .landing-header .nav-links .btn-login:hover {
            background: #ffd700;
            color: #1a2a4a !important;
        }

        /* ===== القسم الرئيسي (Hero) ===== */
        .hero-section {
            background: linear-gradient(135deg, #1a2a4a 0%, #2c3e6b 100%);
            color: white;
            padding: 80px 30px;
            text-align: center;
            border-radius: 0 0 40px 40px;
            margin-bottom: 50px;
            box-shadow: 0 8px 30px rgba(26, 42, 74, 0.2);
        }
        .hero-section h1 {
            font-size: 48px;
            margin: 0 0 15px;
            font-weight: 800;
        }
        .hero-section h1 i {
            color: #ffd700;
        }
        .hero-section p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            opacity: 0.9;
            line-height: 1.8;
        }
        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .hero-buttons a {
            text-decoration: none;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .hero-buttons .btn-primary {
            background: #ffd700;
            color: #1a2a4a;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        .hero-buttons .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
        }
        .hero-buttons .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .hero-buttons .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: #ffd700;
            transform: translateY(-3px);
        }

        /* ===== بطاقات الميزات ===== */
        .features-section {
            max-width: 1200px;
            margin: 0 auto 50px;
            padding: 0 20px;
        }
        .features-section h2 {
            text-align: center;
            color: #1a2a4a;
            font-size: 32px;
            margin-bottom: 40px;
        }
        .features-section h2 i {
            color: #ffd700;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        .feature-card {
            background: white;
            padding: 30px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            border-bottom: 5px solid #ffd700;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .feature-card .icon {
            font-size: 48px;
            color: #1a2a4a;
            margin-bottom: 15px;
            display: block;
        }
        .feature-card h3 {
            color: #1a2a4a;
            margin: 0 0 10px;
        }
        .feature-card p {
            color: #5a6a7a;
            line-height: 1.6;
            margin: 0;
        }

        /* ===== قسم الحث على الإجراء (CTA) ===== */
        .cta-section {
            background: #1a2a4a;
            color: white;
            text-align: center;
            padding: 60px 20px;
            margin: 0 20px 50px;
            border-radius: 30px;
            box-shadow: 0 8px 30px rgba(26, 42, 74, 0.15);
        }
        .cta-section h2 {
            font-size: 32px;
            margin: 0 0 15px;
        }
        .cta-section p {
            font-size: 18px;
            opacity: 0.85;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        .cta-section .btn-cta {
            background: #ffd700;
            color: #1a2a4a;
            padding: 15px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 20px;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.2);
        }
        .cta-section .btn-cta:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 30px rgba(255, 215, 0, 0.4);
        }

        /* ===== تذييل الصفحة ===== */
        .landing-footer {
            text-align: center;
            padding: 30px 20px;
            color: #6c7a8a;
            border-top: 1px solid #e9edf2;
            background: white;
        }
        .landing-footer p {
            margin: 5px 0;
        }
        .landing-footer .footer-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .landing-footer .footer-links a {
            color: #1a2a4a;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .landing-footer .footer-links a:hover {
            color: #ffd700;
        }

        /* ===== تجاوب مع الجوال ===== */
        @media (max-width: 768px) {
            .hero-section {
                padding: 50px 20px;
            }
            .hero-section h1 {
                font-size: 32px;
            }
            .hero-section p {
                font-size: 17px;
            }
            .hero-buttons a {
                padding: 12px 25px;
                font-size: 16px;
                width: 100%;
                justify-content: center;
            }
            .landing-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
            .landing-header .nav-links {
                justify-content: center;
            }
            .features-grid {
                grid-template-columns: 1fr;
            }
            .cta-section {
                margin: 0 10px 30px;
                padding: 40px 15px;
            }
            .cta-section h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- الهيدر العلوي -->
    <!-- ========================================== -->
    <header class="landing-header">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i> نظام الإرشاد الأكاديمي
        </div>
        <div class="nav-links">
            <a href="pages/about.php"><i class="fas fa-info-circle"></i> عن المنصة</a>
            <a href="pages/contact.php"><i class="fas fa-envelope"></i> اتصل بنا</a>
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</a>
        </div>
    </header>

    <!-- ========================================== -->
    <!-- القسم الرئيسي (Hero) -->
    <!-- ========================================== -->
    <section class="hero-section">
        <h1><i class="fas fa-graduation-cap"></i> نظام الإرشاد الأكاديمي</h1>
        <p>
            منصة متكاملة تهدف إلى تنظيم وإدارة العملية الإرشادية بين المستشارين الأكاديميين والطلاب،
            لتسهيل متابعة المسيرة الجامعية بكفاءة واحترافية.
        </p>
        <div class="hero-buttons">
            <a href="login.php" class="btn-primary"><i class="fas fa-rocket"></i> ابدأ الآن</a>
            <a href="pages/about.php" class="btn-outline"><i class="fas fa-info-circle"></i> تعرف على المنصة</a>
            <a href="pages/contact.php" class="btn-outline"><i class="fas fa-headset"></i> تواصل معنا</a>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- بطاقات الميزات (Features) -->
    <!-- ========================================== -->
    <section class="features-section">
        <h2><i class="fas fa-cogs"></i> ماذا تقدم المنصة؟</h2>
        <div class="features-grid">
            <div class="feature-card">
                <span class="icon"><i class="fas fa-users-cog"></i></span>
                <h3>إدارة متكاملة</h3>
                <p>إدارة الطلاب، المستشارين، الأقسام، والمقررات الدراسية في لوحة تحكم واحدة.</p>
            </div>
            <div class="feature-card">
                <span class="icon"><i class="fas fa-calendar-check"></i></span>
                <h3>جلسات إرشادية</h3>
                <p>تسجيل وتوثيق جلسات الإرشاد مع إمكانية إضافة الملاحظات والتوصيات.</p>
            </div>
            <div class="feature-card">
                <span class="icon"><i class="fas fa-chart-pie"></i></span>
                <h3>تقارير دقيقة</h3>
                <p>عرض إحصائيات وتقارير فورية عن أعداد الطلاب، المقررات، والتسجيلات.</p>
            </div>
            <div class="feature-card">
                <span class="icon"><i class="fas fa-search"></i></span>
                <h3>بحث متقدم</h3>
                <p>البحث بسهولة في جميع بيانات النظام: طلاب، مقررات، مستشارين، وتسجيلات.</p>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- قسم الحث على التسجيل / الدخول (CTA) -->
    <!-- ========================================== -->
    <section class="cta-section">
        <h2>🚀 هل أنت مستشار أكاديمي؟</h2>
        <p>قم بتسجيل الدخول الآن للوصول إلى لوحة التحكم وإدارة بيانات الطلاب والمقررات بكل سهولة.</p>
        <a href="login.php" class="btn-cta"><i class="fas fa-arrow-left"></i> اذهب إلى لوحة التحكم</a>
    </section>

    <!-- ========================================== -->
    <!-- تذييل الصفحة (Footer) -->
    <!-- ========================================== -->
    <footer class="landing-footer">
        <div class="footer-links">
            <a href="login.php">تسجيل الدخول</a>
            <a href="pages/about.php">عن المنصة</a>
            <a href="pages/contact.php">اتصل بنا</a>
        </div>
        <p>جميع الحقوق محفوظة &copy; 2026 - نظام الإرشاد الأكاديمي | جامعة ...</p>
        <p style="font-size: 13px; color: #aaa;">تم التطوير بواسطة: Reeman Shehri </p>
    </footer>

</body>
</html>

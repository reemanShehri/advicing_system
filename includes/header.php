<?php
// Full Name: Ameera Ramy
// University ID: 20211873
// ملاحظة: session_start() تتم في كل صفحة قبل تضمين هذا الملف
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الإرشاد الأكاديمي</title>

    <!-- أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- ربط ملف CSS الأساسي (باقي التنسيقات العامة) -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- ========================================== -->
    <!-- جميع تنسيقات الهيدر داخلياً (Internal CSS) -->
    <!-- ========================================== -->
    <style>
        /* ------ الهيدر العام ------ */
        .main-header {
            background: linear-gradient(135deg, #0f1a30 0%, #1a2a4a 50%, #243b66 100%);
            padding: 0 25px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            border-bottom: 3px solid #ffd700;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 75px;
            gap: 15px;
        }

        /* ------ الشعار والعلامة التجارية ------ */
        .header-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 200px;
        }

        .brand-icon {
            background: #ffd700;
            color: #0f1a30;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.3);
            transition: 0.3s;
        }
        .brand-icon:hover {
            transform: rotate(10deg) scale(1.05);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #a0b8d9;
            font-weight: 400;
            letter-spacing: 1px;
        }

        /* ------ قائمة التنقل ------ */
        .header-nav {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .nav-list {
            display: flex;
            list-style: none;
            gap: 4px;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .nav-list li a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .nav-list li a i {
            font-size: 15px;
        }

        .nav-list li a:hover {
            background: rgba(255, 215, 0, 0.15);
            color: #ffd700;
            transform: translateY(-2px);
        }

        .nav-list li a:active {
            transform: scale(0.95);
        }

        /* ------ قسم المستخدم (أيمن الهيدر) ------ */
        .header-user {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 200px;
            justify-content: flex-end;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 10px;
            background: rgba(255, 255, 255, 0.07);
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: 0.3s;
        }
        .user-profile:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .user-avatar {
            color: #ffd700;
            font-size: 32px;
            display: flex;
            align-items: center;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-name {
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
        }

        .user-role {
            color: #a0b8d9;
            font-size: 11px;
        }

        /* ------ زر الخروج ------ */
        .logout-btn {
            background: rgba(231, 74, 59, 0.15);
            color: #ff6b6b;
            padding: 8px 16px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(231, 74, 59, 0.2);
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #e74a3b;
            color: #ffffff;
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(231, 74, 59, 0.3);
        }

        /* ------ زر الـ Hamburger للجوال ------ */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            padding: 5px 10px;
        }

        /* ------ التجاوب مع شاشات الجوال والتابلت ------ */
        @media (max-width: 1024px) {
            .header-container {
                height: 65px;
                padding: 0 10px;
            }
            .brand-title {
                font-size: 17px;
            }
            .nav-list li a {
                font-size: 12px;
                padding: 6px 10px;
            }
            .nav-list li a i {
                font-size: 13px;
            }
            .user-name {
                font-size: 12px;
            }
        }

        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .header-nav {
                display: none;
                position: absolute;
                top: 65px;
                left: 0;
                right: 0;
                background: #0f1a30;
                flex-direction: column;
                padding: 15px 20px;
                border-bottom: 3px solid #ffd700;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            }
            .header-nav.active {
                display: flex;
            }

            .nav-list {
                flex-direction: column;
                gap: 6px;
                width: 100%;
            }
            .nav-list li a {
                padding: 12px 16px;
                font-size: 15px;
                border-radius: 10px;
                justify-content: flex-start;
                background: rgba(255,255,255,0.03);
            }
            .nav-list li a:hover {
                background: rgba(255, 215, 0, 0.12);
            }

            .header-user {
                min-width: auto;
                gap: 8px;
            }
            .user-info {
                display: none;
            }
            .user-profile {
                padding: 6px 10px;
            }
            .user-avatar {
                font-size: 28px;
            }
            .logout-btn span {
                display: none;
            }
            .logout-btn {
                padding: 8px 12px;
                font-size: 18px;
            }
            .brand-subtitle {
                display: none;
            }
            .brand-title {
                font-size: 16px;
            }
            .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .main-header {
                padding: 0 12px;
            }
            .header-container {
                height: 58px;
            }
            .brand-title {
                font-size: 14px;
            }
            .brand-icon {
                width: 32px;
                height: 32px;
                font-size: 15px;
            }
        }
    </style>
    <!-- ===== نهاية تنسيقات الهيدر ===== -->

</head>
<body>
    <!-- ===== بداية الهيدر ===== -->
    <header class="main-header">
        <div class="header-container">
            <!-- القسم الأيسر: الشعار + الاسم -->
            <div class="header-brand">
                <div class="brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-title">نظام الإرشاد الأكاديمي</span>
                    <span class="brand-subtitle">Academic Advising System</span>
                </div>
            </div>

            <!-- القسم الأوسط: قائمة التنقل -->
            <nav class="header-nav" id="mainNav">
               <ul class="nav-list">
    <li><a href="<?php echo BASE_URL; ?>dashboard.php" class="nav-link"><i class="fas fa-home"></i> الرئيسية</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/departments.php" class="nav-link"><i class="fas fa-building"></i> الأقسام</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/advisors.php" class="nav-link"><i class="fas fa-user-tie"></i> المستشارين</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/students.php" class="nav-link"><i class="fas fa-user-graduate"></i> الطلاب</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/courses.php" class="nav-link"><i class="fas fa-book"></i> المقررات</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/registration.php" class="nav-link"><i class="fas fa-pen"></i> التسجيل</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/sessions.php" class="nav-link"><i class="fas fa-calendar-check"></i> الجلسات</a></li>
    <li><a href="<?php echo BASE_URL; ?>pages/reports.php" class="nav-link"><i class="fas fa-chart-bar"></i> التقارير</a></li>
</ul>
            </nav>

            <!-- القسم الأيمن: معلومات المستخدم + خروج -->
            <div class="header-user">
                <?php if (isset($_SESSION['advisor_id'])): ?>
                    <div class="user-profile">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="user-info">
                            <span class="user-name"><?php echo $_SESSION['advisor_name']; ?></span>
                            <span class="user-role">مستشار أكاديمي</span>
                        </div>
                    </div>


                    <!--  -->
                  <a href="<?php echo BASE_URL; ?>logout.php" class="logout-btn">
    <i class="fas fa-sign-out-alt"></i>
    <span>خروج</span>
</a>


<!--  -->
                <?php else: ?>
                    <a href="../login.php" class="login-btn-header" style="background:#ffd700; color:#1a2a4a; padding:8px 20px; border-radius:50px; text-decoration:none; font-weight:bold;">
                        <i class="fas fa-sign-in-alt"></i> دخول
                    </a>
                <?php endif; ?>
            </div>

            <!-- زر القائمة للجوال (Hamburger) -->
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- ===== بداية المحتوى الرئيسي ===== -->
    <main class="main-content">

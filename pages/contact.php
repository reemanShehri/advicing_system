<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';
// هذه الصفحة عامة، لا تطلب جلسة
include '../includes/header.php';

$success_msg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // محاكاة إرسال البريد (لن نرسل فعلياً، لكن نظهر رسالة نجاح)
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // تخزين مؤقت في الجلسة لعرض رسالة نجاح (اختياري)
    if (!empty($name) && !empty($email) && !empty($message)) {
        $success_msg = '<div class="alert-success">✅ تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.</div>';
    } else {
        $success_msg = '<div class="alert-error">⚠️ الرجاء ملء جميع الحقول المطلوبة.</div>';
    }
}
?>

<style>
    .contact-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin: 20px 0 30px;
    }
    .contact-info {
        background: white;
        padding: 30px 30px 40px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }
    .contact-info h2 {
        color: #1a2a4a;
        margin-top: 0;
        border-bottom: 3px solid #ffd700;
        padding-bottom: 15px;
    }
    .contact-info .info-item {
        display: flex;
        align-items: center;
        gap: 18px;
        margin: 25px 0;
        padding: 12px 15px;
        background: #f8fafc;
        border-radius: 12px;
        transition: 0.3s;
    }
    .contact-info .info-item:hover {
        background: #edf2f7;
    }
    .contact-info .info-item i {
        font-size: 28px;
        color: #1a2a4a;
        width: 40px;
        text-align: center;
    }
    .contact-info .info-item .text {
        flex: 1;
    }
    .contact-info .info-item .text strong {
        display: block;
        color: #1a2a4a;
        font-size: 16px;
    }
    .contact-info .info-item .text span {
        color: #5a6a7a;
        font-size: 14px;
    }

    .contact-form-box {
        background: white;
        padding: 30px 30px 40px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }
    .contact-form-box h2 {
        color: #1a2a4a;
        margin-top: 0;
        border-bottom: 3px solid #ffd700;
        padding-bottom: 15px;
    }
    .contact-form-box .form-group {
        margin-bottom: 18px;
    }
    .contact-form-box label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 5px;
        color: #333;
    }
    .contact-form-box input,
    .contact-form-box textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #d1d9e6;
        border-radius: 10px;
        font-size: 15px;
        transition: 0.3s;
        font-family: inherit;
    }
    .contact-form-box input:focus,
    .contact-form-box textarea:focus {
        border-color: #1a2a4a;
        outline: none;
        box-shadow: 0 0 0 4px rgba(26, 42, 74, 0.08);
    }
    .contact-form-box .btn-submit {
        background: #1a2a4a;
        color: white;
        border: none;
        padding: 14px 35px;
        border-radius: 50px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
    }
    .contact-form-box .btn-submit:hover {
        background: #ffd700;
        color: #1a2a4a;
        transform: scale(1.02);
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border-right: 5px solid #28a745;
        font-weight: 500;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border-right: 5px solid #dc3545;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        .contact-info, .contact-form-box {
            padding: 20px;
        }
    }
</style>

<div class="page-header">
    <h1><i class="fas fa-envelope"></i> اتصل بنا</h1>
</div>

<?php echo $success_msg; ?>

<div class="contact-wrapper">
    <!-- معلومات الاتصال -->
    <div class="contact-info">
        <h2>📬 معلومات الاتصال</h2>
        <p style="color: #5a6a7a; margin-bottom: 25px;">يسعدنا تواصلك معنا! يمكنك التواصل عبر القنوات التالية، أو استخدام النموذج المجاور.</p>

        <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div class="text">
                <strong>العنوان</strong>
                <span>جامعة ... - مبنى الإدارة - الدور الثاني</span>
            </div>
        </div>
        <div class="info-item">
            <i class="fas fa-phone-alt"></i>
            <div class="text">
                <strong>الهاتف</strong>
                <span>+970 59 123 4567</span>
            </div>
        </div>
        <div class="info-item">
            <i class="fas fa-envelope"></i>
            <div class="text">
                <strong>البريد الإلكتروني</strong>
                <span>advising@university.edu</span>
            </div>
        </div>
        <div class="info-item">
            <i class="fas fa-clock"></i>
            <div class="text">
                <strong>أوقات العمل</strong>
                <span>الأحد - الخميس: 9:00 صباحاً - 5:00 مساءً</span>
            </div>
        </div>

        <div style="margin-top: 30px; background: #ffd700; color: #1a2a4a; padding: 15px 20px; border-radius: 12px; text-align: center; font-weight: 600;">
            <i class="fas fa-headset"></i> فريق الدعم الفني على مدار الساعة
        </div>
    </div>

    <!-- نموذج الاتصال -->
    <div class="contact-form-box">
        <h2>✉️ أرسل رسالة</h2>
        <form method="post" action="">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="name" placeholder="أدخل اسمك" required>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" placeholder="بريدك الإلكتروني" required>
            </div>
            <div class="form-group">
                <label>الموضوع</label>
                <input type="text" name="subject" placeholder="موضوع الرسالة" required>
            </div>
            <div class="form-group">
                <label>الرسالة</label>
                <textarea name="message" rows="5" placeholder="اكتب رسالتك هنا..." required></textarea>
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> إرسال الرسالة
            </button>
        </form>
        <p style="color: #8a9aaa; font-size: 13px; margin-top: 15px; text-align: center;">سنرد على رسالتك خلال 24 ساعة كحد أقصى.</p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

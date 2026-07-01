<?php
// Full Name: [Ameera Ramy]
// University ID: [ 20211873]
session_start();
if (isset($_SESSION['advisor_id'])) {
    header("Location: dashboard.php");
    exit();
}
include 'includes/config.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM academic_advisors WHERE university_email = :email");
    $stmt->execute(['email' => $email]);
    $advisor = $stmt->fetch(PDO::FETCH_ASSOC);

    // مقارنة مباشرة (للتبسيط) - ينصح باستخدام password_hash() في التطبيقات الحقيقية
    if ($advisor && $password == $advisor['password']) {
        $_SESSION['advisor_id'] = $advisor['advisor_id'];
        $_SESSION['advisor_name'] = $advisor['first_name'] . ' ' . $advisor['last_name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h2>تسجيل الدخول</h2>
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <div class="input-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">دخول</button>
        </form>
        <p class="hint">للاختبار: admin@university.edu / admin123</p>
    </div>
</body>
</html>

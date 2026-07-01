<?php
// Full Name: Ameera Ramy
// University ID: 20211873

session_start();

// 2. تدمير جميع بيانات الجلسة
session_unset();     // إفراغ مصفوفة الجلسة
session_destroy();   // تدمير الجلسة

// 3. حذف الكوكيز الخاصة بالجلسة من المتصفح (لضمان التخلص الكامل)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. التوجيه إلى الصفحة الرئيسية (index.php)
header("Location: index.php");
exit();
?>

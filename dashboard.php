<?php
// Full Name: Ameera Ramy
// University ID: 20211873
session_start();
if (!isset($_SESSION['advisor_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/config.php';
include 'includes/header.php';

// جلب جميع الإحصائيات
$countStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$countCourses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$countAdvisors = $pdo->query("SELECT COUNT(*) FROM academic_advisors")->fetchColumn();
$countDepartments = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
$countSessions = $pdo->query("SELECT COUNT(*) FROM academic_advising_sessions")->fetchColumn();

// جلب آخر 5 طلاب تم إضافتهم (لإضفاء الحيوية)
$recentStudents = $pdo->query("SELECT first_name, last_name, university_id FROM students ORDER BY student_id DESC LIMIT 5")->fetchAll();
?>

<!-- ====== كود التنسيق الخاص بالداشبورد ====== -->
<style>
    .dashboard-welcome {
        background: linear-gradient(135deg, #1a2a4a 0%, #2c3e6b 100%);
        color: white;
        padding: 30px 35px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 8px 20px rgba(26, 42, 74, 0.25);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .dashboard-welcome h1 {
        font-size: 28px;
        margin: 0;
        font-weight: 700;
    }
    .dashboard-welcome h1 span {
        color: #ffd700;
    }
    .dashboard-welcome p {
        margin: 8px 0 0;
        opacity: 0.85;
        font-size: 16px;
    }
    .dashboard-welcome .date-badge {
        background: rgba(255,255,255,0.15);
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 14px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,255,255,0.1);
    }

    /* بطاقات الإحصائيات */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: white;
        border-radius: 18px;
        padding: 20px 18px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border-right: 6px solid #1a2a4a;
        transition: all 0.3s ease;
        text-align: center;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    }
    .stat-card .stat-icon {
        font-size: 34px;
        margin-bottom: 5px;
        display: block;
    }
    .stat-card .stat-number {
        font-size: 36px;
        font-weight: 800;
        color: #1a2a4a;
        margin: 5px 0;
    }
    .stat-card .stat-label {
        color: #6c7a8a;
        font-size: 15px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    /* ألوان مميزة لكل بطاقة */
    .stat-card:nth-child(1) { border-right-color: #4e73df; }
    .stat-card:nth-child(2) { border-right-color: #1cc88a; }
    .stat-card:nth-child(3) { border-right-color: #36b9cc; }
    .stat-card:nth-child(4) { border-right-color: #f6c23e; }
    .stat-card:nth-child(5) { border-right-color: #e74a3b; }

    /* الإجراءات السريعة */
    .quick-actions {
        background: white;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        margin-bottom: 35px;
    }
    .quick-actions h3 {
        margin-top: 0;
        color: #1a2a4a;
        font-size: 20px;
        margin-bottom: 20px;
        border-bottom: 2px solid #f0f4f9;
        padding-bottom: 12px;
    }
    .quick-actions .actions-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .quick-actions .actions-grid a {
        background: #f8fafc;
        color: #1a2a4a;
        padding: 12px 22px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        border: 1px solid #e9edf2;
    }
    .quick-actions .actions-grid a:hover {
        background: #1a2a4a;
        color: white;
        border-color: #1a2a4a;
        transform: scale(1.02);
    }

    /* جدول آخر الطلاب */
    .recent-section {
        background: white;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .recent-section h3 {
        margin-top: 0;
        color: #1a2a4a;
        font-size: 18px;
        margin-bottom: 15px;
    }
    .recent-section table {
        width: 100%;
        border-collapse: collapse;
    }
    .recent-section table th {
        background: transparent;
        color: #6c7a8a;
        font-weight: 600;
        font-size: 13px;
        padding: 10px 0;
        text-align: right;
        border-bottom: 2px solid #edf2f7;
    }
    .recent-section table td {
        padding: 12px 0;
        border-bottom: 1px solid #f0f4f9;
        color: #2d3748;
    }
    .recent-section table tr:last-child td {
        border-bottom: none;
    }
    .badge {
        background: #e2e8f0;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #2d3748;
    }
    @media (max-width: 600px) {
        .dashboard-welcome { flex-direction: column; align-items: start; gap: 10px; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .quick-actions .actions-grid a { width: 100%; text-align: center; }
    }
</style>

<!-- ====== محتوى الصفحة ====== -->
<div class="dashboard-welcome">
    <div>
        <h1>مرحباً بك، <span><?php echo $_SESSION['advisor_name']; ?></span> 👋</h1>
        <p>📊 لوحة تحكم نظام الإرشاد الأكاديمي - نظرة عامة على النظام</p>
    </div>
    <div class="date-badge">
        📅 <?php echo date('d / m / Y'); ?>
    </div>
</div>

<!-- بطاقات الإحصائيات -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">👨‍🎓</span>
        <div class="stat-number"><?php echo $countStudents; ?></div>
        <div class="stat-label">إجمالي الطلاب</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number"><?php echo $countCourses; ?></div>
        <div class="stat-label">المقررات الدراسية</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon">🧑‍🏫</span>
        <div class="stat-number"><?php echo $countAdvisors; ?></div>
        <div class="stat-label">المستشارين الأكاديميين</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon">🏛️</span>
        <div class="stat-number"><?php echo $countDepartments; ?></div>
        <div class="stat-label">الأقسام العلمية</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon">🗓️</span>
        <div class="stat-number"><?php echo $countSessions; ?></div>
        <div class="stat-label">جلسات الإرشاد</div>
    </div>
</div>

<!-- الإجراءات السريعة -->
<div class="quick-actions">
    <h3>⚡ إجراءات سريعة</h3>
    <div class="actions-grid">
        <a href="pages/students.php">➕ إضافة طالب</a>
        <a href="pages/courses.php">📖 إضافة مقرر</a>
        <a href="pages/advisors.php">👤 إضافة مستشار</a>
        <a href="pages/departments.php">🏛️ إضافة قسم</a>
        <a href="pages/registration.php">📝 تسجيل طالب بمقرر</a>
        <a href="pages/sessions.php">📅 تسجيل جلسة إرشاد</a>
        <a href="pages/reports.php">📊 عرض التقارير</a>
    </div>
</div>

<!-- عرض آخر الطلاب المضافين -->
<div class="recent-section">
    <h3>🆕 أحدث الطلاب المسجلين</h3>
    <?php if (count($recentStudents) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>الرقم الجامعي</th>
                <th>الاسم الكامل</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentStudents as $student): ?>
            <tr>
                <td><strong><?php echo $student['university_id']; ?></strong></td>
                <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                <td><span class="badge">✅ نشط</span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="color: #888; text-align: center;">لا يوجد طلاب مسجلون حتى الآن.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

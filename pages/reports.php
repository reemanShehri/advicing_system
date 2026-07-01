<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';

if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// جلب جميع الإحصائيات
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalAdvisors = $pdo->query("SELECT COUNT(*) FROM academic_advisors")->fetchColumn();
$totalDepartments = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
$totalRegistrations = $pdo->query("SELECT COUNT(*) FROM student_registration")->fetchColumn();
$totalSessions = $pdo->query("SELECT COUNT(*) FROM academic_advising_sessions")->fetchColumn();

// أحدث 5 تسجيلات
$recentRegs = $pdo->query("
    SELECT r.*, s.first_name as fname, s.last_name as lname, c.course_name
    FROM student_registration r
    JOIN students s ON r.student_id = s.student_id
    JOIN courses c ON r.course_id = c.course_id
    ORDER BY r.registration_date DESC LIMIT 5
")->fetchAll();

// توزيع الطلاب حسب الأقسام
$deptStats = $pdo->query("
    SELECT d.department_name, COUNT(s.student_id) as count
    FROM departments d
    LEFT JOIN students s ON d.department_id = s.department_id
    GROUP BY d.department_id
")->fetchAll();

include '../includes/header.php';
?>

<style>
    .page-header { margin-bottom: 25px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 35px; }
    .stat-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); text-align: center; border-top: 5px solid #1a2a4a; }
    .stat-card .number { font-size: 32px; font-weight: 800; color: #1a2a4a; }
    .stat-card .label { color: #6c7a8a; font-size: 14px; }
    .report-section { background: white; border-radius: 15px; padding: 20px 25px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 25px; }
    .report-section h3 { margin-top: 0; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; padding: 10px; text-align: center; border-bottom: 2px solid #e9edf2; }
    td { padding: 10px; text-align: center; border-bottom: 1px solid #edf2f7; }
    .badge { background: #e2e8f0; padding: 3px 12px; border-radius: 20px; font-size: 12px; }
    @media (max-width: 600px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>

<div class="page-header">
    <h1><i class="fas fa-chart-pie"></i> التقارير والإحصائيات</h1>
</div>

<!-- بطاقات الإحصائيات -->
<div class="stats-grid">
    <div class="stat-card" style="border-top-color:#4e73df;"><div class="number"><?php echo $totalStudents; ?></div><div class="label">👨‍🎓 الطلاب</div></div>
    <div class="stat-card" style="border-top-color:#1cc88a;"><div class="number"><?php echo $totalCourses; ?></div><div class="label">📚 المقررات</div></div>
    <div class="stat-card" style="border-top-color:#36b9cc;"><div class="number"><?php echo $totalAdvisors; ?></div><div class="label">🧑‍🏫 المستشارين</div></div>
    <div class="stat-card" style="border-top-color:#f6c23e;"><div class="number"><?php echo $totalDepartments; ?></div><div class="label">🏛️ الأقسام</div></div>
    <div class="stat-card" style="border-top-color:#e74a3b;"><div class="number"><?php echo $totalRegistrations; ?></div><div class="label">📝 تسجيلات</div></div>
    <div class="stat-card" style="border-top-color:#858796;"><div class="number"><?php echo $totalSessions; ?></div><div class="label">🗓️ جلسات</div></div>
</div>

<!-- توزيع الطلاب حسب الأقسام -->
<div class="report-section">
    <h3><i class="fas fa-users"></i> توزيع الطلاب حسب الأقسام</h3>
    <table>
        <thead><tr><th>القسم</th><th>عدد الطلاب</th></tr></thead>
        <tbody>
            <?php foreach ($deptStats as $d): ?>
            <tr><td><?php echo $d['department_name']; ?></td><td><span class="badge"><?php echo $d['count']; ?></span></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- أحدث التسجيلات -->
<div class="report-section">
    <h3><i class="fas fa-clock"></i> أحدث عمليات التسجيل</h3>
    <table>
        <thead><tr><th>الطالب</th><th>المقرر</th><th>الفصل</th><th>السنة</th><th>تاريخ التسجيل</th></tr></thead>
        <tbody>
            <?php foreach ($recentRegs as $r): ?>
            <tr><td><?php echo $r['fname'] . ' ' . $r['lname']; ?></td><td><?php echo $r['course_name']; ?></td><td><?php echo $r['semester']; ?></td><td><?php echo $r['academic_year']; ?></td><td><?php echo date('d/m/Y', strtotime($r['registration_date'])); ?></td></tr>
            <?php endforeach; ?>
            <?php if(count($recentRegs)==0): ?><tr><td colspan="5" style="color:#888;">لا توجد تسجيلات بعد.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<!-- قائمة سريعة بجميع الطلاب (مختصرة) -->
<div class="report-section">
    <h3><i class="fas fa-list"></i> قائمة الطلاب المسجلين (عينة)</h3>
    <?php
    $sampleStudents = $pdo->query("SELECT first_name, last_name, university_id, level FROM students LIMIT 10")->fetchAll();
    if(count($sampleStudents)>0): ?>
    <table>
        <thead><tr><th>الرقم الجامعي</th><th>الاسم</th><th>المستوى</th></tr></thead>
        <tbody>
            <?php foreach ($sampleStudents as $ss): ?>
            <tr><td><?php echo $ss['university_id']; ?></td><td><?php echo $ss['first_name'] . ' ' . $ss['last_name']; ?></td><td><?php echo $ss['level']; ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="color:#888;text-align:center;">لا يوجد طلاب مسجلين.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';

if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$message = '';

// ---------- الحذف ----------
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM student_registration WHERE registration_id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        $message = '<div class="alert-success">✅ تم حذف التسجيل بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ خطأ في الحذف: ' . $e->getMessage() . '</div>';
    }
}

// ---------- الإضافة ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $student = $_POST['student_id'];
    $course = $_POST['course_id'];
    $semester = $_POST['semester'];
    $year = $_POST['academic_year'];

    // منع التسجيل المكرر (نفس الطالب ونفس المقرر ونفس الفصل)
    $check = $pdo->prepare("SELECT * FROM student_registration WHERE student_id = :s AND course_id = :c AND semester = :sem AND academic_year = :y");
    $check->execute(['s' => $student, 'c' => $course, 'sem' => $semester, 'y' => $year]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ هذا الطالب مسجل بالفعل في هذا المقرر لنفس الفصل الدراسي!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO student_registration (student_id, course_id, semester, academic_year) VALUES (:s, :c, :sem, :y)");
            $stmt->execute(['s' => $student, 'c' => $course, 'sem' => $semester, 'y' => $year]);
            $message = '<div class="alert-success">✅ تم تسجيل الطالب في المقرر بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// جلب بيانات التسجيلات مع أسماء الطلاب والمقررات
$registrations = $pdo->query("
    SELECT r.*, s.first_name as s_fname, s.last_name as s_lname, s.university_id,
           c.course_name, c.course_code
    FROM student_registration r
    JOIN students s ON r.student_id = s.student_id
    JOIN courses c ON r.course_id = c.course_id
    ORDER BY r.registration_id DESC
")->fetchAll();

$students = $pdo->query("SELECT * FROM students ORDER BY first_name")->fetchAll();
$courses = $pdo->query("SELECT * FROM courses ORDER BY course_name")->fetchAll();

include '../includes/header.php';
?>

<style>
    /* أنماط مشابهة للصفحات السابقة */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .alert-success { background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #28a745; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #dc3545; }
    .form-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
    .form-card h3 { margin-top: 0; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 10px; margin-bottom: 20px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 20px; align-items: end; }
    .form-group { margin-bottom: 0; }
    .form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #333; }
    .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #d1d9e6; border-radius: 8px; font-size: 14px; }
    .btn-submit { background: #1a2a4a; color: white; border: none; padding: 10px 25px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; height: 42px; }
    .btn-submit:hover { background: #ffd700; color: #1a2a4a; }
    .table-container { background: white; border-radius: 15px; padding: 0 20px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow-x: auto; }
    .table-container h3 { padding-top: 20px; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #f8fafc; color: #1a2a4a; font-weight: 700; padding: 14px 10px; text-align: center; border-bottom: 2px solid #e9edf2; }
    td { padding: 12px 10px; text-align: center; border-bottom: 1px solid #edf2f7; }
    .actions { display: flex; gap: 8px; justify-content: center; }
    .btn-delete { background: #dc3545; color: white; padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; transition: 0.3s; }
    .btn-delete:hover { background: #c82333; }
    .badge { background: #e2e8f0; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-pen"></i> تسجيل الطلاب في المقررات</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد التسجيلات: <?php echo count($registrations); ?></span>
</div>

<?php echo $message; ?>

<!-- نموذج الإضافة -->
<div class="form-card">
    <h3>➕ تسجيل طالب في مقرر</h3>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>الطالب</label>
                <select name="student_id" required>
                    <option value="">-- اختر الطالب --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?php echo $s['student_id']; ?>"><?php echo $s['first_name'] . ' ' . $s['last_name'] . ' (' . $s['university_id'] . ')'; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>المقرر</label>
                <select name="course_id" required>
                    <option value="">-- اختر المقرر --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?php echo $c['course_id']; ?>"><?php echo $c['course_name'] . ' (' . $c['course_code'] . ')'; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>الفصل الدراسي</label>
                <select name="semester" required>
                    <option value="Fall">الفصل الأول (Fall)</option>
                    <option value="Spring">الفصل الثاني (Spring)</option>
                    <option value="Summer">الفصل الصيفي (Summer)</option>
                </select>
            </div>
            <div class="form-group">
                <label>السنة الأكاديمية</label>
                <input type="text" name="academic_year" placeholder="مثال: 2025-2026" required>
            </div>
            <div class="form-group" style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> تسجيل</button>
            </div>
        </div>
    </form>
</div>

<!-- جدول العرض -->
<div class="table-container">
    <h3>📋 قائمة التسجيلات</h3>
    <?php if (count($registrations) > 0): ?>
    <table>
        <thead><tr><th>#</th><th>الطالب</th><th>الرقم الجامعي</th><th>المقرر</th><th>الفصل</th><th>السنة</th><th>تاريخ التسجيل</th><th>الإجراءات</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($registrations as $r): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><strong><?php echo $r['s_fname'] . ' ' . $r['s_lname']; ?></strong></td>
                <td><?php echo $r['university_id']; ?></td>
                <td><?php echo $r['course_name'] . ' <span class="badge">' . $r['course_code'] . '</span>'; ?></td>
                <td><?php echo $r['semester']; ?></td>
                <td><?php echo $r['academic_year']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($r['registration_date'])); ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>pages/registration.php?delete_id=<?php echo $r['registration_id']; ?>" class="btn-delete" onclick="return confirm('حذف هذا التسجيل؟')"><i class="fas fa-trash"></i> حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg"><i class="fas fa-inbox" style="font-size:40px;display:block;color:#ccc;"></i>لا توجد تسجيلات بعد.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

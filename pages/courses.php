<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';

if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$message = '';

// ----- الحذف -----
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        $message = '<div class="alert-success">✅ تم حذف المقرر بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ لا يمكن حذف المقرر لأنه مرتبط بطلاب مسجلين.</div>';
    }
}

// ----- الإضافة -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $hours = $_POST['credit_hours'];
    $dept = $_POST['department_id'];

    $check = $pdo->prepare("SELECT * FROM courses WHERE course_code = :code");
    $check->execute(['code' => $code]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ كود المقرر <strong>' . $code . '</strong> موجود مسبقاً!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name, credit_hours, department_id) VALUES (:code, :name, :hours, :dept)");
            $stmt->execute(['code' => $code, 'name' => $name, 'hours' => $hours, 'dept' => $dept]);
            $message = '<div class="alert-success">✅ تم إضافة المقرر <strong>' . $name . '</strong> بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// ----- التعديل -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['course_id'];
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $hours = $_POST['credit_hours'];
    $dept = $_POST['department_id'];

    $check = $pdo->prepare("SELECT * FROM courses WHERE course_code = :code AND course_id != :id");
    $check->execute(['code' => $code, 'id' => $id]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ كود المقرر مستخدم من قبل مقرر آخر!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE courses SET course_code = :code, course_name = :name, credit_hours = :hours, department_id = :dept WHERE course_id = :id");
            $stmt->execute(['code' => $code, 'name' => $name, 'hours' => $hours, 'dept' => $dept, 'id' => $id]);
            $message = '<div class="alert-success">✅ تم تحديث المقرر بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// جلب البيانات
$courses = $pdo->query("SELECT c.*, d.department_name FROM courses c LEFT JOIN departments d ON c.department_id = d.department_id ORDER BY c.course_id DESC")->fetchAll();
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

$editCourse = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = :id");
    $stmt->execute(['id' => $_GET['edit_id']]);
    $editCourse = $stmt->fetch(PDO::FETCH_ASSOC);
}

include '../includes/header.php';
?>

<style>
    /* نفس تنسيقات departments.php، يمكنك نسخها مباشرة أو استخدام نفس الكلاسات */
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
    .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #d1d9e6; border-radius: 8px; font-size: 14px; transition: 0.3s; }
    .form-group input:focus, .form-group select:focus { border-color: #1a2a4a; outline: none; box-shadow: 0 0 0 3px rgba(26, 42, 74, 0.1); }
    .btn-submit { background: #1a2a4a; color: white; border: none; padding: 10px 25px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; height: 42px; white-space: nowrap; }
    .btn-submit:hover { background: #ffd700; color: #1a2a4a; }
    .btn-cancel { background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; display: inline-block; transition: 0.3s; }
    .btn-cancel:hover { background: #5a6268; }
    .table-container { background: white; border-radius: 15px; padding: 0 20px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow-x: auto; }
    .table-container h3 { padding-top: 20px; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #f8fafc; color: #1a2a4a; font-weight: 700; padding: 14px 10px; text-align: center; border-bottom: 2px solid #e9edf2; }
    td { padding: 12px 10px; text-align: center; border-bottom: 1px solid #edf2f7; color: #2d3748; }
    .actions { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
    .btn-edit { background: #ffc107; color: #333; padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s; display: inline-block; }
    .btn-edit:hover { background: #e0a800; }
    .btn-delete { background: #dc3545; color: white; padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s; display: inline-block; }
    .btn-delete:hover { background: #c82333; }
    .badge-code { background: #e2e8f0; padding: 4px 12px; border-radius: 20px; font-size: 13px; color: #2d3748; font-weight: 600; }
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; gap: 15px; } .page-header { flex-direction: column; align-items: start; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-book"></i> إدارة المقررات الدراسية</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد المقررات: <?php echo count($courses); ?></span>
</div>

<?php echo $message; ?>

<!-- نموذج الإضافة -->
<div class="form-card">
    <h3>➕ إضافة مقرر جديد</h3>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>كود المقرر</label>
                <input type="text" name="course_code" placeholder="مثال: CS101" required>
            </div>
            <div class="form-group">
                <label>اسم المقرر</label>
                <input type="text" name="course_name" placeholder="مثال: برمجة 1" required>
            </div>
            <div class="form-group">
                <label>عدد الساعات</label>
                <input type="number" name="credit_hours" placeholder="3" required min="1">
            </div>
            <div class="form-group">
                <label>القسم التابع له</label>
                <select name="department_id" required>
                    <option value="">-- اختر القسم --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>"><?php echo $dept['department_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> حفظ</button>
            </div>
        </div>
    </form>
</div>

<!-- نموذج التعديل -->
<?php if ($editCourse): ?>
<div class="form-card" style="border: 3px solid #ffc107; background: #fffdf0;">
    <h3>✏️ تعديل المقرر: <strong><?php echo $editCourse['course_name']; ?></strong></h3>
    <form method="post">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="course_id" value="<?php echo $editCourse['course_id']; ?>">
        <div class="form-row">
            <div class="form-group">
                <label>كود المقرر</label>
                <input type="text" name="course_code" value="<?php echo $editCourse['course_code']; ?>" required>
            </div>
            <div class="form-group">
                <label>اسم المقرر</label>
                <input type="text" name="course_name" value="<?php echo $editCourse['course_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>عدد الساعات</label>
                <input type="number" name="credit_hours" value="<?php echo $editCourse['credit_hours']; ?>" required min="1">
            </div>
            <div class="form-group">
                <label>القسم</label>
                <select name="department_id" required>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>" <?php echo ($dept['department_id'] == $editCourse['department_id']) ? 'selected' : ''; ?>>
                            <?php echo $dept['department_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> تحديث</button>
                <a href="<?php echo BASE_URL; ?>pages/courses.php" class="btn-cancel"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- جدول العرض -->
<div class="table-container">
    <h3>📋 قائمة المقررات</h3>
    <?php if (count($courses) > 0): ?>
    <table>
        <thead>
            <tr><th>#</th><th>الكود</th><th>اسم المقرر</th><th>الساعات</th><th>القسم</th><th>الإجراءات</th></tr>
        </thead>
        <tbody>
            <?php $i=1; foreach ($courses as $c): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><span class="badge-code"><?php echo $c['course_code']; ?></span></td>
                <td><strong><?php echo $c['course_name']; ?></strong></td>
                <td><?php echo $c['credit_hours']; ?></td>
                <td><?php echo $c['department_name'] ?: '—'; ?></td>
                <td class="actions">
                    <a href="<?php echo BASE_URL; ?>pages/courses.php?edit_id=<?php echo $c['course_id']; ?>" class="btn-edit"><i class="fas fa-pen"></i> تعديل</a>
                    <a href="<?php echo BASE_URL; ?>pages/courses.php?delete_id=<?php echo $c['course_id']; ?>" class="btn-delete" onclick="return confirm('حذف المقرر \'<?php echo $c['course_name']; ?>\'؟')"><i class="fas fa-trash"></i> حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg"><i class="fas fa-inbox" style="font-size:40px;display:block;color:#ccc;"></i>لا توجد مقررات بعد.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

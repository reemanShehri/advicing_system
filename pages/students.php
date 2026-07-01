<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';

if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$message = '';

// الحذف
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        $message = '<div class="alert-success">✅ تم حذف الطالب بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ لا يمكن حذف الطالب لأنه مرتبط بتسجيلات أو جلسات.</div>';
    }
}

// الإضافة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $uid = $_POST['university_id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $level = $_POST['level'];
    $cgpa = $_POST['cgpa'];
    $dept = $_POST['department_id'];
    $advisor = $_POST['advisor_id'];

    $check = $pdo->prepare("SELECT * FROM students WHERE university_id = :uid OR email = :email");
    $check->execute(['uid' => $uid, 'email' => $email]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ الرقم الجامعي أو البريد الإلكتروني موجود مسبقاً!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (university_id, first_name, last_name, gender, date_of_birth, email, mobile, level, cgpa, department_id, advisor_id) VALUES (:uid, :f, :l, :g, :d, :e, :m, :lv, :c, :dept, :adv)");
            $stmt->execute(['uid' => $uid, 'f' => $fname, 'l' => $lname, 'g' => $gender, 'd' => $dob, 'e' => $email, 'm' => $mobile, 'lv' => $level, 'c' => $cgpa, 'dept' => $dept, 'adv' => $advisor]);
            $message = '<div class="alert-success">✅ تم إضافة الطالب <strong>' . $fname . ' ' . $lname . '</strong> بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// التعديل
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['student_id'];
    $uid = $_POST['university_id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $level = $_POST['level'];
    $cgpa = $_POST['cgpa'];
    $dept = $_POST['department_id'];
    $advisor = $_POST['advisor_id'];

    $check = $pdo->prepare("SELECT * FROM students WHERE (university_id = :uid OR email = :email) AND student_id != :id");
    $check->execute(['uid' => $uid, 'email' => $email, 'id' => $id]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ الرقم الجامعي أو البريد مستخدم من قبل طالب آخر!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE students SET university_id = :uid, first_name = :f, last_name = :l, gender = :g, date_of_birth = :d, email = :e, mobile = :m, level = :lv, cgpa = :c, department_id = :dept, advisor_id = :adv WHERE student_id = :id");
            $stmt->execute(['uid' => $uid, 'f' => $fname, 'l' => $lname, 'g' => $gender, 'd' => $dob, 'e' => $email, 'm' => $mobile, 'lv' => $level, 'c' => $cgpa, 'dept' => $dept, 'adv' => $advisor, 'id' => $id]);
            $message = '<div class="alert-success">✅ تم تحديث بيانات الطالب بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// جلب البيانات
$students = $pdo->query("SELECT s.*, d.department_name, a.first_name as adv_fname, a.last_name as adv_lname FROM students s LEFT JOIN departments d ON s.department_id = d.department_id LEFT JOIN academic_advisors a ON s.advisor_id = a.advisor_id ORDER BY s.student_id DESC")->fetchAll();
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();
$advisors = $pdo->query("SELECT * FROM academic_advisors ORDER BY first_name")->fetchAll();

$editStudent = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :id");
    $stmt->execute(['id' => $_GET['edit_id']]);
    $editStudent = $stmt->fetch(PDO::FETCH_ASSOC);
}

include '../includes/header.php';
?>

<style>
    /* نفس التنسيقات السابقة مع تعديل بسيط */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .alert-success { background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #28a745; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #dc3545; }
    .form-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
    .form-card h3 { margin-top: 0; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 10px; margin-bottom: 20px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; align-items: end; }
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
    .badge { background: #e2e8f0; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; gap: 15px; } .page-header { flex-direction: column; align-items: start; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-user-graduate"></i> إدارة الطلاب</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد الطلاب: <?php echo count($students); ?></span>
</div>

<?php echo $message; ?>

<!-- نموذج الإضافة -->
<div class="form-card">
    <h3>➕ إضافة طالب جديد</h3>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group"><label>الرقم الجامعي</label><input type="text" name="university_id" placeholder="20241234" required></div>
            <div class="form-group"><label>الاسم الأول</label><input type="text" name="first_name" placeholder="سارة" required></div>
            <div class="form-group"><label>الاسم الأخير</label><input type="text" name="last_name" placeholder="أحمد" required></div>
            <div class="form-group"><label>الجنس</label>
                <select name="gender" required><option value="Male">ذكر</option><option value="Female">أنثى</option></select>
            </div>
            <div class="form-group"><label>تاريخ الميلاد</label><input type="date" name="date_of_birth"></div>
            <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" placeholder="sara@email.com" required></div>
            <div class="form-group"><label>رقم الجوال</label><input type="text" name="mobile" placeholder="05xxxxxxxx"></div>
            <div class="form-group"><label>المستوى</label>
                <select name="level"><option value="1">المستوى 1</option><option value="2">المستوى 2</option><option value="3">المستوى 3</option><option value="4">المستوى 4</option></select>
            </div>
            <div class="form-group"><label>المعدل التراكمي</label><input type="number" step="0.01" name="cgpa" placeholder="3.5" min="0" max="4"></div>
            <div class="form-group"><label>القسم</label>
                <select name="department_id" required>
                    <option value="">-- اختر --</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?php echo $d['department_id']; ?>"><?php echo $d['department_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>المستشار الأكاديمي</label>
                <select name="advisor_id">
                    <option value="">-- بدون مستشار --</option>
                    <?php foreach ($advisors as $a): ?>
                        <option value="<?php echo $a['advisor_id']; ?>"><?php echo $a['first_name'] . ' ' . $a['last_name']; ?></option>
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
<?php if ($editStudent): ?>
<div class="form-card" style="border: 3px solid #ffc107; background: #fffdf0;">
    <h3>✏️ تعديل الطالب: <strong><?php echo $editStudent['first_name'] . ' ' . $editStudent['last_name']; ?></strong></h3>
    <form method="post">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="student_id" value="<?php echo $editStudent['student_id']; ?>">
        <div class="form-row">
            <div class="form-group"><label>الرقم الجامعي</label><input type="text" name="university_id" value="<?php echo $editStudent['university_id']; ?>" required></div>
            <div class="form-group"><label>الاسم الأول</label><input type="text" name="first_name" value="<?php echo $editStudent['first_name']; ?>" required></div>
            <div class="form-group"><label>الاسم الأخير</label><input type="text" name="last_name" value="<?php echo $editStudent['last_name']; ?>" required></div>
            <div class="form-group"><label>الجنس</label>
                <select name="gender"><option value="Male" <?php echo $editStudent['gender']=='Male'?'selected':''; ?>>ذكر</option><option value="Female" <?php echo $editStudent['gender']=='Female'?'selected':''; ?>>أنثى</option></select>
            </div>
            <div class="form-group"><label>تاريخ الميلاد</label><input type="date" name="date_of_birth" value="<?php echo $editStudent['date_of_birth']; ?>"></div>
            <div class="form-group"><label>البريد</label><input type="email" name="email" value="<?php echo $editStudent['email']; ?>" required></div>
            <div class="form-group"><label>الجوال</label><input type="text" name="mobile" value="<?php echo $editStudent['mobile']; ?>"></div>
            <div class="form-group"><label>المستوى</label>
                <select name="level"><option value="1" <?php echo $editStudent['level']=='1'?'selected':''; ?>>المستوى 1</option><option value="2" <?php echo $editStudent['level']=='2'?'selected':''; ?>>المستوى 2</option><option value="3" <?php echo $editStudent['level']=='3'?'selected':''; ?>>المستوى 3</option><option value="4" <?php echo $editStudent['level']=='4'?'selected':''; ?>>المستوى 4</option></select>
            </div>
            <div class="form-group"><label>المعدل</label><input type="number" step="0.01" name="cgpa" value="<?php echo $editStudent['cgpa']; ?>" min="0" max="4"></div>
            <div class="form-group"><label>القسم</label>
                <select name="department_id" required>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?php echo $d['department_id']; ?>" <?php echo ($d['department_id'] == $editStudent['department_id']) ? 'selected' : ''; ?>><?php echo $d['department_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>المستشار</label>
                <select name="advisor_id">
                    <option value="">-- بدون --</option>
                    <?php foreach ($advisors as $a): ?>
                        <option value="<?php echo $a['advisor_id']; ?>" <?php echo ($a['advisor_id'] == $editStudent['advisor_id']) ? 'selected' : ''; ?>><?php echo $a['first_name'] . ' ' . $a['last_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end; grid-column: span 2;">
                <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> تحديث</button>
                <a href="<?php echo BASE_URL; ?>pages/students.php" class="btn-cancel"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- جدول العرض -->
<div class="table-container">
    <h3>📋 قائمة الطلاب</h3>
    <?php if (count($students) > 0): ?>
    <table>
        <thead><tr><th>#</th><th>الرقم الجامعي</th><th>الاسم الكامل</th><th>الجنس</th><th>البريد</th><th>القسم</th><th>المستشار</th><th>الإجراءات</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($students as $s): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><strong><?php echo $s['university_id']; ?></strong></td>
                <td><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></td>
                <td><span class="badge"><?php echo $s['gender'] == 'Male' ? 'ذكر' : 'أنثى'; ?></span></td>
                <td><?php echo $s['email']; ?></td>
                <td><?php echo $s['department_name'] ?: '—'; ?></td>
                <td><?php echo $s['adv_fname'] ? $s['adv_fname'] . ' ' . $s['adv_lname'] : '—'; ?></td>
                <td class="actions">
                    <a href="<?php echo BASE_URL; ?>pages/students.php?edit_id=<?php echo $s['student_id']; ?>" class="btn-edit"><i class="fas fa-pen"></i></a>
                    <a href="<?php echo BASE_URL; ?>pages/students.php?delete_id=<?php echo $s['student_id']; ?>" class="btn-delete" onclick="return confirm('حذف الطالب \'<?php echo $s['first_name']; ?>\'؟')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg"><i class="fas fa-inbox" style="font-size:40px;display:block;color:#ccc;"></i>لا يوجد طلاب بعد.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

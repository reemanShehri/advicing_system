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
        $stmt = $pdo->prepare("DELETE FROM academic_advisors WHERE advisor_id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        $message = '<div class="alert-success">✅ تم حذف المستشار بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ لا يمكن حذف المستشار لأنه مرتبط بطلاب أو جلسات.</div>';
    }
}

// الإضافة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['university_email'];
    $pass = $_POST['password']; // للتجربة، يفضل hashing لاحقاً
    $office = $_POST['office_number'];
    $phone = $_POST['phone_number'];
    $dept = $_POST['department_id'];

    $check = $pdo->prepare("SELECT * FROM academic_advisors WHERE university_email = :email");
    $check->execute(['email' => $email]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ البريد الإلكتروني <strong>' . $email . '</strong> موجود مسبقاً!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO academic_advisors (first_name, last_name, university_email, password, office_number, phone_number, department_id) VALUES (:f, :l, :e, :p, :o, :ph, :d)");
            $stmt->execute(['f' => $fname, 'l' => $lname, 'e' => $email, 'p' => $pass, 'o' => $office, 'ph' => $phone, 'd' => $dept]);
            $message = '<div class="alert-success">✅ تم إضافة المستشار <strong>' . $fname . ' ' . $lname . '</strong> بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// التعديل
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['advisor_id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['university_email'];
    $office = $_POST['office_number'];
    $phone = $_POST['phone_number'];
    $dept = $_POST['department_id'];

    $check = $pdo->prepare("SELECT * FROM academic_advisors WHERE university_email = :email AND advisor_id != :id");
    $check->execute(['email' => $email, 'id' => $id]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ البريد الإلكتروني مستخدم من قبل مستشار آخر!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE academic_advisors SET first_name = :f, last_name = :l, university_email = :e, office_number = :o, phone_number = :ph, department_id = :d WHERE advisor_id = :id");
            $stmt->execute(['f' => $fname, 'l' => $lname, 'e' => $email, 'o' => $office, 'ph' => $phone, 'd' => $dept, 'id' => $id]);
            $message = '<div class="alert-success">✅ تم تحديث بيانات المستشار بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
        }
    }
}

// جلب البيانات
$advisors = $pdo->query("SELECT a.*, d.department_name FROM academic_advisors a LEFT JOIN departments d ON a.department_id = d.department_id ORDER BY a.advisor_id DESC")->fetchAll();
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

$editAdvisor = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM academic_advisors WHERE advisor_id = :id");
    $stmt->execute(['id' => $_GET['edit_id']]);
    $editAdvisor = $stmt->fetch(PDO::FETCH_ASSOC);
}

include '../includes/header.php';
?>

<style>
    /* نفس تنسيقات الصفحات السابقة، يمكنك إعادة استخدامها أو نسخها من departments */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .alert-success { background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #28a745; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #dc3545; }
    .form-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
    .form-card h3 { margin-top: 0; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 10px; margin-bottom: 20px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; align-items: end; }
    .form-row-4 { grid-template-columns: 1fr 1fr 1fr 1fr; }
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
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; gap: 15px; } .page-header { flex-direction: column; align-items: start; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-user-tie"></i> إدارة المستشارين الأكاديميين</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد المستشارين: <?php echo count($advisors); ?></span>
</div>

<?php echo $message; ?>

<!-- نموذج الإضافة -->
<div class="form-card">
    <h3>➕ إضافة مستشار جديد</h3>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-row form-row-4">
            <div class="form-group"><label>الاسم الأول</label><input type="text" name="first_name" placeholder="أحمد" required></div>
            <div class="form-group"><label>الاسم الأخير</label><input type="text" name="last_name" placeholder="محمد" required></div>
            <div class="form-group"><label>البريد الجامعي</label><input type="email" name="university_email" placeholder="ahmed@university.edu" required></div>
            <div class="form-group"><label>كلمة المرور</label><input type="text" name="password" placeholder="********" required></div>
            <div class="form-group"><label>رقم المكتب</label><input type="text" name="office_number" placeholder="A101"></div>
            <div class="form-group"><label>رقم الهاتف</label><input type="text" name="phone_number" placeholder="05xxxxxxxx"></div>
            <div class="form-group"><label>القسم</label>
                <select name="department_id">
                    <option value="">-- بدون قسم --</option>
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
<?php if ($editAdvisor): ?>
<div class="form-card" style="border: 3px solid #ffc107; background: #fffdf0;">
    <h3>✏️ تعديل المستشار: <strong><?php echo $editAdvisor['first_name'] . ' ' . $editAdvisor['last_name']; ?></strong></h3>
    <form method="post">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="advisor_id" value="<?php echo $editAdvisor['advisor_id']; ?>">
        <div class="form-row form-row-4">
            <div class="form-group"><label>الاسم الأول</label><input type="text" name="first_name" value="<?php echo $editAdvisor['first_name']; ?>" required></div>
            <div class="form-group"><label>الاسم الأخير</label><input type="text" name="last_name" value="<?php echo $editAdvisor['last_name']; ?>" required></div>
            <div class="form-group"><label>البريد الجامعي</label><input type="email" name="university_email" value="<?php echo $editAdvisor['university_email']; ?>" required></div>
            <div class="form-group"><label>رقم المكتب</label><input type="text" name="office_number" value="<?php echo $editAdvisor['office_number']; ?>"></div>
            <div class="form-group"><label>رقم الهاتف</label><input type="text" name="phone_number" value="<?php echo $editAdvisor['phone_number']; ?>"></div>
            <div class="form-group"><label>القسم</label>
                <select name="department_id">
                    <option value="">-- بدون قسم --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>" <?php echo ($dept['department_id'] == $editAdvisor['department_id']) ? 'selected' : ''; ?>><?php echo $dept['department_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end; grid-column: span 2;">
                <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> تحديث</button>
                <a href="<?php echo BASE_URL; ?>pages/advisors.php" class="btn-cancel"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- جدول العرض -->
<div class="table-container">
    <h3>📋 قائمة المستشارين</h3>
    <?php if (count($advisors) > 0): ?>
    <table>
        <thead><tr><th>#</th><th>الاسم الكامل</th><th>البريد</th><th>المكتب</th><th>القسم</th><th>الإجراءات</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($advisors as $a): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><strong><?php echo $a['first_name'] . ' ' . $a['last_name']; ?></strong></td>
                <td><?php echo $a['university_email']; ?></td>
                <td><?php echo $a['office_number'] ?: '—'; ?></td>
                <td><?php echo $a['department_name'] ?: '—'; ?></td>
                <td class="actions">
                    <a href="<?php echo BASE_URL; ?>pages/advisors.php?edit_id=<?php echo $a['advisor_id']; ?>" class="btn-edit"><i class="fas fa-pen"></i> تعديل</a>
                    <a href="<?php echo BASE_URL; ?>pages/advisors.php?delete_id=<?php echo $a['advisor_id']; ?>" class="btn-delete" onclick="return confirm('حذف المستشار \'<?php echo $a['first_name']; ?>\'؟')"><i class="fas fa-trash"></i> حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg"><i class="fas fa-inbox" style="font-size:40px;display:block;color:#ccc;"></i>لا يوجد مستشارين بعد.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

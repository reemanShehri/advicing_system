<?php
// Full Name: Ameera Ramy
// University ID: 20211873

// تضمين ملف الاتصال والجلسة (يبدأ الجلسة إن لزم الأمر)
include '../includes/config.php';

// التأكد من أن المستشار مسجل دخول
if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// =============================================
// معالجة العمليات (إضافة - تعديل - حذف)
// =============================================
$message = ''; // متغير لتخزين رسائل النجاح أو الخطأ

// 1. معالجة الحذف
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM departments WHERE department_id = :id");
        $stmt->execute(['id' => $delete_id]);
        $message = '<div class="alert-success">✅ تم حذف القسم بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ لا يمكن حذف هذا القسم لأنه مرتبط ببيانات أخرى (مثل مستشارين أو طلاب).</div>';
    }
}

// 2. معالجة الإضافة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST['department_name'];
    $code = $_POST['department_code'];
    $location = $_POST['office_location'];

    // التحقق من عدم وجود كود مكرر
    $check = $pdo->prepare("SELECT * FROM departments WHERE department_code = :code");
    $check->execute(['code' => $code]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ كود القسم <strong>' . $code . '</strong> موجود مسبقاً! الرجاء استخدام كود آخر.</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO departments (department_name, department_code, office_location) VALUES (:name, :code, :location)");
            $stmt->execute([
                'name' => $name,
                'code' => $code,
                'location' => $location
            ]);
            $message = '<div class="alert-success">✅ تم إضافة القسم <strong>' . $name . '</strong> بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ حدث خطأ أثناء الإضافة: ' . $e->getMessage() . '</div>';
        }
    }
}

// 3. معالجة التعديل
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['department_id'];
    $name = $_POST['department_name'];
    $code = $_POST['department_code'];
    $location = $_POST['office_location'];

    // التأكد من أن الكود الجديد غير مكرر (باستثناء القسم الحالي)
    $check = $pdo->prepare("SELECT * FROM departments WHERE department_code = :code AND department_id != :id");
    $check->execute(['code' => $code, 'id' => $id]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert-error">⚠️ كود القسم <strong>' . $code . '</strong> مستخدم من قبل قسم آخر!</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE departments SET department_name = :name, department_code = :code, office_location = :location WHERE department_id = :id");
            $stmt->execute([
                'name' => $name,
                'code' => $code,
                'location' => $location,
                'id' => $id
            ]);
            $message = '<div class="alert-success">✅ تم تحديث بيانات القسم بنجاح!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert-error">❌ حدث خطأ أثناء التعديل: ' . $e->getMessage() . '</div>';
        }
    }
}

// جلب جميع الأقسام لعرضها في الجدول
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_id DESC")->fetchAll();

// متغير لتخزين بيانات القسم المراد تعديله (للملء التلقائي في نموذج التعديل)
$editDepartment = null;
if (isset($_GET['edit_id'])) {
    $editStmt = $pdo->prepare("SELECT * FROM departments WHERE department_id = :id");
    $editStmt->execute(['id' => $_GET['edit_id']]);
    $editDepartment = $editStmt->fetch(PDO::FETCH_ASSOC);
}

// تضمين الهيدر بعد معالجة المنطق
include '../includes/header.php';
?>

<!-- ========================================== -->
<!-- تنسيقات خاصة بصفحة الأقسام (Internal) -->
<!-- ========================================== -->
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .page-header h1 {
        color: #1a2a4a;
        font-size: 26px;
        margin: 0;
    }
    .page-header h1 i {
        color: #ffd700;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-right: 5px solid #28a745;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-right: 5px solid #dc3545;
    }
    .form-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    .form-card h3 {
        margin-top: 0;
        color: #1a2a4a;
        border-bottom: 2px solid #f0f4f9;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        align-items: end;
    }
    .form-group {
        margin-bottom: 0;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 5px;
        color: #333;
    }
    .form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d9e6;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }
    .form-group input:focus {
        border-color: #1a2a4a;
        outline: none;
        box-shadow: 0 0 0 3px rgba(26, 42, 74, 0.1);
    }
    .btn-submit {
        background: #1a2a4a;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        height: 42px;
        white-space: nowrap;
    }
    .btn-submit:hover {
        background: #ffd700;
        color: #1a2a4a;
    }
    .btn-cancel {
        background: #6c757d;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        display: inline-block;
        transition: 0.3s;
    }
    .btn-cancel:hover {
        background: #5a6268;
    }

    /* الجدول */
    .table-container {
        background: white;
        border-radius: 15px;
        padding: 0 20px 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        overflow-x: auto;
    }
    .table-container h3 {
        padding-top: 20px;
        color: #1a2a4a;
        border-bottom: 2px solid #f0f4f9;
        padding-bottom: 15px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th {
        background: #f8fafc;
        color: #1a2a4a;
        font-weight: 700;
        padding: 14px 10px;
        text-align: center;
        border-bottom: 2px solid #e9edf2;
    }
    td {
        padding: 12px 10px;
        text-align: center;
        border-bottom: 1px solid #edf2f7;
        color: #2d3748;
    }
    .actions {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn-edit {
        background: #ffc107;
        color: #333;
        padding: 5px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
        display: inline-block;
    }
    .btn-edit:hover {
        background: #e0a800;
    }
    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 5px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
        display: inline-block;
    }
    .btn-delete:hover {
        background: #c82333;
    }
    .empty-msg {
        text-align: center;
        color: #888;
        padding: 30px 0;
    }
    .badge-code {
        background: #e2e8f0;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 13px;
        color: #2d3748;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .page-header {
            flex-direction: column;
            align-items: start;
        }
        .actions {
            flex-direction: column;
            align-items: center;
        }
        .btn-edit, .btn-delete {
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- ========================================== -->
<!-- محتوى الصفحة -->
<!-- ========================================== -->
<div class="page-header">
    <h1><i class="fas fa-building"></i> إدارة الأقسام العلمية</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد الأقسام: <?php echo count($departments); ?></span>
</div>

<!-- عرض رسائل النجاح/الخطأ -->
<?php echo $message; ?>

<!-- ===== نموذج الإضافة ===== -->
<div class="form-card">
    <h3>➕ إضافة قسم جديد</h3>
    <form method="post" action="">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>اسم القسم</label>
                <input type="text" name="department_name" placeholder="مثال: علوم الحاسوب" required>
            </div>
            <div class="form-group">
                <label>كود القسم (مختصر)</label>
                <input type="text" name="department_code" placeholder="مثال: CS" required>
            </div>
            <div class="form-group">
                <label>موقع المكتب</label>
                <input type="text" name="office_location" placeholder="مثال: مبنى A - غرفة 101">
            </div>
            <div class="form-group" style="display: flex; justify-content: flex-end; margin-bottom:0;">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> حفظ القسم</button>
            </div>
        </div>
    </form>
</div>

<!-- ===== نموذج التعديل (يظهر فقط عند الضغط على تعديل) ===== -->
<?php if ($editDepartment): ?>
<div class="form-card" style="border: 3px solid #ffc107; background: #fffdf0;">
    <h3>✏️ تعديل القسم: <strong><?php echo $editDepartment['department_name']; ?></strong></h3>
    <form method="post" action="">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="department_id" value="<?php echo $editDepartment['department_id']; ?>">
        <div class="form-row">
            <div class="form-group">
                <label>اسم القسم</label>
                <input type="text" name="department_name" value="<?php echo $editDepartment['department_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>كود القسم</label>
                <input type="text" name="department_code" value="<?php echo $editDepartment['department_code']; ?>" required>
            </div>
            <div class="form-group">
                <label>موقع المكتب</label>
                <input type="text" name="office_location" value="<?php echo $editDepartment['office_location']; ?>">
            </div>
            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end; margin-bottom:0;">
                <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> تحديث</button>
                <a href="<?php echo BASE_URL; ?>pages/departments.php" class="btn-cancel"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- ===== جدول عرض الأقسام ===== -->
<div class="table-container">
    <h3>📋 قائمة الأقسام</h3>
    <?php if (count($departments) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>اسم القسم</th>
                <th>الكود</th>
                <th>موقع المكتب</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $counter = 1;
            foreach ($departments as $dept):
            ?>
            <tr>
                <td><?php echo $counter++; ?></td>
                <td><strong><?php echo $dept['department_name']; ?></strong></td>
                <td><span class="badge-code"><?php echo $dept['department_code']; ?></span></td>
                <td><?php echo $dept['office_location'] ?: '—'; ?></td>
                <td class="actions">
                    <a href="<?php echo BASE_URL; ?>pages/departments.php?edit_id=<?php echo $dept['department_id']; ?>" class="btn-edit"><i class="fas fa-pen"></i> تعديل</a>
                    <a href="<?php echo BASE_URL; ?>pages/departments.php?delete_id=<?php echo $dept['department_id']; ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من حذف القسم \'<?php echo $dept['department_name']; ?>\'؟');"><i class="fas fa-trash"></i> حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg">
        <i class="fas fa-inbox" style="font-size: 40px; display: block; color: #ccc; margin-bottom: 10px;"></i>
        لا توجد أقسام مسجلة حتى الآن. أضف أول قسم باستخدام النموذج أعلاه.
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

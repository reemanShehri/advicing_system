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
        $stmt = $pdo->prepare("DELETE FROM academic_advising_sessions WHERE session_id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        $message = '<div class="alert-success">✅ تم حذف الجلسة بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
    }
}

// ---------- الإضافة ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $student = $_POST['student_id'];
    $advisor = $_POST['advisor_id'];
    $date = $_POST['session_date'];
    $time = $_POST['session_time'];
    $notes = $_POST['advising_notes'];
    $recommend = $_POST['recommendations'];

    try {
        $stmt = $pdo->prepare("INSERT INTO academic_advising_sessions (student_id, advisor_id, session_date, session_time, advising_notes, recommendations) VALUES (:s, :a, :d, :t, :n, :r)");
        $stmt->execute(['s' => $student, 'a' => $advisor, 'd' => $date, 't' => $time, 'n' => $notes, 'r' => $recommend]);
        $message = '<div class="alert-success">✅ تم تسجيل جلسة الإرشاد بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
    }
}

// ---------- التعديل ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['session_id'];
    $student = $_POST['student_id'];
    $advisor = $_POST['advisor_id'];
    $date = $_POST['session_date'];
    $time = $_POST['session_time'];
    $notes = $_POST['advising_notes'];
    $recommend = $_POST['recommendations'];

    try {
        $stmt = $pdo->prepare("UPDATE academic_advising_sessions SET student_id = :s, advisor_id = :a, session_date = :d, session_time = :t, advising_notes = :n, recommendations = :r WHERE session_id = :id");
        $stmt->execute(['s' => $student, 'a' => $advisor, 'd' => $date, 't' => $time, 'n' => $notes, 'r' => $recommend, 'id' => $id]);
        $message = '<div class="alert-success">✅ تم تحديث الجلسة بنجاح!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert-error">❌ خطأ: ' . $e->getMessage() . '</div>';
    }
}

// جلب البيانات
$sessions = $pdo->query("
    SELECT s.*,
           st.first_name as st_fname, st.last_name as st_lname, st.university_id,
           a.first_name as a_fname, a.last_name as a_lname
    FROM academic_advising_sessions s
    JOIN students st ON s.student_id = st.student_id
    JOIN academic_advisors a ON s.advisor_id = a.advisor_id
    ORDER BY s.session_id DESC
")->fetchAll();

$students = $pdo->query("SELECT * FROM students ORDER BY first_name")->fetchAll();
$advisors = $pdo->query("SELECT * FROM academic_advisors ORDER BY first_name")->fetchAll();

$editSession = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM academic_advising_sessions WHERE session_id = :id");
    $stmt->execute(['id' => $_GET['edit_id']]);
    $editSession = $stmt->fetch(PDO::FETCH_ASSOC);
}

include '../includes/header.php';
?>

<style>
    /* نفس التنسيقات السابقة */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .alert-success { background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #28a745; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid #dc3545; }
    .form-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
    .form-card h3 { margin-top: 0; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 10px; margin-bottom: 20px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; align-items: end; }
    .form-row-2 { grid-template-columns: 1fr 1fr; }
    .form-group { margin-bottom: 0; }
    .form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #333; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d9e6; border-radius: 8px; font-size: 14px; }
    .btn-submit { background: #1a2a4a; color: white; border: none; padding: 10px 25px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; height: 42px; }
    .btn-submit:hover { background: #ffd700; color: #1a2a4a; }
    .btn-cancel { background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; }
    .btn-cancel:hover { background: #5a6268; }
    .table-container { background: white; border-radius: 15px; padding: 0 20px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow-x: auto; }
    .table-container h3 { padding-top: 20px; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #f8fafc; color: #1a2a4a; font-weight: 700; padding: 14px 10px; text-align: center; border-bottom: 2px solid #e9edf2; }
    td { padding: 12px 10px; text-align: center; border-bottom: 1px solid #edf2f7; }
    .actions { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
    .btn-edit { background: #ffc107; color: #333; padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s; }
    .btn-edit:hover { background: #e0a800; }
    .btn-delete { background: #dc3545; color: white; padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s; }
    .btn-delete:hover { background: #c82333; }
    .badge { background: #e2e8f0; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 768px) { .form-row, .form-row-2 { grid-template-columns: 1fr; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-calendar-check"></i> جلسات الإرشاد الأكاديمي</h1>
    <span style="color: #6c7a8a; font-size: 14px;">عدد الجلسات: <?php echo count($sessions); ?></span>
</div>

<?php echo $message; ?>

<!-- نموذج الإضافة -->
<div class="form-card">
    <h3>➕ تسجيل جلسة إرشاد جديدة</h3>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>الطالب</label>
                <select name="student_id" required>
                    <option value="">-- اختر --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?php echo $s['student_id']; ?>"><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>المستشار</label>
                <select name="advisor_id" required>
                    <option value="">-- اختر --</option>
                    <?php foreach ($advisors as $a): ?>
                        <option value="<?php echo $a['advisor_id']; ?>"><?php echo $a['first_name'] . ' ' . $a['last_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>التاريخ</label>
                <input type="date" name="session_date" required>
            </div>
            <div class="form-group">
                <label>الوقت</label>
                <input type="time" name="session_time" required>
            </div>
        </div>
        <div class="form-row" style="margin-top:15px;">
            <div class="form-group">
                <label>ملاحظات الجلسة</label>
                <textarea name="advising_notes" rows="3" placeholder="أهم النقاط التي تم مناقشتها..."></textarea>
            </div>
            <div class="form-group">
                <label>التوصيات</label>
                <textarea name="recommendations" rows="3" placeholder="التوصيات المقدمة للطالب..."></textarea>
            </div>
            <div class="form-group" style="display: flex; justify-content: flex-end; align-items: end;">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> حفظ الجلسة</button>
            </div>
        </div>
    </form>
</div>

<!-- نموذج التعديل -->
<?php if ($editSession): ?>
<div class="form-card" style="border: 3px solid #ffc107; background: #fffdf0;">
    <h3>✏️ تعديل الجلسة</h3>
    <form method="post">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="session_id" value="<?php echo $editSession['session_id']; ?>">
        <div class="form-row">
            <div class="form-group">
                <label>الطالب</label>
                <select name="student_id" required>
                    <?php foreach ($students as $s): ?>
                        <option value="<?php echo $s['student_id']; ?>" <?php echo ($s['student_id'] == $editSession['student_id']) ? 'selected' : ''; ?>><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>المستشار</label>
                <select name="advisor_id" required>
                    <?php foreach ($advisors as $a): ?>
                        <option value="<?php echo $a['advisor_id']; ?>" <?php echo ($a['advisor_id'] == $editSession['advisor_id']) ? 'selected' : ''; ?>><?php echo $a['first_name'] . ' ' . $a['last_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>التاريخ</label>
                <input type="date" name="session_date" value="<?php echo $editSession['session_date']; ?>" required>
            </div>
            <div class="form-group">
                <label>الوقت</label>
                <input type="time" name="session_time" value="<?php echo $editSession['session_time']; ?>" required>
            </div>
        </div>
        <div class="form-row" style="margin-top:15px;">
            <div class="form-group">
                <label>ملاحظات الجلسة</label>
                <textarea name="advising_notes" rows="3"><?php echo $editSession['advising_notes']; ?></textarea>
            </div>
            <div class="form-group">
                <label>التوصيات</label>
                <textarea name="recommendations" rows="3"><?php echo $editSession['recommendations']; ?></textarea>
            </div>
            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end; align-items: end;">
                <button type="submit" class="btn-submit"><i class="fas fa-edit"></i> تحديث</button>
                <a href="<?php echo BASE_URL; ?>pages/sessions.php" class="btn-cancel"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- جدول العرض -->
<div class="table-container">
    <h3>📋 قائمة الجلسات</h3>
    <?php if (count($sessions) > 0): ?>
    <table>
        <thead><tr><th>#</th><th>الطالب</th><th>المستشار</th><th>التاريخ</th><th>الوقت</th><th>الملاحظات</th><th>الإجراءات</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($sessions as $sess): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><strong><?php echo $sess['st_fname'] . ' ' . $sess['st_lname']; ?></strong><br><small class="badge"><?php echo $sess['university_id']; ?></small></td>
                <td><?php echo $sess['a_fname'] . ' ' . $sess['a_lname']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($sess['session_date'])); ?></td>
                <td><?php echo date('h:i A', strtotime($sess['session_time'])); ?></td>
                <td style="max-width:150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $sess['advising_notes'] ?: '—'; ?></td>
                <td class="actions">
                    <a href="<?php echo BASE_URL; ?>pages/sessions.php?edit_id=<?php echo $sess['session_id']; ?>" class="btn-edit"><i class="fas fa-pen"></i> تعديل</a>
                    <a href="<?php echo BASE_URL; ?>pages/sessions.php?delete_id=<?php echo $sess['session_id']; ?>" class="btn-delete" onclick="return confirm('حذف الجلسة؟')"><i class="fas fa-trash"></i> حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg"><i class="fas fa-inbox" style="font-size:40px;display:block;color:#ccc;"></i>لا توجد جلسات بعد.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

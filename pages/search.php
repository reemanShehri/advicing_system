<?php
// Full Name: Ameera Ramy
// University ID: 20211873

include '../includes/config.php';

if (!isset($_SESSION['advisor_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$results = [];
$searchTerm = '';
$searchType = 'students';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $searchTerm = '%' . trim($_GET['q']) . '%';
    $searchType = $_GET['type'] ?? 'students';

    if ($searchType == 'students') {
        $stmt = $pdo->prepare("
            SELECT s.*, d.department_name
            FROM students s
            LEFT JOIN departments d ON s.department_id = d.department_id
            WHERE s.first_name LIKE :q OR s.last_name LIKE :q OR s.university_id LIKE :q OR s.email LIKE :q
            ORDER BY s.first_name
        ");
    } elseif ($searchType == 'courses') {
        $stmt = $pdo->prepare("
            SELECT c.*, d.department_name
            FROM courses c
            LEFT JOIN departments d ON c.department_id = d.department_id
            WHERE c.course_name LIKE :q OR c.course_code LIKE :q
            ORDER BY c.course_name
        ");
    } elseif ($searchType == 'advisors') {
        $stmt = $pdo->prepare("
            SELECT a.*, d.department_name
            FROM academic_advisors a
            LEFT JOIN departments d ON a.department_id = d.department_id
            WHERE a.first_name LIKE :q OR a.last_name LIKE :q OR a.university_email LIKE :q
            ORDER BY a.first_name
        ");
    } else { // registrations
        $stmt = $pdo->prepare("
            SELECT r.*,
                   s.first_name as s_fname, s.last_name as s_lname, s.university_id,
                   c.course_name, c.course_code
            FROM student_registration r
            JOIN students s ON r.student_id = s.student_id
            JOIN courses c ON r.course_id = c.course_id
            WHERE s.first_name LIKE :q OR s.last_name LIKE :q OR s.university_id LIKE :q OR c.course_name LIKE :q OR c.course_code LIKE :q
            ORDER BY r.registration_date DESC
        ");
    }
    $stmt->execute(['q' => $searchTerm]);
    $results = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<style>
    .page-header { margin-bottom: 25px; }
    .page-header h1 { color: #1a2a4a; font-size: 26px; margin: 0; }
    .page-header h1 i { color: #ffd700; }
    .search-box { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
    .search-box .input-group { display: flex; gap: 15px; flex-wrap: wrap; align-items: end; }
    .search-box .input-group .field { flex: 1; min-width: 200px; }
    .search-box label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #333; }
    .search-box input, .search-box select { width: 100%; padding: 12px; border: 2px solid #d1d9e6; border-radius: 10px; font-size: 16px; transition: 0.3s; }
    .search-box input:focus { border-color: #1a2a4a; outline: none; box-shadow: 0 0 0 3px rgba(26,42,74,0.1); }
    .search-box .btn-search { background: #1a2a4a; color: white; border: none; padding: 12px 35px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; height: 48px; }
    .search-box .btn-search:hover { background: #ffd700; color: #1a2a4a; }
    .results-table { background: white; border-radius: 15px; padding: 0 20px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow-x: auto; }
    .results-table h3 { padding-top: 20px; color: #1a2a4a; border-bottom: 2px solid #f0f4f9; padding-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #f8fafc; color: #1a2a4a; font-weight: 700; padding: 12px 10px; text-align: center; border-bottom: 2px solid #e9edf2; }
    td { padding: 10px; text-align: center; border-bottom: 1px solid #edf2f7; }
    .badge { background: #e2e8f0; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
    .empty-msg { text-align: center; color: #888; padding: 30px 0; }
    @media (max-width: 600px) { .search-box .input-group .field { min-width: 100%; } }
</style>

<div class="page-header">
    <h1><i class="fas fa-search"></i> البحث في النظام</h1>
</div>

<!-- نموذج البحث -->
<div class="search-box">
    <form method="get" action="">
        <div class="input-group">
            <div class="field">
                <label>🔍 كلمة البحث</label>
                <input type="text" name="q" placeholder="أدخل اسماً، رقماً جامعياً، أو كود مقرر..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
            </div>
            <div class="field" style="min-width:150px;">
                <label>📂 البحث في</label>
                <select name="type">
                    <option value="students" <?php echo ($searchType=='students')?'selected':''; ?>>الطلاب</option>
                    <option value="courses" <?php echo ($searchType=='courses')?'selected':''; ?>>المقررات</option>
                    <option value="advisors" <?php echo ($searchType=='advisors')?'selected':''; ?>>المستشارين</option>
                    <option value="registrations" <?php echo ($searchType=='registrations')?'selected':''; ?>>التسجيلات</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn-search"><i class="fas fa-search"></i> بحث</button>
            </div>
        </div>
    </form>
</div>

<!-- عرض النتائج -->
<div class="results-table">
    <h3>📋 نتائج البحث (<?php echo count($results); ?> نتيجة)</h3>
    <?php if (count($results) > 0): ?>
        <table>
            <thead>
                <tr>
                    <?php if ($searchType == 'students'): ?>
                        <th>الرقم الجامعي</th><th>الاسم الكامل</th><th>البريد</th><th>القسم</th><th>المستوى</th>
                    <?php elseif ($searchType == 'courses'): ?>
                        <th>الكود</th><th>اسم المقرر</th><th>الساعات</th><th>القسم</th>
                    <?php elseif ($searchType == 'advisors'): ?>
                        <th>الاسم الكامل</th><th>البريد</th><th>المكتب</th><th>القسم</th>
                    <?php else: ?>
                        <th>الطالب</th><th>المقرر</th><th>الفصل</th><th>السنة</th><th>تاريخ التسجيل</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($searchType == 'students'): ?>
                    <?php foreach ($results as $r): ?>
                        <tr><td><strong><?php echo $r['university_id']; ?></strong></td><td><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></td><td><?php echo $r['email']; ?></td><td><?php echo $r['department_name'] ?: '—'; ?></td><td><span class="badge">المستوى <?php echo $r['level']; ?></span></td></tr>
                    <?php endforeach; ?>
                <?php elseif ($searchType == 'courses'): ?>
                    <?php foreach ($results as $r): ?>
                        <tr><td><span class="badge"><?php echo $r['course_code']; ?></span></td><td><strong><?php echo $r['course_name']; ?></strong></td><td><?php echo $r['credit_hours']; ?></td><td><?php echo $r['department_name'] ?: '—'; ?></td></tr>
                    <?php endforeach; ?>
                <?php elseif ($searchType == 'advisors'): ?>
                    <?php foreach ($results as $r): ?>
                        <tr><td><strong><?php echo $r['first_name'] . ' ' . $r['last_name']; ?></strong></td><td><?php echo $r['university_email']; ?></td><td><?php echo $r['office_number'] ?: '—'; ?></td><td><?php echo $r['department_name'] ?: '—'; ?></td></tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($results as $r): ?>
                        <tr><td><?php echo $r['s_fname'] . ' ' . $r['s_lname'] . ' (' . $r['university_id'] . ')'; ?></td><td><?php echo $r['course_name']; ?></td><td><?php echo $r['semester']; ?></td><td><?php echo $r['academic_year']; ?></td><td><?php echo date('d/m/Y', strtotime($r['registration_date'])); ?></td></tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-msg">
            <?php if (isset($_GET['q']) && !empty(trim($_GET['q']))): ?>
                <i class="fas fa-search-minus" style="font-size:40px;display:block;color:#ccc;margin-bottom:10px;"></i>
                لا توجد نتائج تطابق بحثك.
            <?php else: ?>
                <i class="fas fa-search" style="font-size:40px;display:block;color:#ccc;margin-bottom:10px;"></i>
                اكتب كلمة في الأعلى واختر نطاق البحث لتبدأ.
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

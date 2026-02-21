<?php
if(session_status() == PHP_SESSION_NONE) session_start();
// Ensure auth helpers are available when header is included directly (e.g., login page)
if (!function_exists('current_user_roles')) {
    require_once __DIR__ . '/auth.php';
}
// Load translations
if (!function_exists('t')) {
    require_once __DIR__ . '/i18n.php';
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(current_lang()); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars(t('site_title')); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ENjdO4Dr2bkBIFxQpeoYz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif; 
            background: #f9f9f9; 
            margin: 0; 
            padding: 0; 
            color: #333;
        }
        .nav {
            background-color: #003366; 
            color: white; 
            padding: 1rem 2rem;
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }
        .nav-left {
            display: flex;
            align-items: center;
        }
        .nav-left img {
            height: 40px;
            margin-right: 10px;
        }
        .nav-left strong {
            vertical-align: middle;
            font-size: 1.25rem;
        }
        .nav a {
            color: white; 
            margin-left: 1rem; 
            text-decoration: none; 
            font-weight: bold;
        }
        .nav a:hover {
            text-decoration: underline;
        }
        .menu {
            background: #0055a5; 
            padding: 0.5rem 2rem; 
            display: flex;
            gap: 1rem;
        }
        .menu a {
            color: white; 
            text-decoration: none; 
            font-weight: bold;
        }
        .menu a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 900px; 
            margin: 2rem auto; 
            padding: 1rem; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #003366;
        }
        .footer {
            text-align: center; 
            padding: 1rem; 
            margin-top: 2rem; 
            font-size: 0.9rem; 
            color: #777; 
            border-top: 1px solid #ccc;
        }
    </style>
</head>
<body>
<div class="nav">
    <div class="nav-left">
        <img src="../assets/image/ss.jfif" alt="mm">
        <strong><?php echo htmlspecialchars(t('site_title_short')); ?></strong>
    </div>
    <div class="nav-right">
        <?php if(isset($_SESSION['username'])): ?>
            <?php
                if (function_exists('current_user_roles')) {
                    $roles = current_user_roles();
                } elseif (isset($_SESSION['role'])) {
                    $roles = array_map('trim', explode(',', $_SESSION['role']));
                } else {
                    $roles = [];
                }
                if (function_exists('current_active_role')) {
                    $active = current_active_role();
                } else {
                    $active = $roles[0] ?? '';
                }
                // Ensure $active_role is available for menu logic
                $active_role = function_exists('current_active_role') ? current_active_role() : ($_SESSION['role'] ?? null);
            ?>
            <span><?php echo htmlspecialchars(t('welcome')); ?>, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars(t('active')); ?>: <?php echo htmlspecialchars($active); ?>)</span>
            <?php if ($active === 'registrar'): ?>
                <a href="student_register.php" style="margin-left:1rem; color:white; font-weight:bold;"><?php echo htmlspecialchars(t('register_student')); ?></a>
            <?php endif; ?>
            <?php if (count($roles) > 1): ?>
                <form method="POST" action="/mau_sms/public/switch_role.php" style="display:inline;margin-left:8px">
                    <select name="active_role" onchange="this.form.submit()">
                        <?php foreach($roles as $r): ?>
                            <option value="<?= htmlspecialchars($r) ?>" <?= $r === $active ? 'selected' : '' ?>><?= htmlspecialchars($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            <?php endif; ?>
            <a href="logout.php"><?php echo htmlspecialchars(t('logout')); ?></a>
        <?php else: ?>
            <a href="index.php"><?php echo htmlspecialchars(t('login')); ?></a>
        <?php endif; ?>
        
        <form method="get" class="d-inline ms-2">
            <select name="lang" onchange="this.form.submit()" class="form-select form-select-sm" style="display:inline-block; width:auto; vertical-align:middle; margin-left:8px">
                <?php foreach(available_languages() as $code => $label): ?>
                    <option value="<?= htmlspecialchars($code) ?>" <?= current_lang() === $code ? 'selected' : '' ?>><?= htmlspecialchars(strtoupper($code)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<?php if(isset($_SESSION['role'])): ?>
<div class="menu">
    <?php if ($active_role === 'registrar'): ?>
        <a href="student_register.php"><?php echo htmlspecialchars(t('student_registration_link')); ?></a>
    <?php endif; ?>
    <?php
    // Show menu for the currently active role to avoid confusion

    if (in_array($active_role, ['superadmin','admin'])): ?>
        <a href="home.php"><?php echo htmlspecialchars(t('home')); ?></a>
        <a href="add_user.php"><?php echo htmlspecialchars(t('add_users')); ?></a>
        <a href="view_registrations.php"><?php echo htmlspecialchars(t('view_registrations')); ?></a>
        <a href="departments.php"><?php echo htmlspecialchars(t('departments')); ?></a>
        <a href="department_head.php"><?php echo htmlspecialchars(t('department_head')); ?></a>
        <a href="manage_admins.php"><?php echo htmlspecialchars(t('manage_admins')); ?></a>

    <?php elseif ($active_role === 'registrar'): ?>
        <a href="dashboard_registrar.php"><?php echo htmlspecialchars(t('dashboard_registrar')); ?></a>
        <a href="registrar_add_user.php"><?php echo htmlspecialchars(t('registrar_add_user')); ?></a>
        <a href="registrar_view.php"><?php echo htmlspecialchars(t('registrar_view')); ?></a>
        <a href="departments.php"><?php echo htmlspecialchars(t('departments')); ?></a>
       
        <a href="report_registrar.php"><?php echo htmlspecialchars(t('report_registrar')); ?></a>
        
       

    <?php elseif ($active_role === 'instructor'): ?>
        <a href="dashboard_instructor.php"><?php echo htmlspecialchars(t('dashboard_instructor')); ?></a>
        <a href="instructor_upload_results.php"><?php echo htmlspecialchars(t('upload_results')); ?></a>
        <a href="timetable_student.php"><?php echo htmlspecialchars(t('timetable_student')); ?></a>

    <?php elseif ($active_role === 'student'): ?>
        <a href="dashboard_student.php"><?php echo htmlspecialchars(t('dashboard_student')); ?></a>
        <a href="my_registrations.php"><?php echo htmlspecialchars(t('my_registrations')); ?></a>
        <a href="timetable_student.php"><?php echo htmlspecialchars(t('timetable_student')); ?></a>
      
        <a href="view_results.php"><?php echo htmlspecialchars(t('view_results')); ?></a>

    <?php elseif ($active_role === 'department_head'): ?>
        <a href="dashboard_department_head.php"><?php echo htmlspecialchars(t('dashboard_department_head')); ?></a>
        <a href="assign_teacher.php"><?php echo htmlspecialchars(t('assign_teacher')); ?></a>
        <a href="view_registrations.php"><?php echo htmlspecialchars(t('view_registrations')); ?></a>
        <a href="view_results.php"><?php echo htmlspecialchars(t('view_results')); ?></a>
        <a href="timetable_hod.php"><?php echo htmlspecialchars(t('timetable_student')); ?></a>
        <a href="courses.php"><?php echo htmlspecialchars(t('courses')); ?></a>
        <a href="courses_list.php"><?php echo htmlspecialchars(t('courses_list')); ?></a>
        <a href="report_department.php"><?php echo htmlspecialchars(t('report_department')); ?></a>
        <a href="register_department_courses.php"><?php echo htmlspecialchars(t('register_department_courses')); ?></a>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="container">
<!-- Page content starts here -->

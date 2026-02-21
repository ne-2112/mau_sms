<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['registrar']); // Only registrar office can access this page

require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_number = trim($_POST['student_number'] ?? '');
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $department = $_POST['department'] ?? '';
    $year_level = trim($_POST['year_level'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$student_number || !$fname || !$lname || !$department || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // check unique student_number and username
        $chk = mysqli_prepare($conn, "SELECT u.id FROM users u JOIN students s ON s.user_id=u.id WHERE u.username=? OR s.student_number=? LIMIT 1");
        mysqli_stmt_bind_param($chk, 'ss', $student_number, $student_number);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $error = 'A user with that student number already exists.';
        }
        mysqli_stmt_close($chk);
    }

    if (!$error) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
        mysqli_stmt_bind_param($ins, 'ss', $student_number, $hash);
        if (mysqli_stmt_execute($ins)) {
            $user_id = mysqli_insert_id($conn);
            mysqli_stmt_close($ins);

            $ins2 = mysqli_prepare($conn, "INSERT INTO students (user_id, student_number, fname, lname, gender, department, year_level, email, phone, registration_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Not Registered')");
            mysqli_stmt_bind_param($ins2, 'issssssss', $user_id, $student_number, $fname, $lname, $gender, $department, $year_level, $email, $phone);
            if (mysqli_stmt_execute($ins2)) {
                $success = 'Registration successful. You can now login using your student number.';
            } else {
                $error = 'Failed to save student details: ' . mysqli_stmt_error($ins2);
            }
            mysqli_stmt_close($ins2);
        } else {
            $error = 'Failed to create user: ' . mysqli_stmt_error($ins);
        }
    }
}

// fetch departments
$departments = [];
$dep_res = mysqli_query($conn, "SELECT department_code, department_name FROM departments ORDER BY department_name");
while ($d = mysqli_fetch_assoc($dep_res)) $departments[] = $d;

?>

<div class="py-4">
  <div class="card shadow-sm mx-auto" style="max-width:720px;">
    <div class="card-body">
      <h2 class="card-title mb-3">Student Registration</h2>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Student Number *</label>
            <input name="student_number" required class="form-control" value="<?= htmlspecialchars($_POST['student_number'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Year Level</label>
            <input name="year_level" class="form-control" value="<?= htmlspecialchars($_POST['year_level'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">First Name *</label>
            <input name="fname" required class="form-control" value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name *</label>
            <input name="lname" required class="form-control" value="<?= htmlspecialchars($_POST['lname'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option value="">Choose...</option>
              <option value="Male" <?= (($_POST['gender'] ?? '')==='Male')? 'selected':'' ?>>Male</option>
              <option value="Female" <?= (($_POST['gender'] ?? '')==='Female')? 'selected':'' ?>>Female</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Department *</label>
            <select name="department" required class="form-select">
              <option value="">Choose...</option>
              <?php foreach($departments as $d): ?>
                <option value="<?= htmlspecialchars($d['department_code']) ?>" <?= (($_POST['department'] ?? '')===$d['department_code'])? 'selected':'' ?>><?= htmlspecialchars($d['department_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Password *</label>
            <input name="password" type="password" required class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm Password *</label>
            <input name="confirm_password" type="password" required class="form-control">
          </div>

          <div class="col-12 text-end">
            <button class="btn btn-primary" type="submit">Register</button>
            <a href="index.php" class="btn btn-secondary ms-2">Back to Login</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

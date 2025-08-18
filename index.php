<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username   = "hazem";
$password   = "1234";
$database   = "win";

// الاتصال بقاعدة البيانات
$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// مصفوفة أخطاء
$errors = [
    'FirstNameError' => '',
    'LastNameError'  => '',
    'EmailError'     => ''
];

// متغيرات البيانات
$first_name = '';
$last_name  = '';
$email      = '';

// إدخال بيانات جديدة
if (isset($_POST['submit'])) {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);

    if (empty($first_name)) {
        $errors['FirstNameError'] = '⚠️ First name is required';
    }
    if (empty($last_name)) {
        $errors['LastNameError'] = '⚠️ Last name is required';
    }
    if (empty($email)) {
        $errors['EmailError'] = '⚠️ Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['EmailError'] = '⚠️ Invalid email format';
    }

    if (!array_filter($errors)) {
        $sql = "INSERT INTO users (first_name, last_name, email) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $first_name, $last_name, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $first_name = $last_name = $email = '';
    }
}

// مسح كل المستخدمين
if (isset($_POST['delete_all'])) {
    $delete_sql = "DELETE FROM users";
    if (mysqli_query($con, $delete_sql)) {
        $msg = "<div class='alert alert-success'>✅ تم مسح جميع المستخدمين بنجاح</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ خطأ أثناء المسح: " . mysqli_error($con) . "</div>";
    }
}

// جلب البيانات من قاعدة البيانات
$result = mysqli_query($con, "SELECT * FROM users");
$USERS  = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Form with Countdown</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fa; }
    #countdown { font-size: 1.5rem; font-weight: bold; color: #0d6efd; }
    table { border-radius: 10px; overflow: hidden; }
  </style>
</head>
<body class="container py-5">

  <h1 class="text-center mb-4">⏳ Form with Countdown & Users Table</h1>

  <!-- العداد -->
  <div id="countdown" class="my-4 text-center"></div>

  <!-- الفورم -->
  <form class="mt-5" action="index.php" method="post">
    <div class="mb-3">
      <label for="firstname" class="form-label">First name</label>
      <input type="text" name="first_name" class="form-control" id="firstname" 
             value="<?php echo htmlspecialchars($first_name) ?>">
      <div class="form-text text-danger"><?php echo $errors['FirstNameError'] ?></div>
    </div>
    <div class="mb-3">
      <label for="lastname" class="form-label">Last name</label>
      <input type="text" name="last_name" class="form-control" id="lastname"
             value="<?php echo htmlspecialchars($last_name) ?>">
      <div class="form-text text-danger"><?php echo $errors['LastNameError'] ?></div>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="text" name="email" class="form-control" id="email"
             value="<?php echo htmlspecialchars($email) ?>">
      <div class="form-text text-danger"><?php echo $errors['EmailError'] ?></div>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </form>

  <!-- رسالة عند مسح الكل -->
  <?php if (!empty($msg)) echo $msg; ?>

  <!-- جدول المستخدمين -->
  <h2 class="mt-5 mb-3 d-flex justify-content-between align-items-center">
    📋 قائمة المستخدمين
    <?php if (!empty($USERS)): ?>
    <form method="post" action="index.php" onsubmit="return confirm('⚠️ هل أنت متأكد من مسح جميع المستخدمين؟');">
      <button type="submit" name="delete_all" class="btn btn-danger btn-sm">🗑️ مسح الكل</button>
    </form>
    <?php endif; ?>
  </h2>
  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover align-middle text-center shadow">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($USERS)): ?>
          <?php foreach ($USERS as $index => $user): ?>
            <tr>
              <td><?php echo $index + 1; ?></td>
              <td><?php echo htmlspecialchars($user['first_name']); ?></td>
              <td><?php echo htmlspecialchars($user['last_name']); ?></td>
              <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-muted">🚫 لا يوجد مستخدمين مسجلين بعد</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script>
    // JavaScript Countdown
    const countdown = document.getElementById('countdown');
    let seconds = 60 * 60 * 24 * 3; // 3 أيام مثال

    function updateCountdown() {
      let days = Math.floor(seconds / (3600 * 24));
      let hours = Math.floor((seconds % (3600 * 24)) / 3600);
      let minutes = Math.floor((seconds % 3600) / 60);
      let secs = seconds % 60;

      countdown.textContent = `⏰ ${days}d : ${hours}h : ${minutes}m : ${secs}s`;

      if (seconds > 0) {
        seconds--;
      }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  </script>

</body>
</html>

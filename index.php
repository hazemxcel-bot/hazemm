<?php
// مهم: لازم يكون أول سطر في الملف بدون أي مسافات/أسطر قبل <?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// منع الكاش عشان كل مرة يجيب فائز جديد
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// الاتصال بقاعدة البيانات (حسب بياناتك)
$servername = "localhost";
$username   = "hazem";
$password   = "1234";
$database   = "win";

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
  $first_name = trim($_POST['first_name'] ?? '');
  $last_name  = trim($_POST['last_name'] ?? '');
  $email      = trim($_POST['email'] ?? '');

  if (empty($first_name)) $errors['FirstNameError'] = '⚠️ First name is required';
  if (empty($last_name))  $errors['LastNameError']  = '⚠️ Last name is required';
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
$msg = '';
if (isset($_POST['delete_all'])) {
  if (mysqli_query($con, "DELETE FROM users")) {
    $msg = "<div class='alert alert-success mt-3'>✅ تم مسح جميع المستخدمين بنجاح</div>";
  } else {
    $msg = "<div class='alert alert-danger mt-3'>❌ خطأ أثناء المسح: " . mysqli_error($con) . "</div>";
  }
}

// اختيار مستخدم عشوائي مع بديل لو مفيش عمود id
// اختيار مستخدم عشوائي
$randomUser = null;
if (isset($_POST['random_user'])) {
  $res = mysqli_query($con, "SELECT * FROM users ORDER BY RAND() LIMIT 1");
  if ($res && mysqli_num_rows($res) > 0) {
    $randomUser = mysqli_fetch_assoc($res);

    // حفظ الفائز في Session مؤقتًا
    session_start();
    $_SESSION['winner'] = $randomUser;

    // Redirect عشان نمنع مشكلة الرلود
    header("Location: index.php?winner=1");
    exit;
  }
}

// لو جاي من الريدايركت
session_start();
if (isset($_GET['winner']) && isset($_SESSION['winner'])) {
  $randomUser = $_SESSION['winner'];
  unset($_SESSION['winner']); // نمسحه عشان ميرجعش تاني
}


// جلب البيانات من قاعدة البيانات
$result = mysqli_query($con, "SELECT * FROM users");
$USERS  = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
if ($result) mysqli_free_result($result);

// ملحوظة: سيب الاتصال مفتوح لحد نهاية الصفحة لو عايز، مش فارقة هنا
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <title>Random Winner Selection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f5f7fa;
    }

    #countdown {
      font-size: 1.5rem;
      font-weight: bold;
      color: #0d6efd;
    }

    /* اخفاء جدول المستخدمين */
    #users-table {
      display: none;
    }
  </style>
</head>

<body class="container py-5">

  <h1 class="text-center mb-4">⏳ العد التنازلي للبرنامج </h1>

  <!-- العداد -->
  <div id="countdown" class="my-4 text-center"></div>
  <h2>دخل بياناتك متخافش كدا😉 </h2>

  <!-- الفورم لإضافة مستخدم -->
  <form class="mt-4" action="index.php" method="post">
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

  <!-- زر اختيار الفائز العشوائي -->
  <form method="post" action="index.php?rand=<?php echo rand(); ?>" class="text-center mb-3 mt-4">
    <button type="submit" name="random_user" class="btn btn-success btn-lg">

      🎲 الفائز اهو اهو
    </button>
  </form>

  <!-- Modal لعرض الفائز -->
  <div class="modal fade" id="winnerModal" tabindex="-1" aria-labelledby="winnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center">
        <div class="modal-header bg-success text-white">
          <h1 class="modal-title fs-5" id="winnerModalLabel">🎉 الفائز</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
          <?php if ($randomUser): ?>
            <p>🎉 الفائز العشوائي هو:</p>
            <h4><b><?php echo htmlspecialchars($randomUser['first_name'] . ' ' . $randomUser['last_name']); ?></b></h4>
            <p class="text-muted">(<?php echo htmlspecialchars($randomUser['email']); ?>)</p>
          <?php else: ?>
            <p class="text-muted">🚫 لم يتم اختيار أي فائز بعد</p>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
        </div>
      </div>
    </div>
  </div>

  <!-- جدول المستخدمين (مخفي) -->
  <div class="table-responsive">
    <table id="users-table" class="table table-striped table-bordered table-hover align-middle text-center shadow">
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

  <!-- Bootstrap Bundle (يشمل Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // JavaScript Countdown
    const countdown = document.getElementById('countdown');
    let seconds = 60 * 60 * 24 * 3; // مثال 3 أيام
    function updateCountdown() {
      let days = Math.floor(seconds / (3600 * 24));
      let hours = Math.floor((seconds % (3600 * 24)) / 3600);
      let minutes = Math.floor((seconds % 3600) / 60);
      let secs = seconds % 60;
      countdown.textContent = `⏰ ${days}d : ${hours}h : ${minutes}m : ${secs}s`;
      if (seconds > 0) seconds--;
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);

    // فتح المودال تلقائيًا لو في فائز
    <?php if ($randomUser): ?>
      const winnerModal = new bootstrap.Modal(document.getElementById('winnerModal'));
      winnerModal.show();
    <?php endif; ?>
  </script>
</body>

</html>
<?php ob_end_flush(); ?>
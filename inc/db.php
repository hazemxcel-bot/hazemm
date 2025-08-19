<?php
$con = new mysqli($servername, $username, $password, $database);
if (!$con) {
    echo 'ERROR::' . mysqli_connect_error();
}
echo " NICE";
?>
<?php
include('./inc/db.php');

// استعلام عرض كل المستخدمين
$stmt = $pdo->query("SELECT first_name, last_name, email FROM users");
$USERS = $stmt->fetchAll(PDO::FETCH_ASSOC);

// متغير للفائز
$winner = null;

// لو ضغط على زر "اختيار عشوائي"
if (isset($_POST['random_user'])) {
    $stmt = $pdo->query("SELECT first_name, last_name, email FROM users ORDER BY RAND() LIMIT 1");
    $winner = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>📋 قائمة المستخدمين</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="text-center mb-4">📋 قائمة المستخدمين</h2>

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

  <!-- زر اختيار عشوائي -->
  <form method="post" action="" class="text-center mt-4">
    <button type="submit" name="random_user" class="btn btn-success btn-lg">🎲 اختيار عشوائي</button>
  </form>

  <!-- مودال عرض الفائز -->
  <div class="modal fade <?php echo $winner ? 'show' : ''; ?>" id="winnerModal" tabindex="-1" aria-labelledby="winnerModalLabel" aria-hidden="<?php echo $winner ? 'false' : 'true'; ?>" style="<?php echo $winner ? 'display:block;' : ''; ?>">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="winnerModalLabel">🎉 الفائز</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
          <?php if ($winner): ?>
            <p><strong>الاسم:</strong> <?php echo htmlspecialchars($winner['first_name'] . ' ' . $winner['last_name']); ?></p>
            <p><strong>البريد:</strong> <?php echo htmlspecialchars($winner['email']); ?></p>
          <?php else: ?>
            <p class="text-muted">❌ لم يتم اختيار أي فائز بعد</p>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php if ($winner): ?>
  <script>
    var myModal = new bootstrap.Modal(document.getElementById('winnerModal'));
    myModal.show();
  </script>
  <?php endif; ?>
</body>
</html>

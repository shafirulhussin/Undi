<?php
require __DIR__ . '/config.php';
$error = '';
$flash = $_SESSION['flash'] ?? '';
$flash_class = $_SESSION['flash_class'] ?? 'alert-success';
unset($_SESSION['flash'], $_SESSION['flash_class']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['voter_id'] ?? '');
    if ($id === '' || strlen($id) > 50) {
        $error = 'ID tidak sah';
    } else {
        $stmt = $db->prepare('SELECT id, voted FROM voters WHERE id = ?');
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $_SESSION['voter_id'] = (string)$row['id'];
            header('Location: vote.php');
            exit;
        } else {
            $error = 'ID tidak ditemui';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Undi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="styles.css" rel="stylesheet">
</head>
<body class="bg-corporate">
<div class="container py-3">
  <div class="text-center">
    <img src="logo.png" alt="Logo" class="img-fluid" style="max-height:60px">
    <h6 class="mt-2 mb-0 fs-3">MESYUARAT AGUNG PERWAKILAN TAHUNAN KO MAKMUR 2026</h6>
  </div>
</div>
<div class="container py-5">
  <?php if ($flash): ?>
    <div class="row justify-content-center mb-3">
      <div class="col-md-6">
        <div class="alert <?php echo htmlspecialchars($flash_class); ?> text-center"><?php echo htmlspecialchars($flash); ?></div>
      </div>
    </div>
  <?php endif; ?>
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h4 mb-3">Log Masuk</h1>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>
          <form method="post" class="needs-validation" novalidate>
            <div class="mb-3">
              <label class="form-label">No Anggota</label>
              <input type="text" name="voter_id" class="form-control" required>
            </div>
            <div class="d-grid">
              <button class="btn btn-primary" type="submit">Masuk</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="row justify-content-center mt-4">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Tatacara Pengundian Calon Lembaga</h2>
          <ol class="mb-0">
            <li>Setiap Perwakilan wajib mengundi tepat tiga (3) calon.</li>
            <li>Calon yang bertanding adalah dibenarkan mengundi, termasuk mengundi diri sendiri.</li>
            <li>Pengundian hendaklah dibuat sendiri oleh Perwakilan yang berdaftar. Penggunaan wakil, proksi atau pihak ketiga adalah tidak dibenarkan dan sebarang undian yang dibuat melalui wakil akan dianggap terbatal.</li>
            <li>Sekiranya jumlah undian tidak tepat tiga (3) calon, undian tersebut akan dibatalkan sepenuhnya.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

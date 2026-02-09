<?php
require __DIR__ . '/config.php';
$rows = [];
$res = $db->query('SELECT id, name, zone FROM voters ORDER BY zone ASC, name ASC');
while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
}
?>
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Senarai Pengundi</title>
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
  <div class="row">
    <div class="col-md-10 mx-auto">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h4 mb-3">Senarai Pengundi</h1>
          <div class="table-responsive">
            <table class="table table-striped table-bordered">
              <thead class="table-light">
                <tr>
                  <th>No Anggota</th>
                  <th>Nama</th>
                  <th>Zon</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows as $r): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($r['id']); ?></td>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo htmlspecialchars($r['zone']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="mt-3">
            <a class="btn btn-outline-primary" href="index.php">Kembali ke log masuk</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

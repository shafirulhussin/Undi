<?php
require __DIR__ . '/config.php';
$res = $db->query('SELECT c.id, c.name, COUNT(v.id) AS total FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.id GROUP BY c.id, c.name ORDER BY total DESC, c.name ASC');
$rows = [];
$max = 0;
while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
    $max = max($max, (int)$r['total']);
}
$sumRes = $db->query('SELECT COUNT(*) AS cnt FROM votes');
$sumRow = $sumRes->fetch_assoc();
$sum = (int)$sumRow['cnt'];
?>
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="refresh" content="5">
<title>Statistik Undian</title>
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
    <div class="col-md-8 mx-auto">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">Statistik Calon</h1>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">Refresh</button>
          </div>
          <p class="mb-4">Jumlah undi direkod: <?php echo $sum; ?></p>
          <?php foreach ($rows as $r): ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between">
                <strong><?php echo htmlspecialchars($r['name']); ?></strong>
                <span><?php echo (int)$r['total']; ?></span>
              </div>
              <?php $pct = $max > 0 ? (int)round(((int)$r['total'] / $max) * 100) : 0; ?>
              <div class="progress" role="progressbar" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: <?php echo $pct; ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
          <div class="mt-4">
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

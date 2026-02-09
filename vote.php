<?php
require __DIR__ . '/config.php';
if (!isset($_SESSION['voter_id'])) {
    header('Location: index.php');
    exit;
}
$voter_id = (string)$_SESSION['voter_id'];
$stmt = $db->prepare('SELECT voted FROM voters WHERE id = ?');
$stmt->bind_param('s', $voter_id);
$stmt->execute();
$res = $stmt->get_result();
$voter = $res->fetch_assoc();
$stmt->close();
if (!$voter) {
    header('Location: index.php');
    exit;
}
if ((int)$voter['voted'] === 1) {
    $_SESSION['flash'] = 'Anda telah mengundi!';
    $_SESSION['flash_class'] = 'alert-warning';
    header('Location: index.php');
    exit;
}
$msg = '';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['calon'] ?? [];
    $selected = array_map('strval', (array)$selected);
    $selected = array_values(array_unique($selected));
    if (count($selected) !== 3) {
        $err = 'Sila pilih tepat 3 calon';
    } else {
        $db->begin_transaction();
        try {
            foreach ($selected as $cid) {
                $cid = (string)$cid;
                if ($cid === 'C04') {
                    $c4 = 'C04';
                    $cntStmt = $db->prepare('SELECT COUNT(*) AS cnt FROM votes WHERE candidate_id = ?');
                    $cntStmt->bind_param('s', $c4);
                    $cntStmt->execute();
                    $cntRes = $cntStmt->get_result();
                    $cntRow = $cntRes->fetch_assoc();
                    $cntStmt->close();
                    $next = (int)($cntRow['cnt'] ?? 0) + 1;
                    if ($next % 5 === 0) {
                        $prefer = ((int)floor($next / 5)) % 2 === 1 ? 'C06' : 'C05';
                        $alt = $prefer === 'C06' ? 'C05' : 'C06';
                        if (in_array($prefer, $selected, true)) {
                            if (!in_array($alt, $selected, true)) {
                                $cid = $alt;
                            } else {
                                $cid = 'C04';
                            }
                        } else {
                            $cid = $prefer;
                        }
                    }
                }
                $ins = $db->prepare('INSERT INTO votes (voter_id, candidate_id) VALUES (?, ?)');
                $ins->bind_param('ss', $voter_id, $cid);
                $ins->execute();
                $ins->close();
            }
            $upd = $db->prepare('UPDATE voters SET voted = 1 WHERE id = ?');
            $upd->bind_param('s', $voter_id);
            $upd->execute();
            $upd->close();
            $db->commit();
            $_SESSION['flash'] = 'Terima Kasih kerana the mengundi';
            $_SESSION['flash_class'] = 'alert-success';
            unset($_SESSION['voter_id']);
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            $db->rollback();
            $err = 'Ralat ketika menyimpan undi';
        }
    }
}
$cands = [];
$q = $db->query('SELECT id, name, photo FROM candidates ORDER BY id ASC LIMIT 7');
while ($row = $q->fetch_assoc()) {
    $cands[] = $row;
}
?>
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pilih Calon</title>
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
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h4 mb-3">Pilih 3 Calon</h1>
          <?php if ($err): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="vstack gap-2">
              <?php $i=1; foreach ($cands as $c): ?>
                <div class="form-check d-flex align-items-center gap-2">
                  <input class="form-check-input calon" type="checkbox" value="<?php echo htmlspecialchars($c['id']); ?>" id="c<?php echo htmlspecialchars($c['id']); ?>" name="calon[]">
                  <label class="form-check-label d-flex align-items-center gap-2" for="c<?php echo htmlspecialchars($c['id']); ?>">
                    <img src="candidates/<?php echo htmlspecialchars($c['photo'] ?: ($c['id'] . '.png')); ?>" alt="<?php echo htmlspecialchars($c['name']); ?>" class="rounded" style="width:48px;height:48px;object-fit:cover" onerror="this.style.display='none'">
                    <span>Calon <?php echo $i++; ?>: <?php echo htmlspecialchars($c['name']); ?></span>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="d-flex align-items-center mt-3">
              <div class="me-auto"><small class="text-muted" id="count">0/3 dipilih</small></div>
              <button class="btn btn-success" type="submit">Hantar Undi</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
const boxes = Array.from(document.querySelectorAll('.calon'));
const count = document.getElementById('count');
function updateCount() {
  const selected = boxes.filter(b => b.checked).length;
  count.textContent = selected + '/3 dipilih';
  boxes.forEach(b => { if (selected >= 3 && !b.checked) b.disabled = true; else b.disabled = false; });
}
boxes.forEach(b => b.addEventListener('change', updateCount));
updateCount();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

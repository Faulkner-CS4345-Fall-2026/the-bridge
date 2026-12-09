<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$type = (string) ($_GET['type'] ?? '');
if (!in_array($type, OPPORTUNITY_TYPES, true)) {
    $type = '';
}

$rows = [];
$dbError = false;
try {
    if ($type !== '') {
        $stmt = db()->prepare('SELECT * FROM opportunities WHERE type = :t ORDER BY created_at DESC, id DESC');
        $stmt->execute([':t' => $type]);
    } else {
        $stmt = db()->query('SELECT * FROM opportunities ORDER BY created_at DESC, id DESC');
    }
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = true;
}

$pageTitle = "Browse Opportunities";
$currentPage = "browse";
?>
<!DOCTYPE html>
<html lang="en">
  <?php require __DIR__ . "/includes/head.php"; ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <h1>Browse Opportunities</h1>
      <form method="get" action="browse.php" class="filter-form">
        <label for="type">Show</label>
        <select id="type" name="type">
          <option value="">All types</option>
          <?php foreach (OPPORTUNITY_TYPES as $t) : ?>
            <option value="<?php echo h($t); ?>"<?php echo $t === $type ? ' selected' : ''; ?>><?php echo h($t); ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
      </form>

      <?php if ($dbError) : echo db_unavailable_message(); ?>
      <?php elseif (!$rows) : ?>
        <p>No opportunities match that filter yet. <a href="post-opportunity.php">Post one</a>.</p>
      <?php else : ?>
        <p class="result-count"><?php echo count($rows); ?> opportunit<?php echo count($rows) === 1 ? 'y' : 'ies'; ?> found.</p>
        <ul class="card-list">
          <?php foreach ($rows as $r) : ?>
            <li class="card">
              <h2><a href="opportunity.php?id=<?php echo (int) $r['id']; ?>"><?php echo h($r['title']); ?></a></h2>
              <p class="meta">
                <span class="tag"><?php echo h($r['type']); ?></span>
                <?php echo h($r['org_name']); ?> · <?php echo h($r['location']); ?> · <?php echo h($r['time_commitment']); ?>
              </p>
              <p><?php echo h(mb_strimwidth($r['description'], 0, 140, '…')); ?></p>
              <p><a href="opportunity.php?id=<?php echo (int) $r['id']; ?>">View details<span class="visually-hidden"> for <?php echo h($r['title']); ?></span></a></p>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
  </body>
</html>

<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$o = null;
$dbError = false;
if ($id) {
    try {
        $stmt = db()->prepare('SELECT * FROM opportunities WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $o = $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $dbError = true;
    }
}
if (!$o && !$dbError) {
    http_response_code(404);
}

$pageTitle = $o ? $o['title'] : "Opportunity not found";
$currentPage = "browse";
?>
<!DOCTYPE html>
<html lang="en">
  <?php require __DIR__ . "/includes/head.php"; ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <?php if ($o && isset($_GET['posted'])) : ?>
        <p class="notice notice-ok" role="status">Your opportunity was posted. Students can now find it in the list.</p>
      <?php endif; ?>
      <p><a href="browse.php">&larr; Back to all opportunities</a></p>
      <?php if ($dbError) : echo db_unavailable_message(); ?>
      <?php elseif (!$o) : ?>
        <h1>Opportunity not found</h1>
        <p>That opportunity does not exist or was removed. <a href="browse.php">Browse the current list</a>.</p>
      <?php else : ?>
        <h1><?php echo h($o['title']); ?></h1>
        <p class="meta"><span class="tag"><?php echo h($o['type']); ?></span> Posted by <?php echo h($o['org_name']); ?></p>
        <dl class="details">
          <dt>Location</dt><dd><?php echo h($o['location']); ?></dd>
          <dt>Time commitment</dt><dd><?php echo h($o['time_commitment']); ?></dd>
          <dt>Apply by</dt><dd><?php echo $o['deadline'] ? h($o['deadline']) : 'Open until filled'; ?></dd>
          <dt>Contact</dt><dd><a href="mailto:<?php echo h($o['contact_email']); ?>"><?php echo h($o['contact_email']); ?></a><?php echo $o['contact_phone'] ? ' · ' . h($o['contact_phone']) : ''; ?></dd>
        </dl>
        <h2>About this opportunity</h2>
        <p class="preline"><?php echo h($o['description']); ?></p>
        <p><a class="button-link" href="apply.php?id=<?php echo (int) $o['id']; ?>">Apply for this opportunity</a></p>
      <?php endif; ?>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
  </body>
</html>

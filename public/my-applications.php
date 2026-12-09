<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$email = trim((string) ($_GET['email'] ?? ''));
$rows = [];
$error = '';
$dbError = false;

if ($email !== '') {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        try {
            $stmt = db()->prepare('SELECT a.created_at, a.note, o.id, o.title, o.org_name
                FROM applications a JOIN opportunities o ON o.id = a.opportunity_id
                WHERE a.applicant_email = :e ORDER BY a.created_at DESC, a.id DESC');
            $stmt->execute([':e' => strtolower($email)]);
            $rows = $stmt->fetchAll();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $dbError = true;
        }
    }
}

$pageTitle = "My Applications";
$currentPage = "applications";
?>
<!DOCTYPE html>
<html lang="en">
  <?php require __DIR__ . "/includes/head.php"; ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <h1>My Applications</h1>
      <p>Enter the email you applied with to see your applications. (Sign-in will replace this step in a later version.)</p>
      <form method="get" action="my-applications.php" class="form" novalidate>
        <div class="field">
          <label for="email">Your email</label>
          <input id="email" name="email" type="email" required autocomplete="email" value="<?php echo h($email); ?>"<?php echo $error ? ' aria-invalid="true" aria-describedby="email-error"' : ''; ?>>
          <?php if ($error) : ?><p class="field-error" id="email-error"><?php echo h($error); ?></p><?php endif; ?>
        </div>
        <button type="submit">Show applications</button>
      </form>

      <?php if ($dbError) : echo db_unavailable_message(); ?>
      <?php elseif ($email !== '' && !$error) : ?>
        <?php if (!$rows) : ?>
          <p>No applications found for that email. <a href="browse.php">Browse opportunities</a>.</p>
        <?php else : ?>
          <h2>Applications for <?php echo h($email); ?></h2>
          <ul class="card-list">
            <?php foreach ($rows as $r) : ?>
              <li class="card">
                <h3><a href="opportunity.php?id=<?php echo (int) $r['id']; ?>"><?php echo h($r['title']); ?></a></h3>
                <p class="meta"><?php echo h($r['org_name']); ?> · Applied <?php echo h(substr($r['created_at'], 0, 10)); ?></p>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endif; ?>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
  </body>
</html>

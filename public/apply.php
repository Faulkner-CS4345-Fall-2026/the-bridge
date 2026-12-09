<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$o = null;
$dbError = false;
$errors = [];
$in = ['applicant_name' => '', 'applicant_email' => '', 'note' => ''];
$done = false;

try {
    if ($id) {
        $stmt = db()->prepare('SELECT id, title, org_name FROM opportunities WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $o = $stmt->fetch() ?: null;
    }

    if ($o && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_valid()) {
            $errors['form'] = 'Your session expired. Please submit the form again.';
        }
        foreach ($in as $k => $_) {
            $in[$k] = post_value($k);
        }
        $errors += validate_application($in);

        if (!$errors) {
            try {
                $ins = db()->prepare('INSERT INTO applications (opportunity_id, applicant_name, applicant_email, note)
                    VALUES (:o, :n, :e, :note)');
                $ins->execute([':o' => $o['id'], ':n' => $in['applicant_name'],
                    ':e' => strtolower($in['applicant_email']), ':note' => $in['note'] ?: null]);
                $done = true;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') { // UNIQUE: already applied
                    $errors['applicant_email'] = 'This email has already applied to this opportunity.';
                } else {
                    throw $e;
                }
            }
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = true;
}
if (!$o && !$dbError) {
    http_response_code(404);
}

$pageTitle = "Apply";
$currentPage = "browse";
?>
<!DOCTYPE html>
<html lang="en">
  <?php require __DIR__ . "/includes/head.php"; ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <?php if ($dbError) : echo db_unavailable_message(); ?>
      <?php elseif (!$o) : ?>
        <h1>Opportunity not found</h1>
        <p><a href="browse.php">Browse the current list</a>.</p>
      <?php elseif ($done) : ?>
        <h1>Application sent</h1>
        <p class="notice notice-ok" role="status">Thank you, <?php echo h($in['applicant_name']); ?>. Your application for <strong><?php echo h($o['title']); ?></strong> with <?php echo h($o['org_name']); ?> was received.</p>
        <p>
          <a href="my-applications.php?email=<?php echo urlencode($in['applicant_email']); ?>">See my applications</a> ·
          <a href="browse.php">Keep browsing</a>
        </p>
      <?php else : ?>
        <p><a href="opportunity.php?id=<?php echo (int) $o['id']; ?>">&larr; Back to the opportunity</a></p>
        <h1>Apply: <?php echo h($o['title']); ?></h1>
        <p><?php echo h($o['org_name']); ?></p>
        <?php echo error_summary($errors); ?>
        <form method="post" action="apply.php?id=<?php echo (int) $o['id']; ?>" class="form" novalidate>
          <?php echo csrf_field(); ?>
          <input type="hidden" name="id" value="<?php echo (int) $o['id']; ?>">
          <div class="field">
            <label for="applicant_name">Your name <span aria-hidden="true">*</span></label>
            <input id="applicant_name" name="applicant_name" type="text" maxlength="100" required autocomplete="name" value="<?php echo h($in['applicant_name']); ?>"<?php echo err_attr($errors, 'applicant_name'); ?>>
            <?php echo err_msg($errors, 'applicant_name'); ?>
          </div>
          <div class="field">
            <label for="applicant_email">Your email <span aria-hidden="true">*</span></label>
            <input id="applicant_email" name="applicant_email" type="email" maxlength="120" required autocomplete="email" value="<?php echo h($in['applicant_email']); ?>"<?php echo err_attr($errors, 'applicant_email'); ?>>
            <?php echo err_msg($errors, 'applicant_email'); ?>
          </div>
          <div class="field">
            <label for="note">Short note (optional)</label>
            <textarea id="note" name="note" rows="4" maxlength="500"<?php echo err_attr($errors, 'note'); ?>><?php echo h($in['note']); ?></textarea>
            <?php echo err_msg($errors, 'note'); ?>
          </div>
          <button type="submit">Submit application</button>
        </form>
      <?php endif; ?>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/form-validation.js"></script>
  </body>
</html>

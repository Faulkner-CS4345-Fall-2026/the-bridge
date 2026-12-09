<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$fields = ['org_name', 'contact_email', 'contact_phone', 'location', 'title', 'type', 'time_commitment', 'deadline', 'description'];
$in = array_fill_keys($fields, '');
$errors = [];
$dbError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    }
    foreach ($fields as $f) {
        $in[$f] = post_value($f);
    }
    $errors += validate_opportunity($in);

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO opportunities
                (org_name, contact_email, contact_phone, location, title, type, time_commitment, deadline, description)
                VALUES (:org_name, :contact_email, :contact_phone, :location, :title, :type, :time_commitment, :deadline, :description)');
            $stmt->execute([
                ':org_name' => $in['org_name'], ':contact_email' => $in['contact_email'],
                ':contact_phone' => $in['contact_phone'] ?: null, ':location' => $in['location'],
                ':title' => $in['title'], ':type' => $in['type'], ':time_commitment' => $in['time_commitment'],
                ':deadline' => $in['deadline'] ?: null, ':description' => $in['description'],
            ]);
            $newId = (int) db()->lastInsertId();
            header('Location: opportunity.php?id=' . $newId . '&posted=1');
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $dbError = true;
        }
    }
}

$pageTitle = "Post an Opportunity";
$currentPage = "post";
?>
<!DOCTYPE html>
<html lang="en">
  <?php require __DIR__ . "/includes/head.php"; ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <h1>Post an Opportunity</h1>
      <p>Tell students what you need help with. Fields marked <span aria-hidden="true">*</span><span class="visually-hidden">with an asterisk</span> are required.</p>
      <?php echo error_summary($errors); ?>
      <?php if ($dbError) : echo db_unavailable_message(); endif; ?>

      <form method="post" action="post-opportunity.php" class="form" novalidate>
        <?php echo csrf_field(); ?>

        <div class="field">
          <label for="org_name">Organization name <span aria-hidden="true">*</span></label>
          <input id="org_name" name="org_name" type="text" maxlength="100" required autocomplete="organization" value="<?php echo h($in['org_name']); ?>"<?php echo err_attr($errors, 'org_name'); ?>>
          <?php echo err_msg($errors, 'org_name'); ?>
        </div>

        <div class="field">
          <label for="contact_email">Contact email <span aria-hidden="true">*</span></label>
          <input id="contact_email" name="contact_email" type="email" maxlength="120" required autocomplete="email" value="<?php echo h($in['contact_email']); ?>"<?php echo err_attr($errors, 'contact_email'); ?>>
          <?php echo err_msg($errors, 'contact_email'); ?>
        </div>

        <div class="field">
          <label for="contact_phone">Contact phone (optional)</label>
          <input id="contact_phone" name="contact_phone" type="tel" maxlength="30" autocomplete="tel" value="<?php echo h($in['contact_phone']); ?>"<?php echo err_attr($errors, 'contact_phone'); ?>>
          <?php echo err_msg($errors, 'contact_phone'); ?>
        </div>

        <div class="field">
          <label for="location">Location <span aria-hidden="true">*</span></label>
          <input id="location" name="location" type="text" maxlength="100" required value="<?php echo h($in['location']); ?>"<?php echo err_attr($errors, 'location'); ?>>
          <?php echo err_msg($errors, 'location'); ?>
        </div>

        <div class="field">
          <label for="title">Opportunity title <span aria-hidden="true">*</span></label>
          <input id="title" name="title" type="text" maxlength="100" required value="<?php echo h($in['title']); ?>"<?php echo err_attr($errors, 'title'); ?>>
          <?php echo err_msg($errors, 'title'); ?>
        </div>

        <div class="field">
          <label for="type">Type <span aria-hidden="true">*</span></label>
          <select id="type" name="type" required<?php echo err_attr($errors, 'type'); ?>>
            <option value="">Choose a type</option>
            <?php foreach (OPPORTUNITY_TYPES as $t) : ?>
              <option value="<?php echo h($t); ?>"<?php echo $in['type'] === $t ? ' selected' : ''; ?>><?php echo h($t); ?></option>
            <?php endforeach; ?>
          </select>
          <?php echo err_msg($errors, 'type'); ?>
        </div>

        <div class="field">
          <label for="time_commitment">Time commitment <span aria-hidden="true">*</span></label>
          <input id="time_commitment" name="time_commitment" type="text" maxlength="60" required placeholder="For example, 3 hours per week" value="<?php echo h($in['time_commitment']); ?>"<?php echo err_attr($errors, 'time_commitment'); ?>>
          <?php echo err_msg($errors, 'time_commitment'); ?>
        </div>

        <div class="field">
          <label for="deadline">Apply-by date (optional)</label>
          <input id="deadline" name="deadline" type="date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo h($in['deadline']); ?>"<?php echo err_attr($errors, 'deadline'); ?>>
          <?php echo err_msg($errors, 'deadline'); ?>
        </div>

        <div class="field">
          <label for="description">Description <span aria-hidden="true">*</span></label>
          <textarea id="description" name="description" rows="6" maxlength="2000" required<?php echo err_attr($errors, 'description'); ?>><?php echo h($in['description']); ?></textarea>
          <?php echo err_msg($errors, 'description'); ?>
        </div>

        <button type="submit">Post opportunity</button>
      </form>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/form-validation.js"></script>
  </body>
</html>

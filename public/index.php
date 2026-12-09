<!DOCTYPE html>
<html lang="en">
  <?php
    $pageTitle = "Home";
    $currentPage = "home";
    require __DIR__ . "/includes/head.php";
  ?>
  <body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main>
      <h1>The Bridge</h1>
      <p class="lead">
        The Bridge connects organizations that have openings with people looking
        for opportunities to fill them.
      </p>
      <section aria-labelledby="opportunity-actions">
        <h2 id="opportunity-actions">Get started</h2>
        <ul class="action-list">
          <li><a class="button-link" href="browse.php">Browse Opportunities</a></li>
          <li><a class="button-link" href="post-opportunity.php">Post an Opportunity</a></li>
        </ul>
      </section>
      <section aria-labelledby="how-it-works">
        <h2 id="how-it-works">How it works</h2>
        <ol>
          <li>An organization posts an opportunity: what it is, where, and how much time it takes.</li>
          <li>A student browses the list and opens an opportunity to read the details.</li>
          <li>The student applies with their name and email, and the organization is told who is interested.</li>
        </ol>
      </section>
    </main>
    <?php require __DIR__ . "/includes/footer.php"; ?>
  </body>
</html>

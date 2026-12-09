<?php
// Shared navigation. A page sets $currentPage before including header/footer
// so the matching link gets aria-current="page".
require_once __DIR__ . '/functions.php';

$currentPage = $currentPage ?? '';
$navLabel = $navLabel ?? 'Primary';
$navItems = [
    'home'         => ['index.php', 'Home'],
    'browse'       => ['browse.php', 'Browse Opportunities'],
    'post'         => ['post-opportunity.php', 'Post an Opportunity'],
    'applications' => ['my-applications.php', 'My Applications'],
    'about'        => ['about.php', 'About'],
];
?>
<nav aria-label="<?php echo h($navLabel); ?>">
    <ul>
        <?php foreach ($navItems as $key => [$href, $label]) : ?>
            <li><a href="<?php echo h($href); ?>"<?php echo $key === $currentPage ? ' aria-current="page"' : ''; ?>><?php echo h($label); ?></a></li>
        <?php endforeach; ?>
        <!-- Sign-in link will go here when the Auth0 work is merged. -->
    </ul>
</nav>

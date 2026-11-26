<?php
$menu = get_menu_by_slug('main');
$logo = get_globals_logo();

// → Startseite nicht rechts im Menü anzeigen, dafür führt das Logo zur Startseite
$home = untrailingslashit(home_url('/'));
$menu = array_filter($menu, fn ($item) => untrailingslashit($item['url']) !== $home);
?>

<header data-layout="header">
    <a class="logo-link" href="<?= esc_url(home_url('/')) ?>" aria-label="Zur Startseite">
        <img class="logo" src="<?= $logo['src'] ?>" alt="<?= $logo['alt'] ?>">
    </a>
    <nav class="nav-container">
        <ul class="nav">
            <?php foreach ($menu as $item): ?>
                <li class="nav-item">
                    <a target="<?= $item['target'] ?>" href= "<?= $item['url'] ?>"><?= $item['title'] ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

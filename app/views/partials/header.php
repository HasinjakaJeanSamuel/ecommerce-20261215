<header>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="/">Hexashop</a>
        <ul class="navbar-nav">
            <?php foreach ($categories as $cat): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/categorie/<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['nom']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
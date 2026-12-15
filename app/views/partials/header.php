<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png">
                    </a>
                    <ul class="nav">
                        <li class="scroll-to-section"><a href="/" class="active">Home</a></li>

                        <?php foreach ($categories as $cat): ?>
                            <li class="scroll-to-section">
                                <a href="/categorie/<?= $cat['id'] ?>">
                                    <?= htmlspecialchars($cat['nom']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>

                        <li class="submenu">
                            <a href="javascript:;">Pages</a>
                            <ul>
                                <li><a href="/about">About Us</a></li>
                                <li><a href="/produits">Products</a></li>
                                <li><a href="/produit/1">Single Product</a></li>
                                <li><a href="/contact">Contact Us</a></li>
                            </ul>
                        </li>
                        <li class="scroll-to-section"><a href="#explore">Explore</a></li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
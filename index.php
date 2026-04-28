<?php
require_once 'includes/data.php';
$pageTitle = 'Boutique';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 24;
$total = count($products);
$totalPages = max(1, ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$displayProducts = array_slice($products, $offset, $perPage);

// Marque active pour filtre
$activeBrand = isset($_GET['brand']) ? $_GET['brand'] : 'all';
if ($activeBrand !== 'all') {
    $filtered = array_filter($products, fn($p) => $p['brand'] === $activeBrand);
    $total = count($filtered);
    $totalPages = max(1, ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    $displayProducts = array_slice(array_values($filtered), $offset, $perPage);
}

require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <span class="hero-label">L'excellence à vos pieds</span>
        <h1>AUTHENTIC <em>SHOES</em></h1>
        <p class="hero-desc">Découvrez notre sélection exclusive de sneakers et chaussures de luxe. Chaque pièce est authentique et soigneusement choisie pour vous.</p>
        <a href="#shop" class="hero-cta">Explorer la boutique</a>
        <a href="#shop" class="hero-scroll">
            <span>Scroll</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
        </a>
    </div>
</section>

<section class="filters" id="shop">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Nos modèles</p>
            <h2 class="section-title">Notre <em>Collection</em></h2>
            <p class="section-subtitle">Sélectionnez une marque ou parcourez l'ensemble de nos modèles premium</p>
        </div>
        <div class="filter-wrapper">
            <button class="filter-btn <?php echo $activeBrand === 'all' ? 'active' : ''; ?>" data-filter="all" onclick="window.location.href='index.php#shop'">Toutes</button>
            <?php foreach ($brands as $brand): ?>
                <button class="filter-btn <?php echo $activeBrand === $brand ? 'active' : ''; ?>" data-filter="<?php echo htmlspecialchars($brand); ?>" onclick="window.location.href='?brand=<?php echo urlencode($brand); ?>#shop'">
                    <?php echo htmlspecialchars($brand); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="products">
    <div class="container">
        <div class="results-bar reveal">
            <span class="results-count"><?php echo number_format($total, 0, ',', ' '); ?> produits</span>
            <span class="results-sort">Tri par popularité</span>
        </div>
        <div class="product-grid">
            <?php
            $delay = 0;
            foreach ($displayProducts as $product):
                $cardClass = 'product-card reveal';
                $brand = htmlspecialchars($product['brand']);
                $name = htmlspecialchars($product['name']);
                $image = htmlspecialchars($product['image']);
                $price = number_format($product['price'], 0, ',', ' ');
                $category = htmlspecialchars($product['category']);
                $id = $product['id'];
                // Prix barré fictif (20% plus cher)
                $oldPrice = number_format($product['price'] * 1.25, 0, ',', ' ');
            ?>
                <div class="<?php echo $cardClass; ?>" data-brand="<?php echo $brand; ?>">
                    <a href="product.php?id=<?php echo $id; ?>">
                        <div class="product-image-wrapper">
                            <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" class="product-image" loading="lazy">
                            <div class="product-quick-view">
                                <span>Voir le produit</span>
                            </div>
                            <span class="product-discount-badge">-20%</span>
                            <button class="product-fav" aria-label="Wishlist" onclick="event.preventDefault();">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </button>
                        </div>
                    </a>
                    <div class="product-info">
                        <div class="product-brand-row">
                            <span class="product-brand"><?php echo $brand; ?></span>
                        </div>
                        <div class="product-name"><?php echo $name; ?></div>
                        <div class="product-price-row">
                            <span class="product-price"><?php echo $price; ?> €</span>
                            <span class="product-price-old"><?php echo $oldPrice; ?> €</span>
                        </div>
                        <div class="product-stock">
                            En stock
                        </div>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
            <?php $delay++; endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?<?php echo $activeBrand !== 'all' ? 'brand=' . urlencode($activeBrand) . '&' : ''; ?>page=<?php echo $page - 1; ?>#shop" class="pagination-arrow">&larr;</a>
            <?php else: ?>
                <span class="pagination-arrow" style="opacity:0.3;pointer-events:none;">&larr;</span>
            <?php endif; ?>
            <span class="pagination-info">Page <?php echo $page; ?> / <?php echo $totalPages; ?></span>
            <?php if ($page < $totalPages): ?>
                <a href="?<?php echo $activeBrand !== 'all' ? 'brand=' . urlencode($activeBrand) . '&' : ''; ?>page=<?php echo $page + 1; ?>#shop" class="pagination-arrow">&rarr;</a>
            <?php else: ?>
                <span class="pagination-arrow" style="opacity:0.3;pointer-events:none;">&rarr;</span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

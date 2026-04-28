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
        <h1>AUTHENTIC SHOES</h1>
        <p>Découvrez notre sélection exclusive de sneakers et chaussures de luxe. Chaque pièce est authentique et soigneusement choisie pour vous.</p>
        <a href="#shop" class="btn">Explorer la boutique</a>
    </div>
</section>

<section class="filters" id="shop">
    <div class="container">
        <h2 class="section-title">Notre Collection</h2>
        <div class="filter-buttons">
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
        <p style="text-align:center;color:var(--color-text-light);margin-bottom:30px;">
            <?php echo $total; ?> produit<?php echo $total > 1 ? 's' : ''; ?> trouvé<?php echo $total > 1 ? 's' : ''; ?>
        </p>
        <div class="product-grid">
            <?php foreach ($displayProducts as $product): ?>
                <div class="product-card" data-brand="<?php echo htmlspecialchars($product['brand']); ?>">
                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image" loading="lazy">
                        <div class="product-info">
                            <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> €</div>
                        </div>
                    </a>
                    <button class="add-to-cart">Ajouter au panier</button>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination" style="text-align:center;margin-top:40px;">
            <?php if ($page > 1): ?>
                <a href="?<?php echo $activeBrand !== 'all' ? 'brand=' . urlencode($activeBrand) . '&' : ''; ?>page=<?php echo $page - 1; ?>#shop" class="btn btn-outline">&larr; Précédent</a>
            <?php endif; ?>
            <span style="margin:0 15px;font-weight:600;">Page <?php echo $page; ?> / <?php echo $totalPages; ?></span>
            <?php if ($page < $totalPages): ?>
                <a href="?<?php echo $activeBrand !== 'all' ? 'brand=' . urlencode($activeBrand) . '&' : ''; ?>page=<?php echo $page + 1; ?>#shop" class="btn btn-outline">Suivant &rarr;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>


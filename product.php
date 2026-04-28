<?php
require_once 'includes/data.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProductById($products, $id);

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = $product['name'];
require_once 'includes/header.php';
?>

<section class="product-detail">
    <div class="container">
        <div class="detail-grid">
            <div class="detail-gallery reveal">
                <div class="detail-image-main">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>
            <div class="detail-info reveal">
                <nav class="detail-breadcrumb">
                    <a href="index.php">Accueil</a> / <a href="index.php#shop">Boutique</a> / <span><?php echo htmlspecialchars($product['brand']); ?></span>
                </nav>
                <div class="detail-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="detail-price-block">
                    <span class="detail-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> €</span>
                </div>
                <p class="detail-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <div class="detail-actions">
                    <button class="btn-primary">Ajouter au panier</button>
                    <button class="btn-secondary" aria-label="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                    </button>
                </div>

                <div class="detail-meta-grid">
                    <div class="detail-meta-item">
                        <span class="detail-meta-label">Catégorie</span>
                        <span class="detail-meta-value"><?php echo htmlspecialchars($product['category']); ?></span>
                    </div>
                    <div class="detail-meta-item">
                        <span class="detail-meta-label">Marque</span>
                        <span class="detail-meta-value"><?php echo htmlspecialchars($product['brand']); ?></span>
                    </div>
                    <div class="detail-meta-item">
                        <span class="detail-meta-label">Référence</span>
                        <span class="detail-meta-value">#A<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></span>
                    </div>
                </div>

                <a href="index.php#shop" class="hero-cta" style="background:transparent;color:var(--noir);border:1.5px solid var(--noir);">Retour à la boutique</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

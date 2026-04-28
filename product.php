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
            <div class="detail-image">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="detail-info">
                <div class="detail-brand"><?php echo htmlspecialchars($product['brand']); ?> — <?php echo htmlspecialchars($product['category']); ?></div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="detail-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> €</div>
                <p class="detail-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <button class="add-to-cart" style="width:auto;padding:14px 40px;">Ajouter au panier</button>
                <a href="index.php#shop" class="btn btn-outline" style="margin-left:10px;">Retour à la boutique</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>


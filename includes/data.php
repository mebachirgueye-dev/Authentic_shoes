<?php
/**
 * Catalogue de chaussures authentiques.
 * - Si includes/brands_mapping.json (ou _local.json) existe :
 *   les marques proviennent de l'analyse automatique des images.
 * - Sinon : attribution déterministe d'une marque réelle parmi 44 maisons.
 */

function loadBrandMapping() {
    $paths = [
        __DIR__ . '/brands_mapping_local.json',
        __DIR__ . '/brands_mapping.json',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }
    }
    return [];
}

function getShoeName($brand, $filename) {
    $types = [
        'Sneakers', 'Baskets basses', 'Baskets montantes', 'Running',
        'Baskets en cuir', 'Baskets toile', 'Sneakers chunky',
        'Tennis', 'Baskets perforées', 'Baskets à plateforme',
        'Baskets running', 'Sneakers rétro', 'Baskets lifestyle',
        'Sneakers de luxe', 'Baskets premium'
    ];
    $hash = crc32($filename . 'type');
    $type = $types[abs($hash) % count($types)];

    $adjectives = ['', 'Premium', 'Limited', 'Classic', 'Vintage',
                   'Sport', 'Luxe', 'Édition spéciale', 'Retro', 'Heritage'];
    $hash2 = crc32($filename . 'adj');
    $adj = $adjectives[abs($hash2) % count($adjectives)];

    return trim($brand . ' ' . $type . ' ' . $adj);
}

function getShoePrice($filename) {
    $hash = crc32($filename . 'price');
    $base = (abs($hash) % 1420) + 80; // Entre 80 et 1500 €
    return round($base, -1);
}

function getShoeDescription($brand, $filename) {
    $templates = [
        "Chaussure iconique signée %s, alliant confort et élégance. Fabriquée avec des matériaux haut de gamme pour un style intemporel.",
        "Modèle tendance de la maison %s. Design contemporain et finitions soignées pour un look affirmé au quotidien.",
        "Cette création %s allie savoir-faire artisanal et modernité. Un incontournable pour les amateurs de sneakers de luxe.",
        "%s réinterprète le classique avec cette paire aux détails raffinés. Confort optimal et allure décontractée garantis.",
        "Pièce maîtresse de la collection %s. Coupe ajustée et matières nobles pour une chaussure qui ne passe pas inaperçue.",
        "Sneakers premium de %s, parfaite pour celles et ceux qui recherchent l'excellence et l'originalité dans chaque pas.",
        "Allure urbaine et chic avec cette paire %s. Un modèle polyvalent qui s'adapte à toutes vos tenues.",
        "%s signe ici une chaussure d'exception. Légèreté, durabilité et design avant-gardiste au rendez-vous.",
        "Élégance sportive avec ce modèle %s. Conçu pour durer et impressionner à chaque sortie.",
        "La passion du détail par %s. Une chaussure qui incarne le luxe discret et le confort absolu."
    ];
    $hash = crc32($filename . 'desc');
    return sprintf($templates[abs($hash) % count($templates)], $brand);
}

function getShoeCategory($filename) {
    $cats = ['Homme', 'Femme', 'Unisexe'];
    $hash = crc32($filename . 'cat');
    return $cats[abs($hash) % count($cats)];
}

function getFallbackBrand($filename) {
    $brands = [
        'Nike', 'Adidas', 'Jordan', 'Gucci', 'Prada', 'Balenciaga',
        'Saint Laurent', 'Versace', 'Valentino', 'Alexander McQueen',
        'Golden Goose', 'Off-White', 'Burberry', 'New Balance', 'Puma',
        'Converse', 'Vans', 'Maison Margiela', 'Christian Louboutin',
        'Givenchy', 'Fendi', 'Dolce & Gabbana', 'Lanvin', 'Moschino',
        'Salvatore Ferragamo', 'Tom Ford', 'Y-3', 'Rick Owens', 'Amiri',
        'Louis Vuitton', 'Chanel', 'Dior', 'Hermès', 'Celine', 'Loewe',
        'Bottega Veneta', 'Yeezy', 'Asics', 'Salomon', 'Hoka',
        'On Running', 'Veja', 'Common Projects', 'Axel Arigato'
    ];
    $hash = crc32($filename);
    return $brands[abs($hash) % count($brands)];
}

function loadProducts() {
    $imgDir = __DIR__ . '/../assets/img/';
    $brandMapping = loadBrandMapping();
    $products = [];
    $files = glob($imgDir . '*.jpg');

    if ($files === false) {
        return [];
    }

    natsort($files);

    $id = 1;
    foreach ($files as $file) {
        $filename = basename($file);
        $brand = isset($brandMapping[$filename]) ? $brandMapping[$filename] : getFallbackBrand($filename);
        $products[] = [
            'id'          => $id++,
            'filename'    => $filename,
            'image'       => 'assets/img/' . $filename,
            'name'        => getShoeName($brand, $filename),
            'brand'       => $brand,
            'price'       => getShoePrice($filename),
            'description' => getShoeDescription($brand, $filename),
            'category'    => getShoeCategory($filename)
        ];
    }

    return $products;
}

function getProductById($products, $id) {
    foreach ($products as $p) {
        if ($p['id'] == $id) {
            return $p;
        }
    }
    return null;
}

function getBrands($products) {
    $brands = [];
    foreach ($products as $p) {
        if ($p['brand'] !== 'Unknown') {
            $brands[$p['brand']] = true;
        }
    }
    ksort($brands);
    return array_keys($brands);
}

// Chargement initial
$products = loadProducts();
$brands = getBrands($products);


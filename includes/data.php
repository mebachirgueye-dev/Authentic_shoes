<?php


function getShoeBrand($filename) {
    $brands = [
        'Nike', 'Adidas', 'Jordan', 'Gucci', 'Prada', 'Balenciaga',
        'Saint Laurent', 'Versace', 'Valentino', 'Alexander McQueen',
        'Golden Goose', 'Off-White', 'Burberry', 'New Balance', 'Puma',
        'Converse', 'Vans', 'Maison Margiela', 'Christian Louboutin',
        'Givenchy', 'Fendi', 'Dolce & Gabbana', 'Lanvin', 'Moschino',
        'Salvatore Ferragamo', 'Tom Ford', 'Y-3', 'Rick Owens', 'Amiri'
    ];
    $hash = crc32($filename);
    return $brands[abs($hash) % count($brands)];
}

function getShoeName($brand, $filename) {
    $types = ['Sneakers', 'Baskets basses', 'Baskets montantes', 'Running', 'Baskets en cuir', 'Baskets toile', 'Sneakers chunky', 'Tennis', 'Baskets perforées', 'Baskets à plateforme'];
    $hash = crc32($filename . 'type');
    $type = $types[abs($hash) % count($types)];
    $hash2 = crc32($filename . 'adj');
    $adjectives = ['', 'Premium', 'Limited', 'Classic', 'Vintage', 'Sport', 'Luxe', 'Édition spéciale', 'Retro'];
    $adj = $adjectives[abs($hash2) % count($adjectives)];
    return trim($brand . ' ' . $type . ' ' . $adj);
}

function getShoePrice($filename) {
    $hash = crc32($filename . 'price');
    $base = (abs($hash) % 1420) + 80; // Entre 80 et 1500
    return round($base, -1); // Arrondi à la dizaine
}

function getShoeDescription($brand, $filename) {
    $descs = [
        "Chaussure iconique signée $brand, alliant confort et élégance. Fabriquée avec des matériaux haut de gamme pour un style intemporel.",
        "Modèle tendance de la maison $brand. Design contemporain et finitions soignées pour un look affirmé au quotidien.",
        "Cette création $brand allie savoir-faire artisanal et modernité. Un incontournable pour les amateurs de sneakers de luxe.",
        "$brand réinterprète le classique avec cette paire aux détails raffinés. Confort optimal et allure décontractée garantis.",
        "Pièce maîtresse de la collection $brand. Coupe ajustée et matières nobles pour une chaussure qui ne passe pas inaperçue.",
        "Sneakers premium de $brand, parfaite pour celles et ceux qui recherchent l'excellence et l'originalité dans chaque pas.",
        "Allure urbaine et chic avec cette paire $brand. Un modèle polyvalent qui s'adapte à toutes vos tenues.",
        "$brand signe ici une chaussure d'exception. Légèreté, durabilité et design avant-gardiste au rendez-vous."
    ];
    $hash = crc32($filename . 'desc');
    return $descs[abs($hash) % count($descs)];
}

function getShoeCategory($filename) {
    $cats = ['Homme', 'Femme', 'Unisexe'];
    $hash = crc32($filename . 'cat');
    return $cats[abs($hash) % count($cats)];
}

function loadProducts() {
    $imgDir = __DIR__ . '/../assets/img/';
    $products = [];
    $files = glob($imgDir . '*.jpg');

    if ($files === false) {
        return [];
    }

    // Tri naturel pour un affichage cohérent
    natsort($files);

    $id = 1;
    foreach ($files as $file) {
        $filename = basename($file);
        $brand = getShoeBrand($filename);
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
        $brands[$p['brand']] = true;
    }
    ksort($brands);
    return array_keys($brands);
}

// Chargement initial
$products = loadProducts();
$brands = getBrands($products);


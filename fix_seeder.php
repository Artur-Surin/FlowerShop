<?php
$content = file_get_contents('database/seeders/DatabaseSeeder.php');

$mapping = [
    // Roses
    'rose-white-night' => '/images/categories/white_rose.png',
    'rose-pink-dawn' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
    'rose-cherry-brandy' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
    
    // Tulips
    'tulip-pink-cloud' => 'https://images.unsplash.com/photo-1524386416438-98b9b2d4b433?w=600&q=80',
    'tulip-parade' => 'https://images.unsplash.com/photo-1457089328109-e5d9bd499191?w=600&q=80',
    'tulip-lavender-dream' => 'https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=600&q=80',
    'tulip-sunny-king' => 'https://images.unsplash.com/photo-1457089328109-e5d9bd499191?w=600&q=80',
    
    // Peonies
    'peony-sarah-bernhardt' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
    'peony-coral-charm' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
    'peony-festiva-maxima' => '/images/categories/white_rose.png',
    
    // Exotic
    'anthurium-flamingo' => '/images/categories/exotic_beauties.png',
    'protea-king' => '/images/categories/exotic_beauties.png',
    'strelitzia-bird-of-paradise' => '/images/categories/exotic_beauties.png',
    
    // Bouquets
    'bouquet-spring-breath' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
    'bouquet-provence-sunset' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
    'bouquet-monochrome-glam' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&q=80',
    'bouquet-field-morning' => 'https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=600&q=80',
    'bouquet-royal-garden' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
    
    // Wedding
    'bridal-classic' => '/images/categories/white_rose.png',
    'bridal-boho' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
    'boutonniere-elegant' => '/images/categories/white_rose.png',
    'wedding-arch-fairytale' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
    
    // Boxes
    'box-tenderness' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
    'box-luxury' => '/images/categories/flowers_in_boxes.png',
    'box-seasonal-surprise' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&q=80',
    
    // Dried
    'dried-lavender-field' => '/images/categories/dried_flowers.png',
    'dried-autumn-wreath' => '/images/categories/dried_flowers.png'
];

foreach ($mapping as $slug => $imgUrl) {
    if ($imgUrl === '') continue;
    $pattern = "/('slug'\s*=>\s*'$slug'.*?'image_path'\s*=>\s*)'[^']+'/s";
    $content = preg_replace($pattern, "$1'$imgUrl'", $content);
}

file_put_contents('database/seeders/DatabaseSeeder.php', $content);
echo "DatabaseSeeder.php fixed successfully!\n";

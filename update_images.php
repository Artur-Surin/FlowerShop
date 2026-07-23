<?php
$content = file_get_contents('database/seeders/DatabaseSeeder.php');

$searchQueries = [
    'rose-white-night' => 'white rose flower elegant',
    'rose-pink-dawn' => 'pink rose macro photography',
    'rose-cherry-brandy' => 'orange rose beautiful',
    
    'tulip-pink-cloud' => 'pink tulips bouquet',
    'tulip-parade' => 'red tulips spring',
    'tulip-lavender-dream' => 'purple tulips',
    'tulip-sunny-king' => 'yellow tulips field',
    
    'peony-sarah-bernhardt' => 'pink peony flower closeup',
    'peony-coral-charm' => 'coral peony flower',
    'peony-festiva-maxima' => 'white peony flower',
    
    // orchid-vanda uses exotic_beauties.png
    'anthurium-flamingo' => 'red anthurium flower',
    'protea-king' => 'king protea flower',
    'strelitzia-bird-of-paradise' => 'bird of paradise flower',
    
    'bouquet-spring-breath' => 'beautiful spring bouquet',
    'bouquet-provence-sunset' => 'lavender bouquet provence',
    'bouquet-monochrome-glam' => 'white flower bouquet elegant',
    'bouquet-field-morning' => 'rustic wildflower bouquet',
    'bouquet-royal-garden' => 'luxury red rose bouquet big',
    
    'bridal-classic' => 'classic white bridal bouquet wedding',
    'bridal-boho' => 'boho wedding bouquet pampas',
    'boutonniere-elegant' => 'groom flower boutonniere',
    'wedding-arch-fairytale' => 'wedding flower arch ceremony',
    
    // box-velvet-dream uses flowers_in_boxes.png
    'box-tenderness' => 'pink roses in round box gift',
    'box-luxury' => 'luxury flower box heart',
    'box-seasonal-surprise' => 'mixed fresh flowers vase',
    
    // dried-pampas uses dried_flowers.png
    // preserved-rose-eternity uses elegant_roses.png
    'dried-lavender-field' => 'dried lavender bunch',
    'dried-autumn-wreath' => 'autumn flower wreath decor'
];

foreach ($searchQueries as $slug => $query) {
    echo "Processing $slug... ";
    $url = "https://unsplash.com/napi/search/photos?query=" . urlencode($query) . "&per_page=1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    if (!empty($data['results'][0]['urls']['raw'])) {
        $imgUrl = $data['results'][0]['urls']['raw'] . "&w=600&q=80";
        echo "Found image.\n";
        
        $pattern = "/('slug'\s*=>\s*'$slug'.*?'image_path'\s*=>\s*)'[^']+'/s";
        $content = preg_replace($pattern, "$1'$imgUrl'", $content);
    } else {
        echo "No image found.\n";
    }
    sleep(1);
}

file_put_contents('database/seeders/DatabaseSeeder.php', $content);
echo "Update complete!\n";

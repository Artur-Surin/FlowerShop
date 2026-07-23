const fs = require('fs');

async function updateImages() {
    let content = fs.readFileSync('database/seeders/DatabaseSeeder.php', 'utf8');
    
    const searchQueries = {
        'rose-white-night': 'white rose elegant',
        'rose-pink-dawn': 'pink rose macro',
        'rose-cherry-brandy': 'orange rose',
        
        'tulip-pink-cloud': 'pink tulips',
        'tulip-parade': 'red tulips spring',
        'tulip-lavender-dream': 'purple tulips',
        'tulip-sunny-king': 'yellow tulips',
        
        'peony-sarah-bernhardt': 'pink peony closeup',
        'peony-coral-charm': 'coral peony',
        'peony-festiva-maxima': 'white peony',
        
        'anthurium-flamingo': 'red anthurium',
        'protea-king': 'king protea',
        'strelitzia-bird-of-paradise': 'bird of paradise flower',
        
        'bouquet-spring-breath': 'spring bouquet',
        'bouquet-provence-sunset': 'lavender bouquet',
        'bouquet-monochrome-glam': 'white flower bouquet',
        'bouquet-field-morning': 'rustic wildflower bouquet',
        'bouquet-royal-garden': 'red rose bouquet luxury',
        
        'bridal-classic': 'white bridal bouquet',
        'bridal-boho': 'boho wedding bouquet',
        'boutonniere-elegant': 'flower boutonniere',
        'wedding-arch-fairytale': 'wedding flower arch',
        
        'box-tenderness': 'pink roses in box gift',
        'box-luxury': 'luxury flower box',
        'box-seasonal-surprise': 'mixed fresh flowers vase',
        
        'dried-lavender-field': 'dried lavender',
        'dried-autumn-wreath': 'autumn flower wreath'
    };

    const sleep = ms => new Promise(r => setTimeout(r, ms));

    for (const [slug, query] of Object.entries(searchQueries)) {
        console.log(`Processing ${slug}...`);
        try {
            const url = `https://unsplash.com/napi/search/photos?query=${encodeURIComponent(query)}&per_page=1`;
            const response = await fetch(url, {
                headers: {
                    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            
            if (data.results && data.results.length > 0) {
                const imgUrl = data.results[0].urls.raw + '&w=600&q=80';
                console.log(`Found image for ${slug}.`);
                
                const regex = new RegExp(`('slug'\\s*=>\\s*'${slug}'.*?'image_path'\\s*=>\\s*)'[^']+'`, 's');
                content = content.replace(regex, `$1'${imgUrl}'`);
            } else {
                console.log(`No image found for ${slug}`);
            }
        } catch (e) {
            console.error(`Error processing ${slug}: ${e.message}`);
        }
        await sleep(1000); // 1 sec delay to avoid rate limits
    }
    
    fs.writeFileSync('database/seeders/DatabaseSeeder.php', content);
    console.log('Update complete!');
}

updateImages();

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Перевірка на наявність користувача, щоб не дублювати дані при перезапуску контейнера
        if (User::where('email', 'admin@flower.shop')->exists()) {
            return;
        }

        // Адміністратор
        User::create([
            'name' => 'Admin',
            'email' => 'admin@flower.shop',
            'password' => bcrypt('password'),
        ]);

        // ─── Категорії (з фото) ─────────────────────────────────
        $roses = Category::create([
            'name' => 'Елегантні Троянди',
            'slug' => 'roses',
            'image_path' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
        ]);
        $tulips = Category::create([
            'name' => 'Весняні Тюльпани',
            'slug' => 'tulips',
            'image_path' => 'https://images.unsplash.com/photo-1524386416438-98b9b2d4b433?w=600&q=80',
        ]);
        $peonies = Category::create([
            'name' => 'Ніжні Півонії',
            'slug' => 'peonies',
            'image_path' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
        ]);
        $exotic = Category::create([
            'name' => 'Екзотичні Красуні',
            'slug' => 'exotic',
            'image_path' => '/images/categories/exotic_beauties.png',
        ]);
        $bouquets = Category::create([
            'name' => 'Авторські Букети',
            'slug' => 'bouquets',
            'image_path' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
        ]);
        $wedding = Category::create([
            'name' => 'Весільна Флористика',
            'slug' => 'wedding',
            'image_path' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&q=80',
        ]);
        $boxes = Category::create([
            'name' => 'Квіти в Боксах',
            'slug' => 'boxes',
            'image_path' => '/images/categories/flowers_in_boxes.png',
        ]);
        $dried = Category::create([
            'name' => 'Сухоцвіти & Стабілізовані',
            'slug' => 'dried',
            'image_path' => '/images/categories/dried_flowers.png',
        ]);

        // ─── ТРОЯНДИ ────────────────────────────────────────────
        Flower::create([
            'category_id' => $roses->id,
            'name' => 'Троянда "Червона Магія"',
            'slug' => 'rose-red-magic',
            'variety' => 'Еквадорська преміум',
            'color' => 'Насичено-червоний',
            'price' => 120.00,
            'old_price' => 150.00,
            'stock_quantity' => 50,
            'image_path' => '/images/categories/elegant_roses.png',
            'description' => 'Класична еквадорська троянда з великим бутоном та оксамитовими пелюстками. Стійкість у вазі до 14 днів.',
        ]);

        Flower::create([
            'category_id' => $roses->id,
            'name' => 'Троянда "Біла Ніч"',
            'slug' => 'rose-white-night',
            'variety' => 'Голландська',
            'color' => 'Білосніжний',
            'price' => 95.00,
            'stock_quantity' => 80,
            'image_path' => '/images/categories/white_rose.png',
            'description' => 'Вишуканий сорт білих троянд з тонким ароматом жасмину. Ідеальна для весільних декорацій.',
        ]);

        Flower::create([
            'category_id' => $roses->id,
            'name' => 'Троянда "Рожевий Рассвіт"',
            'slug' => 'rose-pink-dawn',
            'variety' => 'Французька садова',
            'color' => 'Ніжно-рожевий',
            'price' => 110.00,
            'stock_quantity' => 35,
            'image_path' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
            'description' => 'Ароматна піоновидна троянда з пишними багатошаровими пелюстками.',
        ]);

        Flower::create([
            'category_id' => $roses->id,
            'name' => 'Троянда "Черрі Бренді"',
            'slug' => 'rose-cherry-brandy',
            'variety' => 'Чайна гібридна',
            'color' => 'Оранжево-вишневий',
            'price' => 135.00,
            'old_price' => 160.00,
            'stock_quantity' => 25,
            'image_path' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
            'description' => 'Унікальний біколорний сорт із градієнтом від вишневого до апельсинового.',
        ]);

        // ─── ТЮЛЬПАНИ ───────────────────────────────────────────
        Flower::create([
            'category_id' => $tulips->id,
            'name' => 'Тюльпан "Рожева Хмара"',
            'slug' => 'tulip-pink-cloud',
            'variety' => 'Голландський тріумф',
            'color' => 'Рожевий',
            'price' => 45.00,
            'stock_quantity' => 200,
            'image_path' => 'https://images.unsplash.com/photo-1524386416438-98b9b2d4b433?w=600&q=80',
            'description' => 'Класичний рожевий тюльпан з міцним стеблом та яскравим бутоном. Свіжі поставки з Нідерландів.',
        ]);

        Flower::create([
            'category_id' => $tulips->id,
            'name' => 'Тюльпан "Парад"',
            'slug' => 'tulip-parade',
            'variety' => 'Дарвінів гібрид',
            'color' => 'Яскравий червоний',
            'price' => 55.00,
            'old_price' => 70.00,
            'stock_quantity' => 150,
            'image_path' => 'https://images.unsplash.com/photo-1457089328109-e5d9bd499191?w=600&q=80',
            'description' => 'Великий тюльпан з класичною формою. Символ весни та кохання.',
        ]);

        Flower::create([
            'category_id' => $tulips->id,
            'name' => 'Тюльпан "Лавандовий Сон"',
            'slug' => 'tulip-lavender-dream',
            'variety' => 'Бахромчастий',
            'color' => 'Лавандовий',
            'price' => 65.00,
            'stock_quantity' => 90,
            'image_path' => 'https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=600&q=80',
            'description' => 'Рідкісний бахромчастий тюльпан ніжного лавандового відтінку.',
        ]);

        Flower::create([
            'category_id' => $tulips->id,
            'name' => 'Тюльпан "Сонячний Король"',
            'slug' => 'tulip-sunny-king',
            'variety' => 'Тріумф жовтий',
            'color' => 'Сонячно-жовтий',
            'price' => 45.00,
            'stock_quantity' => 120,
            'image_path' => 'https://images.unsplash.com/photo-1457089328109-e5d9bd499191?w=600&q=80',
            'description' => 'Яскраві жовті тюльпани, що приносять сонячний настрій у будь-яку пору року.',
        ]);

        // ─── ПІВОНІЇ ────────────────────────────────────────────
        Flower::create([
            'category_id' => $peonies->id,
            'name' => 'Півонія "Сара Бернар"',
            'slug' => 'peony-sarah-bernhardt',
            'variety' => 'Молочноквіткова',
            'color' => 'Ніжно-рожевий',
            'price' => 180.00,
            'stock_quantity' => 20,
            'image_path' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
            'description' => 'Легендарний сорт з пишними махровими квітками та тонким ароматом.',
        ]);

        Flower::create([
            'category_id' => $peonies->id,
            'name' => 'Півонія "Корал Шарм"',
            'slug' => 'peony-coral-charm',
            'variety' => 'Коралова серія',
            'color' => 'Коралово-рожевий',
            'price' => 220.00,
            'old_price' => 280.00,
            'stock_quantity' => 15,
            'image_path' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
            'description' => 'Рідкісна коралова півонія з ефектним переходом кольору від яскравого до ніжного.',
        ]);

        Flower::create([
            'category_id' => $peonies->id,
            'name' => 'Півонія "Фестіва Максіма"',
            'slug' => 'peony-festiva-maxima',
            'variety' => 'Біла махрова',
            'color' => 'Білий з вишневими крапками',
            'price' => 195.00,
            'stock_quantity' => 18,
            'image_path' => '/images/categories/white_rose.png',
            'description' => 'Вишуканий білий сорт з червоними крапками на внутрішніх пелюстках.',
        ]);

        // ─── ЕКЗОТИЧНІ ──────────────────────────────────────────
        Flower::create([
            'category_id' => $exotic->id,
            'name' => 'Орхідея "Ванда"',
            'slug' => 'orchid-vanda',
            'variety' => 'Королівська',
            'color' => 'Фіолетовий',
            'price' => 850.00,
            'stock_quantity' => 12,
            'image_path' => '/images/categories/exotic_beauties.png',
            'description' => 'Рідкісний вид орхідеї, що зачаровує своїм неземним кольором та формою.',
        ]);

        Flower::create([
            'category_id' => $exotic->id,
            'name' => 'Антуріум "Фламінго"',
            'slug' => 'anthurium-flamingo',
            'variety' => 'Андреанум',
            'color' => 'Яскраво-червоний',
            'price' => 320.00,
            'stock_quantity' => 25,
            'image_path' => '/images/categories/exotic_beauties.png',
            'description' => 'Тропічний антуріум з глянцевим покривалом та елегантною формою. Стійкість до 3 тижнів.',
        ]);

        Flower::create([
            'category_id' => $exotic->id,
            'name' => 'Протея "Кінг"',
            'slug' => 'protea-king',
            'variety' => 'Protea cynaroides',
            'color' => 'Рожево-срібний',
            'price' => 450.00,
            'stock_quantity' => 8,
            'image_path' => '/images/categories/exotic_beauties.png',
            'description' => 'Величний африканський король квітів. Символ унікальності та сили.',
        ]);

        Flower::create([
            'category_id' => $exotic->id,
            'name' => 'Стреліція "Райський Птах"',
            'slug' => 'strelitzia-bird-of-paradise',
            'variety' => 'Strelitzia reginae',
            'color' => 'Помаранчево-синій',
            'price' => 380.00,
            'old_price' => 420.00,
            'stock_quantity' => 10,
            'image_path' => '/images/categories/exotic_beauties.png',
            'description' => 'Тропічна стреліція, що нагадує екзотичного птаха. Фаворит інтер\'єрних дизайнерів.',
        ]);

        // ─── АВТОРСЬКІ БУКЕТИ ───────────────────────────────────
        Flower::create([
            'category_id' => $bouquets->id,
            'name' => 'Букет "Подих Весни"',
            'slug' => 'bouquet-spring-breath',
            'variety' => 'Мікс-композиція',
            'color' => 'Ніжно-рожевий',
            'price' => 1200.00,
            'old_price' => 1450.00,
            'stock_quantity' => 5,
            'image_path' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
            'description' => 'Авторський букет із тюльпанів, ранункулюсів та евкаліпта. Елегантна весняна композиція.',
        ]);

        Flower::create([
            'category_id' => $bouquets->id,
            'name' => 'Букет "Закат у Провансі"',
            'slug' => 'bouquet-provence-sunset',
            'variety' => 'Французький стиль',
            'color' => 'Лаванда та персик',
            'price' => 1850.00,
            'stock_quantity' => 3,
            'image_path' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
            'description' => 'Розкішна композиція з троянд Девіда Остіна, лаванди, евкаліпту та сезонних квітів.',
        ]);

        Flower::create([
            'category_id' => $bouquets->id,
            'name' => 'Букет "Монохром Блеск"',
            'slug' => 'bouquet-monochrome-glam',
            'variety' => 'Елітна композиція',
            'color' => 'Білий з зеленню',
            'price' => 2200.00,
            'old_price' => 2600.00,
            'stock_quantity' => 4,
            'image_path' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&q=80',
            'description' => 'Стильний монохромний букет з білих гортензій, ранункулюсів та фрезій.',
        ]);

        Flower::create([
            'category_id' => $bouquets->id,
            'name' => 'Букет "Польовий Ранок"',
            'slug' => 'bouquet-field-morning',
            'variety' => 'Rustic стиль',
            'color' => 'Мікс пастель',
            'price' => 980.00,
            'stock_quantity' => 7,
            'image_path' => 'https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=600&q=80',
            'description' => 'Легкий букет з ромашок, васильків, лаванди та колосків пшениці.',
        ]);

        Flower::create([
            'category_id' => $bouquets->id,
            'name' => 'Букет "Королевський Сад"',
            'slug' => 'bouquet-royal-garden',
            'variety' => 'Преміум композиція',
            'color' => 'Бордо та золотий',
            'price' => 3500.00,
            'stock_quantity' => 2,
            'image_path' => 'https://images.unsplash.com/photo-1562690868-60bbe7293e94?w=600&q=80',
            'description' => 'Розкішна композиція з 51 великої троянди, гортензій, орхідей та декоративної зелені.',
        ]);

        // ─── ВЕСІЛЬНА ФЛОРИСТИКА ────────────────────────────────
        Flower::create([
            'category_id' => $wedding->id,
            'name' => 'Букет Нареченої "Класика"',
            'slug' => 'bridal-classic',
            'variety' => 'Біла елегантність',
            'color' => 'Білий',
            'price' => 1800.00,
            'stock_quantity' => 10,
            'image_path' => '/images/categories/white_rose.png',
            'description' => 'Класичний букет нареченої з білих троянд, фрезій та евкаліпту.',
        ]);

        Flower::create([
            'category_id' => $wedding->id,
            'name' => 'Букет Нареченої "Бохо"',
            'slug' => 'bridal-boho',
            'variety' => 'Bohemian стиль',
            'color' => 'Пастельний мікс',
            'price' => 2100.00,
            'old_price' => 2400.00,
            'stock_quantity' => 6,
            'image_path' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600&q=80',
            'description' => 'Вільний букет у стилі бохо із сухоцвітами, пампасною травою та садовими трояндами.',
        ]);

        Flower::create([
            'category_id' => $wedding->id,
            'name' => 'Бутоньєрка "Елегант"',
            'slug' => 'boutonniere-elegant',
            'variety' => 'Аксесуар для нареченого',
            'color' => 'Білий з зеленню',
            'price' => 350.00,
            'stock_quantity' => 30,
            'image_path' => '/images/categories/white_rose.png',
            'description' => 'Мініатюрна бутоньєрка з троянди, евкаліпту та зелені для нареченого.',
        ]);

        Flower::create([
            'category_id' => $wedding->id,
            'name' => 'Арка "Казкова"',
            'slug' => 'wedding-arch-fairytale',
            'variety' => 'Декор церемонії',
            'color' => 'Білий та рожевий',
            'price' => 8500.00,
            'stock_quantity' => 2,
            'image_path' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
            'description' => 'Повне оформлення весільної арки квітами: троянди, гортензії та пампасна трава.',
        ]);

        // ─── КВІТИ В БОКСАХ ────────────────────────────────────
        Flower::create([
            'category_id' => $boxes->id,
            'name' => 'Бокс "Оксамитова Мрія"',
            'slug' => 'box-velvet-dream',
            'variety' => 'Кругла шляпна коробка',
            'color' => 'Червоний',
            'price' => 1500.00,
            'stock_quantity' => 8,
            'image_path' => '/images/categories/flowers_in_boxes.png',
            'description' => '25 червоних еквадорських троянд у бархатній шляпній коробці.',
        ]);

        Flower::create([
            'category_id' => $boxes->id,
            'name' => 'Бокс "Ніжність"',
            'slug' => 'box-tenderness',
            'variety' => 'Прямокутний бокс',
            'color' => 'Рожево-білий',
            'price' => 1900.00,
            'old_price' => 2200.00,
            'stock_quantity' => 5,
            'image_path' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&q=80',
            'description' => 'Мікс із рожевих та білих троянд у стильній прямокутній коробці з атласною стрічкою.',
        ]);

        Flower::create([
            'category_id' => $boxes->id,
            'name' => 'Бокс "Лакшері"',
            'slug' => 'box-luxury',
            'variety' => 'VIP коробка серце',
            'color' => 'Мікс преміум',
            'price' => 3200.00,
            'stock_quantity' => 3,
            'image_path' => '/images/categories/flowers_in_boxes.png',
            'description' => 'VIP бокс у формі серця з 35 преміум троянд, макарунами та шоколадом.',
        ]);

        Flower::create([
            'category_id' => $boxes->id,
            'name' => 'Бокс "Сезонний Сюрприз"',
            'slug' => 'box-seasonal-surprise',
            'variety' => 'Флориста вибір',
            'color' => 'Різнобарвний',
            'price' => 1100.00,
            'stock_quantity' => 12,
            'image_path' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&q=80',
            'description' => 'Наш флорист створить унікальну композицію з найсвіжіших сезонних квітів.',
        ]);

        // ─── СУХОЦВІТИ & СТАБІЛІЗОВАНІ ─────────────────────────
        Flower::create([
            'category_id' => $dried->id,
            'name' => 'Букет "Пампаси"',
            'slug' => 'dried-pampas',
            'variety' => 'Сушена пампасна трава',
            'color' => 'Кремовий',
            'price' => 780.00,
            'stock_quantity' => 15,
            'image_path' => '/images/categories/dried_flowers.png',
            'description' => 'Модний букет з пампасної трави. Не потребує води, зберігає вигляд до 2 років.',
        ]);

        Flower::create([
            'category_id' => $dried->id,
            'name' => 'Стабілізована Троянда "Вічність"',
            'slug' => 'preserved-rose-eternity',
            'variety' => 'Стабілізована під куполом',
            'color' => 'Червоний',
            'price' => 950.00,
            'old_price' => 1100.00,
            'stock_quantity' => 20,
            'image_path' => '/images/categories/elegant_roses.png',
            'description' => 'Стабілізована троянда під скляним куполом. Зберігає вигляд 3-5 років без догляду.',
        ]);

        Flower::create([
            'category_id' => $dried->id,
            'name' => 'Композиція "Лавандове Поле"',
            'slug' => 'dried-lavender-field',
            'variety' => 'Сушена лаванда',
            'color' => 'Лавандовий',
            'price' => 420.00,
            'stock_quantity' => 25,
            'image_path' => '/images/categories/dried_flowers.png',
            'description' => 'Ароматний букет сушеної лаванди з Прованса. Натуральний природний аромат.',
        ]);

        Flower::create([
            'category_id' => $dried->id,
            'name' => 'Вінок "Осінній Настрій"',
            'slug' => 'dried-autumn-wreath',
            'variety' => 'Інтер\'єрний декор',
            'color' => 'Теракот та золото',
            'price' => 680.00,
            'stock_quantity' => 8,
            'image_path' => '/images/categories/dried_flowers.png',
            'description' => 'Стильний вінок із сухоцвітів в осінній палітрі. Прикраса для дому на весь сезон.',
        ]);
    }
}

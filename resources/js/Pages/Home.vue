<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

defineProps({
    hero: Object,
    categories: Array,
    popular_flowers: Array,
    sale_flowers: Array,
    new_flowers: Array,
});

const instagramPhotos = [
    '/images/categories/elegant_roses.png',
    '/images/categories/dried_flowers.png',
    '/images/categories/exotic_beauties.png',
    '/images/categories/flowers_in_boxes.png',
    '/images/categories/white_rose.png',
    '/images/categories/elegant_roses.png',
    '/images/categories/dried_flowers.png',
    '/images/categories/exotic_beauties.png'
];
</script>

<template>
    <Head title="Головна - Магазин квітів FlowerShop" />

    <ShopLayout>
        <!-- 1. Hero Section -->
        <section class="relative h-[85vh] min-h-[600px] flex items-center overflow-hidden">
            <div class="absolute inset-0">
                <img :src="hero.image" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-charcoal/20"></div>
            </div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col items-center">
                <div class="max-w-1xl mx-auto text-center transform">
                    <p class="text-white text-xs uppercase tracking-[0.4em] font-black mb-6 animate-fade-in">Відчуйте аромат весни</p>
                    <h1 class="text-6xl md:text-8xl font-serif text-white mb-8 leading-[1.1] animate-slide-up">
                        {{ hero.title }}
                    </h1>
                    <p class="text-white/90 text-lg md:text-xl font-light mb-10 leading-relaxed max-w-xl mx-auto">
                        {{ hero.subtitle }}
                    </p>
                    <div class="flex flex-wrap justify-center gap-5">
                        <Link :href="route('catalog.index')" class="bg-coral-500 text-white px-10 py-5 rounded-[2rem] font-black text-xs uppercase tracking-widest hover:bg-white hover:text-charcoal transition-all duration-500 shadow-xl shadow-coral-500/20">
                            Обрати букет
                        </Link>
                        <Link :href="route('catalog.index', { filter: 'sale' })" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-10 py-5 rounded-[2rem] font-black text-xs uppercase tracking-widest hover:bg-white hover:text-charcoal transition-all duration-500">
                            Наші акції
                        </Link>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4">
                <span class="text-white/40 text-[10px] uppercase tracking-[0.3em] font-black vertical-lr">Scroll</span>
                <div class="w-[1px] h-12 bg-gradient-to-b from-white/40 to-transparent"></div>
            </div>
        </section>

        <!-- 2. Categories Grid (ElFlora Style) -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
                <h2 class="text-4xl font-serif text-charcoal mb-4">Наші категорії</h2>
                <div class="w-20 h-1 bg-coral-500 mx-auto"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <Link v-for="category in categories" :key="category.id" :href="route('catalog.index', { category: category.slug })" 
                        class="group relative h-64 overflow-hidden rounded-[2.5rem] bg-soft-gray">
                        <img :src="category.image_path || 'https://images.unsplash.com/photo-1490750967868-88aa4f44baee?w=400&q=80'" 
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        <div class="absolute inset-0 bg-charcoal/20 group-hover:bg-coral-500/30 transition-colors"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center p-4">
                            <h3 class="text-white text-xl font-serif tracking-tight mb-2">{{ category.name }}</h3>
                            <span class="text-white/80 text-[10px] uppercase tracking-widest font-black opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-2 group-hover:translate-y-0">
                                {{ category.flowers_count || 0 }} товарів
                            </span>
                        </div>
                    </Link>
                </div>
                <div class="mt-12 text-center">
                    <Link :href="route('catalog.index')" class="text-xs font-black uppercase tracking-[0.3em] text-gray-400 hover:text-coral-500 transition-colors">
                        Переглянути весь каталог &rarr;
                    </Link>
                </div>
            </div>
        </section>

        <!-- 3. Popular Products -->
        <section class="py-24 bg-soft-gray">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <p class="text-coral-500 text-xs font-black uppercase tracking-[0.3em] mb-4">Must Have</p>
                    <h2 class="text-5xl font-serif text-charcoal">Найпопулярніші букети</h2>
                </div>
                <Link :href="route('catalog.index')" class="bg-white text-charcoal px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-coral-500 hover:text-white transition-all shadow-sm">
                    Дивитись всі
                </Link>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <ProductCard v-for="flower in popular_flowers" :key="flower.id" :flower="flower" />
                </div>
            </div>
        </section>

        <!-- 4. Promo Banner -->
        <section class="relative h-[500px] flex items-center overflow-hidden">
            <div class="absolute inset-0">
                <img src="/images/categories/elegant_roses.png" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-charcoal/80 to-transparent"></div>
            </div>
            <div class="relative max-w-1xl mx-auto text-center transform px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-1xl mx-auto text-center transform">
                    <h2 class="text-5xl font-serif text-white mb-6">Особливі весняні пропозиції</h2>
                    <p class="text-white/80 text-lg mb-10 font-light">До -30% на всі композиції з тюльпанами та гіацинтами до кінця тижня.</p>
                    <Link :href="route('catalog.index', { filter: 'sale' })" class="bg-coral-500 text-white px-10 py-5 rounded-[2rem] font-black text-xs uppercase tracking-widest hover:bg-white hover:text-charcoal transition-all">
                        Переглянути акції
                    </Link>
                </div>
            </div>
        </section>

        <!-- 5. New Arrivals -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 text-center">
                <p class="text-coral-500 text-xs font-black uppercase tracking-[0.3em] mb-4">Свіжі новинки</p>
                <h2 class="text-5xl font-serif text-charcoal mb-6">Нові букети тижня</h2>
                <div class="w-24 h-1 bg-charcoal mx-auto"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <ProductCard v-for="flower in new_flowers" :key="flower.id" :flower="flower" />
                </div>
            </div>
        </section>

        <!-- 6. Instagram Section (ElFlora imitation) -->
        <section class="py-12 bg-soft-gray overflow-hidden">
             <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-12">
                <p class="text-xs uppercase tracking-[0.5em] font-black text-gray-400">Instagram @flowershop.test</p>
            </div>
            <div class="flex gap-4 animate-scroll-left">
                <div v-for="(photo, index) in instagramPhotos" :key="index" class="w-64 h-64 flex-shrink-0 rounded-[2rem] overflow-hidden">
                    <img :src="photo" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                </div>
            </div>
        </section>
    </ShopLayout>
</template>

<style scoped>
.vertical-lr {
    writing-mode: vertical-lr;
}

@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 1.2s ease-out forwards;
}

.animate-slide-up {
    animation: slide-up 1s ease-out 0.3s forwards;
    opacity: 0;
}

@keyframes scroll-left {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

.animate-scroll-left {
    animation: scroll-left 40s linear infinite;
}
</style>

<script setup>
import { Head } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';

const team = [
    { name: 'Олена Вишневська', role: 'Засновниця та арт-директор', image: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400' },
    { name: 'Максим Коваль', role: 'Головний флорист', image: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400' },
    { name: 'Марія Соколова', role: 'Менеджер з клієнтів', image: 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?q=80&w=400' },
];
</script>

<template>
    <Head title="Про нас - FlowerShop" />

    <ShopLayout>
        <!-- Hero Section -->
        <section class="relative py-32 bg-charcoal text-white overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=1920" class="w-full h-full object-cover">
            </div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-coral-500 text-xs font-black uppercase tracking-[0.4em] mb-6">Наша історія</p>
                <h1 class="text-5xl md:text-7xl font-serif mb-8">Ми віримо в магію квітів</h1>
                <p class="max-w-2xl mx-auto text-lg text-white/70 font-light leading-relaxed">
                    FlowerShop почався з маленької мрії про те, щоб професійна флористика стала доступною для кожного, 
                    хто хоче висловити свої почуття без слів.
                </p>
            </div>
        </section>

        <!-- Passion Section -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    <div class="relative">
                        <div class="aspect-square rounded-[3rem] overflow-hidden shadow-2xl">
                            <img src="/images/categories/white_rose.png" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-10 -right-10 bg-coral-500 p-12 rounded-[2rem] text-white hidden md:block">
                            <p class="text-4xl font-serif mb-2">10+</p>
                            <p class="text-[10px] uppercase tracking-widest font-black">Років досвіду</p>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <h2 class="text-4xl md:text-5xl font-serif text-charcoal">Філософія FlowerShop</h2>
                        <p class="text-gray-500 leading-relaxed font-light text-lg">
                            Ми не просто продаємо квіти. Ми створюємо моменти радості, підтримки та любові. Кожен букет проходить через руки наших професійних флористів, які вкладають душу в кожен пелюсток.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6">
                            <div class="space-y-4">
                                <div class="w-12 h-12 bg-soft-gray flex items-center justify-center rounded-2xl text-coral-500">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                </div>
                                <h4 class="font-serif text-xl">Свіжість понад усе</h4>
                                <p class="text-sm text-gray-400 font-light leading-relaxed">Прямі поставки з аукціонів Нідерландів та локальних ферм тричі на тиждень.</p>
                            </div>
                            <div class="space-y-4">
                                <div class="w-12 h-12 bg-soft-gray flex items-center justify-center rounded-2xl text-coral-500">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <h4 class="font-serif text-xl">Швидка доставка</h4>
                                <p class="text-sm text-gray-400 font-light leading-relaxed">Власна кур'єрська служба доставить ваш дарунок за 60-90 хвилин.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="py-24 bg-soft-gray">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
                <p class="text-coral-500 text-xs font-black uppercase tracking-[0.3em] mb-4">Команда</p>
                <h2 class="text-5xl font-serif text-charcoal">Наші талановиті майстри</h2>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div v-for="member in team" :key="member.name" class="group">
                        <div class="relative aspect-[3/4] rounded-[2.5rem] overflow-hidden mb-6">
                            <img :src="member.image" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-charcoal/10 group-hover:bg-coral-500/20 transition-colors"></div>
                        </div>
                        <h3 class="text-2xl font-serif text-charcoal">{{ member.name }}</h3>
                        <p class="text-xs uppercase tracking-[0.2em] font-bold text-gray-400 mt-2">{{ member.role }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to action -->
        <section class="py-24 bg-white text-center">
             <div class="max-w-3xl mx-auto px-4">
                <h2 class="text-4xl font-serif text-charcoal mb-8">Бажаєте замовити особливий букет?</h2>
                <a :href="route('catalog.index')" class="inline-block bg-coral-500 text-white px-12 py-6 rounded-[2rem] font-black text-xs uppercase tracking-widest hover:bg-charcoal transition-all shadow-xl shadow-coral-500/20 transform hover:-translate-y-1">
                    Переглянути каталог
                </a>
             </div>
        </section>
    </ShopLayout>
</template>

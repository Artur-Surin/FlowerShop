<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import { ref } from 'vue';

const props = defineProps({
    flowers: Array,
    filters: Object,
});

const currentCategory = ref(props.filters?.category || '');
const currentSort = ref(props.filters?.sort || '');

const updateFilters = () => {
    router.get(route('catalog.index'), {
        category: currentCategory.value,
        sort: currentSort.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const setCategory = (cat) => {
    currentCategory.value = cat;
    updateFilters();
};

const setSort = (event) => {
    currentSort.value = event.target.value;
    updateFilters();
};
</script>

<template>
    <Head title="Каталог квітів - FlowerShop" />

    <ShopLayout>
        <!-- Catalog Header -->
        <section class="bg-soft-gray py-20 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-coral-500 text-[10px] font-black uppercase tracking-[0.4em] mb-4">Наші колекції</p>
                <h1 class="text-5xl md:text-6xl font-serif text-charcoal mb-6 tracking-tight">Каталог квітів</h1>
                <div class="flex items-center justify-center gap-6 text-[10px] font-black uppercase tracking-widest text-gray-400">
                    <Link :href="route('home')" class="hover:text-coral-500 transition-colors">Головна</Link>
                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                    <span class="text-charcoal">Каталог</span>
                </div>
            </div>
        </section>

        <div class="py-16 bg-white min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Filters Bar -->
                <div class="mb-16 flex flex-col md:flex-row justify-between items-center gap-8 border-b border-gray-100 pb-10">
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <button @click="setCategory('')" :class="['px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest transition-all', currentCategory === '' ? 'bg-charcoal text-white shadow-lg shadow-charcoal/10' : 'bg-white border border-gray-100 text-gray-400 hover:border-coral-500 hover:text-coral-500']">Всі квіти</button>
                        <button @click="setCategory('bouquets')" :class="['px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest transition-all', currentCategory === 'bouquets' ? 'bg-charcoal text-white shadow-lg shadow-charcoal/10' : 'bg-white border border-gray-100 text-gray-400 hover:border-coral-500 hover:text-coral-500']">Букети</button>
                        <button @click="setCategory('boxes')" :class="['px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest transition-all', currentCategory === 'boxes' ? 'bg-charcoal text-white shadow-lg shadow-charcoal/10' : 'bg-white border border-gray-100 text-gray-400 hover:border-coral-500 hover:text-coral-500']">В коробках</button>
                        <button @click="setCategory('sales')" :class="['px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest transition-all', currentCategory === 'sales' ? 'bg-charcoal text-white shadow-lg shadow-charcoal/10' : 'bg-white border border-gray-100 text-gray-400 hover:border-coral-500 hover:text-coral-500']">Акції</button>
                    </div>
                    
                    <div class="flex items-center gap-8">
                        <p class="text-[10px] uppercase tracking-widest text-gray-400 font-bold hidden sm:block">Знайдено: <span class="text-charcoal">{{ flowers.length }}</span></p>
                        <select :value="currentSort" @change="setSort" class="bg-transparent border-none text-[10px] font-black uppercase tracking-widest text-gray-500 focus:ring-0 cursor-pointer">
                            <option value="">Сортування: За замовчуванням</option>
                            <option value="price_asc">Ціна: Від дешевих</option>
                            <option value="price_desc">Ціна: Від дорогих</option>
                            <option value="name_asc">За назвою: А-Я</option>
                        </select>
                    </div>
                </div>

                <!-- Product Grid -->
                <div v-if="flowers.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-8 gap-y-16">
                    <ProductCard v-for="flower in flowers" :key="flower.id" :flower="flower" />
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-32 bg-soft-gray rounded-[3rem]">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-8 text-gray-200">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-serif text-charcoal mb-4">Наразі каталог порожній</h3>
                    <p class="text-gray-400 font-light text-sm mb-10 max-w-md mx-auto">Ми постійно оновлюємо наш асортимент. Спробуйте завітати пізніше або змінити налаштування фільтрів.</p>
                    <Link :href="route('home')" class="inline-block bg-coral-500 text-white px-10 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-charcoal transition-all">На головну</Link>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>

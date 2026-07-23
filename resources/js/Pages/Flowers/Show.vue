<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';

defineProps({
    flower: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('uk-UA', {
        style: 'currency',
        currency: 'UAH',
    }).format(price);
};

const addToCart = (id) => {
    router.post(route('cart.add', { flower: id }), {}, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="flower.name" />

    <ShopLayout>
        <div class="py-12 bg-white min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="flex mb-8 text-sm font-medium text-gray-500 uppercase tracking-widest text-[10px]">
                    <Link :href="route('catalog.index')" class="hover:text-coral-500 transition-colors">Каталог</Link>
                    <span class="mx-3 text-gray-300">/</span>
                    <span class="text-charcoal font-black">{{ flower.name }}</span>
                </nav>

                <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 lg:items-start">
                    <!-- Image gallery -->
                    <div class="flex flex-col">
                        <div class="aspect-square w-full rounded-3xl overflow-hidden bg-gray-100 shadow-inner">
                            <img :src="flower.image_path || 'https://images.unsplash.com/photo-1522673607200-1648832cee98?q=80&w=800'" 
                                :alt="flower.name" 
                                class="w-full h-full object-center object-cover" 
                            />
                        </div>
                    </div>

                    <!-- Product info -->
                    <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
                        <div class="flex justify-between items-start">
                            <h1 class="text-5xl font-serif text-charcoal tracking-tight">{{ flower.name }}</h1>
                        </div>

                        <div class="mt-4">
                            <h2 class="sr-only">Product information</h2>
                            <div class="flex items-end gap-4">
                                <p class="text-3xl text-coral-500 font-bold">{{ formatPrice(flower.price) }}</p>
                                <p v-if="flower.old_price" class="text-xl text-gray-300 line-through mb-1">{{ formatPrice(flower.old_price) }}</p>
                            </div>
                        </div>

                        <!-- Badges -->
                        <div class="mt-8 flex flex-wrap gap-2">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-coral-50 text-coral-600">
                                {{ flower.category?.name }}
                            </span>
                            <span v-if="flower.variety" class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-gray-50 text-gray-500">
                                Сорт: {{ flower.variety }}
                            </span>
                        </div>

                        <div class="mt-10">
                            <h3 class="text-xs uppercase tracking-widest font-black text-charcoal mb-4">Опис товару</h3>
                            <div class="text-base text-gray-500 space-y-6 leading-relaxed font-light">
                                {{ flower.description || 'Елегантна та свіжа квітка, що стане ідеальним доповненням вашого дня та подарує незабутні емоції.' }}
                            </div>
                        </div>

                        <div class="mt-10 border-t border-gray-100 pt-10">
                            <div class="flex items-center mb-8">
                                <div :class="[flower.stock_quantity > 0 ? 'bg-green-400' : 'bg-red-400', 'h-2 w-2 rounded-full mr-3']"></div>
                                <span class="text-xs font-bold uppercase tracking-widest" :class="flower.stock_quantity > 0 ? 'text-green-600' : 'text-red-600'">
                                    {{ flower.stock_quantity > 0 ? `В наявності: ${flower.stock_quantity} шт` : 'Немає в наявності' }}
                                </span>
                            </div>

                            <form class="flex gap-4" @submit.prevent>
                                <button type="button" 
                                    @click="addToCart(flower.id)"
                                    :disabled="flower.stock_quantity <= 0"
                                    class="flex-1 bg-coral-500 border border-transparent rounded-[2rem] py-5 px-8 flex items-center justify-center text-sm font-black uppercase tracking-widest text-white hover:bg-charcoal focus:outline-none transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-xl shadow-coral-50">
                                    Додати в кошик
                                </button>
                                <button type="button" class="bg-white border border-gray-100 rounded-[2rem] p-5 flex items-center justify-center text-gray-300 hover:text-coral-500 hover:border-coral-100 transition-all duration-300 shadow-sm">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>

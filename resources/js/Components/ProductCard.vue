<script setup>
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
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
    <div class="group relative flex flex-col">
        <!-- Фото -->
        <Link :href="route('catalog.show', flower.slug)" class="block relative overflow-hidden rounded-[2.5rem] bg-soft-gray aspect-[4/5] shadow-sm group-hover:shadow-xl transition-shadow duration-500">
            <img :src="flower.image_path || 'https://images.unsplash.com/photo-1522673607200-1648832cee98?q=80&w=600'" 
                :alt="flower.name"
                class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
            />
            <!-- Badge -->
            <div v-if="flower.old_price" class="absolute top-6 left-6 bg-coral-500 text-white px-4 py-1.5 rounded-full text-[10px] font-black tracking-widest uppercase shadow-lg shadow-coral-500/20">
                Sale
            </div>
            <!-- Quick Add Overlay -->
            <div class="absolute inset-0 bg-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                 <button @click.prevent="addToCart(flower.id)" class="w-full bg-white text-charcoal py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 hover:bg-coral-500 hover:text-white">
                    Додати в кошик
                 </button>
            </div>
        </Link>

        <!-- Інфо -->
        <div class="mt-6 flex flex-col items-center text-center px-2">
            <p class="text-[9px] uppercase tracking-[0.3em] font-black text-coral-500 mb-2">{{ flower.category?.name }}</p>
            <Link :href="route('catalog.show', flower.slug)">
                <h3 class="text-xl font-serif text-charcoal hover:text-coral-500 transition-colors mb-1 leading-tight">{{ flower.name }}</h3>
            </Link>
            <p class="text-xs text-gray-400 italic font-light mb-3 line-clamp-1">{{ flower.variety }}</p>

            <div class="flex items-center gap-3">
                <span class="text-lg font-bold text-charcoal">
                    {{ formatPrice(flower.price) }}
                </span>
                <span v-if="flower.old_price" class="text-xs text-gray-300 line-through">
                    {{ formatPrice(flower.old_price) }}
                </span>
            </div>
        </div>
    </div>
</template>

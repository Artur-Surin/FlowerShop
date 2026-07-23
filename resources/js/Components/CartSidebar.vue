<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    isOpen: Boolean,
});

const emit = defineEmits(['close']);

const page = usePage();
const cart = computed(() => page.props.cart);

const formatPrice = (price) => {
    return new Intl.NumberFormat('uk-UA', {
        style: 'currency',
        currency: 'UAH',
    }).format(price);
};

const updateQuantity = (id, currentQty, delta) => {
    const newQty = currentQty + delta;
    if (newQty <= 0) {
        removeFromCart(id);
    } else {
        router.patch(route('cart.update', { flowerId: id, quantity: newQty }), {}, {
            preserveScroll: true,
        });
    }
};

const removeFromCart = (id) => {
    router.delete(route('cart.remove', { flowerId: id }), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-[100] overflow-hidden">
        <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-sm transition-opacity" @click="emit('close')"></div>

        <div class="absolute inset-y-0 right-0 max-w-full flex">
            <div class="w-screen max-w-md transform transition-transform duration-500 ease-in-out bg-white shadow-2xl flex flex-col">
                <!-- Header -->
                <div class="px-8 py-8 border-b border-gray-100 flex items-center justify-between bg-soft-gray">
                    <h2 class="text-3xl font-serif text-charcoal tracking-tight">Ваш кошик</h2>
                    <button @click="emit('close')" class="p-2 rounded-full hover:bg-white transition-colors">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Cart Items -->
                <div class="flex-1 overflow-y-auto px-8 py-6">
                    <div v-if="Object.values(cart.items).length > 0" class="space-y-8">
                        <div v-for="item in cart.items" :key="item.id" class="flex gap-6">
                            <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-2xl bg-soft-gray shadow-inner border border-gray-50">
                                <img :src="item.image || 'https://images.unsplash.com/photo-1522673607200-1648832cee98?q=80&w=200'" class="h-full w-full object-cover">
                            </div>
                            <div class="flex flex-1 flex-col justify-center">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-sm font-bold text-charcoal uppercase tracking-widest leading-tight">{{ item.name }}</h3>
                                    <button @click="removeFromCart(item.id)" class="text-gray-300 hover:text-red-400">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2"/></svg>
                                    </button>
                                </div>
                                <p class="text-sm text-coral-500 font-bold mt-2">{{ formatPrice(item.price) }}</p>
                                
                                <div class="flex items-center justify-between mt-4">
                                    <div class="flex items-center space-x-4">
                                        <button @click="updateQuantity(item.id, item.quantity, -1)" class="w-6 h-6 flex items-center justify-center border border-gray-200 rounded-lg text-gray-400 hover:border-coral-500 hover:text-coral-500">-</button>
                                        <span class="text-sm font-black text-charcoal">{{ item.quantity }}</span>
                                        <button @click="updateQuantity(item.id, item.quantity, 1)" class="w-6 h-6 flex items-center justify-center border border-gray-200 rounded-lg text-gray-400 hover:border-coral-500 hover:text-coral-500">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="h-full flex flex-col items-center justify-center text-center">
                        <div class="bg-soft-gray p-8 rounded-full mb-6">
                            <svg class="h-12 w-12 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <p class="text-gray-400 font-medium italic">Ваш кошик порожній</p>
                        <button @click="emit('close')" class="mt-6 text-coral-500 font-black uppercase tracking-widest text-xs hover:text-charcoal transition-colors">Перейти до покупок</button>
                    </div>
                </div>

                <!-- Footer -->
                <div v-if="Object.values(cart.items).length > 0" class="border-t border-gray-100 px-8 py-10 space-y-6 bg-white">
                    <div class="flex justify-between items-end">
                        <span class="text-xs uppercase tracking-[0.3em] font-black text-gray-400 mb-1">Разом до сплати</span>
                        <span class="text-3xl font-serif text-charcoal">{{ formatPrice(cart.total) }}</span>
                    </div>
                    <Link :href="route('cart.checkout')" @click="emit('close')" class="w-full bg-coral-500 text-white py-5 rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] hover:bg-charcoal transition-all duration-500 shadow-xl shadow-coral-50 flex items-center justify-center">
                        Оформити замовлення
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

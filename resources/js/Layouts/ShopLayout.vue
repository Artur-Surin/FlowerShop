<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import CartSidebar from '@/Components/CartSidebar.vue';

const isCartOpen = ref(false);
const page = usePage();
const cartCount = computed(() => page.props.cart.count);
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex flex-col font-sans text-gray-900 antialiased">
        <CartSidebar :is-open="isCartOpen" @close="isCartOpen = false" />
        
        <!-- Flash Messages -->
        <div v-if="$page.props.flash.success" class="fixed top-28 right-8 z-[60] animate-slide-up">
            <div class="bg-charcoal text-white px-8 py-5 rounded-2xl shadow-2xl flex items-center gap-4 border border-white/10 backdrop-blur-md">
                <div class="bg-coral-500 p-1.5 rounded-full">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                </div>
                <p class="text-xs font-black uppercase tracking-widest">{{ $page.props.flash.success }}</p>
                <button @click="$page.props.flash.success = null" class="ml-4 text-white/40 hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2"/></svg>
                </button>
            </div>
        </div>
        
        <!-- Навігація -->
        <nav class="bg-white sticky top-0 z-50 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-24">
                    <div class="flex items-center">
                        <Link href="/" class="flex items-center gap-4 group">
                            <div class="bg-coral-500 p-2 rounded-2xl group-hover:-rotate-6 transition-transform duration-300 shadow-lg shadow-coral-50">
                                <ApplicationLogo class="w-8 h-8 fill-current text-white" />
                            </div>
                            <span class="text-2xl font-serif font-black tracking-tight text-charcoal">FlowerShop</span>
                        </Link>
                    </div>

                    <div class="hidden sm:flex items-center space-x-10">
                        <Link :href="route('catalog.index')" class="text-xs uppercase tracking-[0.2em] font-bold text-gray-500 hover:text-coral-500 transition-colors">Каталог</Link>
                        <Link :href="route('about')" class="text-xs uppercase tracking-[0.2em] font-bold text-gray-500 hover:text-coral-500 transition-colors">Про нас</Link>
                        <Link :href="route('contacts')" class="text-xs uppercase tracking-[0.2em] font-bold text-gray-500 hover:text-coral-500 transition-colors">Контакти</Link>
                    </div>

                    <div class="flex items-center space-x-6">
                        <Link v-if="!$page.props.auth.user" :href="route('login')" class="text-xs uppercase tracking-widest font-bold text-gray-400 hover:text-charcoal transition-colors">Увійти</Link>
                        <button @click="isCartOpen = true" class="relative text-charcoal hover:text-coral-500 transition-all duration-300 p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span v-if="cartCount > 0" class="absolute top-0 right-0 bg-coral-500 text-white text-[9px] font-black w-5 h-5 flex items-center justify-center rounded-full border-2 border-white">
                                {{ cartCount }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Контентна область -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- Футер (ElFlora Style) -->
        <footer class="bg-charcoal text-white pt-24 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-16 mb-20">
                    <!-- Column 1: Brand -->
                    <div class="space-y-6">
                        <Link href="/" class="flex items-center gap-4">
                            <div class="bg-coral-500 p-2 rounded-xl">
                                <ApplicationLogo class="w-6 h-6 fill-current text-white" />
                            </div>
                            <span class="text-xl font-serif font-black tracking-tight text-white">FlowerShop</span>
                        </Link>
                        <p class="text-white/50 text-xs leading-relaxed font-light">
                            Ми створюємо не просто букети, а емоції, що залишаються в серці. Ваша довіра — наше натхнення з 2026 року.
                        </p>
                    </div>

                    <!-- Column 2: Catalog -->
                    <div>
                        <h4 class="text-sm font-serif font-bold uppercase tracking-widest mb-8 text-coral-500">Каталог</h4>
                        <ul class="space-y-4 text-xs font-bold text-white/60">
                            <li><Link :href="route('catalog.index', { category: 'весняні' })" class="hover:text-white transition-colors">Весняні букети</Link></li>
                            <li><Link :href="route('catalog.index', { category: 'рози' })" class="hover:text-white transition-colors">Троянди в боксах</Link></li>
                            <li><Link :href="route('catalog.index', { category: 'весільні' })" class="hover:text-white transition-colors">Весільна флористика</Link></li>
                            <li><Link :href="route('catalog.index', { category: 'подарунки' })" class="hover:text-white transition-colors">Подарунки</Link></li>
                        </ul>
                    </div>

                    <!-- Column 3: Info -->
                    <div>
                        <h4 class="text-sm font-serif font-bold uppercase tracking-widest mb-8 text-coral-500">Інфо</h4>
                        <ul class="space-y-4 text-xs font-bold text-white/60">
                            <li><Link :href="route('delivery')" class="hover:text-white transition-colors">Доставка та оплата</Link></li>
                            <li><Link :href="route('about')" class="hover:text-white transition-colors">Про компанію</Link></li>
                            <li><Link :href="route('contacts')" class="hover:text-white transition-colors">Контакти</Link></li>
                            <li><Link :href="route('terms')" class="hover:text-white transition-colors">Публічна оферта</Link></li>
                        </ul>
                    </div>

                    <!-- Column 4: Contacts -->
                    <div>
                        <h4 class="text-sm font-serif font-bold uppercase tracking-widest mb-8 text-coral-500">Контакти</h4>
                        <div class="space-y-4 text-xs font-bold text-white/60">
                            <p class="hover:text-white transition-colors">+38 (099) 123-45-67</p>
                            <p class="hover:text-white transition-colors">hello@flowershop.test</p>
                            <p class="font-light text-white/40 mt-6">м. Кропивницький,<br>вул. Квіткова, 12</p>
                        </div>
                    </div>
                </div>

                <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-[10px] uppercase tracking-widest text-white/30">&copy; 2026 FlowerShop. Усі права захищені.</p>
                    <div class="flex items-center gap-6 grayscale opacity-30">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6">
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

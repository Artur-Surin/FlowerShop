<script setup>
import { Head } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';

const contacts = [
    { title: 'Телефон', value: '+38 (099) 123-45-67', icon: 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z' },
    { title: 'Email', value: 'hello@flowershop.test', icon: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
    { title: 'Адреса', value: 'м. Кропивницький, вул. Квіткова, 12', icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z' },
];
</script>

<template>
    <Head title="Контакти - FlowerShop" />

    <ShopLayout>
        <section class="py-24 bg-soft-gray min-h-[calc(100vh-400px)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20 animate-slide-up">
                    <p class="text-coral-500 text-xs font-black uppercase tracking-[0.4em] mb-6">Зв'яжіться з нами</p>
                    <h1 class="text-5xl md:text-6xl font-serif text-charcoal">Ми завжди на зв'язку</h1>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
                    <div v-for="contact in contacts" :key="contact.title" 
                        class="bg-white p-12 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all duration-500 group text-center border border-gray-100">
                        <div class="w-16 h-16 bg-soft-gray rounded-2xl flex items-center justify-center mx-auto mb-8 text-coral-500 group-hover:bg-coral-500 group-hover:text-white transition-colors duration-500">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" :d="contact.icon" />
                            </svg>
                        </div>
                        <h3 class="text-xs uppercase tracking-[0.2em] font-black text-gray-400 mb-4">{{ contact.title }}</h3>
                        <p class="text-2xl font-serif text-charcoal">{{ contact.value }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-stretch">
                    <!-- Contact Form -->
                    <div class="bg-white p-12 rounded-[3rem] shadow-2xl border border-gray-100">
                        <h2 class="text-3xl font-serif text-charcoal mb-8">Напишіть нам</h2>
                        <form @submit.prevent class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-widest font-black text-gray-400 ml-2">Ім'я</label>
                                    <input type="text" placeholder="Ваше ім'я" class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500/20 text-sm font-medium">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-widest font-black text-gray-400 ml-2">Телефон</label>
                                    <input type="tel" placeholder="+380" class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500/20 text-sm font-medium">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] uppercase tracking-widest font-black text-gray-400 ml-2">Повідомлення</label>
                                <textarea rows="4" placeholder="Чим ми можемо допомогти?" class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500/20 text-sm font-medium resize-none"></textarea>
                            </div>
                            <button class="w-full bg-charcoal text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-coral-500 transition-all shadow-lg">
                                Надіслати повідомлення
                            </button>
                        </form>
                    </div>

                    <!-- Map Placeholder -->
                    <div class="bg-white rounded-[3rem] overflow-hidden shadow-2xl relative min-h-[400px]">
                        <img src="/images/shop-front.png" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-charcoal/20"></div>
                        <div class="absolute bottom-10 left-10 right-10 bg-white/90 backdrop-blur-md p-8 rounded-[2rem] border border-white/20">
                            <h4 class="font-serif text-xl mb-2">Наш шоурум</h4>
                            <p class="text-xs text-gray-500 font-light mb-4">Приходьте в гості на чашку кави та ароматні квіти.</p>
                            <p class="text-[10px] font-black uppercase tracking-widest text-coral-500">Графік: Пн-Нд 09:00 - 21:00</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </ShopLayout>
</template>

<style scoped>
@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-slide-up {
    animation: slide-up 1s ease-out forwards;
}
</style>

<script setup>
import { Head } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';

const steps = [
    { title: 'Оберіть букет', description: 'Знайдіть свою ідеальну композицію в нашому каталозі.', icon: 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z' },
    { title: 'Оформіть замовлення', description: 'Вкажіть дані отримувача та ваші побажання.', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
    { title: 'Швидка доставка', description: 'Ми доставимо свіжість прямо до дверей.', icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' },
];
</script>

<template>
    <Head title="Доставка та оплата - FlowerShop" />

    <ShopLayout>
        <section class="py-24 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-24">
                    <p class="text-coral-500 text-xs font-black uppercase tracking-[0.4em] mb-6">Сервіс</p>
                    <h1 class="text-5xl md:text-7xl font-serif text-charcoal">Турбота в деталях</h1>
                </div>

                <!-- How it works -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-16 relative">
                    <div v-for="(step, i) in steps" :key="step.title" class="text-center group">
                        <div class="relative inline-block mb-10">
                            <div class="w-24 h-24 bg-soft-gray rounded-[2rem] flex items-center justify-center text-charcoal group-hover:bg-coral-500 group-hover:text-white transition-all duration-500 transform group-hover:-rotate-12">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" :d="step.icon" />
                                </svg>
                            </div>
                            <span class="absolute -top-4 -right-4 w-10 h-10 bg-white shadow-lg rounded-full flex items-center justify-center text-[10px] font-black font-serif text-coral-500">0{{ i + 1 }}</span>
                        </div>
                        <h3 class="text-2xl font-serif text-charcoal mb-4">{{ step.title }}</h3>
                        <p class="text-gray-400 font-light leading-relaxed text-sm max-w-[250px] mx-auto">{{ step.description }}</p>
                    </div>
                </div>

                <div class="mt-32 grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <!-- Delivery Info -->
                    <div class="bg-soft-gray p-12 rounded-[3rem] space-y-12">
                        <div class="flex items-start gap-8">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-6 h-6 text-charcoal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2" /></svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-serif text-charcoal mb-4">Доставка кур'єром</h4>
                                <p class="text-sm text-gray-500 leading-relaxed font-light">Доставляємо по всьому місту Кропивницький. Вартість доставки становить 150 грн. При замовленні від 2000 грн — доставка безкоштовна.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-8">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-6 h-6 text-charcoal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2" /></svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-serif text-charcoal mb-4">Терміни</h4>
                                <p class="text-sm text-gray-500 leading-relaxed font-light">Ми гарантуємо доставку протягом 90 хвилин з моменту підтвердження замовлення або в обраний вами часовий інтервал.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="bg-charcoal text-white p-12 rounded-[3rem] space-y-12">
                        <h4 class="text-3xl font-serif mb-8">Оплата</h4>
                        <div class="space-y-8">
                            <div class="flex items-center justify-between py-6 border-b border-white/10">
                                <div class="flex items-center gap-4">
                                    <div class="w-2 h-2 bg-coral-500 rounded-full"></div>
                                    <span class="text-sm font-bold uppercase tracking-widest text-white/70">Онлайн на сайті</span>
                                </div>
                                <span class="text-[10px] bg-white/10 px-3 py-1 rounded-full uppercase tracking-widest font-black">Visa / MC</span>
                            </div>
                            <div class="flex items-center justify-between py-6 border-b border-white/10">
                                <div class="flex items-center gap-4">
                                    <div class="w-2 h-2 bg-coral-500 rounded-full"></div>
                                    <span class="text-sm font-bold uppercase tracking-widest text-white/70">Apple / Google Pay</span>
                                </div>
                                <span class="text-white/40">⚡</span>
                            </div>
                            <div class="flex items-center justify-between py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-2 h-2 bg-coral-500 rounded-full"></div>
                                    <span class="text-sm font-bold uppercase tracking-widest text-white/70">При отриманні</span>
                                </div>
                                <span class="text-[10px] bg-white/10 px-3 py-1 rounded-full uppercase tracking-widest font-black">Готівка / Термінал</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </ShopLayout>
</template>

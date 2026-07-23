<script setup>
import { Head } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';

const sections = [
    { title: 'Загальні положення', content: 'Цей документ є публічною офертою інтернет-магазину FlowerShop. Використовуючи наш сайт та здійснюючи замовлення, ви погоджуєтесь з умовами, викладеними нижче.' },
    { title: 'Оформлення замовлення', content: 'Замовлення вважається прийнятим після отримання підтвердження від нашого менеджера або автоматичного повідомлення на електронну пошту/месенджер.' },
    { title: 'Політика повернення', content: 'Згідно з Постановою Кабінету Міністрів України, квіти належать до товарів, що не підлягають поверненню. Проте ми завжди йдемо назустріч клієнтам, якщо товар був неякісним у момент доставки.' },
    { title: 'Конфіденційність', content: 'Ми поважаємо вашу приватність. Ваші персональні дані використовуються виключно для обробки замовлень та покращення сервісу. Ми ніколи не передаємо їх третім особам.' },
];
</script>

<template>
    <Head title="Публічна оферта - FlowerShop" />

    <ShopLayout>
        <section class="py-24 bg-soft-gray min-h-[calc(100vh-400px)]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6">
                <div class="bg-white p-12 md:p-20 rounded-[3rem] shadow-sm">
                    <p class="text-coral-500 text-[10px] font-black uppercase tracking-[0.4em] mb-6">Юридична інформація</p>
                    <h1 class="text-4xl md:text-5xl font-serif text-charcoal mb-12">Публічна оферта та конфіденційність</h1>
                    
                    <div class="space-y-16">
                        <div v-for="section in sections" :key="section.title">
                            <h2 class="text-xl font-serif text-charcoal mb-4 flex items-center gap-4">
                                <span class="w-8 h-[1px] bg-coral-500"></span>
                                {{ section.title }}
                            </h2>
                            <p class="text-gray-500 font-light leading-relaxed">
                                {{ section.content }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-20 pt-12 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-8">
                        <div>
                            <p class="text-[10px] uppercase tracking-widest text-gray-400 font-black">Остання редакція</p>
                            <p class="text-charcoal font-bold mt-1">17 квітня 2026</p>
                        </div>
                        <button class="text-xs font-black uppercase tracking-widest text-coral-500 hover:text-charcoal transition-colors">
                            Завантажити PDF
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </ShopLayout>
</template>

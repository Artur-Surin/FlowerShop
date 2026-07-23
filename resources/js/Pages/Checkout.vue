<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { computed } from 'vue';

const props = defineProps({
    cart: Object,
});

const form = useForm({
    customer_name: '',
    customer_phone: '',
    delivery_address: '',
    delivery_date: '',
    delivery_time: '',
    notes: '',
});

const submit = () => {
    form.post(route('cart.place'), {
        onFinish: () => form.reset('password'),
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('uk-UA', {
        style: 'currency',
        currency: 'UAH',
    }).format(price);
};
</script>

<template>
    <Head title="Оформлення замовлення" />

    <ShopLayout>
        <div class="py-24 bg-soft-gray min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-12">
                    <h1 class="text-5xl font-serif text-charcoal tracking-tight">Оформлення замовлення</h1>
                    <p class="text-gray-400 mt-4 font-light">Будь ласка, заповніть дані для доставки вашого букета.</p>
                </div>

                <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
                    <!-- Form Section -->
                    <div class="lg:col-span-7">
                        <form @submit.prevent="submit" class="space-y-8 bg-white p-10 rounded-[2.5rem] shadow-sm">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Name -->
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Ваше ім'я</label>
                                    <input v-model="form.customer_name" type="text" required
                                        class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all"
                                        placeholder="Олександр">
                                    <div v-if="form.errors.customer_name" class="text-red-500 text-xs mt-1">{{ form.errors.customer_name }}</div>
                                </div>

                                <!-- Phone -->
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Телефон</label>
                                    <input v-model="form.customer_phone" type="tel" required
                                        class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all"
                                        placeholder="+38 (0__) ___ __ __">
                                    <div v-if="form.errors.customer_phone" class="text-red-500 text-xs mt-1">{{ form.errors.customer_phone }}</div>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="space-y-2">
                                <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Адреса доставки</label>
                                <textarea v-model="form.delivery_address" required rows="3"
                                    class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all"
                                    placeholder="Вулиця, будинок, квартира..."></textarea>
                                <div v-if="form.errors.delivery_address" class="text-red-500 text-xs mt-1">{{ form.errors.delivery_address }}</div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Date -->
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Дата доставки</label>
                                    <input v-model="form.delivery_date" type="date" required
                                        class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all">
                                    <div v-if="form.errors.delivery_date" class="text-red-500 text-xs mt-1">{{ form.errors.delivery_date }}</div>
                                </div>

                                <!-- Time -->
                                <div class="space-y-2">
                                    <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Бажаний час</label>
                                    <input v-model="form.delivery_time" type="time" required
                                        class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all">
                                    <div v-if="form.errors.delivery_time" class="text-red-500 text-xs mt-1">{{ form.errors.delivery_time }}</div>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="space-y-2">
                                <label class="text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 ml-1">Коментар до замовлення</label>
                                <textarea v-model="form.notes" rows="2"
                                    class="w-full bg-soft-gray border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-coral-500 transition-all"
                                    placeholder="Наприклад: Код під'їзду 123, будь ласка зателефонуйте за 10 хв..."></textarea>
                            </div>

                            <div class="pt-6">
                                <button type="submit" :disabled="form.processing"
                                    class="w-full bg-coral-500 text-white py-6 rounded-[2rem] font-black text-xs uppercase tracking-widest hover:bg-charcoal transition-all shadow-xl shadow-coral-500/20 disabled:opacity-50">
                                    Підтвердити замовлення
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Summary Section -->
                    <div class="lg:col-span-5 mt-12 lg:mt-0">
                        <div class="bg-white p-10 rounded-[2.5rem] shadow-sm sticky top-32">
                            <h2 class="text-2xl font-serif text-charcoal mb-8 border-b border-gray-100 pb-6">Ваше замовлення</h2>
                            
                            <div class="space-y-6 mb-8 max-h-[400px] overflow-y-auto pr-2">
                                <div v-for="item in cart.items" :key="item.id" class="flex gap-4">
                                    <div class="h-16 w-16 flex-shrink-0 rounded-xl overflow-hidden bg-soft-gray">
                                        <img :src="item.image || 'https://images.unsplash.com/photo-1522673607200-1648832cee98?q=80&w=200'" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 flex flex-col justify-center">
                                        <h4 class="text-xs font-bold text-charcoal uppercase tracking-wider">{{ item.name }}</h4>
                                        <p class="text-[10px] text-gray-400 mt-1">{{ item.quantity }} x {{ formatPrice(item.price) }}</p>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-sm font-black text-charcoal">{{ formatPrice(item.price * item.quantity) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4 border-t border-gray-100 pt-6">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-400 uppercase tracking-widest text-[10px] font-black">Сума</span>
                                    <span class="font-bold text-charcoal">{{ formatPrice(cart.total) }}</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-400 uppercase tracking-widest text-[10px] font-black">Доставка</span>
                                    <span class="text-green-500 font-black text-[10px] uppercase">Безкоштовно</span>
                                </div>
                                <div class="flex justify-between items-center pt-4 border-t border-gray-50">
                                    <span class="text-sm uppercase tracking-[0.3em] font-black text-charcoal">Разом</span>
                                    <span class="text-3xl font-serif text-coral-500">{{ formatPrice(cart.total) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>

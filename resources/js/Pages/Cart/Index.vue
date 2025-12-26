<script setup>
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    user: Object,
    cartItems: Array,
    total: Number,
});

const updating = ref({});
const removing = ref({});

const updateQuantity = (cartItem, newQuantity) => {
    if (newQuantity < 1) return;
    
    updating.value[cartItem.id] = true;
    router.put(`/cart/${cartItem.id}`, {
        quantity: newQuantity,
    }, {
        preserveScroll: true,
        onFinish: () => {
            updating.value[cartItem.id] = false;
        },
    });
};

const removeItem = (cartItem) => {
    removing.value[cartItem.id] = true;
    router.delete(`/cart/${cartItem.id}`, {
        preserveScroll: true,
        onFinish: () => {
            removing.value[cartItem.id] = false;
        },
    });
};
</script>

<template>
    <AuthenticatedLayout :user="user">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-900">Shopping Cart</h2>
                    <Link
                        href="/products"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Continue Shopping
                    </Link>
                </div>

                <div v-if="cartItems.length === 0" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-600 text-center">Your cart is empty.</p>
                </div>

                <div v-else class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="space-y-4">
                            <div
                                v-for="item in cartItems"
                                :key="item.id"
                                class="flex items-center justify-between border-b pb-4"
                            >
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ item.product.name }}
                                    </h3>
                                    <p class="text-gray-600">${{ parseFloat(item.product.price).toFixed(2) }} each</p>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center space-x-2">
                                        <button
                                            @click="updateQuantity(item, item.quantity - 1)"
                                            :disabled="updating[item.id] || removing[item.id]"
                                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-1 px-3 rounded"
                                        >
                                            -
                                        </button>
                                        <span class="text-lg font-semibold w-12 text-center">
                                            {{ item.quantity }}
                                        </span>
                                        <button
                                            @click="updateQuantity(item, item.quantity + 1)"
                                            :disabled="updating[item.id] || removing[item.id] || item.quantity >= item.product.stock_quantity"
                                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-1 px-3 rounded"
                                        >
                                            +
                                        </button>
                                    </div>
                                    
                                    <div class="text-lg font-semibold text-gray-900 w-24 text-right">
                                        ${{ (parseFloat(item.product.price) * item.quantity).toFixed(2) }}
                                    </div>
                                    
                                    <button
                                        @click="removeItem(item)"
                                        :disabled="removing[item.id]"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    >
                                        <span v-if="removing[item.id]">Removing...</span>
                                        <span v-else>Remove</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t">
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-gray-900">Total:</span>
                                <span class="text-2xl font-bold text-gray-900">
                                    ${{ parseFloat(total).toFixed(2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


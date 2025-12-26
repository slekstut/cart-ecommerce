<script setup>
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    user: Object,
    products: Array,
});

const addingToCart = ref({});

const addToCart = (productId) => {
    addingToCart.value[productId] = true;
    router.post('/cart', {
        product_id: productId,
        quantity: 1,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            addingToCart.value[productId] = false;
        },
        onError: () => {
            addingToCart.value[productId] = false;
        },
    });
};
</script>

<template>
    <AuthenticatedLayout :user="user">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-900">Products</h2>
                    <Link
                        href="/cart"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    >
                        View Cart
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
                    >
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                {{ product.name }}
                            </h3>
                            <p class="text-gray-600 mb-4">{{ product.description }}</p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-2xl font-bold text-gray-900">
                                    ${{ parseFloat(product.price).toFixed(2) }}
                                </span>
                                <span
                                    :class="[
                                        'px-2 py-1 rounded text-sm',
                                        product.stock_quantity > 10
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-yellow-100 text-yellow-800'
                                    ]"
                                >
                                    Stock: {{ product.stock_quantity }}
                                </span>
                            </div>
                            <button
                                @click="addToCart(product.id)"
                                :disabled="product.stock_quantity === 0 || addingToCart[product.id]"
                                :class="[
                                    'w-full py-2 px-4 rounded font-semibold',
                                    product.stock_quantity === 0 || addingToCart[product.id]
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                        : 'bg-blue-500 hover:bg-blue-700 text-white'
                                ]"
                            >
                                <span v-if="addingToCart[product.id]">Adding...</span>
                                <span v-else-if="product.stock_quantity === 0">Out of Stock</span>
                                <span v-else>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


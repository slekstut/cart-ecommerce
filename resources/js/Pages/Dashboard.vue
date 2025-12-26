<script setup>
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
});
</script>

<template>
    <AuthenticatedLayout :user="user">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
                        <p class="mb-4">Welcome to the Shopping Cart System!</p>
                        <div class="space-x-4">
                            <Link
                                href="/products"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Browse Products
                            </Link>
                            <Link
                                href="/cart"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                            >
                                View Cart
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


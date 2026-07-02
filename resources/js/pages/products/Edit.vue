<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'

import ProductForm from './partials/ProductForm.vue'

defineProps<{
    product: any
}>()

const breadcrumbs = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Products',
        href: '/products',
    },
    {
        title: 'Edit',
        href: '',
    },
]
</script>

<template>
    <Head title="Edit Product" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <ProductForm
                :product="product"
                mode="edit"
            />
        </div>
    </AppLayout>
</template>
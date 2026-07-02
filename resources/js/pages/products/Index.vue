<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'

import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { Badge } from '@/components/ui/badge'

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'

import {
    Search,
    Plus,
    Pencil,
    Trash2,
} from 'lucide-vue-next'

const props = defineProps<{
    products: {
        data: any[]
    }
}>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Products',
        href: '/products',
    },
]

const destroy = (id: number) => {
    if (confirm('Delete this product?')) {
        router.delete(route('products.destroy', id))
    }
}
const formatRupiah = (value: number | string) => {
    return new Intl.NumberFormat('id-ID').format(
        Number(value ?? 0)
    )
}
</script>

<template>

    <Head title="Products" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-4 p-4">

            <!-- Stats -->

            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader>
                        <CardTitle>Total Product</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ products.data.length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Active</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ products.data.length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Categories</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            5
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Main Table -->

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <CardTitle>
                        Product Management
                    </CardTitle>

                    <Link :href="route('products.create')">
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            Add Product
                        </Button>
                    </Link>
                </CardHeader>

                <CardContent>

                    <!-- Search -->

                    <div class="mb-4 flex items-center gap-2">
                        <div class="relative w-full max-w-sm">
                            <Search class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />

                            <Input placeholder="Search product..." class="pl-10" />
                        </div>
                    </div>

                    <!-- Table -->

                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Image</TableHead>
                                <TableHead>Price</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead class="text-right">
                                    Action
                                </TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>

                            <TableRow v-for="product in products.data" :key="product.id">
                                <TableCell>
                                    #{{ product.id }}
                                </TableCell>

                                <TableCell class="font-medium">
                                    {{ product.name }}
                                </TableCell>

                                <TableCell>
                                    <img v-if="product.image" :src="`/storage/${product.image}`"
                                        class="h-14 w-14 rounded object-cover" />

                                    <span v-else>-</span>
                                </TableCell>

                                <TableCell>
                                    Rp {{ formatRupiah(product.price) }}
                                </TableCell>

                                <TableCell>
                                    <Badge :class="product.is_active
                                            ? 'bg-green-500 hover:bg-green-600 text-white'
                                            : 'bg-red-500 hover:bg-red-600 text-white'
                                        ">
                                        {{ product.is_active ? 'Active' : 'Inactive' }}
                                    </Badge>
                                </TableCell>

                                <TableCell class="space-x-2 text-right">
                                    <Link :href="route(
                                        'products.edit',
                                        product.id,
                                    )
                                        ">
                                        <Button size="icon" variant="outline">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                    </Link>

                                    <Button size="icon" variant="destructive" @click="
                                        destroy(
                                            product.id,
                                        )
                                        ">
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </TableCell>
                            </TableRow>

                            <TableRow v-if="products.data.length === 0">
                                <TableCell colspan="5" class="h-32 text-center">
                                    No products found
                                </TableCell>
                            </TableRow>

                        </TableBody>
                    </Table>

                </CardContent>
            </Card>

        </div>
    </AppLayout>
</template>
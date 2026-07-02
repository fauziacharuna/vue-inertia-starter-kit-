<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Switch } from '@/components/ui/switch'
import { computed } from 'vue'
import { ref } from 'vue'


const props = defineProps<{
    product?: any
    mode: 'create' | 'edit'
}>()

// const form = useForm({
//     name: props.product?.name ?? '',
//     price: props.product?.price ?? '',
//     description: props.product?.description ?? '',
//     image: null,
//     // is_active: props.product?.is_active ?? true,
//     is_active: Boolean(props.product?.is_active),

// })

const form = useForm({
    name: props.product?.name ?? '',
    price: props.product?.price ?? '',
    description: props.product?.description ?? '',
    image: null,
    is_active: props.product?.is_active === 1,
})

const formatRupiah = (value: string) => {
    const number = value.replace(/\D/g, '')

    return new Intl.NumberFormat('id-ID').format(
        Number(number || 0),
    )
}
const displayPrice = computed({
    get() {
        return formatRupiah(
            String(form.price ?? '')
        )
    },

    set(value: string) {
        form.price = value.replace(/\D/g, '')
    },
})

const imagePreview = ref(
    props.product?.image
        ? `/storage/${props.product.image}`
        : null
)

const handleImage = (e: Event) => {
    const target = e.target as HTMLInputElement

    if (!target.files?.length) return

    form.image = target.files[0]

    imagePreview.value =
        URL.createObjectURL(target.files[0])
}

const submit = () => {
    if (props.mode === 'create') {
        form.post(route('products.store'))
    } else {
        console.log(form.data())

        // form.put(
        //     route('products.update', props.product.id)
        // )
        form
            .transform((data) => ({
                ...data,
                _method: 'PUT',
            }))
            .post(route('products.update', props.product.id))
    }
}
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div>
            <Label>Name</Label>

            <Input v-model="form.name" />

            <div class="mt-1 text-sm text-red-500">
                {{ form.errors.name }}
            </div>
        </div>
        <!-- PRICE -->
        <div>
            <Label>Price</Label>

            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                    Rp
                </span>

                <Input v-model="displayPrice" class="pl-10" />
            </div>

            <p class="text-red-500 text-sm">
                {{ form.errors.price }}
            </p>
        </div>

        <div>
            <Label>Description</Label>

            <Textarea v-model="form.description" />
        </div>
        <!-- GAMBAR -->
        <div>
            <Label>Image</Label>

            <Input type="file" accept="image/*" @change="handleImage" />
            <div v-if="imagePreview" class="mt-4">
                <img :src="imagePreview" class="h-40 w-40 rounded-lg border object-cover" />
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex rounded-md border overflow-hidden">
                <button type="button" class="px-4 py-2" :class="form.is_active
                        ? 'bg-primary text-primary-foreground'
                        : ''
                    " @click="form.is_active = true">
                    Active
                </button>

                <button type="button" class="px-4 py-2" :class="!form.is_active
                        ? 'bg-primary text-primary-foreground'
                        : ''
                    " @click="form.is_active = false">
                    Inactive
                </button>
            </div>
        </div>

        <Button :disabled="form.processing" type="submit">
            {{
                mode === 'create'
                    ? 'Create Product'
                    : 'Update Product'
            }}
        </Button>
    </form>
</template>
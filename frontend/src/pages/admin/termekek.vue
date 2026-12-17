<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '@utils/http.mjs'
import AdminLayout from '@layouts/AdminLayout.vue'
import ProductTable from '@components/admin/ProductTable.vue'
import ProductFormModal from '@components/admin/ProductFormModal.vue'
import ConfirmDialog from '@components/admin/ConfirmDialog.vue'

const products = ref([])
const categories = ref([])
const loading = ref(true)
const error = ref('')

const search = ref('')
const selectedCategory = ref('')

const formOpen = ref(false)
const editingProduct = ref(null)
const formSubmitting = ref(false)
const formError = ref('')

const deleteOpen = ref(false)
const deletingProduct = ref(null)
const deleteLoading = ref(false)

async function fetchAll() {
    loading.value = true
    error.value = ''
    try {
        const prodRes = await api.get('/api/products')
        const catRes = await api.get('/api/categories')
        products.value = prodRes.data.data
        categories.value = catRes.data.data
    } catch {
        error.value = 'Nem sikerült betölteni a termékeket.'
    } finally {
        loading.value = false
    }
}

const filteredProducts = computed(() => {
    const term = search.value.trim().toLowerCase()
    return products.value.filter((p) => {
        const matchesCategory = !selectedCategory.value || p.category?.id === Number(selectedCategory.value)
        const matchesSearch =
        !term ||
        p.name.toLowerCase().includes(term) ||
        (p.origin ?? '').toLowerCase().includes(term)
        return matchesCategory && matchesSearch
    })
})

function openCreate() {
    editingProduct.value = null
    formError.value = ''
    formOpen.value = true
}

function openEdit(product) {
    editingProduct.value = product
    formError.value = ''
    formOpen.value = true
}

function openDelete(product) {
    deletingProduct.value = product
    deleteOpen.value = true
}

async function handleSave({ product, imageFile, packages, removedPackageIds }) {
    formSubmitting.value = true
    formError.value = ''
    try {
        const formData = new FormData()
        for (const key of ['name', 'category_id', 'type', 'origin', 'region', 'detail', 'description']) {
            formData.append(key, product[key] ?? '')
        }
        if (imageFile) formData.append('image', imageFile)

        const config = { headers: { 'Content-Type': 'multipart/form-data' } }
        let savedId

        if (editingProduct.value) {
            formData.append('_method', 'PUT')
            await api.post(`/api/products/${editingProduct.value.id}`, formData, config)
            savedId = editingProduct.value.id
        } else {
            const response = await api.post('/api/products', formData, config)
            savedId = response.data.data.id
        }

        for (const id of removedPackageIds) {
            await api.delete(`/api/packages/${id}`)
        }
        for (const pack of packages) {
            const payload = { size: pack.size, price: pack.price, stock: pack.stock }
            if (pack.id) {
                await api.put(`/api/packages/${pack.id}`, payload)
            } else {
                await api.post(`/api/products/${savedId}/packages`, payload)
            }
        }

        formOpen.value = false
        await fetchAll()
    } catch (err) {
        formError.value = err.response?.data?.message ?? 'Nem sikerült menteni a terméket.'
    } finally {
        formSubmitting.value = false
    }
}

onMounted(fetchAll)
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
            <h1 class="font-display text-3xl font-semibold tracking-tight lg:text-4xl">Termékek</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                A webshop összes terméke, árakkal és készlettel.
            </p>
            </div>
            <button
            type="button"
            class="cursor-pointer rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground"
            @click="openCreate"
            >
            Új termék
            </button>
        </div>

        <div class="flex flex-wrap gap-4">
            <div class="flex w-full flex-col gap-1.5 sm:w-72">
            <label for="admin-search" class="text-xs font-semibold">Keresés</label>
            <input
                id="admin-search"
                v-model="search"
                type="search"
                placeholder="Név vagy származás"
                class="rounded-lg border border-border bg-card px-3.5 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
            />
            </div>
            <div class="flex w-full flex-col gap-1.5 sm:w-52">
            <label for="admin-category" class="text-xs font-semibold">Kategória</label>
            <select
                id="admin-category"
                v-model="selectedCategory"
                class="rounded-lg border border-border bg-card px-3.5 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
            >
                <option value="">Minden kategória</option>
                <option v-for="cat of categories" :key="cat.id" :value="cat.id">
                {{ cat.name }}
                </option>
            </select>
            </div>
        </div>

        <p v-if="error" class="text-sm text-destructive" role="alert">{{ error }}</p>
        <p v-if="loading" class="text-sm text-muted-foreground">Betöltés…</p>

        <template v-else>
            <ProductTable :products="filteredProducts" @edit="openEdit" @delete="openDelete" />
            <p class="text-xs text-muted-foreground">{{ filteredProducts.length }} termék</p>
        </template>
        </div>

        <ProductFormModal
        v-model="formOpen"
        :product="editingProduct"
        :categories="categories"
        :submitting="formSubmitting"
        :server-error="formError"
        @submit="handleSave"
        />

        <ConfirmDialog
        v-model="deleteOpen"
        title="Termék törlése"
        :message="`Biztosan törölni szeretnéd a(z) ${deletingProduct?.name ?? ''} terméket?`"
        :loading="deleteLoading"
        @confirm="handleDelete"
        />
    </AdminLayout>
</template>

<route lang="yaml">
name: admin-products
meta:
  title: Admin – Termékek
  requiresAdmin: true
</route>
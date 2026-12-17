<script setup>
import { ref, watch } from 'vue'
import { X } from '@lucide/vue'
import { getProductImageUrl } from '@utils/imageUrl.mjs'

const open = defineModel({ default: false })

const props = defineProps({
    product: { 
        type: Object, 
        default: null 
    },
    categories: { 
        type: Array, 
        required: true 
    },
    submitting: { 
        type: Boolean, 
        default: false 
    },
    serverError: { 
        type: String, 
        default: '' 
    }
})

const emit = defineEmits(['submit'])

const dialog = ref(null)
const typeOptions = ['Szemes kávé', 'Őrölt kávé', 'Zöld tea', 'Fekete tea', 'Gyümölcstea', 'Kiegészítő']
const originOptions = ['Etiópia', 'Kolumbia', 'Brazília', 'Japán', 'India', 'Magyarország']

const form = ref({})
const packages = ref([])
const removedPackageIds = ref([])
const imageFile = ref(null)
const fileInput = ref(null)
const imagePreview = ref('')

function loadForm() {
    removedPackageIds.value = []
    imageFile.value = null
    if (fileInput.value) fileInput.value.value = ''
    imagePreview.value = getProductImageUrl(props.product?.image)

    const empty = {
        name: '',
        category_id: props.categories[0]?.id ?? '',
        type: 'Szemes kávé',
        origin: '',
        region: '',
        detail: '',
        description: ''
    }
    if (!props.product) {
        form.value = empty
        packages.value = [{ id: null, size: '250 g', price: 0, stock: 0 }]
        return
    }
    form.value = {
        ...empty,
        ...props.product,
        category_id: props.product.category.id,
        origin: props.product.origin || ''
    }
    packages.value = props.product.packages.map((pack) => ({ ...pack }))
}

watch(open, (value) => {
    if (!dialog.value) return
    if (value) {
        loadForm()
        if (!dialog.value.open) dialog.value.showModal()
    } else if (dialog.value.open) {
        dialog.value.close()
    }
})

function addPackage() {
    packages.value.push({ id: null, size: '', price: 0, stock: 0 })
}

function removePackage(index) {
    const [removed] = packages.value.splice(index, 1)
    if (removed?.id) removedPackageIds.value.push(removed.id)
}

function onFileChange(event) {
    const file = event.target.files?.[0] ?? null
    imageFile.value = file
    imagePreview.value = file ? URL.createObjectURL(file) : getProductImageUrl(props.product?.image)
}

function submit() {
    emit('submit', {
        product: { ...form.value, origin: form.value.origin || null },
        imageFile: imageFile.value,
        packages: packages.value,
        removedPackageIds: removedPackageIds.value
    })
}
</script>

<template>
    <dialog
        ref="dialog"
        aria-labelledby="product-form-title"
        class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[760px] overflow-y-auto rounded-[14px] bg-card p-0 text-foreground shadow-[0_16px_48px_rgba(0,0,0,0.2)] backdrop:bg-primary/55"
        @close="open = false"
        @click.self="open = false"
    >
        <form class="flex flex-col gap-6 px-6 py-7 sm:px-8 sm:py-8" @submit.prevent="submit">
        <div class="flex items-center justify-between gap-4">
            <h2 id="product-form-title" class="font-display text-2xl font-semibold tracking-tight sm:text-3xl">
            {{ product ? 'Termék szerkesztése' : 'Új termék' }}
            </h2>
            <button
            type="button"
            class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-full bg-background p-2"
            @click="open = false"
            >
            <X class="size-5" aria-hidden="true" />
            <span class="sr-only">Bezárás</span>
            </button>
        </div>

        <div class="flex flex-col gap-4">
            <h3 class="font-display text-lg font-semibold">Alapadatok</h3>

            <div class="field">
            <label for="prod-name">Név</label>
            <input id="prod-name" v-model="form.name" type="text" placeholder="Yirgacheffe" required />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
            <div class="field">
                <label for="prod-category">Kategória</label>
                <select id="prod-category" v-model="form.category_id" required>
                <option v-for="cat of categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
                </select>
            </div>
            <div class="field">
                <label for="prod-type">Típus</label>
                <select id="prod-type" v-model="form.type" required>
                <option v-for="t of typeOptions" :key="t" :value="t">{{ t }}</option>
                </select>
            </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
            <div class="field">
                <label for="prod-origin">Származás</label>
                <select id="prod-origin" v-model="form.origin">
                <option value="">Nincs megadva</option>
                <option v-for="o of originOptions" :key="o" :value="o">{{ o }}</option>
                </select>
            </div>
            <div class="field">
                <label for="prod-region">Régió (nem kötelező)</label>
                <input id="prod-region" v-model="form.region" type="text" placeholder="Nincs megadva" />
            </div>
            </div>

            <div class="field">
                <label for="prod-detail">Részletek (nem kötelező)</label>
                <input id="prod-detail" v-model="form.detail" type="text" placeholder="világos pörkölés" />
            </div>

            <div class="field">
                <label for="prod-desc">Leírás (nem kötelező)</label>
                <textarea id="prod-desc" v-model="form.description" rows="3" placeholder="Rövid leírás a termékről..." />
            </div>

            <div class="field">
                <label for="prod-image">Termékkép (nem kötelező, JPG/PNG/WebP, max. 2 MB)</label>
                <input
                    id="prod-image"
                    class="cursor-pointer file:cursor-pointer"
                    ref="fileInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    @change="onFileChange"
                />
                <img
                    v-if="imagePreview"
                    :src="imagePreview"
                    alt="Termékkép előnézet"
                    class="mt-2 h-28 w-28 rounded-lg border border-border object-cover"
                />
            </div>
        </div>

        <hr class="border-border" />

        <div class="flex flex-col gap-3">
            <h3 class="font-display text-lg font-semibold">Kiszerelések</h3>

            <div
            v-for="(pack, index) of packages"
            :key="index"
            class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1fr_1fr_auto]"
            >
            <div class="field">
                <label :for="`pack-size-${index}`">Kiszerelés</label>
                <input :id="`pack-size-${index}`" v-model="pack.size" type="text" placeholder="250 g" required />
            </div>
            <div class="field">
                <label :for="`pack-price-${index}`">Ár (Ft)</label>
                <input :id="`pack-price-${index}`" v-model.number="pack.price" type="number" min="0" required />
            </div>
            <div class="field">
                <label :for="`pack-stock-${index}`">Készlet (db)</label>
                <input :id="`pack-stock-${index}`" v-model.number="pack.stock" type="number" min="0" required />
            </div>
            <button
                type="button"
                class="cursor-pointer pb-3 text-sm font-semibold text-destructive hover:underline"
                @click="removePackage(index)"
            >
                Törlés
            </button>
            </div>

            <button
            type="button"
            class="cursor-pointer self-start rounded-lg border border-primary px-4 py-2 text-sm font-semibold"
            @click="addPackage"
            >
            Kiszerelés hozzáadása
            </button>
        </div>

        <p v-if="serverError" class="text-sm text-destructive" role="alert">{{ serverError }}</p>

        <hr class="border-border" />

        <div class="flex items-center gap-3">
            <button
            type="submit"
            class="cursor-pointer rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="submitting"
            >
            Mentés
            </button>
            <button
            type="button"
            class="cursor-pointer rounded-lg border border-border px-6 py-3 text-sm font-semibold"
            :disabled="submitting"
            @click="open = false"
            >
            Mégse
            </button>
        </div>
        </form>
    </dialog>
</template>

<style scoped>
@reference "../../assets/main.css";

.field {
  @apply flex flex-col gap-1.5;
}

.field label {
  @apply text-xs font-semibold;
}

.field input,
.field select,
.field textarea {
  @apply w-full rounded-lg border border-border bg-card px-3.5 py-2.5 text-sm outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30;
}
</style>
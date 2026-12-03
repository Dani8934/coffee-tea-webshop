import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useCartStore = defineStore('cart', () => {
    const items = ref([]);

    const count = computed(() => {
        return items.value.reduce((sum, item) => sum + item.quantity, 0);
    });

    const subtotal = computed(() => {
        return items.value.reduce((sum, item) => sum + item.quantity * item.package.price, 0);
    });

    function addItem(product, pack, quantity = 1) {
        const limit = Math.min(pack.stock, 99);
        const existing = items.value.find((item) => item.package.id === pack.id);
        const newQuantity = (existing ? existing.quantity : 0) + quantity;

        if (newQuantity > limit) {
            return {
                ok: false,
                message: pack.stock === 0
                    ? 'Ez a kiszerelés jelenleg nincs készleten.'
                    : `Ebből a kiszerelésből legfeljebb ${limit} db lehet a kosárban.`
            };
        }

        if (existing) {
            existing.quantity = newQuantity;
        } else {
            items.value.push({
                id: pack.id,
                quantity: newQuantity,
                package: {
                    id: pack.id,
                    size: pack.size,
                    price: pack.price,
                    stock: pack.stock
                },
                product: {
                    id: product.id,
                    name: product.name,
                    image: product.image,
                    category: product.category
                }
            });
        }

        return { ok: true };
    }

    function setQuantity(itemId, quantity) {
        const item = items.value.find((i) => i.id === itemId);
        if (!item) return;

        const limit = Math.min(item.package.stock, 99);
        if (quantity < 1 || quantity > limit) return;

        item.quantity = quantity;
    }

    function removeItem(itemId) {
        items.value = items.value.filter((i) => i.id !== itemId);
    }

    function clear() {
        items.value = [];
    }

    return { items, count, subtotal, addItem, setQuantity, removeItem, clear }
}, {
    persist: {
        afterHydrate(ctx) {
            if (!Array.isArray(ctx.store.items)) {
                ctx.store.items = [];
                return;
            }
            ctx.store.items = ctx.store.items.filter(
                (item) => item && item.package && item.product
            );
        }
    }
})
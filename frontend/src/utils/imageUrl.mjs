export function getProductImageUrl(image) {
    if (!image) return ''
    if (image.startsWith('products/')) {
        return `${import.meta.env.VITE_BACKEND_URL}/storage/${image}`
    }
    return `/images/products/${image}`
}
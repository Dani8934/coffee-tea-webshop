export const formatPrice = (value) =>
  new Intl.NumberFormat('hu-HU', { useGrouping: 'always' }).format(value)
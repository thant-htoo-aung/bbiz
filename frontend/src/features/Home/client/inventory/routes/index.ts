export const INVENTORY_ROUTE = {
  path: 'inventory',
  name: 'inventory',
  component: () => import('../pages/InventoryPage.vue'),
  meta: { requiresAuth: true, title: 'Inventory' },
}

export default [INVENTORY_ROUTE]


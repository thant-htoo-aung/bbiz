export const INVENTORY_ROUTE = {
  path: 'inventory',
  name: 'inventory',
  component: () => import('../pages/InventoryPage.vue'),
  meta: { requiresAuth: true, title: 'Inventory' },
}

export const INVENTORY_ADD_ROUTE = {
  path: 'inventory/add',
  name: 'inventory-add',
  component: () => import('../pages/InventoryAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Item' },
}

export const INVENTORY_DETAIL_ROUTE = {
  path: 'inventory/:id',
  name: 'inventory-detail',
  component: () => import('../pages/InventoryDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Item Detail' },
}

export default [INVENTORY_ROUTE, INVENTORY_ADD_ROUTE, INVENTORY_DETAIL_ROUTE]

export const CUSTOMERS_ROUTE = {
  path: 'customers',
  name: 'customers',
  component: () => import('../pages/CustomerPage.vue'),
  meta: { requiresAuth: true, title: 'Customers', permission: 'customers' },
}

export const CUSTOMERS_ADD_ROUTE = {
  path: 'customers/add',
  name: 'customers-add',
  component: () => import('../pages/CustomerAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Customer', permission: 'customers' },
}

export const CUSTOMERS_DETAIL_ROUTE = {
  path: 'customers/:id',
  name: 'customers-detail',
  component: () => import('../pages/CustomerDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Customer Detail', permission: 'customers' },
}

export default [CUSTOMERS_ROUTE, CUSTOMERS_ADD_ROUTE, CUSTOMERS_DETAIL_ROUTE]

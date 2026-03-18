export const CUSTOMERS_ROUTE = {
  path: 'customers',
  name: 'customers',
  component: () => import('../pages/CustomerPage.vue'),
  meta: { requiresAuth: true, title: 'Customers' },
}

export default [CUSTOMERS_ROUTE]


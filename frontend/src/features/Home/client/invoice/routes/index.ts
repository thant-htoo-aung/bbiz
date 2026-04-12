export const INVOICES_ROUTE = {
  path: 'invoices',
  name: 'invoices',
  component: () => import('../pages/InvoicePage.vue'),
  meta: { requiresAuth: true, title: 'Invoices', permission: 'invoices' },
}

export const INVOICES_ADD_ROUTE = {
  path: 'invoices/add',
  name: 'invoices-add',
  component: () => import('../pages/InvoiceAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Invoice', permission: 'invoices' },
}

export const INVOICES_DETAIL_ROUTE = {
  path: 'invoices/:id',
  name: 'invoices-detail',
  component: () => import('../pages/InvoiceDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Invoice Detail', permission: 'invoices' },
}

export default [INVOICES_ROUTE, INVOICES_ADD_ROUTE, INVOICES_DETAIL_ROUTE]

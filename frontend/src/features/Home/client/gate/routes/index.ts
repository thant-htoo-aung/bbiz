export const GATES_ROUTE = {
  path: 'gates',
  name: 'gates',
  component: () => import('../pages/GatePage.vue'),
  meta: { requiresAuth: true, title: 'Gates', permission: 'gates' },
}

export const GATES_ADD_ROUTE = {
  path: 'gates/add',
  name: 'gates-add',
  component: () => import('../pages/GateAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Gate', permission: 'gates' },
}

export const GATES_DETAIL_ROUTE = {
  path: 'gates/:id',
  name: 'gates-detail',
  component: () => import('../pages/GateDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Gate Detail', permission: 'gates' },
}

export default [GATES_ROUTE, GATES_ADD_ROUTE, GATES_DETAIL_ROUTE]

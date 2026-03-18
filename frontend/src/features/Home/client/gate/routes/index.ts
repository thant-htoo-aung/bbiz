export const GATES_ROUTE = {
  path: 'gates',
  name: 'gates',
  component: () => import('../pages/GatePage.vue'),
  meta: { requiresAuth: true, title: 'Gates' },
}

export default [GATES_ROUTE]


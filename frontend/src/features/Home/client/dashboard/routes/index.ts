export const DASHBOARD_ROUTE = {
  path: '',
  name: 'dashboard',
  component: () => import('../pages/DashboardPage.vue'),
  meta: { requiresAuth: true, title: 'Dashboard' },
}

export default [DASHBOARD_ROUTE]


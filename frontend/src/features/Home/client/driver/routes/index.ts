export const DRIVERS_ROUTE = {
  path: 'drivers',
  name: 'drivers',
  component: () => import('../pages/DriverPage.vue'),
  meta: { requiresAuth: true, title: 'Drivers' },
}

export default [DRIVERS_ROUTE]


export const CARS_ROUTE = {
  path: 'cars',
  name: 'cars',
  component: () => import('../pages/CarPage.vue'),
  meta: { requiresAuth: true, title: 'Cars' },
}

export default [CARS_ROUTE]


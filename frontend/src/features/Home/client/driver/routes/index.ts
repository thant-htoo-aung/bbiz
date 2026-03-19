export const DRIVERS_ROUTE = {
  path: 'drivers',
  name: 'drivers',
  component: () => import('../pages/DriverPage.vue'),
  meta: { requiresAuth: true, title: 'Drivers' },
}

export const DRIVERS_ADD_ROUTE = {
  path: 'drivers/add',
  name: 'drivers-add',
  component: () => import('../pages/DriverAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Driver' },
}

export const DRIVERS_DETAIL_ROUTE = {
  path: 'drivers/:id',
  name: 'drivers-detail',
  component: () => import('../pages/DriverDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Driver Detail' },
}

export default [DRIVERS_ROUTE, DRIVERS_ADD_ROUTE, DRIVERS_DETAIL_ROUTE]

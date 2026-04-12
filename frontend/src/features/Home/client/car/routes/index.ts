export const CARS_ROUTE = {
  path: 'cars',
  name: 'cars',
  component: () => import('../pages/CarPage.vue'),
  meta: { requiresAuth: true, title: 'Cars', permission: 'cars' },
}

export const CARS_ADD_ROUTE = {
  path: 'cars/add',
  name: 'cars-add',
  component: () => import('../pages/CarAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Car', permission: 'cars' },
}

export const CARS_DETAIL_ROUTE = {
  path: 'cars/:id',
  name: 'cars-detail',
  component: () => import('../pages/CarDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Car Detail', permission: 'cars' },
}

export default [CARS_ROUTE, CARS_ADD_ROUTE, CARS_DETAIL_ROUTE]

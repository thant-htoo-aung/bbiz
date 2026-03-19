export const TRACKINGS_ROUTE = {
  path: 'trackings',
  name: 'trackings',
  component: () => import('../pages/TrackingPage.vue'),
  meta: { requiresAuth: true, title: 'Tracking' },
}

export const TRACKINGS_ADD_ROUTE = {
  path: 'trackings/add',
  name: 'trackings-add',
  component: () => import('../pages/TrackingAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add Tracking' },
}

export const TRACKINGS_DETAIL_ROUTE = {
  path: 'trackings/:id',
  name: 'trackings-detail',
  component: () => import('../pages/TrackingDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Tracking Detail' },
}

export default [TRACKINGS_ROUTE, TRACKINGS_ADD_ROUTE, TRACKINGS_DETAIL_ROUTE]

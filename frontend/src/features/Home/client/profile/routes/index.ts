export const PROFILE_ROUTE = {
  path: 'profile',
  name: 'profile',
  component: () => import('../pages/ProfilePage.vue'),
  meta: { requiresAuth: true, title: 'Profile' },
}

export default [PROFILE_ROUTE]


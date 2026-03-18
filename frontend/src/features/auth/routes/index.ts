export const LOGIN_ROUTE = {
  path: '/login',
  name: 'login',
  component: () => import('../pages/LoginPage.vue'),
  meta: { guest: true, title: 'Login' },
}

export default [LOGIN_ROUTE]


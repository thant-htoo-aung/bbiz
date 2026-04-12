export const COMPANY_USERS_ROUTE = {
  path: 'users',
  name: 'company-users',
  component: () => import('../pages/UserPage.vue'),
  meta: { requiresAuth: true, title: 'Users', companyAdminOnly: true, permission: 'users' },
}

export const COMPANY_USERS_ADD_ROUTE = {
  path: 'users/add',
  name: 'company-users-add',
  component: () => import('../pages/UserAddPage.vue'),
  meta: { requiresAuth: true, title: 'Add User', companyAdminOnly: true, permission: 'users' },
}

export const COMPANY_USERS_DETAIL_ROUTE = {
  path: 'users/:id',
  name: 'company-users-detail',
  component: () => import('../pages/UserDetailPage.vue'),
  meta: { requiresAuth: true, title: 'User Detail', companyAdminOnly: true, permission: 'users' },
}

export default [COMPANY_USERS_ROUTE, COMPANY_USERS_ADD_ROUTE, COMPANY_USERS_DETAIL_ROUTE]

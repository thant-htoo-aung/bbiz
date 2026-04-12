import HomeRouter from '@/features/Home/HomeRouter.vue'

export const ADMIN_PORTAL_ROUTE = {
  path: '/admin',
  component: HomeRouter,
  meta: { requiresAuth: true, adminOnly: true, title: 'Admin' },
  children: [
    {
      path: 'companies',
      name: 'admin-companies',
      component: () => import('@/features/Home/admin/company/pages/CompanyPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Companies' },
    },
    {
      path: 'companies/add',
      name: 'admin-companies-add',
      component: () => import('@/features/Home/admin/company/pages/CompanyAddPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Add Company' },
    },
    {
      path: 'companies/:id',
      name: 'admin-companies-detail',
      component: () => import('@/features/Home/admin/company/pages/CompanyDetailPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Company Detail' },
    },
    {
      path: 'users',
      name: 'admin-users',
      component: () => import('@/features/Home/admin/user/pages/UserPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Users' },
    },
    {
      path: 'users/add',
      name: 'admin-users-add',
      component: () => import('@/features/Home/admin/user/pages/UserAddPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Add User' },
    },
    {
      path: 'users/:id',
      name: 'admin-users-detail',
      component: () => import('@/features/Home/admin/user/pages/UserDetailPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'User Detail' },
    },
    {
      path: 'audit-logs',
      name: 'admin-audit-logs',
      component: () => import('@/features/Home/admin/auditLog/pages/AuditLogPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Audit Logs' },
    },
    {
      path: 'audit-logs/:id',
      name: 'admin-audit-logs-detail',
      component: () => import('@/features/Home/admin/auditLog/pages/AuditLogDetailPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Audit Log' },
    },
    {
      path: '',
      name: 'admin-dashboard',
      component: () => import('@/features/Home/admin/pages/AdminDashboardPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Admin Dashboard' },
    },
    {
      path: 'gates',
      name: 'admin-gates',
      component: () => import('@/features/Home/client/gate/pages/GatePage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Gates' },
    },
    {
      path: 'cars',
      name: 'admin-cars',
      component: () => import('@/features/Home/client/car/pages/CarPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Cars' },
    },
    {
      path: 'drivers',
      name: 'admin-drivers',
      component: () => import('@/features/Home/client/driver/pages/DriverPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Drivers' },
    },
    {
      path: 'customers',
      name: 'admin-customers',
      component: () => import('@/features/Home/client/customer/pages/CustomerPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Customers' },
    },
    {
      path: 'inventory',
      name: 'admin-inventory',
      component: () => import('@/features/Home/client/inventory/pages/InventoryPage.vue'),
      meta: { requiresAuth: true, adminOnly: true, title: 'Inventory' },
    },
  ],
}

export default [ADMIN_PORTAL_ROUTE]

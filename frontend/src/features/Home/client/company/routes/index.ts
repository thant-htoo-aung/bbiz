export const COMPANY_PROFILE_ROUTE = {
  path: 'company',
  name: 'company-profile',
  component: () => import('../pages/CompanyProfilePage.vue'),
  meta: { requiresAuth: true, title: 'Company Profile', permission: 'company' },
}

export default [COMPANY_PROFILE_ROUTE]

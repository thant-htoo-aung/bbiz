import HomeRouter from '../HomeRouter.vue'
import dashboardRoutes from '../client/dashboard/routes'
import gateRoutes from '../client/gate/routes'
import carRoutes from '../client/car/routes'
import driverRoutes from '../client/driver/routes'
import customerRoutes from '../client/customer/routes'
import inventoryRoutes from '../client/inventory/routes'
import invoiceRoutes from '../client/invoice/routes'
import trackingRoutes from '../client/tracking/routes'
import companyRoutes from '../client/company/routes'
import companyUserRoutes from '../client/companyUser/routes'
import auditLogRoutes from '../client/auditLog/routes'
import profileRoutes from '../client/profile/routes'
import adminRoutes from '../admin/routes'

export const HOME_ROUTE = {
  path: '/',
  component: HomeRouter,
  meta: { requiresAuth: true, systemUserOnly: true },
  children: [
    ...dashboardRoutes,
    ...gateRoutes,
    ...carRoutes,
    ...driverRoutes,
    ...customerRoutes,
    ...inventoryRoutes,
    ...invoiceRoutes,
    ...trackingRoutes,
    ...companyRoutes,
    ...companyUserRoutes,
    ...auditLogRoutes,
    ...profileRoutes,
  ],
}

export default [HOME_ROUTE, ...adminRoutes]

import HomeRouter from '../HomeRouter.vue'
import dashboardRoutes from '../client/dashboard/routes'
import gateRoutes from '../client/gate/routes'
import carRoutes from '../client/car/routes'
import driverRoutes from '../client/driver/routes'
import customerRoutes from '../client/customer/routes'
import inventoryRoutes from '../client/inventory/routes'
import profileRoutes from '../client/profile/routes'
import adminRoutes from '../admin/routes'

export const HOME_ROUTE = {
  path: '/',
  component: HomeRouter,
  meta: { requiresAuth: true },
  children: [
    ...dashboardRoutes,
    ...gateRoutes,
    ...carRoutes,
    ...driverRoutes,
    ...customerRoutes,
    ...inventoryRoutes,
    ...profileRoutes,
  ],
}

export default [HOME_ROUTE, ...adminRoutes]

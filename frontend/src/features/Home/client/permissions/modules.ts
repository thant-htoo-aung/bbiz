export type CompanyModuleKey =
  | 'dashboard'
  | 'invoices'
  | 'trackings'
  | 'company'
  | 'gates'
  | 'cars'
  | 'drivers'
  | 'customers'
  | 'inventory'
  | 'users'

export interface CompanyModuleOption {
  key: CompanyModuleKey
  label: string
}

export const COMPANY_MODULES: CompanyModuleOption[] = [
  { key: 'dashboard', label: 'Dashboard' },
  { key: 'invoices', label: 'Invoices' },
  { key: 'trackings', label: 'Tracking' },
  { key: 'company', label: 'Company' },
  { key: 'gates', label: 'Gates' },
  { key: 'cars', label: 'Cars' },
  { key: 'drivers', label: 'Drivers' },
  { key: 'customers', label: 'Customers' },
  { key: 'inventory', label: 'Inventory' },
  { key: 'users', label: 'Users' },
]

export function defaultModulesForCompanyRole(
  companyRole: 'owner' | 'admin' | 'staff' | null | undefined,
) {
  const base: CompanyModuleKey[] = [
    'dashboard',
    'invoices',
    'trackings',
    'company',
    'gates',
    'cars',
    'drivers',
    'customers',
    'inventory',
  ]

  if (companyRole === 'admin' || companyRole === 'owner') base.push('users')

  return base
}

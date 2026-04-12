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
  | 'audit_logs'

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
  { key: 'audit_logs', label: 'Audit History' },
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
    'audit_logs',
  ]

  if (companyRole === 'admin' || companyRole === 'owner') base.push('users')

  return base
}

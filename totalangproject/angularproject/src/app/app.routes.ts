
import { Routes } from '@angular/router';

export const routes: Routes = [
  { path: '', redirectTo: '/dashboard', pathMatch: 'full' },
  { 
    path: 'dashboard', 
    loadComponent: () => import('./components/dashboard/dashboard.component').then(m => m.DashboardComponent)
  },
  { 
    path: 'companies', 
    loadComponent: () => import('./components/company/company-list.component').then(m => m.CompanyListComponent)
  },
  { 
    path: 'companies/add', 
    loadComponent: () => import('./components/company/company-form.component').then(m => m.CompanyFormComponent)
  },
  { 
    path: 'companies/edit/:id', 
    loadComponent: () => import('./components/company/company-form.component').then(m => m.CompanyFormComponent)
  },
  { 
    path: 'departments', 
    loadComponent: () => import('./components/department/department-list.component').then(m => m.DepartmentListComponent)
  },
  { 
    path: 'departments/add', 
    loadComponent: () => import('./components/department/department-form.component').then(m => m.DepartmentFormComponent)
  },
  { 
    path: 'departments/edit/:id', 
    loadComponent: () => import('./components/department/department-form.component').then(m => m.DepartmentFormComponent)
  },
  { 
    path: 'employees', 
    loadComponent: () => import('./components/employee/employee-list.component').then(m => m.EmployeeListComponent)
  },
  { 
    path: 'employees/add', 
    loadComponent: () => import('./components/employee/employee-form.component').then(m => m.EmployeeFormComponent)
  },
  { 
    path: 'employees/edit/:id', 
    loadComponent: () => import('./components/employee/employee-form.component').then(m => m.EmployeeFormComponent)
  },
  { 
    path: 'leaves', 
    loadComponent: () => import('./components/leave/leave-list.component').then(m => m.LeaveListComponent)
  },
  { 
    path: 'leaves/add', 
    loadComponent: () => import('./components/leave/leave-form.component').then(m => m.LeaveFormComponent)
  },
  { 
    path: 'leaves/edit/:id', 
    loadComponent: () => import('./components/leave/leave-form.component').then(m => m.LeaveFormComponent)
  },
  { 
    path: 'leave-types', 
    loadComponent: () => import('./components/leave-type/leave-type-list.component').then(m => m.LeaveTypeListComponent)
  },
  { 
    path: 'leave-types/add', 
    loadComponent: () => import('./components/leave-type/leave-type-form.component').then(m => m.LeaveTypeFormComponent)
  },
  { 
    path: 'leave-types/edit/:id', 
    loadComponent: () => import('./components/leave-type/leave-type-form.component').then(m => m.LeaveTypeFormComponent)
  }
];

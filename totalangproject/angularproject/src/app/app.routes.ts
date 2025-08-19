import { Routes } from '@angular/router';
import { DashboardComponent } from './components/dashboard/dashboard.component';
import { CompanyListComponent } from './components/company/company-list.component';
import { CompanyFormComponent } from './components/company/company-form.component';
import { DepartmentListComponent } from './components/department/department-list.component';
import { DepartmentFormComponent } from './components/department/department-form.component';
import { EmployeeListComponent } from './components/employee/employee-list.component';
import { EmployeeFormComponent } from './components/employee/employee-form.component';
import { LeaveTypeListComponent } from './components/leave-type/leave-type-list.component';
import { LeaveTypeFormComponent } from './components/leave-type/leave-type-form.component';
import { LeaveListComponent } from './components/leave/leave-list.component';
import { LeaveFormComponent } from './components/leave/leave-form.component';
import { LoginComponent } from './components/auth/login.component';
import { ResetPasswordComponent } from './components/auth/reset-password.component';

export const routes: Routes = [
  { path: '', redirectTo: '/login', pathMatch: 'full' },
  { path: 'login', component: LoginComponent },
  { path: 'reset-password', component: ResetPasswordComponent },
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
  },
  {
    path: 'reports',
    loadComponent: () => import('./components/reports/reports.component').then(m => m.ReportsComponent)
  },
  {
    path: 'users',
    loadComponent: () => import('./components/users/users.component').then(m => m.UsersComponent)
  },
  {
    path: 'login',
    loadComponent: () => import('./components/auth/login.component').then(m => m.LoginComponent)
  },
  {
    path: 'reset-password',
    loadComponent: () => import('./components/auth/reset-password.component').then(m => m.ResetPasswordComponent)
  }
];
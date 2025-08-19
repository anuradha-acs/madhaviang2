import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Company } from '../models/company.model';
import { Department } from '../models/department.model';
import { Employee } from '../models/employee.model';
import { Leave } from '../models/leave.model';
import { LeaveType } from '../models/leave-type.model';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private baseUrl = 'Api';

  constructor(private http: HttpClient) { }

  // Authentication methods
  login(email: string, password: string): Observable<any> {
    return this.http.post(`${this.baseUrl}/auth.php?action=login`, { email, password });
  }

  logout(): Observable<any> {
    return this.http.get(`${this.baseUrl}/auth.php?action=logout`);
  }

  resetPassword(email: string): Observable<any> {
    return this.http.post(`${this.baseUrl}/auth.php?action=reset-password`, { email });
  }

  // Company methods
  getCompanies(): Observable<Company[]> {
    return this.http.get<Company[]>(`${this.baseUrl}/company.php`);
  }

  getCompany(id: number): Observable<Company> {
    return this.http.get<Company>(`${this.baseUrl}/company.php?id=${id}`);
  }

  createCompany(company: Company): Observable<any> {
    return this.http.post(`${this.baseUrl}/company.php`, company);
  }

  updateCompany(id: number, company: Company): Observable<any> {
    return this.http.put(`${this.baseUrl}/company.php?id=${id}`, company);
  }

  deleteCompany(id: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/company.php?id=${id}`);
  }

  // Department methods
  getDepartments(): Observable<Department[]> {
    return this.http.get<Department[]>(`${this.baseUrl}/department.php`);
  }

  getDepartment(id: number): Observable<Department> {
    return this.http.get<Department>(`${this.baseUrl}/department.php?id=${id}`);
  }

  createDepartment(department: Department): Observable<any> {
    return this.http.post(`${this.baseUrl}/department.php`, department);
  }

  updateDepartment(id: number, department: Department): Observable<any> {
    return this.http.put(`${this.baseUrl}/department.php?id=${id}`, department);
  }

  deleteDepartment(id: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/department.php?id=${id}`);
  }

  // Employee methods
  getEmployees(): Observable<Employee[]> {
    return this.http.get<Employee[]>(`${this.baseUrl}/employee.php`);
  }

  getEmployee(id: number): Observable<Employee> {
    return this.http.get<Employee>(`${this.baseUrl}/employee.php?id=${id}`);
  }

  createEmployee(employee: Employee): Observable<any> {
    return this.http.post(`${this.baseUrl}/employee.php`, employee);
  }

  updateEmployee(id: number, employee: Employee): Observable<any> {
    return this.http.put(`${this.baseUrl}/employee.php?id=${id}`, employee);
  }

  deleteEmployee(id: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/employee.php?id=${id}`);
  }

  // Leave Type methods
  getLeaveTypes(): Observable<LeaveType[]> {
    return this.http.get<LeaveType[]>(`${this.baseUrl}/leave-type.php`);
  }

  getLeaveType(id: number): Observable<LeaveType> {
    return this.http.get<LeaveType>(`${this.baseUrl}/leave-type.php?id=${id}`);
  }

  createLeaveType(leaveType: LeaveType): Observable<any> {
    return this.http.post(`${this.baseUrl}/leave-type.php`, leaveType);
  }

  updateLeaveType(id: number, leaveType: LeaveType): Observable<any> {
    return this.http.put(`${this.baseUrl}/leave-type.php?id=${id}`, leaveType);
  }

  deleteLeaveType(id: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/leave-type.php?id=${id}`);
  }

  // Leave methods
  getLeaves(): Observable<Leave[]> {
    return this.http.get<Leave[]>(`${this.baseUrl}/leave.php`);
  }

  getLeave(id: number): Observable<Leave> {
    return this.http.get<Leave>(`${this.baseUrl}/leave.php?id=${id}`);
  }

  createLeave(leave: Leave): Observable<any> {
    return this.http.post(`${this.baseUrl}/leave.php`, leave);
  }

  updateLeave(id: number, leave: Leave): Observable<any> {
    return this.http.put(`${this.baseUrl}/leave.php?id=${id}`, leave);
  }

  deleteLeave(id: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/leave.php?id=${id}`);
  }

  // Dashboard/Statistics methods
  getDashboardStats(): Observable<any> {
    return this.http.get(`${this.baseUrl}/dashboard.php`);
  }
}
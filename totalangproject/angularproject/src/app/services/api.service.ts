import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Company } from '../models/company.model';
import { Department } from '../models/department.model';
import { Employee } from '../models/employee.model';
import { LeaveType } from '../models/leave-type.model';
import { Leave } from '../models/leave.model';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = '/Api';

  private httpOptions = {
    headers: new HttpHeaders({
      'Content-Type': 'application/json'
    })
  };

  constructor(private http: HttpClient) { }

  // Company CRUD operations
  getCompanies(): Observable<Company[]> {
    return this.http.get<Company[]>(`${this.apiUrl}/company.php`);
  }

  getCompany(id: number): Observable<Company> {
    return this.http.get<Company>(`${this.apiUrl}/company.php?id=${id}`);
  }

  createCompany(company: Company): Observable<any> {
    return this.http.post(`${this.apiUrl}/company.php`, company, this.httpOptions);
  }

  updateCompany(id: number, company: Company): Observable<any> {
    return this.http.put(`${this.apiUrl}/company.php?id=${id}`, company, this.httpOptions);
  }

  deleteCompany(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/company.php?id=${id}`);
  }

  // Department CRUD operations
  getDepartments(): Observable<Department[]> {
    return this.http.get<Department[]>(`${this.apiUrl}/department.php`);
  }

  getDepartment(id: number): Observable<Department> {
    return this.http.get<Department>(`${this.apiUrl}/department.php?id=${id}`);
  }

  createDepartment(department: Department): Observable<any> {
    return this.http.post(`${this.apiUrl}/department.php`, department, this.httpOptions);
  }

  updateDepartment(id: number, department: Department): Observable<any> {
    return this.http.put(`${this.apiUrl}/department.php?id=${id}`, department, this.httpOptions);
  }

  deleteDepartment(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/department.php?id=${id}`);
  }

  // Employee CRUD operations
  getEmployees(): Observable<Employee[]> {
    return this.http.get<Employee[]>(`${this.apiUrl}/employee.php`);
  }

  getEmployee(id: number): Observable<Employee> {
    return this.http.get<Employee>(`${this.apiUrl}/employee.php?id=${id}`);
  }

  createEmployee(employee: Employee): Observable<any> {
    return this.http.post(`${this.apiUrl}/employee.php`, employee, this.httpOptions);
  }

  updateEmployee(id: number, employee: Employee): Observable<any> {
    return this.http.put(`${this.apiUrl}/employee.php?id=${id}`, employee, this.httpOptions);
  }

  deleteEmployee(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/employee.php?id=${id}`);
  }

  // LeaveType CRUD operations
  getLeaveTypes(): Observable<LeaveType[]> {
    return this.http.get<LeaveType[]>(`${this.apiUrl}/leavetype.php`);
  }

  getLeaveType(id: number): Observable<LeaveType> {
    return this.http.get<LeaveType>(`${this.apiUrl}/leavetype.php?id=${id}`);
  }

  createLeaveType(leaveType: LeaveType): Observable<any> {
    return this.http.post(`${this.apiUrl}/leavetype.php`, leaveType, this.httpOptions);
  }

  updateLeaveType(id: number, leaveType: LeaveType): Observable<any> {
    return this.http.put(`${this.apiUrl}/leavetype.php?id=${id}`, leaveType, this.httpOptions);
  }

  deleteLeaveType(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/leavetype.php?id=${id}`);
  }

  // Leave CRUD operations
  getLeaves(): Observable<Leave[]> {
    return this.http.get<Leave[]>(`${this.apiUrl}/leave.php`);
  }

  getLeave(id: number): Observable<Leave> {
    return this.http.get<Leave>(`${this.apiUrl}/leave.php?id=${id}`);
  }

  createLeave(leave: Leave): Observable<any> {
    return this.http.post(`${this.apiUrl}/leave.php`, leave, this.httpOptions);
  }

  updateLeave(id: number, leave: Leave): Observable<any> {
    return this.http.put(`${this.apiUrl}/leave.php?id=${id}`, leave, this.httpOptions);
  }

  deleteLeave(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/leave.php?id=${id}`);
  }

  approveLeave(id: number): Observable<any> {
    return this.http.post(`${this.apiUrl}/leave.php?id=${id}&action=approve`, null, this.httpOptions);
  }

  rejectLeave(id: number): Observable<any> {
    return this.http.post(`${this.apiUrl}/leave.php?id=${id}&action=reject`, null, this.httpOptions);
  }
}

import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Employee } from '../../models/employee.model';
import { Department } from '../../models/department.model';

@Component({
  selector: 'app-employee-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './employee-form.component.html',
  styleUrls: ['./employee-form.component.css']
})
export class EmployeeFormComponent implements OnInit {
  employee: Employee = {
    FNAME: '',
    MNAME: '',
    LNAME: '',
    POSITION: '',
    DEPARTMENTID: 0,
    CONTACTNO: '',
    DATEHIRED: '',
    ADDRESS: '',
    EMAIL: ''
  };
  departments: Department[] = [];
  isEdit = false;
  employeeId: number | null = null;

  constructor(
    private apiService: ApiService,
    private route: ActivatedRoute,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadDepartments();
    
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.isEdit = true;
      this.employeeId = +id;
      this.loadEmployee(this.employeeId);
    }
  }

  loadDepartments(): void {
    this.apiService.getDepartments().subscribe({
      next: (departments) => {
        this.departments = departments;
      },
      error: (error) => {
        console.error('Error loading departments:', error);
      }
    });
  }

  loadEmployee(id: number): void {
    this.apiService.getEmployee(id).subscribe({
      next: (employee) => {
        this.employee = employee;
      },
      error: (error) => {
        console.error('Error loading employee:', error);
      }
    });
  }

  onSubmit(): void {
    if (this.isEdit && this.employeeId) {
      this.apiService.updateEmployee(this.employeeId, this.employee).subscribe({
        next: (response) => {
          this.router.navigate(['/employees']);
        },
        error: (error) => {
          console.error('Error updating employee:', error);
        }
      });
    } else {
      this.apiService.createEmployee(this.employee).subscribe({
        next: (response) => {
          this.router.navigate(['/employees']);
        },
        error: (error) => {
          console.error('Error creating employee:', error);
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/employees']);
  }

  isFormValid(): boolean {
    return !!(this.employee.FNAME && this.employee.LNAME &&
              this.employee.POSITION && this.employee.DEPARTMENTID);
  }
}

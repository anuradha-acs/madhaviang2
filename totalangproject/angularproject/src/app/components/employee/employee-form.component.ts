
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, ActivatedRoute } from '@angular/router';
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
    LNAME: '',
    MNAME: '',
    ADDRESS: '',
    CONTACTNO: '',
    POSITION: '',
    DEPARTMENTID: 0,
    DATEHIRED: new Date().toISOString().split('T')[0]
  };
  
  departments: Department[] = [];
  isEditMode = false;
  employeeId: number | null = null;
  saving = false;

  constructor(
    private apiService: ApiService,
    private router: Router,
    private route: ActivatedRoute
  ) { }

  ngOnInit(): void {
    this.loadDepartments();
    
    this.route.params.subscribe(params => {
      if (params['id']) {
        this.isEditMode = true;
        this.employeeId = +params['id'];
        this.loadEmployee(this.employeeId);
      }
    });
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
        this.router.navigate(['/employees']);
      }
    });
  }

  onSubmit(): void {
    if (!this.isFormValid()) {
      return;
    }

    this.saving = true;

    const operation = this.isEditMode 
      ? this.apiService.updateEmployee(this.employeeId!, this.employee)
      : this.apiService.createEmployee(this.employee);

    operation.subscribe({
      next: (response) => {
        this.saving = false;
        this.router.navigate(['/employees']);
      },
      error: (error) => {
        console.error('Error saving employee:', error);
        this.saving = false;
      }
    });
  }

  onCancel(): void {
    this.router.navigate(['/employees']);
  }

  private isFormValid(): boolean {
    return !!(this.employee.FNAME && this.employee.LNAME && 
              this.employee.POSITION && this.employee.DEPARTMENTID);
  }
}

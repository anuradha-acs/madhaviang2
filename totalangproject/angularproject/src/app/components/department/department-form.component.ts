
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, ActivatedRoute } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Department } from '../../models/department.model';

@Component({
  selector: 'app-department-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './department-form.component.html',
  styleUrls: ['./department-form.component.css']
})
export class DepartmentFormComponent implements OnInit {
  department: Department = {
    DEPARTMENT: '',
    DEPARTMENTDESC: '',
    COMPANY: ''
  };
  companies: any[] = [];
  isEdit = false;
  departmentId?: number;
  isLoading = false;

  constructor(
    private apiService: ApiService,
    private router: Router,
    private route: ActivatedRoute
  ) {}

  ngOnInit(): void {
    this.loadCompanies();
    this.departmentId = this.route.snapshot.params['id'];
    if (this.departmentId) {
      this.isEdit = true;
      this.loadDepartment();
    }
  }

  loadCompanies(): void {
    this.apiService.getCompanies().subscribe({
      next: (companies) => {
        this.companies = companies;
      },
      error: (error) => {
        console.error('Error loading companies:', error);
      }
    });
  }

  loadDepartment(): void {
    if (this.departmentId) {
      this.apiService.getDepartment(this.departmentId).subscribe({
        next: (department) => {
          this.department = department;
        },
        error: (error) => {
          console.error('Error loading department:', error);
        }
      });
    }
  }

  onSubmit(): void {
    this.isLoading = true;
    
    if (this.isEdit && this.departmentId) {
      this.apiService.updateDepartment(this.departmentId, this.department).subscribe({
        next: (response) => {
          this.router.navigate(['/departments']);
        },
        error: (error) => {
          console.error('Error updating department:', error);
          this.isLoading = false;
        }
      });
    } else {
      this.apiService.createDepartment(this.department).subscribe({
        next: (response) => {
          this.router.navigate(['/departments']);
        },
        error: (error) => {
          console.error('Error creating department:', error);
          this.isLoading = false;
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/departments']);
  }
}


import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Department } from '../../models/department.model';
import { Company } from '../../models/company.model';

@Component({
  selector: 'app-department-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './department-form.component.html',
  styleUrls: ['./department-form.component.css']
})
export class DepartmentFormComponent implements OnInit {
  department: Department = {
    DEPARTMENT: '',
    COMPANYID: 0
  };
  companies: Company[] = [];
  isEdit = false;
  departmentId: number | null = null;

  constructor(
    private apiService: ApiService,
    private route: ActivatedRoute,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadCompanies();
    
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.isEdit = true;
      this.departmentId = +id;
      this.loadDepartment(this.departmentId);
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

  loadDepartment(id: number): void {
    this.apiService.getDepartment(id).subscribe({
      next: (department) => {
        this.department = department;
      },
      error: (error) => {
        console.error('Error loading department:', error);
      }
    });
  }

  onSubmit(): void {
    if (this.isEdit && this.departmentId) {
      this.apiService.updateDepartment(this.departmentId, this.department).subscribe({
        next: (response) => {
          this.router.navigate(['/departments']);
        },
        error: (error) => {
          console.error('Error updating department:', error);
        }
      });
    } else {
      this.apiService.createDepartment(this.department).subscribe({
        next: (response) => {
          this.router.navigate(['/departments']);
        },
        error: (error) => {
          console.error('Error creating department:', error);
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/departments']);
  }
}

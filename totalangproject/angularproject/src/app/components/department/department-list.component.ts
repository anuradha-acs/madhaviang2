
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Department } from '../../models/department.model';

@Component({
  selector: 'app-department-list',
  imports: [CommonModule, RouterModule],
  templateUrl: './department-list.component.html',
  styleUrls: ['./department-list.component.css']
})
export class DepartmentListComponent implements OnInit {
  departments: Department[] = [];
  deleting = false;

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadDepartments();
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

  deleteDepartment(id: number): void {
    if (confirm('Are you sure you want to delete this department?')) {
      this.deleting = true;
      this.apiService.deleteDepartment(id).subscribe({
        next: (response) => {
          this.loadDepartments();
          this.deleting = false;
        },
        error: (error) => {
          console.error('Error deleting department:', error);
          this.deleting = false;
        }
      });
    }
  }
}

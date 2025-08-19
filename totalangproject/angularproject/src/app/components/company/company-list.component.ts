
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Company } from '../../models/company.model';

@Component({
  selector: 'app-company-list',
  imports: [CommonModule, RouterModule],
  template: `
    <div class="company-list">
      <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Companies</h1>
        <a routerLink="/companies/add" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
          <i class="fas fa-plus fa-sm text-white-50"></i> Add New Company
        </a>
      </div>

      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Company List</h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Company Name</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr *ngFor="let company of companies">
                  <td>{{ company.COMPID }}</td>
                  <td>{{ company.COMPANY }}</td>
                  <td>
                    <a [routerLink]="['/companies/edit', company.COMPID]" 
                       class="btn btn-sm btn-primary mr-2">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <button (click)="deleteCompany(company.COMPID!)" 
                            class="btn btn-sm btn-danger"
                            [disabled]="deleting">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </td>
                </tr>
                <tr *ngIf="companies.length === 0">
                  <td colspan="3" class="text-center">No companies found</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  `,
  styles: [`
    .btn {
      margin: 2px;
    }
    
    .card {
      border-radius: 0.35rem;
    }
    
    .text-gray-800 {
      color: #5a5c69 !important;
    }
  `]
})
export class CompanyListComponent implements OnInit {
  companies: Company[] = [];
  deleting = false;

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadCompanies();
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

  deleteCompany(id: number): void {
    if (confirm('Are you sure you want to delete this company?')) {
      this.deleting = true;
      this.apiService.deleteCompany(id).subscribe({
        next: (response) => {
          this.loadCompanies();
          this.deleting = false;
        },
        error: (error) => {
          console.error('Error deleting company:', error);
          this.deleting = false;
        }
      });
    }
  }
}

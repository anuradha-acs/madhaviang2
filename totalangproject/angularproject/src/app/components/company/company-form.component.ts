
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, Router, ActivatedRoute } from '@angular/router';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { ApiService } from '../../services/api.service';
import { Company } from '../../models/company.model';

@Component({
  selector: 'app-company-form',
  imports: [CommonModule, RouterModule, ReactiveFormsModule],
  template: `
    <div class="company-form">
      <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ isEdit ? 'Edit' : 'Add' }} Company</h1>
        <a routerLink="/companies" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
          <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
        </a>
      </div>

      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Company Information</h6>
        </div>
        <div class="card-body">
          <form [formGroup]="companyForm" (ngSubmit)="onSubmit()">
            <div class="form-group">
              <label for="company">Company Name <span class="text-danger">*</span></label>
              <input type="text" 
                     class="form-control" 
                     id="company"
                     formControlName="COMPANY"
                     [class.is-invalid]="companyForm.get('COMPANY')?.invalid && companyForm.get('COMPANY')?.touched">
              <div *ngIf="companyForm.get('COMPANY')?.invalid && companyForm.get('COMPANY')?.touched" 
                   class="invalid-feedback">
                Company name is required
              </div>
            </div>

            <div class="form-group">
              <button type="submit" 
                      class="btn btn-primary mr-2"
                      [disabled]="companyForm.invalid || submitting">
                <i class="fas fa-save"></i> {{ submitting ? 'Saving...' : 'Save' }}
              </button>
              <a routerLink="/companies" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  `,
  styles: [`
    .card {
      border-radius: 0.35rem;
    }
    
    .text-gray-800 {
      color: #5a5c69 !important;
    }
    
    .text-danger {
      color: #e74a3b !important;
    }
  `]
})
export class CompanyFormComponent implements OnInit {
  companyForm: FormGroup;
  isEdit = false;
  companyId: number | null = null;
  submitting = false;

  constructor(
    private fb: FormBuilder,
    private router: Router,
    private route: ActivatedRoute,
    private apiService: ApiService
  ) {
    this.companyForm = this.fb.group({
      COMPANY: ['', Validators.required]
    });
  }

  ngOnInit(): void {
    this.route.params.subscribe(params => {
      if (params['id']) {
        this.isEdit = true;
        this.companyId = +params['id'];
        this.loadCompany();
      }
    });
  }

  loadCompany(): void {
    if (this.companyId) {
      this.apiService.getCompany(this.companyId).subscribe({
        next: (company) => {
          this.companyForm.patchValue(company);
        },
        error: (error) => {
          console.error('Error loading company:', error);
        }
      });
    }
  }

  onSubmit(): void {
    if (this.companyForm.valid) {
      this.submitting = true;
      const company: Company = this.companyForm.value;

      if (this.isEdit && this.companyId) {
        this.apiService.updateCompany(this.companyId, company).subscribe({
          next: (response) => {
            this.router.navigate(['/companies']);
          },
          error: (error) => {
            console.error('Error updating company:', error);
            this.submitting = false;
          }
        });
      } else {
        this.apiService.createCompany(company).subscribe({
          next: (response) => {
            this.router.navigate(['/companies']);
          },
          error: (error) => {
            console.error('Error creating company:', error);
            this.submitting = false;
          }
        });
      }
    }
  }
}

import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators } from '@angular/forms';
import { Router, ActivatedRoute, RouterModule } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Company } from '../../models/company.model';

@Component({
  selector: 'app-company-form',
  imports: [CommonModule, ReactiveFormsModule, RouterModule],
  templateUrl: './company-form.component.html',
  styleUrls: ['./company-form.component.css']
})
export class CompanyFormComponent implements OnInit {
  companyForm: FormGroup;
  isEdit = false;
  companyId: number | null = null;
  saving = false;

  constructor(
    private fb: FormBuilder,
    private apiService: ApiService,
    private router: Router,
    private route: ActivatedRoute
  ) {
    this.companyForm = this.fb.group({
      COMPANY: ['', Validators.required]
    });
  }

  ngOnInit(): void {
    this.companyId = this.route.snapshot.params['id'];
    this.isEdit = !!this.companyId;

    if (this.isEdit && this.companyId) {
      this.loadCompany(this.companyId);
    }
  }

  loadCompany(id: number): void {
    this.apiService.getCompany(id).subscribe({
      next: (company) => {
        this.companyForm.patchValue(company);
      },
      error: (error) => {
        console.error('Error loading company:', error);
      }
    });
  }

  onSubmit(): void {
    if (this.companyForm.valid) {
      this.saving = true;
      const formData = this.companyForm.value;

      if (this.isEdit && this.companyId) {
        this.apiService.updateCompany(this.companyId, formData).subscribe({
          next: (response) => {
            this.router.navigate(['/companies']);
          },
          error: (error) => {
            console.error('Error updating company:', error);
            this.saving = false;
          }
        });
      } else {
        this.apiService.createCompany(formData).subscribe({
          next: (response) => {
            this.router.navigate(['/companies']);
          },
          error: (error) => {
            console.error('Error creating company:', error);
            this.saving = false;
          }
        });
      }
    }
  }
}
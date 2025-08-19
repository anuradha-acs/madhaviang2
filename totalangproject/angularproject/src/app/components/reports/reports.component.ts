
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-reports',
  imports: [CommonModule, RouterModule, FormsModule],
  templateUrl: './reports.component.html',
  styleUrls: ['./reports.component.css']
})
export class ReportsComponent implements OnInit {
  reportType = 'employee';
  reportData: any[] = [];
  loading = false;
  dateFrom = '';
  dateTo = '';
  companyId = '';
  departmentId = '';
  companies: any[] = [];
  departments: any[] = [];

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadCompanies();
    this.loadDepartments();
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

  generateReport(): void {
    this.loading = true;
    const params = {
      type: this.reportType,
      dateFrom: this.dateFrom,
      dateTo: this.dateTo,
      companyId: this.companyId,
      departmentId: this.departmentId
    };

    this.apiService.generateReport(params).subscribe({
      next: (data) => {
        this.reportData = data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error generating report:', error);
        this.loading = false;
      }
    });
  }

  exportReport(): void {
    // Export functionality
    const dataStr = JSON.stringify(this.reportData, null, 2);
    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
    
    const exportFileDefaultName = `report_${this.reportType}_${new Date().toISOString().split('T')[0]}.json`;
    
    const linkElement = document.createElement('a');
    linkElement.setAttribute('href', dataUri);
    linkElement.setAttribute('download', exportFileDefaultName);
    linkElement.click();
  }
}

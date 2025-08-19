import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService } from '../../services/api.service';
import { RouterModule } from '@angular/router';

@Component({
  selector: 'app-dashboard',
  imports: [CommonModule, RouterModule],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.css']
})
export class DashboardComponent implements OnInit {
  totalCompanies = 0;
  totalDepartments = 0;
  totalEmployees = 0;
  pendingLeaves = 0;
  recentLeaves: any[] = [];

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadDashboardData();
  }

  loadDashboardData(): void {
    this.apiService.getCompanies().subscribe(companies => {
      this.totalCompanies = companies.length;
    });

    this.apiService.getDepartments().subscribe(departments => {
      this.totalDepartments = departments.length;
    });

    this.apiService.getEmployees().subscribe(employees => {
      this.totalEmployees = employees.length;
    });

    this.apiService.getLeaves().subscribe(leaves => {
      this.pendingLeaves = leaves.filter(leave => leave.LEAVESTATUS === 'PENDING').length;
      this.recentLeaves = leaves.slice(0, 5);
    });
  }
}
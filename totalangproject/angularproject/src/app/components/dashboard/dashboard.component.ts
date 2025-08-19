
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-dashboard',
  imports: [CommonModule],
  template: `
    <div class="dashboard">
      <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>
      
      <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Companies
                  </div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalCompanies }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-building fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Total Departments
                  </div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalDepartments }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-sitemap fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Total Employees
                  </div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalEmployees }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-users fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
          <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Pending Leaves
                  </div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ pendingLeaves }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-calendar fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-6">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Recent Leave Applications</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Employee</th>
                      <th>Leave Type</th>
                      <th>Status</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr *ngFor="let leave of recentLeaves">
                      <td>{{ leave.EMPLOYID }}</td>
                      <td>{{ leave.TYPEOFLEAVE }}</td>
                      <td>
                        <span class="badge" 
                              [ngClass]="{
                                'badge-warning': leave.LEAVESTATUS === 'PENDING',
                                'badge-success': leave.LEAVESTATUS === 'APPROVED',
                                'badge-danger': leave.LEAVESTATUS === 'REJECTED'
                              }">
                          {{ leave.LEAVESTATUS }}
                        </span>
                      </td>
                      <td>{{ leave.DATEPOSTED }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  `,
  styles: [`
    .card {
      border-radius: 0.35rem;
    }
    
    .border-left-primary {
      border-left: 0.25rem solid #4e73df !important;
    }
    
    .border-left-success {
      border-left: 0.25rem solid #1cc88a !important;
    }
    
    .border-left-info {
      border-left: 0.25rem solid #36b9cc !important;
    }
    
    .border-left-warning {
      border-left: 0.25rem solid #f6c23e !important;
    }
    
    .text-gray-800 {
      color: #5a5c69 !important;
    }
    
    .text-gray-300 {
      color: #dddfeb !important;
    }
    
    .badge-warning {
      background-color: #f6c23e;
    }
    
    .badge-success {
      background-color: #1cc88a;
    }
    
    .badge-danger {
      background-color: #e74a3b;
    }
  `]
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

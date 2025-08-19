
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, ActivatedRoute } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Leave } from '../../models/leave.model';

@Component({
  selector: 'app-leave-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './leave-form.component.html',
  styleUrls: ['./leave-form.component.css']
})
export class LeaveFormComponent implements OnInit {
  leave: Leave = {
    EMPID: 0,
    LEAVETYPE: '',
    STARTDATE: '',
    ENDDATE: '',
    REASON: '',
    STATUS: 'Pending'
  };
  employees: any[] = [];
  leaveTypes: any[] = [];
  isEdit = false;
  leaveId?: number;
  isLoading = false;

  constructor(
    private apiService: ApiService,
    private router: Router,
    private route: ActivatedRoute
  ) {}

  ngOnInit(): void {
    this.loadEmployees();
    this.loadLeaveTypes();
    this.leaveId = this.route.snapshot.params['id'];
    if (this.leaveId) {
      this.isEdit = true;
      this.loadLeave();
    }
  }

  loadEmployees(): void {
    this.apiService.getEmployees().subscribe({
      next: (employees) => {
        this.employees = employees;
      },
      error: (error) => {
        console.error('Error loading employees:', error);
      }
    });
  }

  loadLeaveTypes(): void {
    this.apiService.getLeaveTypes().subscribe({
      next: (leaveTypes) => {
        this.leaveTypes = leaveTypes;
      },
      error: (error) => {
        console.error('Error loading leave types:', error);
      }
    });
  }

  loadLeave(): void {
    if (this.leaveId) {
      this.apiService.getLeave(this.leaveId).subscribe({
        next: (leave) => {
          this.leave = leave;
        },
        error: (error) => {
          console.error('Error loading leave:', error);
        }
      });
    }
  }

  onSubmit(): void {
    this.isLoading = true;
    
    if (this.isEdit && this.leaveId) {
      this.apiService.updateLeave(this.leaveId, this.leave).subscribe({
        next: (response) => {
          this.router.navigate(['/leaves']);
        },
        error: (error) => {
          console.error('Error updating leave:', error);
          this.isLoading = false;
        }
      });
    } else {
      this.apiService.createLeave(this.leave).subscribe({
        next: (response) => {
          this.router.navigate(['/leaves']);
        },
        error: (error) => {
          console.error('Error creating leave:', error);
          this.isLoading = false;
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/leaves']);
  }
}


import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Leave } from '../../models/leave.model';
import { Employee } from '../../models/employee.model';
import { LeaveType } from '../../models/leave-type.model';

@Component({
  selector: 'app-leave-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './leave-form.component.html',
  styleUrls: ['./leave-form.component.css']
})
export class LeaveFormComponent implements OnInit {
  leave: Leave = {
    EMPID: 0,
    EMPLOYEEID: 0,
    LEAVETYPE: '',
    LEAVETYPEID: 0,
    STARTDATE: '',
    ENDDATE: '',
    REASON: '',
    STATUS: 'Pending'
  };
  employees: Employee[] = [];
  leaveTypes: LeaveType[] = [];
  isEdit = false;
  leaveId: number | null = null;

  constructor(
    private apiService: ApiService,
    private route: ActivatedRoute,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadEmployees();
    this.loadLeaveTypes();
    
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.isEdit = true;
      this.leaveId = +id;
      this.loadLeave(this.leaveId);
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

  loadLeave(id: number): void {
    this.apiService.getLeave(id).subscribe({
      next: (leave) => {
        this.leave = leave;
      },
      error: (error) => {
        console.error('Error loading leave:', error);
      }
    });
  }

  onSubmit(): void {
    if (this.isEdit && this.leaveId) {
      this.apiService.updateLeave(this.leaveId, this.leave).subscribe({
        next: (response) => {
          this.router.navigate(['/leaves']);
        },
        error: (error) => {
          console.error('Error updating leave:', error);
        }
      });
    } else {
      this.apiService.createLeave(this.leave).subscribe({
        next: (response) => {
          this.router.navigate(['/leaves']);
        },
        error: (error) => {
          console.error('Error creating leave:', error);
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/leaves']);
  }
}

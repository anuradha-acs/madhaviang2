
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { LeaveType } from '../../models/leave-type.model';

@Component({
  selector: 'app-leave-type-form',
  imports: [CommonModule, FormsModule],
  templateUrl: './leave-type-form.component.html',
  styleUrls: ['./leave-type-form.component.css']
})
export class LeaveTypeFormComponent implements OnInit {
  leaveType: LeaveType = {
    LEAVETYPE: '',
    LEAVEDETAILS: ''
  };
  isEdit = false;
  leaveTypeId: number | null = null;

  constructor(
    private apiService: ApiService,
    private route: ActivatedRoute,
    private router: Router
  ) { }

  ngOnInit(): void {
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.isEdit = true;
      this.leaveTypeId = +id;
      this.loadLeaveType(this.leaveTypeId);
    }
  }

  loadLeaveType(id: number): void {
    this.apiService.getLeaveType(id).subscribe({
      next: (leaveType) => {
        this.leaveType = leaveType;
      },
      error: (error) => {
        console.error('Error loading leave type:', error);
      }
    });
  }

  onSubmit(): void {
    if (this.isEdit && this.leaveTypeId) {
      this.apiService.updateLeaveType(this.leaveTypeId, this.leaveType).subscribe({
        next: (response) => {
          this.router.navigate(['/leave-types']);
        },
        error: (error) => {
          console.error('Error updating leave type:', error);
        }
      });
    } else {
      this.apiService.createLeaveType(this.leaveType).subscribe({
        next: (response) => {
          this.router.navigate(['/leave-types']);
        },
        error: (error) => {
          console.error('Error creating leave type:', error);
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/leave-types']);
  }
}

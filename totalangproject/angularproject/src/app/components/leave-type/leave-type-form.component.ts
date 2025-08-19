
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, ActivatedRoute } from '@angular/router';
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
  
  isEditMode = false;
  leaveTypeId: number | null = null;
  saving = false;

  constructor(
    private apiService: ApiService,
    private router: Router,
    private route: ActivatedRoute
  ) { }

  ngOnInit(): void {
    this.route.params.subscribe(params => {
      if (params['id']) {
        this.isEditMode = true;
        this.leaveTypeId = +params['id'];
        this.loadLeaveType(this.leaveTypeId);
      }
    });
  }

  loadLeaveType(id: number): void {
    this.apiService.getLeaveType(id).subscribe({
      next: (leaveType) => {
        this.leaveType = leaveType;
      },
      error: (error) => {
        console.error('Error loading leave type:', error);
        this.router.navigate(['/leave-types']);
      }
    });
  }

  onSubmit(): void {
    if (!this.isFormValid()) {
      return;
    }

    this.saving = true;

    const operation = this.isEditMode 
      ? this.apiService.updateLeaveType(this.leaveTypeId!, this.leaveType)
      : this.apiService.createLeaveType(this.leaveType);

    operation.subscribe({
      next: (response) => {
        this.saving = false;
        this.router.navigate(['/leave-types']);
      },
      error: (error) => {
        console.error('Error saving leave type:', error);
        this.saving = false;
      }
    });
  }

  onCancel(): void {
    this.router.navigate(['/leave-types']);
  }

  private isFormValid(): boolean {
    return !!(this.leaveType.LEAVETYPE);
  }
}

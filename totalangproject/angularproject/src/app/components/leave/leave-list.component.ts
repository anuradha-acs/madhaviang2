
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Leave } from '../../models/leave.model';

@Component({
  selector: 'app-leave-list',
  imports: [CommonModule, RouterModule],
  templateUrl: './leave-list.component.html',
  styleUrls: ['./leave-list.component.css']
})
export class LeaveListComponent implements OnInit {
  leaves: Leave[] = [];
  deleting = false;

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadLeaves();
  }

  loadLeaves(): void {
    this.apiService.getLeaves().subscribe({
      next: (leaves) => {
        this.leaves = leaves;
      },
      error: (error) => {
        console.error('Error loading leaves:', error);
      }
    });
  }

  deleteLeave(id: number): void {
    if (confirm('Are you sure you want to delete this leave application?')) {
      this.deleting = true;
      this.apiService.deleteLeave(id).subscribe({
        next: (response: any) => {
          this.loadLeaves();
          this.deleting = false;
        },
        error: (error: any) => {
          console.error('Error deleting leave:', error);
          this.deleting = false;
        }
      });
    }
  }

  approveLeave(id: number): void {
    if (confirm('Are you sure you want to approve this leave application?')) {
      // For now, we'll use the updateLeave method with approved status
      const updatedLeave: Leave = { LEAVESTATUS: 'Approved' };
      this.apiService.updateLeave(id, updatedLeave).subscribe({
        next: (response: any) => {
          this.loadLeaves();
        },
        error: (error: any) => {
          console.error('Error approving leave:', error);
        }
      });
    }
  }

  rejectLeave(id: number): void {
    if (confirm('Are you sure you want to reject this leave application?')) {
      // For now, we'll use the updateLeave method with rejected status
      const updatedLeave: Leave = { LEAVESTATUS: 'Rejected' };
      this.apiService.updateLeave(id, updatedLeave).subscribe({
        next: (response: any) => {
          this.loadLeaves();
        },
        error: (error: any) => {
          console.error('Error rejecting leave:', error);
        }
      });
    }
  }
}


import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { LeaveType } from '../../models/leave-type.model';

@Component({
  selector: 'app-leave-type-list',
  imports: [CommonModule, RouterModule],
  templateUrl: './leave-type-list.component.html',
  styleUrls: ['./leave-type-list.component.css']
})
export class LeaveTypeListComponent implements OnInit {
  leaveTypes: LeaveType[] = [];
  deleting = false;

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadLeaveTypes();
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

  deleteLeaveType(id: number): void {
    if (confirm('Are you sure you want to delete this leave type?')) {
      this.deleting = true;
      this.apiService.deleteLeaveType(id).subscribe({
        next: (response) => {
          this.loadLeaveTypes();
          this.deleting = false;
        },
        error: (error) => {
          console.error('Error deleting leave type:', error);
          this.deleting = false;
        }
      });
    }
  }
}

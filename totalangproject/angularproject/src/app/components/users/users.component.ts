
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-users',
  imports: [CommonModule, RouterModule, FormsModule],
  templateUrl: './users.component.html',
  styleUrls: ['./users.component.css']
})
export class UsersComponent implements OnInit {
  users: any[] = [];
  loading = false;
  editingUser: any = null;
  newUser = {
    username: '',
    password: '',
    email: '',
    role: 'user',
    status: 'active'
  };

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadUsers();
  }

  loadUsers(): void {
    this.loading = true;
    this.apiService.getUsers().subscribe({
      next: (users) => {
        this.users = users;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading users:', error);
        this.loading = false;
      }
    });
  }

  createUser(): void {
    this.apiService.createUser(this.newUser).subscribe({
      next: (response) => {
        this.loadUsers();
        this.resetForm();
      },
      error: (error) => {
        console.error('Error creating user:', error);
      }
    });
  }

  editUser(user: any): void {
    this.editingUser = { ...user };
  }

  updateUser(): void {
    this.apiService.updateUser(this.editingUser.id, this.editingUser).subscribe({
      next: (response) => {
        this.loadUsers();
        this.editingUser = null;
      },
      error: (error) => {
        console.error('Error updating user:', error);
      }
    });
  }

  deleteUser(id: number): void {
    if (confirm('Are you sure you want to delete this user?')) {
      this.apiService.deleteUser(id).subscribe({
        next: (response) => {
          this.loadUsers();
        },
        error: (error) => {
          console.error('Error deleting user:', error);
        }
      });
    }
  }

  resetForm(): void {
    this.newUser = {
      username: '',
      password: '',
      email: '',
      role: 'user',
      status: 'active'
    };
  }

  cancelEdit(): void {
    this.editingUser = null;
  }
}

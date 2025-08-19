
import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-reset-password',
  imports: [CommonModule, FormsModule],
  templateUrl: './reset-password.component.html',
  styleUrls: ['./reset-password.component.css']
})
export class ResetPasswordComponent {
  email = '';
  isLoading = false;
  message = '';
  messageType = '';

  constructor(
    private apiService: ApiService,
    private router: Router
  ) {}

  onReset(): void {
    if (!this.email) {
      this.message = 'Please enter your email address';
      this.messageType = 'error';
      return;
    }

    this.isLoading = true;
    this.message = '';

    this.apiService.resetPassword(this.email).subscribe({
      next: (response) => {
        this.message = response.message || 'Password reset instructions sent to your email';
        this.messageType = 'success';
        this.isLoading = false;
      },
      error: (error) => {
        this.message = 'Failed to send reset instructions';
        this.messageType = 'error';
        this.isLoading = false;
      }
    });
  }

  goToLogin(): void {
    this.router.navigate(['/login']);
  }
}

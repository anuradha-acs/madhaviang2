
import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-login',
  imports: [CommonModule, FormsModule],
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.css']
})
export class LoginComponent {
  user_email = '';
  user_pass = '';
  isLoading = false;
  errorMessage = '';

  constructor(
    private apiService: ApiService,
    private router: Router
  ) {}

  onLogin(): void {
    if (!this.user_email || !this.user_pass) {
      this.errorMessage = 'Invalid Username and Password!';
      return;
    }

    this.isLoading = true;
    this.errorMessage = '';

    this.apiService.login(this.user_email, this.user_pass).subscribe({
      next: (response) => {
        if (response.success) {
          localStorage.setItem('user', JSON.stringify(response.user));
          this.router.navigate(['/dashboard']);
        } else {
          this.errorMessage = response.message || 'Login failed';
        }
        this.isLoading = false;
      },
      error: (error) => {
        this.errorMessage = 'Account does not exist! Contact Administrator.';
        this.isLoading = false;
      }
    });
  }

  goToReset(): void {
    this.router.navigate(['/reset-password']);
  }
}

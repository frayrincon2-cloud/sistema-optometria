import { Component } from '@angular/core';
import { AuthService } from '../services/auth.service';
import { Router } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { CommonModule } from '@angular/common';
import { RouterLink } from '@angular/router';

@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.scss'],
  standalone: true,
  imports: [CommonModule, FormsModule, RouterLink]
})
export class LoginComponent {
  credentials = {
    email: '',
    password: ''
  };
  showPassword = false;
  mensaje = '';
  enviando = false;

  constructor(
    private authService: AuthService,
    private router: Router
  ) {}

  onSubmit() {
    this.enviando = true;
    this.authService.login(this.credentials.email, this.credentials.password).subscribe({
      next: (response) => {
        this.mensaje = 'Inicio de sesión exitoso';
        console.log('Login exitoso', response);
        this.router.navigate(['/dashboard']);
        this.enviando = false;
      },
      error: (error) => {
        this.mensaje = error.error?.message || 'Error al iniciar sesión';
        console.error('Error en el login', error);
        this.enviando = false;
      }
    });
  }

  togglePassword() {
    this.showPassword = !this.showPassword;
  }
}

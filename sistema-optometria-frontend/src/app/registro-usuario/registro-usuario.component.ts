import { Component } from '@angular/core';
import { UsuarioService } from '../services/usuario.service';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { RouterLink, Router } from '@angular/router';

@Component({
  selector: 'app-registro-usuario',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterLink],
  templateUrl: './registro-usuario.component.html',
  styleUrls: ['./registro-usuario.component.scss']
})
export class RegistroUsuarioComponent {
  usuario = {
    nombre: '',
    email: '',
    telefono: '',
    password: ''
  };
  mensaje = '';
  showPassword = false;
  enviando = false;

  constructor(
    private usuarioService: UsuarioService,
    private router: Router
  ) {}

  togglePassword() {
    this.showPassword = !this.showPassword;
  }

  registrarUsuario() {
    this.enviando = true;
    this.mensaje = '';
    console.log('Enviando datos:', this.usuario); // Para debugging

    this.usuarioService.registrarUsuario(this.usuario).subscribe({
      next: (res) => {
        console.log('Respuesta exitosa:', res); // Para debugging
        this.mensaje = res.mensaje;
        this.enviando = false;
        
        if (!res.error) {
          // Mostrar mensaje de éxito por 2 segundos antes de redirigir
          this.mensaje = 'Registro exitoso! Redirigiendo al login...';
          setTimeout(() => {
            this.router.navigate(['/login']);
          }, 2000);
        }
      },
      error: (err) => {
        console.error('Error en el registro:', err); // Para debugging
        this.mensaje = err.error?.error || 'Error al registrar el usuario';
        this.enviando = false;
      }
    });
  }
}

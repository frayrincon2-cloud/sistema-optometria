import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink, Router } from '@angular/router';
import { AuthService } from '../services/auth.service';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, RouterLink],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss']
})
export class DashboardComponent implements OnInit {
  nombreUsuario: string = '';
  menuItems = [
    {
      title: 'Agenda',
      icon: 'fa-regular fa-calendar-alt',
      description: 'Gestionar citas y horarios',
      route: '/agenda',
      color: '#00b4d8'
    },
    {
      title: 'Pacientes',
      icon: 'fa-regular fa-user',
      description: 'Registro y gestión de pacientes',
      route: '/pacientes',
      color: '#0077be'
    },
    {
      title: 'Historia Clínica',
      icon: 'fa-regular fa-file-medical',
      description: 'Historial médico de pacientes',
      route: '/historias',
      color: '#00d8a7'
    },
    {
      title: 'Exámenes',
      icon: 'fa-regular fa-eye',
      description: 'Realizar y consultar exámenes',
      route: '/examenes',
      color: '#be0077'
    },
    {
      title: 'Diagnósticos',
      icon: 'fa-regular fa-stethoscope',
      description: 'Gestión de diagnósticos',
      route: '/diagnosticos',
      color: '#d8b400'
    },
    {
      title: 'Reportes',
      icon: 'fa-regular fa-chart-bar',
      description: 'Estadísticas y reportes',
      route: '/reportes',
      color: '#7700be'
    }
  ];

  constructor(
    private router: Router,
    private authService: AuthService
  ) {}

  ngOnInit() {
    const userData = localStorage.getItem('usuario');
    if (userData) {
      const usuario = JSON.parse(userData);
      this.nombreUsuario = usuario.nombre || 'Usuario';
    }
  }

  cerrarSesion() {
    this.authService.logout();
    this.router.navigate(['/login']);
  }

  navegarA(ruta: string) {
    this.router.navigate([ruta]);
  }

  getCurrentTime(): string {
    const now = new Date();
    const hours = now.getHours();
    let greeting = '';
    
    if (hours < 12) {
      greeting = 'Buenos días';
    } else if (hours < 18) {
      greeting = 'Buenas tardes';
    } else {
      greeting = 'Buenas noches';
    }
    
    return greeting;
  }
}
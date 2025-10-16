import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class UsuarioService {
  private apiUrl = 'http://localhost/sistema-optometria/controllers/registro_usuario.php';

  constructor(private http: HttpClient) {}

  registrarUsuario(usuario: any): Observable<any> {
    const headers = { 'Content-Type': 'application/json' };
    return this.http.post<any>(this.apiUrl, usuario, { headers });
  }
}

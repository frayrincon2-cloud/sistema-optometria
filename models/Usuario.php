<?php
// filepath: c:\xampp\htdocs\sistema-optometria\models\Usuario.php
class Usuario {
    public $id;
    public $nombre;
    public $email;
    public $telefono;
    public $password;

    public function __construct($nombre, $email, $telefono, $password) {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
}
?>

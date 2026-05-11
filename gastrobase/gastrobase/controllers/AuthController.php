<?php
require_once __DIR__ . '/../models/Administrador.php';
require_once __DIR__ . '/../models/Alumno.php';

class AuthController {
    
    public function login($usuario, $contrasena) {
        // 1. Verificar si es Administrador
        $adminModel = new Administrador();
        $admin = $adminModel->findByUsuario($usuario);
        
        if ($admin) {
            if ($contrasena == $admin['Credenciales']) {
                session_start();
                $_SESSION['id_admin'] = $admin['ID_Admin'];
                return ['success' => true, 'rol' => 'admin'];
            }
            return ['success' => false, 'error' => 'Contraseña de administrador incorrecta.'];
        }

        // 2. Verificar si es Alumno
        $alumnoModel = new Alumno();
        $alumno = $alumnoModel->findByUsuario($usuario);

        if ($alumno) {
            if ($contrasena == $alumno['Credenciales']) {
                session_start();
                $_SESSION['id_alumno'] = $alumno['ID_Alumno'];
                return ['success' => true, 'rol' => 'alumno'];
            }
            return ['success' => false, 'error' => 'Contraseña de alumno incorrecta.'];
        }

        return ['success' => false, 'error' => 'El usuario ingresado no existe.'];
    }

    public function register($data) {
        $id = $data['num_control'];
        $nombre = $data['nombre'];
        $ap_paterno = $data['ap_paterno'];
        $ap_materno = $data['ap_materno'];
        $semestre = (int)$data['semestre'];
        $grupo = $data['grupo'];
        $usuario = $data['nuevo_usuario'];
        $pass = $data['nueva_contrasena'];

        if (empty($id) || empty($nombre) || empty($ap_paterno) || empty($usuario) || empty($pass)) {
            return ['success' => false, 'error' => 'Por favor, llena todos los campos.'];
        }

        $alumnoModel = new Alumno();
        $result = $alumnoModel->create($id, $nombre, $ap_paterno, $ap_materno, $semestre, $grupo, $usuario, $pass);

        if ($result === true) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'Error al registrar: ' . $result];
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
    }
}
?>

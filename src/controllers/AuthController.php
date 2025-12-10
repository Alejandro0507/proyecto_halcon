<?php
/**
 * Controlador de Autenticación - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja login, registro y logout
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/sesion.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Procesar login
     */
    public function login($email, $password) {
        // Validar campos vacíos
        if (empty($email) || empty($password)) {
            return ['exito' => false, 'mensaje' => 'Todos los campos son obligatorios'];
        }

        // Validar formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['exito' => false, 'mensaje' => 'El formato del email no es válido'];
        }

        // Verificar credenciales
        $usuario = $this->usuarioModel->verificarCredenciales($email, $password);

        if ($usuario) {
            iniciarSesion($usuario);
            return [
                'exito' => true, 
                'mensaje' => 'Bienvenido ' . $usuario['nombre'],
                'rol' => $usuario['rol']
            ];
        }

        return ['exito' => false, 'mensaje' => 'Email o contraseña incorrectos'];
    }

    /**
     * Procesar registro
     */
    public function registro($datos) {
        // Validar campos obligatorios
        $camposRequeridos = ['email', 'password', 'confirmar_password', 'nombre', 'apellidos', 'rol'];
        foreach ($camposRequeridos as $campo) {
            if (empty($datos[$campo])) {
                return ['exito' => false, 'mensaje' => 'Todos los campos son obligatorios'];
            }
        }

        // Validar formato de email
        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            return ['exito' => false, 'mensaje' => 'El formato del email no es válido'];
        }

        // Validar que las contraseñas coincidan
        if ($datos['password'] !== $datos['confirmar_password']) {
            return ['exito' => false, 'mensaje' => 'Las contraseñas no coinciden'];
        }

        // Validar longitud de contraseña
        if (strlen($datos['password']) < 6) {
            return ['exito' => false, 'mensaje' => 'La contraseña debe tener al menos 6 caracteres'];
        }

        // Validar rol válido
        if (!in_array($datos['rol'], ['docente', 'alumno'])) {
            return ['exito' => false, 'mensaje' => 'Rol no válido'];
        }

        // Verificar si el email ya existe
        if ($this->usuarioModel->emailExiste($datos['email'])) {
            return ['exito' => false, 'mensaje' => 'Este email ya está registrado'];
        }

        // Crear usuario
        $idUsuario = $this->usuarioModel->crear($datos);

        if ($idUsuario) {
            return ['exito' => true, 'mensaje' => 'Registro exitoso. Ahora puedes iniciar sesión'];
        }

        return ['exito' => false, 'mensaje' => 'Error al crear el usuario. Intenta de nuevo'];
    }

    /**
     * Procesar logout
     */
    public function logout() {
        cerrarSesion();
        return ['exito' => true, 'mensaje' => 'Sesión cerrada correctamente'];
    }
}

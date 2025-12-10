<?php
/**
 * Vista de Registro - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */
$titulo = 'Registro - Alerta Halcón';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="/alerta halcon/alerta halcon/public/css/styles.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <span class="auth-logo">🦅</span>
                <h1>Crear Cuenta</h1>
                <p>Únete a Alerta Halcón</p>
            </div>
            
            <?php if (isset($error)): ?>
            <div class="alerta alerta-error">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form action="/alerta halcon/alerta halcon/public/registro.php" method="POST" class="auth-form">
                <div class="form-row">
                    <div class="form-grupo">
                        <label for="nombre">Nombre</label>
                        <input 
                            type="text" 
                            id="nombre" 
                            name="nombre" 
                            placeholder="Tu nombre"
                            value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-grupo">
                        <label for="apellidos">Apellidos</label>
                        <input 
                            type="text" 
                            id="apellidos" 
                            name="apellidos" 
                            placeholder="Tus apellidos"
                            value="<?php echo htmlspecialchars($_POST['apellidos'] ?? ''); ?>"
                            required
                        >
                    </div>
                </div>
                
                <div class="form-grupo">
                    <label for="email">Correo Electrónico</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="tu@email.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-grupo">
                    <label for="rol">Tipo de Usuario</label>
                    <select id="rol" name="rol" required>
                        <option value="">Selecciona tu rol</option>
                        <option value="docente" <?php echo (($_POST['rol'] ?? '') === 'docente') ? 'selected' : ''; ?>>Docente</option>
                        <option value="alumno" <?php echo (($_POST['rol'] ?? '') === 'alumno') ? 'selected' : ''; ?>>Alumno</option>
                    </select>
                </div>
                
                <div class="form-grupo">
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Mínimo 6 caracteres"
                        required
                        minlength="6"
                    >
                </div>
                
                <div class="form-grupo">
                    <label for="confirmar_password">Confirmar Contraseña</label>
                    <input 
                        type="password" 
                        id="confirmar_password" 
                        name="confirmar_password" 
                        placeholder="Repite tu contraseña"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primario btn-block">
                    Crear Cuenta
                </button>
            </form>
            
            <div class="auth-footer">
                <p>¿Ya tienes cuenta? <a href="/alerta halcon/alerta halcon/public/login.php">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</body>
</html>

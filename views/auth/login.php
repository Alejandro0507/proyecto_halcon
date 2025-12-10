<?php
/**
 * Vista de Login - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */
$titulo = 'Iniciar Sesión - Alerta Halcón';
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
                <h1>Alerta Halcón</h1>
                <p>Sistema de Gestión Académica</p>
            </div>
            
            <?php if (isset($error)): ?>
            <div class="alerta alerta-error">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($exito)): ?>
            <div class="alerta alerta-exito">
                <?php echo $exito; ?>
            </div>
            <?php endif; ?>
            
            <form action="/alerta halcon/alerta halcon/public/login.php" method="POST" class="auth-form">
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
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primario btn-block">
                    Iniciar Sesión
                </button>
            </form>
            
            <div class="auth-footer">
                <p>¿No tienes cuenta? <a href="/alerta halcon/alerta halcon/public/registro.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>

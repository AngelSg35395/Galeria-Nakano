<?php
session_start();
require_once 'config.php';

// check admin registration
function verifyAdminLogin($username, $password, $securityKey) {
    $conn = getConnection();
    
    $sql = "SELECT * FROM administradores WHERE username = ? AND password = ? AND security_key = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $username, $password, $securityKey);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    closeConnection($conn);
    return $admin;
}

// handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin-login.php');
    exit;
}

// handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $securityKey = $_POST['security_key'] ?? '';
    
    $admin = verifyAdminLogin($username, $password, $securityKey);
    
    if ($admin) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_id'] = $admin['id_admin'];
        $_SESSION['admin_username'] = $admin['username'];
        
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Credenciales incorrectas';
    }
}

// check if already logged in
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']) {
    header('Location: admin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Galería Nakano</title>
    <link rel="shortcut icon" href="./resources/icon.webp" type="image/x-icon">
    <meta name="description" content="Panel de administración de galería Nakano">
    <!-- Imports -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-green-50 min-h-screen flex items-center justify-center p-4" aria-label="Página de inicio de sesión del panel de administración">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md mx-4" aria-label="Contenedor del formulario de inicio de sesión de administrador">
        <div class="text-center mb-8" aria-label="Encabezado de login">
            <img src="./resources/icon.webp" draggable="false" alt="Miku Nakano" class="w-16 h-16 rounded-full mx-auto mb-4 select-none" aria-label="Icono Galería Nakano">
            <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent font-agdasima select-none" aria-label="Título del panel de administración">
                Panel de Administración
            </h1>
            <p class="text-gray-600 mt-2 select-none" aria-label="Descripción de la galería">Galería Nakano</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" aria-live="assertive" role="alert" aria-label="Mensaje de error">
                <div class="flex items-center select-none gap-2">
                    <box-icon name="error-circle" class="fill-red-700" aria-label="Ícono de error"></box-icon>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-6" aria-label="Formulario de inicio de sesión para administradores">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2 select-none" aria-label="Usuario">Usuario <span class="text-red-500">*</span></label>
                <input id="username" type="text" inputmode="text" name="username" placeholder="Ingresa tu usuario" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none" aria-label="Campo para ingresar nombre de usuario">
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2 select-none" aria-label="Contraseña">Contraseña <span class="text-red-500">*</span></label>
                <input id="password" type="password" inputmode="text" name="password" placeholder="Ingresa tu contraseña" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none" aria-label="Campo para ingresar contraseña">
            </div>
            
            <div>
                <label for="security_key" class="block text-sm font-medium text-gray-700 mb-2 select-none" aria-label="Clave de seguridad">Clave de Seguridad <span class="text-red-500">*</span></label>
                <input id="security_key" type="text" inputmode="text" name="security_key" placeholder="Clave de 8 caracteres" required maxlength="8" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none" aria-label="Campo para ingresar clave de seguridad de 8 caracteres">
            </div>
            
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-green-600 text-white py-3 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center justify-center space-x-2 select-none cursor-pointer" aria-label="Botón para iniciar sesión">
                <box-icon name="log-in" class="fill-white" aria-label="Ícono de inicio de sesión"></box-icon>
                <span class="select-none">Iniciar Sesión</span>
            </button>
        </form>
        
        <div class="mt-6 text-center" aria-label="Enlace de regreso a la galería">
            <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors select-none hover:underline hover:text-gray-800" aria-label="Volver a la galería">
                Volver a la galería
            </a>
        </div>
    </div>
</body>
</html>

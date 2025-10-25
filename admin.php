<?php
session_start();
require_once 'config.php';

// check if logged in
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
    header('Location: admin-login.php');
    exit;
}

// get images from the admin panel
function getAllImagesForAdmin($category = null, $search = null) {
    $conn = getConnection();
    
    $sql = "SELECT * FROM imagenes";
    $params = [];
    $conditions = [];

    if ($category === '+18') {
        $conditions[] = "allPublic = ?";
        $params[] = 0;
    }
    
    if ($category && $category !== 'all' && $category !== '+18') {
        $conditions[] = "category = ?";
        $params[] = $category;
    }
    
    if ($search) {
        $conditions[] = "(username LIKE ? OR descripcion LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY pub_date DESC";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $images = [];
    while ($row = $result->fetch_assoc()) {
        $images[] = $row;
    }
    
    closeConnection($conn);
    return $images;
}

// handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $descripcion = $_POST['descripcion'] ?? '';
        $category = $_POST['category'] ?? '';
        $allPublic = isset($_POST['adult_content']) ? 0 : 1;

        if (!empty(trim($descripcion)) && strlen($descripcion) <= 500) {
            $conn = getConnection();
            $sql = "UPDATE imagenes SET descripcion = ?, category = ?, allPublic = ? WHERE id_image = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssii', $descripcion, $category, $allPublic, $id);

            if ($stmt->execute()) {
                $success = 'Imagen actualizada exitosamente';
            } else {
                $error = 'Error al actualizar la imagen';
            }

            closeConnection($conn);
        } else {
            $error = 'La descripción no puede estar vacía o exceder los 500 caracteres';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        
        // Get file path
        $conn = getConnection();
        $sql = "SELECT path FROM imagenes WHERE id_image = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row) {
            // Delete from database
            $sql = "DELETE FROM imagenes WHERE id_image = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $id);
            
            if ($stmt->execute()) {
                // Delete file in the physical path
                $filePath = '.' . $row['path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $success = 'Imagen eliminada exitosamente';
            } else {
                $error = 'Error al eliminar la imagen';
            }
        } else {
            $error = 'Imagen no encontrada';
        }
        
        closeConnection($conn);
    }
}

// get parameters for filtering
$category = $_GET['category'] ?? 'all';
$search = $_GET['search'] ?? '';

// get images
$images = getAllImagesForAdmin($category, $search);

// stats
$totalImages = count($images);
$animeCount = count(array_filter($images, fn($img) => $img['category'] === 'anime'));
$mangaCount = count(array_filter($images, fn($img) => $img['category'] === 'manga'));
$CommunityCount = count(array_filter($images, fn($img) => $img['category'] === 'comunity'));
$adultCount = count(array_filter($images, fn($img) => $img['allPublic'] == 0));
$totalLikes = array_sum(array_column($images, 'likes'));
?>

<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Galería Nakano</title>
    <link rel="shortcut icon" href="./resources/icon.webp" type="image/x-icon">
    <meta name="description" content="Panel de administración de galería Nakano">
    <!-- Imports -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="./resources/style.css">
</head>

<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow-lg" aria-label="Encabezado principal">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center space-x-3">
                    <img src="./resources/icon.webp" alt="Miku Nakano" draggable="false" class="w-10 h-10 rounded-full select-none">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent font-agdasima select-none" aria-label="Título del panel de administración">
                        Panel de Administración
                    </h1>
                </div>
                <span class="text-gray-600 select-none" aria-label="Bienvenida al administrador">
                    Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
                <nav class="flex items-center space-x-4 flex-wrap gap-2" aria-label="Navegación principal">
                    <a href="index.php" class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition-colors flex items-center gap-2 select-none focus:outline-none whitespace-nowrap" aria-label="Ver Galería">
                        <box-icon name="home" size="20px" class="fill-white transition-colors" aria-label="Ícono de inicio"></box-icon>
                        Ver Galería
                    </a>
                    <a href="admin-login.php?logout=1" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center gap-2 select-none focus:outline-none whitespace-nowrap" aria-label="Cerrar Sesión">
                        <box-icon name="log-out" size="20px" class="fill-white transition-colors" aria-label="Ícono de cerrar sesión"></box-icon>
                        Cerrar Sesión
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8" aria-label="Contenido principal">
        <?php if (isset($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" aria-live="polite" role="status" aria-label="Mensaje de éxito">
                <div class="flex items-center">
                    <box-icon name="check-circle" size="24px" class="fill-green-700 mr-2" aria-label="Éxito"></box-icon>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" aria-live="assertive" role="alert" aria-label="Mensaje de error">
                <div class="flex items-center">
                    <box-icon name="error-circle" size="24px" class="fill-red-700 mr-2" aria-label="Error"></box-icon>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            </div>
        <?php endif; ?>

        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" aria-label="Estadísticas de imágenes">
            <div class="bg-white rounded-lg shadow p-6" aria-label="Total de imágenes">
                <div class="flex items-center">
                    <div class="p-1.5 bg-blue-100 max-w-8 max-h-8 rounded-full flex items-center justify-center">
                        <box-icon name="image" class="fill-blue-600"></box-icon>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 select-none">Total Imágenes</p>
                        <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $totalImages; ?></p>
                    </div>
                </div>
            </div>
            
            <?php if ($category === 'all'): ?>
                <div class="bg-white rounded-lg shadow p-6" aria-label="Total imágenes anime">
                    <div class="flex items-center">
                        <div class="p-1.5 bg-green-100 rounded-full flex items-center justify-center">
                            <box-icon name="tv" class="fill-green-600"></box-icon>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 select-none">Anime</p>
                            <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $animeCount; ?></p>
                        </div>
                    </div>
                </div>
            
                <div class="bg-white rounded-lg shadow p-6" aria-label="Total imágenes manga">
                    <div class="flex items-center">
                        <div class="p-1.5 bg-violet-100 rounded-full flex items-center justify-center">
                            <box-icon name="book-open" class="fill-violet-600"></box-icon>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 select-none">Manga</p>
                            <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $mangaCount; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6" aria-label="Total imágenes comunidad">
                    <div class="flex items-center">
                        <div class="p-1.5 bg-pink-100 rounded-full flex items-center justify-center">
                            <box-icon name="group" class="fill-pink-600"></box-icon>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 select-none">Comunidad</p>
                            <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $CommunityCount; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow p-6" aria-label="Total contenido +18">
                <div class="flex items-center">
                    <div class="p-1.5 bg-orange-100 rounded-full flex items-center justify-center">
                        <box-icon name="error-alt" class="fill-orange-600"></box-icon>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 select-none">Contenido +18</p>
                        <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $adultCount; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6" aria-label="Total likes">
                <div class="flex items-center">
                    <div class="p-1.5 bg-pink-100 rounded-full flex items-center justify-center">
                        <box-icon name="heart" class="fill-pink-600"></box-icon>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 select-none">Total Likes</p>
                        <p class="text-2xl font-semibold text-gray-900 select-none"><?php echo $totalLikes; ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-lg shadow p-6 mb-8" aria-label="Filtro de imágenes">
            <form method="GET" class="flex flex-wrap gap-4 items-end" aria-label="Formulario de filtro">
                <div class="flex-1 min-w-64">
                    <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2 select-none">Buscar</label>
                    <input 
                        type="text" 
                        inputmode="text"
                        name="search"
                        id="search-input"
                        value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="Buscar por usuario o descripción..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none"
                        aria-label="Buscar imagen por usuario o descripción"
                    >
                </div>
                
                <div class="min-w-48">
                    <label for="category-select" class="block text-sm font-medium text-gray-700 mb-2 select-none">Categoría</label>
                    <select name="category" id="category-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none" aria-label="Seleccionar categoría">
                        <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>Todas</option>
                        <option value="anime" <?php echo $category === 'anime' ? 'selected' : ''; ?>>Anime</option>
                        <option value="manga" <?php echo $category === 'manga' ? 'selected' : ''; ?>>Manga</option>
                        <option value="comunity" <?php echo $category === 'comunity' ? 'selected' : ''; ?>>Comunidad</option>
                        <option value="+18" <?php echo $category === '+18' ? 'selected' : ''; ?>>Contenido +18</option>
                    </select>
                </div>
                
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2 cursor-pointer select-none" aria-label="Aplicar filtro">
                    <box-icon name="search" size="20px" class="fill-white transition-colors" aria-label="Ícono buscar"></box-icon>
                    Filtrar
                </button>
                
                <a href="admin.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors flex items-center gap-2 cursor-pointer select-none" aria-label="Limpiar filtros">
                    <box-icon name="refresh" size="20px" class="fill-white transition-colors" aria-label="Ícono limpiar"></box-icon>
                    Limpiar
                </a>
            </form>
        </section>

        <section class="bg-white rounded-lg shadow overflow-hidden" aria-label="Gestión de imágenes">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 select-none" aria-label="Título gestión de imágenes">Gestión de Imágenes</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" aria-label="Tabla de imágenes">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Imagen</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Usuario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Likes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider select-none" scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($images)): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500" aria-label="Sin imágenes">
                                    <box-icon name="images" size="96px" class="fill-gray-300 mb-4" aria-label="Ícono sin imágenes"></box-icon>
                                    <p>No hay imágenes disponibles</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($images as $image): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img src="<?php echo htmlspecialchars($image['path']); ?>" 
                                             draggable="false"
                                             loading="lazy"
                                             alt="Imagen subida por <?php echo htmlspecialchars($image['username']); ?>" 
                                             class="w-16 h-16 object-cover rounded-lg select-none transition-all duration-75
                                             <?php echo $image['allPublic'] == 0 ? 'blur-sm' : ''; ?>
                                             <?php echo $image['allPublic'] == 0 ? 'hover:blur-none' : ''; ?>
                                             <?php echo $image['allPublic'] == 0 ? 'adultImgAdmin' : ''; ?>"
                                             aria-label="Vista previa imagen"
                                        >
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 select-none" aria-label="Usuario que subió la imagen">
                                        @<?php echo htmlspecialchars($image['username']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate select-none" aria-label="Descripción de la imagen">
                                        <?php echo htmlspecialchars($image['descripcion']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap" aria-label="Categoría de la imagen">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full select-none
                                            <?php 
                                            switch($image['category']) {
                                                case 'anime': echo 'bg-green-100 text-green-800'; break;
                                                case 'manga': echo 'bg-violet-100 text-violet-800'; break;
                                                case 'comunity': echo 'bg-pink-100 text-pink-800'; break;
                                            }
                                            ?>">
                                            <?php echo ucfirst($image['category']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 select-none" aria-label="Likes de la imagen">
                                        <div class="flex items-center gap-0.5">
                                            <box-icon name="heart" class="fill-red-500 mr-1"></box-icon>
                                            <?php echo $image['likes']; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap select-none" aria-label="Estado de acceso">
                                        <?php if ($image['allPublic'] == 0): ?>
                                            <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full" aria-label="Contenido adulto">
                                                +18
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full" aria-label="Contenido público">
                                                Público
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 select-none" aria-label="Fecha de publicación">
                                        <?php echo date('d/m/Y', strtotime($image['pub_date'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium select-none" aria-label="Acciones de la imagen">
                                        <button onclick="editImage(<?php echo $image['id_image']; ?>)" 
                                                class="fill-blue-600 hover:fill-blue-900 mr-3 cursor-pointer"
                                                aria-label="Editar imagen">
                                            <box-icon name="edit" aria-label="Ícono editar"></box-icon>
                                        </button>
                                        <button onclick="deleteImage(<?php echo $image['id_image']; ?>)" 
                                                class="fill-red-600 hover:fill-red-900 mr-3 cursor-pointer"
                                                aria-label="Eliminar imagen">
                                            <box-icon name="trash" aria-label="Ícono eliminar"></box-icon>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <dialog id="edit-modal" aria-modal="true" aria-label="Editar imagen">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl max-w-md w-full">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 select-none" aria-label="Editar imagen">Editar Imagen</h3>
                        <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer" aria-label="Cerrar modal de edición">
                            <box-icon name="x-circle" class="fill-gray-400 hover:fill-gray-600" aria-label="Ícono cerrar"></box-icon>
                        </button>
                    </div>
                    
                    <form id="edit-form" method="POST" aria-label="Formulario de edición de imagen">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit-id">
                        
                        <div class="mb-6">
                            <label for="edit-descripcion" class="block text-sm font-medium text-gray-700 mb-2 select-none">Descripción</label>
                            <textarea name="descripcion" maxlength="500" id="edit-descripcion" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none select-none focus:outline-none" aria-label="Editar descripción"></textarea>
                            <p class="text-right text-xs text-gray-500 mt-0.5 select-none">
                                <span id="description-counter">0</span>/500
                            </p>
                        </div>
                        
                        <div class="mb-6">
                            <label for="edit-category" class="block text-sm font-medium text-gray-700 mb-2 select-none">Categoría</label>
                            <select name="category" id="edit-category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent select-none focus:outline-none" aria-label="Editar categoría">
                                <option value="anime">Anime</option>
                                <option value="manga">Manga</option>
                                <option value="comunity">Comunidad</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer" for="edit-adult" aria-label="Contenido adulto">
                                <input type="checkbox" name="adult_content" id="edit-adult" class="mr-3 focus:outline-none" aria-label="¿Es contenido adulto?">
                                <div>
                                    <div class="font-medium text-gray-700 select-none">Contenido +18</div>
                                    <div class="text-sm text-gray-500 select-none">Esta imagen contiene contenido para adultos</div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer select-none focus:outline-none" aria-label="Cancelar edición">
                                Cancelar
                            </button>
                            <button type="submit" class="flex-1 px-4 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors cursor-pointer whitespace-nowrap flex items-center gap-2 select-none focus:outline-none" aria-label="Guardar cambios">
                                <box-icon name="save" class="fill-white" aria-label="Ícono guardar"></box-icon> 
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </dialog>

    <dialog id="delete-modal" aria-modal="true" aria-label="Eliminar imagen">
        <div class="modal flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl max-w-md w-full">
                <div class="p-6 text-center">
                    <i class='bx bx-error text-6xl text-red-500 mb-4' aria-label="Ícono advertencia"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 select-none" aria-label="Confirmar eliminación">Confirmar Eliminación</h3>
                    <p class="text-gray-600 mb-6 select-none">
                        ¿Estás seguro de que quieres eliminar esta imagen? 
                        Esta acción no se puede deshacer.
                    </p>
                    <div class="flex space-x-4">
                        <button onclick="closeDeleteModal()" 
                                class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer select-none focus:outline-none"
                                aria-label="Cancelar eliminación">
                            Cancelar
                        </button>
                        <form id="delete-form" method="POST" class="flex-1" aria-label="Formulario de eliminación de imagen">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" id="delete-id">
                            <button type="submit" 
                                    class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer whitespace-nowrap flex items-center justify-center gap-2 select-none focus:outline-none"
                                    aria-label="Confirmar eliminación">
                                <box-icon name="trash" class="fill-white" aria-label="Ícono eliminar"></box-icon>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </dialog>

    <footer id="contact" class="mt-20 py-8 border-t border-slate-100 text-slate-400 text-sm" aria-label="Pie de página">
        <div class="select-none p-2">
            <div class="flex justify-center items-center gap-2 flex-wrap text-center">
                <div>
                    <span>&copy;</span>
                    <span id="current-year"></span>
                    <span>Galería Nakano. Creado por la comunidad para la comunidad de Miku Nakano.</span>
                    <span> - </span>
                </div>
                <a href="https://github.com/AngelSg35395" target="_blank" class="flex items-center gap-1 hover:underline transition-75 duration-200" aria-label="Perfil de GitHub de AngelSg35395">
                    <span class="text-slate-400">AngelSg35395</span>
                    <box-icon type='logo' name='github' class="fill-slate-400" aria-label="Ícono GitHub"></box-icon>
                </a>
            </div>
        </div>
    </footer>

    <script>
        function getCurrentYear() {
            const currentYear = new Date().getFullYear();
            document.getElementById('current-year').textContent = currentYear;
        }

        getCurrentYear();

        const images = <?php echo json_encode($images); ?>;
        function editImage(id) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-modal').showModal();
            document.querySelector('body').style.overflow = 'hidden';

            // update input fields
            const image = images.find(img => img.id_image == id);
            document.getElementById('edit-descripcion').value = image.descripcion;
            document.getElementById('edit-category').value = image.category;
            document.getElementById('edit-adult').checked = image.allPublic == 0;
            document.getElementById('description-counter').textContent = image.descripcion.length;
        }

        function closeEditModal() {
            document.getElementById('edit-modal').close();
            document.querySelector('body').style.overflow = 'auto';
        }

        function deleteImage(id) {
            document.getElementById('delete-id').value = id;
            document.getElementById('delete-modal').showModal();
            document.querySelector('body').style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').close();
            document.querySelector('body').style.overflow = 'auto';
        }

        document.getElementById('edit-descripcion').addEventListener('input', function() {
            const descriptionCounter = document.getElementById('description-counter');
            descriptionCounter.textContent = this.value.length;
        });

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const editModal = document.getElementById('edit-modal');
            const deleteModal = document.getElementById('delete-modal');
            
            if (event.target === editModal) {
                closeEditModal();
            }
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>

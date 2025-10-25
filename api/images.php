<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

// Get all images
function getAllImages($category = null, $limit = null) {
    $conn = getConnection();
    
    $sql = "SELECT * FROM imagenes ORDER BY pub_date DESC";
    $params = [];
    
    if ($category && $category !== 'all') {
        $sql = "SELECT * FROM imagenes WHERE category = ? ORDER BY pub_date DESC";
        $params[] = $category;
    }
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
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

// Get image from ID
function getImageById($id) {
    $conn = getConnection();
    
    $sql = "SELECT * FROM imagenes WHERE id_image = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $image = $result->fetch_assoc();
    
    closeConnection($conn);
    return $image;
}

// Upload a new image
function uploadImage($data) {
    $conn = getConnection();
    
    // Validate fields
    if (empty($data['username']) || empty($data['descripcion']) || empty($data['category']) || trim($data['username']) === '' || trim($data['descripcion']) === '') {
        return ['success' => false, 'message' => 'Todos los campos son obligatorios'];
    }
    
    // Validate category
    $validCategories = ['anime', 'manga', 'comunity'];
    if (!in_array($data['category'], $validCategories)) {
        return ['success' => false, 'message' => 'Categoría no válida'];
    }
    
    // Process image file
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error al subir la imagen'];
    }
    
    $file = $_FILES['image'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'El archivo es demasiado grande (máx. 5MB)'];
    }
    
    // Create a unique name from the file
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadPath = '../imgns/' . $filename;
    
    // move file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'message' => 'Error al guardar la imagen'];
    }
    
    // insert into database
    $sql = "INSERT INTO imagenes (path, descripcion, username, category, allPublic) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    $path = '/imgns/' . $filename;
    $allPublic = isset($data['adult_content']) && $data['adult_content'] ? 0 : 1;
    
    $stmt->bind_param('ssssi', $path, $data['descripcion'], $data['username'], $data['category'], $allPublic);
    
    if ($stmt->execute()) {
        $imageId = $conn->insert_id;
        closeConnection($conn);
        return ['success' => true, 'message' => 'Imagen subida exitosamente', 'image_id' => $imageId];
    } else {
        closeConnection($conn);
        return ['success' => false, 'message' => 'Error al guardar en la base de datos'];
    }
}

// update likes
function updateLikes($id, $action) {
    $conn = getConnection();
    
    $sql = "UPDATE imagenes SET likes = likes " . ($action === 'add' ? '+' : '-') . " 1 WHERE id_image = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        // get new likes count
        $sql = "SELECT likes FROM imagenes WHERE id_image = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        closeConnection($conn);
        return ['success' => true, 'likes' => $row['likes']];
    } else {
        closeConnection($conn);
        return ['success' => false, 'message' => 'Error al actualizar likes'];
    }
}

// handle requests
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $category = $_GET['category'] ?? 'all';
            $limit = $_GET['limit'] ?? null;
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                $image = getImageById($id);
                echo json_encode(['success' => true, 'image' => $image]);
            } else {
                $images = getAllImages($category, $limit);
                echo json_encode(['success' => true, 'images' => $images]);
            }
            break;
            
        case 'POST':
            $action = $_POST['action'] ?? '';
            
            if ($action === 'upload') {
                $result = uploadImage($_POST);
                echo json_encode($result);
            } elseif ($action === 'like') {
                $id = $_POST['id'] ?? 0;
                $action_type = $_POST['action_type'] ?? 'add';
                $result = updateLikes($id, $action_type);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            }
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
}
?>

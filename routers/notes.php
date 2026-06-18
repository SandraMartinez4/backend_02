<?php
// Permitir solicitudes desde tu frontend de React (Vite)
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json");

// CRITICO: Responder inmediatamente a la petición de control OPTIONS del navegador
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "config/database.php";

// Capturar variables desde $_POST (ya que usamos FormData)
$user_id = $_POST["user_id"] ?? null;
$title = $_POST["title"] ?? null;
$content = $_POST["content"] ?? null;
$note_color = trim($_POST["note_color"] ?? "#ffffff");
$image_url = ""; // Por defecto vacía

if (!$user_id || !$title || !$content) {
    echo json_encode([
        "success" => false,
        "message" => "Faltan campos obligatorios. user_id: '$user_id', title: '$title'"
    ]);
    exit();
}

// Procesar el archivo binario si es que viene una imagen del dispositivo
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    
    $uploadFileDir = './uploads/';
    $dest_path = $uploadFileDir . $newFileName;

    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0777, true);
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($fileExtension, $allowedExtensions)) {
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            // Nota: apuntamos a la carpeta correcta dentro de Syanotes
            $image_url = "http://localhost/Syanotes/backend/uploads/" . $newFileName;
        }
    }
}

try {
    $sql = "
    INSERT INTO notes
    (user_id, title, content, note_color, image_url, is_completed, completed)
    VALUES
    (?, ?, ?, ?, ?, 0, 0)
    ";

    $stmt = $conn->prepare($sql);
    $success = $stmt->execute([
        $user_id,
        $title,
        $content,
        $note_color,
        $image_url
    ]);

    echo json_encode([
        "success" => $success,
        "message" => $success ? "Nota guardada con éxito." : "Error al ejecutar la consulta."
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error de Base de Datos: " . $e->getMessage()
    ]);
}
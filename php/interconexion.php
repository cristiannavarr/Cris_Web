<?php
// php/interconexion.php
require_once __DIR__ . '/conexion.php';

$action = $_POST['action'] ?? $_GET['action'] ?? null;

// Insertar contacto (uso POST desde contacto.html)
if ($action === 'enviar_contacto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre === '' || $email === '' || $mensaje === '') {
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios.']);
        exit;
    }

    $mysqli = getConnection();
    $stmt = $mysqli->prepare("INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $nombre, $email, $mensaje);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Mensaje enviado. Gracias.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar: ' . $stmt->error]);
    }
    $stmt->close();
    $mysqli->close();
    exit;
}

// Obtener productos (GET) -> devuelve JSON
if ($action === 'obtener_productos') {
    $mysqli = getConnection();
    $res = $mysqli->query("SELECT id, nombre, descripcion, precio, imagen FROM productos ORDER BY id DESC");
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    $res->free();
    $mysqli->close();
    exit;
}

// Obtener servicios (GET) -> devuelve JSON
if ($action === 'obtener_servicios') {
    $mysqli = getConnection();
    $res = $mysqli->query("SELECT id, titulo, descripcion, duracion, precio FROM servicios ORDER BY id DESC");
    $data = [];
    while ($row = $res->fetch_assoc()) $data[] = $row;
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    $res->free();
    $mysqli->close();
    exit;
}

// Mostrar tabla de contactos (para uso administrativo simple)
// Si visitas php/interconexion.php?action=ver_contactos en navegador
if ($action === 'ver_contactos') {
    $mysqli = getConnection();
    $res = $mysqli->query("SELECT id, nombre, email, mensaje, creado_at FROM contactos ORDER BY creado_at DESC");
    echo "<h2>Contactos recibidos</h2><table border='1' cellpadding='8'><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Mensaje</th><th>Fecha</th></tr>";
    while ($r = $res->fetch_assoc()) {
        echo "<tr><td>{$r['id']}</td><td>".htmlspecialchars($r['nombre'])."</td><td>{$r['email']}</td><td>".nl2br(htmlspecialchars($r['mensaje']))."</td><td>{$r['creado_at']}</td></tr>";
    }
    echo "</table>";
    $res->free(); $mysqli->close(); exit;
}

// Si ninguna acción coincide:
http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Acción no válida']);

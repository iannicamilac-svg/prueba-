<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_admin();
require 'conexion.php';

// --- LÓGICA CRUD ---

// 1. Eliminar
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM libros WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
}

// 2. Agregar / Editar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Campos básicos y nuevos campos para e-commerce de manga
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $categoria_id = (int)($_POST['categoria'] ?? 0);
    $precio = isset($_POST['precio']) ? number_format((float)$_POST['precio'], 2, '.', '') : '0.00';
    $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;
    $tipo = $_POST['tipo'] ?? 'manga';
    $tags = trim($_POST['tags'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $serie = trim($_POST['serie'] ?? '');
    $volumen = isset($_POST['volumen']) ? (int)$_POST['volumen'] : null;

    // generar slug simple
    function slugify($s){ $s = iconv('utf-8', 'us-ascii//TRANSLIT', $s); $s = preg_replace('/[^a-zA-Z0-9\- ]/', '', $s); return strtolower(trim(preg_replace('/\s+/', '-', $s))); }
    $slug = slugify($titulo);

    // Manejo seguro de imagen (subir a uploads/ con nombre único)
    $imagen = $_POST['imagen_actual'] ?? '';
    if (!empty($_FILES['imagen']['name'])) {
        $f = $_FILES['imagen'];
        $allowed = ['image/png','image/jpeg','image/webp'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            if ($f['size'] > 2 * 1024 * 1024) { /* >2MB */ }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $f['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mime, $allowed) || !is_uploaded_file($f['tmp_name'])) {
                // invalid file - ignore upload
            } else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $newName = uniqid('img_', true) . '.' . $ext;
                $target_dir = __DIR__ . '/uploads/';
                if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
                $target_file = $target_dir . $newName;
                if (move_uploaded_file($f['tmp_name'], $target_file)) {
                    $imagen = 'uploads/' . $newName;
                }
            }
        }
    }

    if (!empty($_POST['id_libro'])) {
        // UPDATE con nuevos campos
        $sql = "UPDATE libros SET titulo=?, autor=?, categoria_id=?, imagen=?, precio=?, stock=?, tipo=?, tags=?, descripcion=?, serie=?, volumen=?, slug=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $autor, $categoria_id, $imagen, $precio, $stock, $tipo, $tags, $descripcion, $serie, $volumen, $slug, (int)$_POST['id_libro']]);
    } else {
        // INSERT con nuevos campos
        $sql = "INSERT INTO libros (titulo, autor, categoria_id, imagen, precio, stock, tipo, tags, descripcion, serie, volumen, slug) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $autor, $categoria_id, $imagen, $precio, $stock, $tipo, $tags, $descripcion, $serie, $volumen, $slug]);
    }
    header("Location: admin.php");
    exit;
}

// Obtener datos para listar
$libros = $pdo->query("SELECT l.*, c.nombre as cat_nombre FROM libros l LEFT JOIN categorias c ON l.categoria_id = c.id")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();

// Si estamos editando, cargar datos
$libroEdit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $libroEdit = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 40px; max-width: 1000px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; color: white; font-size: 12px; }
        .btn-edit { background-color: var(--accent-blue); }
        .btn-delete { background-color: var(--btn-red); }
        .form-admin { background: white; padding: 20px; border-radius: 15px; display: grid; gap: 10px; }
    </style>
</head>
<body>
    <div class="app-container">
        <nav class="v-navbar">
            <a href="index.php" class="v-nav-item"><i class="fa-solid fa-house"></i></a>
            <a href="logout.php" class="v-nav-item" style="margin-top:auto; color:red;"><i class="fa-solid fa-sign-out-alt"></i></a>
        </nav>

        <div class="main-content">
            <h1>Gestión de Libros</h1>
            
            <form class="form-admin" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_libro" value="<?= $libroEdit['id'] ?? '' ?>">
                <input type="hidden" name="imagen_actual" value="<?= $libroEdit['imagen'] ?? '' ?>">
                
                <input type="text" name="titulo" placeholder="Título del libro" value="<?= $libroEdit['titulo'] ?? '' ?>" required>
                <input type="text" name="autor" placeholder="Autor" value="<?= $libroEdit['autor'] ?? '' ?>" required>
                <input type="text" name="serie" placeholder="Serie (opcional)" value="<?= $libroEdit['serie'] ?? '' ?>">
                <input type="number" name="volumen" placeholder="Volumen (opcional)" value="<?= $libroEdit['volumen'] ?? '' ?>">
                <input type="text" name="tags" placeholder="Tags (coma separadas)" value="<?= $libroEdit['tags'] ?? '' ?>">
                <input type="number" step="0.01" name="precio" placeholder="Precio" value="<?= $libroEdit['precio'] ?? '0.00' ?>">
                <input type="number" name="stock" placeholder="Stock" value="<?= $libroEdit['stock'] ?? 0 ?>">
                <select name="tipo">
                    <option value="manga" <?= (isset($libroEdit['tipo']) && $libroEdit['tipo']==='manga') ? 'selected' : '' ?>>Manga</option>
                    <option value="merch" <?= (isset($libroEdit['tipo']) && $libroEdit['tipo']==='merch') ? 'selected' : '' ?>>Merch</option>
                    <option value="artbook" <?= (isset($libroEdit['tipo']) && $libroEdit['tipo']==='artbook') ? 'selected' : '' ?>>Artbook</option>
                    <option value="figura" <?= (isset($libroEdit['tipo']) && $libroEdit['tipo']==='figura') ? 'selected' : '' ?>>Figura</option>
                </select>
                <textarea name="descripcion" placeholder="Descripción breve"><?= $libroEdit['descripcion'] ?? '' ?></textarea>
                
                <select name="categoria" required>
                    <?php foreach($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($libroEdit && $libroEdit['categoria_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= $cat['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <label>Imagen:</label>
                <input type="file" name="imagen">
                
                <button type="submit" class="view-all-btn"><?= $libroEdit ? 'Actualizar' : 'Guardar' ?></button>
                <?php if($libroEdit): ?> <a href="admin.php">Cancelar edición</a> <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Img</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($libros as $libro): ?>
                    <tr>
                        <td><img src="<?= $libro['imagen'] ?>" width="40"></td>
                        <td><?= $libro['titulo'] ?></td>
                        <td><?= $libro['autor'] ?></td>
                        <td><?= $libro['cat_nombre'] ?></td>
                        <td>
                            <a href="admin.php?edit=<?= $libro['id'] ?>" class="btn btn-edit">Editar</a>
                            <a href="admin.php?delete=<?= $libro['id'] ?>" class="btn btn-delete" onclick="return confirm('¿Seguro?')">Borrar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</body>
</html>
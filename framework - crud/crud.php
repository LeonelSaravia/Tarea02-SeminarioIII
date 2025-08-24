<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'crud';
$user = 'root';
$pass = '';

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        // CREAR
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nombre'], $_POST['precio'], $_POST['stock']]);
    } elseif (isset($_POST['editar'])) {
        // EDITAR
        $stmt = $pdo->prepare("UPDATE productos SET nombre=?, precio=?, stock=? WHERE id=?");
        $stmt->execute([$_POST['nombre'], $_POST['precio'], $_POST['stock'], $_POST['id']]);
    } elseif (isset($_GET['eliminar'])) {
        // ELIMINAR
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id=?");
        $stmt->execute([$_GET['eliminar']]);
    }
    header("Location: crud.php");
    exit;
}

// Leer todos los productos
$productos = $pdo->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC);

// Obtener producto para editar
$producto_editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id=?");
    $stmt->execute([$_GET['editar']]);
    $producto_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Simple - Productos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin: 10px 0; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 100%; }
        button { padding: 10px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Gestión de Productos</h1>

    <!-- Formulario para Crear/Editar -->
    <h2><?php echo $producto_editar ? 'Editar Producto' : 'Nuevo Producto'; ?></h2>
    <form method="POST">
        <?php if ($producto_editar): ?>
            <input type="hidden" name="id" value="<?php echo $producto_editar['id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $producto_editar ? $producto_editar['nombre'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" value="<?php echo $producto_editar ? $producto_editar['precio'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Stock:</label>
            <input type="number" name="stock" value="<?php echo $producto_editar ? $producto_editar['stock'] : ''; ?>" required>
        </div>
        
        <button type="submit" name="<?php echo $producto_editar ? 'editar' : 'crear'; ?>">
            <?php echo $producto_editar ? 'Actualizar' : 'Crear'; ?> Producto
        </button>
        
        <?php if ($producto_editar): ?>
            <a href="crud.php">Cancelar</a>
        <?php endif; ?>
    </form>

    <!-- Lista de Productos -->
    <h2>Lista de Productos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                <td><?php echo $producto['stock']; ?></td>
                <td>
                    <a href="crud.php?editar=<?php echo $producto['id']; ?>">Editar</a>
                    <a href="crud.php?eliminar=<?php echo $producto['id']; ?>" 
                       onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php
session_start();
require_once 'conexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: planes.php');
    exit;
}

$id_plan = (int)$_GET['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_plan = trim($_POST['nombre_plan'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');
    $estado = (isset($_POST['estado']) && $_POST['estado'] == '0') ? 0 : 1;

    if ($nombre_plan === '' || !is_numeric($precio) || (float)$precio < 0) {
        $error = 'Completá el nombre del plan y un precio válido.';
    } else {
        try {
            $sqlUpdate = "UPDATE planes
                          SET nombre_plan = :nombre_plan,
                              precio = :precio,
                              descripcion = :descripcion,
                              estado = :estado
                          WHERE id_plan = :id_plan";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute([
                ':nombre_plan' => $nombre_plan,
                ':precio'      => (float)$precio,
                ':descripcion' => $descripcion,
                ':estado'      => $estado,
                ':id_plan'     => $id_plan
            ]);

            header('Location: planes.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar el plan: ' . $e->getMessage();
        }
    }
}

try {
    $sql = "SELECT id_plan, nombre_plan, precio, descripcion, estado
            FROM planes
            WHERE id_plan = :id_plan";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_plan' => $id_plan]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $plan = false;
}

if (!$plan) {
    header('Location: planes.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymPro - Editar Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --bg-body: #111317;
            --bg-card: #1a1d24;
            --primary-color: #00ff88;
            --text-primary: #ffffff;
            --text-secondary: #a0a6b1;
            --border-color: #313741;
            --font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-body);
            color: var(--text-primary);
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            margin: 0;
            color: var(--primary-color);
            font-size: 26px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-volver {
            background-color: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-volver:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .card {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            max-width: 600px;
            margin: 0 auto;
        }

        h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 400;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            font-family: var(--font-family);
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        select option {
            background-color: #1a1d24;
            color: #ffffff;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: rgba(255, 255, 255, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
        }

        .form-actions .btn-volver {
            flex: 1;
        }

        .form-actions button {
            flex: 2;
            margin-top: 0;
            background-color: var(--primary-color);
            color: #000;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-family: var(--font-family);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .form-actions button:hover {
            background-color: #00e077;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Editar Plan #<?php echo htmlspecialchars($plan['id_plan']); ?></h2>
            <a href="planes.php" class="btn-volver">← Volver a Planes</a>
        </div>

        <div class="card">
            <h3>Modificar Datos del Plan</h3>

            <?php if ($error !== ''): ?>
                <div style="background-color: rgba(255, 77, 77, 0.15); border: 1px solid #ff4d4d; color: #ff8b96; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="editar_plan.php?id=<?php echo (int)$plan['id_plan']; ?>">
                <div class="form-group">
                    <label for="nombre_plan">Nombre del Plan:</label>
                    <input type="text" id="nombre_plan" name="nombre_plan"
                           value="<?php echo htmlspecialchars($plan['nombre_plan']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio ($):</label>
                    <input type="number" step="0.01" id="precio" name="precio"
                           value="<?php echo htmlspecialchars(number_format((float)$plan['precio'], 2, '.', '')); ?>" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($plan['descripcion']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select id="estado" name="estado">
                        <option value="1" <?php echo ($plan['estado'] == 1) ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo ($plan['estado'] == 0) ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="planes.php" class="btn-volver">Cancelar</a>
                    <button type="submit">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <?php if (file_exists('footer.php')) { include 'footer.php'; } ?>
</body>
</html>
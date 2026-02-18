
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Componentes PC</title></head>
<body>
    <h1>Lista de Componentes</h1>
    <table border="1">
        <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Precio</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM componentes");
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nombre']}</td>
                    <td>{$row['tipo']}</td>
                    <td>{$row['precio']}€</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>

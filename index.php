<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabla de multiplicar del 1 al 12</title>
</head>
<body>
    <h1>Tabla de multiplicar del 1 al 12</h1>
    <table>
        <thead>
            <tr>
                <th>&times;</th>
                <?php for ($column = 1; $column <= 12; $column++): ?>
                    <th><?= $column ?></th>
                <?php endfor ?>
            </tr>
        </thead>
        <tbody>
            <?php for ($row = 1; $row <= 12; $row++): ?>
                <tr>
                    <th class="row-header"><?= $row ?></th>
                    <?php for ($column = 1; $column <= 12; $column++): ?>
                        <td><?= $row * $column ?></td>
                    <?php endfor ?>
                </tr>
            <?php endfor ?>
        </tbody>
    </table>
</body>
</html>

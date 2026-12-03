<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabla de multiplicar del 1 al 12</title>
    <style>
        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #1f2937;
        }
        h1 {
            text-align: center;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgb(0 0 0 / 10%);
        }
        th,
        td {
            width: 64px;
            height: 44px;
            border: 1px solid #d1d5db;
            text-align: center;
        }
        th {
            background: #2563eb;
            color: white;
        }
        th.row-header {
            background: #1d4ed8;
        }
        td:nth-child(even) {
            background: #eff6ff;
        }
    </style>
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

<?php
$luas = null;
$sisi = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sisi = $_POST['sisi'];
    if (is_numeric($sisi) && $sisi > 0) {
        $luas = $sisi * $sisi;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Persegi (POST)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
            width: 400px;
        }
        input[type="text"] {
            padding: 8px;
            width: 80%;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 2px solid #444;
            padding: 10px;
        }
        th {
            background: #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Perseg (POST)</h2>
        <form method="post" action="">
            <input type="text" name="sisi" placeholder="Masukkan panjang sisi" required>
            <br>
            <input type="submit" value="Hitung">
        </form>

        <?php if ($luas !== null): ?>
            <table>
                <tr>
                    <th>Sisi</th>
                    <th>Luas Persegi</th>
                </tr>
                <tr>
                    <td><?= htmlspecialchars($sisi) ?></td>
                    <td><?= htmlspecialchars($luas) ?></td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
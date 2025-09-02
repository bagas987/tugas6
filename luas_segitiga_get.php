<?php
$luas = null;
$alas = null;
$tinggi = null;

if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
    $alas = $_GET['alas'];
    $tinggi = $_GET['tinggi'];

    if (is_numeric($alas) && is_numeric($tinggi) && $alas > 0 && $tinggi > 0) {
        $luas = 0.5 * $alas * $tinggi;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Segitiga (GET)</title>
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
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            width: 320px;
        }
        h2 {
            margin-bottom: 15px;
            color: #333;
        }
        input[type="number"] {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #1d4ed8;
        }
        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #f1f5f9;
            border-radius: 8px;
            color: #111;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Segitiga</h2>
        <form method="get">
            <input type="number" name="alas" placeholder="Masukkan Alas" required><br>
            <input type="number" name="tinggi" placeholder="Masukkan Tinggi" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($luas !== null): ?>
            <div class="hasil">
                <?php echo "Luas Segitiga = " . $luas; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
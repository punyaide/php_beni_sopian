<?php
    $step = isset($_POST['step']) ? intval($_POST['step']) : 1;
    $nama = $_POST['nama'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $hobi = $_POST['hobi'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 2 - BENI SOPIAN</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .box {
            width: 520px;
            padding: 25px;
            border: 2px solid black;
            margin: 50px auto;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        label {
            font-size: 22px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"] {
            padding: 6px 8px;
            width: 200px;
            border: 2px solid black;
            font-size: 16px;
        }

        .submit-btn {
            margin-top: 36px;
            padding: 10px 28px;
            font-size: 22px;
            font-weight: bold;
            border: 2px solid black;
            background: white;
            cursor: pointer;
        }

        .result {
            font-size: 18px;
        }

        @media (max-width: 600px) {
            .box {
                width: 92%;
                padding: 18px;
            }

            label {
                font-size: 18px;
            }

            input[type="text"],
            input[type="number"] {
                width: 140px;
            }
        }
    </style>
</head>

<body>
    <div class="box">
        <?php if ($step === 1): ?>
            <form method="POST">
                <div class="row">
                    <label for="nama">Nama Anda :</label>
                    <input id="nama" type="text" name="nama" required autofocus>
                </div>
                <button type="submit" class="submit-btn">SUBMIT</button>
                <input type="hidden" name="step" value="2">
            </form>
        <?php elseif ($step === 2): ?>
            <form method="POST">
                <div class="row">
                    <label for="umur">Umur Anda :</label>
                    <input id="umur" type="number" name="umur" required min="0" value="<?php echo htmlspecialchars($umur); ?>">
                </div>
                <input type="hidden" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
                <button type="submit" class="submit-btn">SUBMIT</button>
                <input type="hidden" name="step" value="3">
            </form>
        <?php elseif ($step === 3): ?>
            <form method="POST">
                <div class="row">
                    <label for="hobi">Hobi Anda :</label>
                    <input id="hobi" type="text" name="hobi" required value="<?php echo htmlspecialchars($hobi); ?>">
                </div>
                <input type="hidden" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
                <input type="hidden" name="umur" value="<?php echo htmlspecialchars($umur); ?>">
                <button type="submit" class="submit-btn">SUBMIT</button>
                <input type="hidden" name="step" value="4">
            </form>
        <?php elseif ($step === 4): ?>
            <h2>Data Anda:</h2>
            <div class="result">
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
                <p><strong>Umur:</strong> <?php echo htmlspecialchars($umur); ?></p>
                <p><strong>Hobi:</strong> <?php echo htmlspecialchars($hobi); ?></p>
            </div>
            <form method="POST" style="margin-top:18px;">
                <button type="submit" class="submit-btn">ULANGI</button>
                <input type="hidden" name="step" value="1">
            </form>
        <?php else: ?>
            <p>Step tidak dikenal. <a href="?">Mulai ulang</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
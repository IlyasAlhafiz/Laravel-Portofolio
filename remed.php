<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET">
        <table>
            <tr>
                <td>Masukan Nominal</td>
                <td><input type="number" name="belanja" id="belanja" required></td>
                <td><button type="submit">Simpan</button></td>
            </tr>
        </table>
    </form>

            <?php
            if (isset($_GET['belanja'])) {
                $belanja = (int) $_GET['belanja'];
                $diskon = 0;

                if ($belanja >= 300000) {
                    $diskon = 30000;
                } elseif ($belanja >= 200000) {
                    $diskon = 20000;
                } elseif ($belanja >= 100000) {
                    $diskon = 10000;
                }

                $total_bayar = $belanja - $diskon;

                echo "<p>Total Belanja: Rp " . number_format($belanja, 0, ',', '.') . "</p>";
                echo "<p>Diskon: Rp " . number_format($diskon, 0, ',', '.') . "</p>";
                echo "<p>Total Bayar: Rp " . number_format($total_bayar, 0, ',', '.') . "</p>";
            }
            ?>
</body>
</html>
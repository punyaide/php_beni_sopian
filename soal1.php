<?php
    $jml = $_GET['jml'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soal 1 - BENI SOPIAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 flex flex-col items-center">
    <h1 class="text-3xl font-extrabold mb-4 tracking-wide text-gray-800">
        BENI SOPIAN
    </h1>
    <h2 class="text-lg font-medium text-gray-600 mb-6">
        Hasil Perhitungan (jml = <?php echo $jml; ?>)
    </h2>
    <?php if ($jml > 0): ?>
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <table class="table-fixed border-collapse">
                <colgroup>
                    <?php for ($i = 0; $i < $jml; $i++): ?>
                        <col class="w-24">
                    <?php endfor; ?>
                </colgroup>
                <?php
                for ($a = $jml; $a > 0; $a--) {
                    $total = array_sum(range(1, $a));
                    echo "
                    <tr>
                        <td colspan='$jml'
                            class='bg-blue-600 text-white font-semibold text-center py-3 px-4'>
                            Total: $total
                        </td>
                    </tr>";
                    echo "<tr>";
                    for ($b = $a; $b > 0; $b--) {
                        echo "<td class='border border-gray-300 py-3 px-4 text-center text-gray-700'>$b</td>";
                    }
                    for ($empty = $jml - $a; $empty > 0; $empty--) {
                        echo "<td class='border border-gray-200 bg-gray-50'></td>";
                    }
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    <?php endif; ?>
</body>
</html>
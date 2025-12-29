<?php
$hasil = 0;

if (isset($_POST["hitung"])) { 
    $angka1 = $_POST["angka1"];
    $angka2 = $_POST["angka2"];
    $operasi = $_POST["operasi"];

    switch ($operasi) {
        case "tambah":
            $hasil = $angka1 + $angka2;
            break;
        case "kurang":
            $hasil = $angka1 - $angka2;
            break;
        case "kali":
            $hasil = $angka1 * $angka2;
            break;
        case "bagi":
            if ($angka2 != 0) {
                $hasil = $angka1 / $angka2;
            } else {
                $hasil = "Error";
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl border border-gray-200">

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Kalkulator</h2>
        </div>

        <form method="POST" action="" class="space-y-6">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Angka Pertama</label>
                <input type="number" name="angka1" required placeholder="0" value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : ''; ?>"
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-lg font-semibold text-gray-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 text-center">Operasi</label>
                <div class="grid grid-cols-4 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="operasi" value="tambah" class="peer hidden" checked>
                        <div class="flex items-center justify-center py-3 bg-gray-50 border border-gray-300 rounded-lg peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all font-bold text-xl hover:bg-gray-100">
                            +
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="operasi" value="kurang" class="peer hidden">
                        <div class="flex items-center justify-center py-3 bg-gray-50 border border-gray-300 rounded-lg peer-checked:bg-rose-500 peer-checked:text-white peer-checked:border-rose-500 transition-all font-bold text-xl hover:bg-gray-100">
                            -
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="operasi" value="kali" class="peer hidden">
                        <div class="flex items-center justify-center py-3 bg-gray-50 border border-gray-300 rounded-lg peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition-all font-bold text-xl hover:bg-gray-100">
                            x
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="operasi" value="bagi" class="peer hidden">
                        <div class="flex items-center justify-center py-3 bg-gray-50 border border-gray-300 rounded-lg peer-checked:bg-teal-500 peer-checked:text-white peer-checked:border-teal-500 transition-all font-bold text-xl hover:bg-gray-100">
                            /
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Angka Kedua</label>
                <input type="number" name="angka2" required placeholder="0" value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : ''; ?>"
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-lg font-semibold text-gray-700">
            </div>

            <button type="submit" name="hitung"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow transition-all duration-200">
                Hitung
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-500 uppercase font-semibold">Hasil</p>
            <div class="text-4xl font-bold text-gray-800 mt-2">
                <?php echo $hasil; ?>
            </div>
        </div>

    </div>
</body>

</html>
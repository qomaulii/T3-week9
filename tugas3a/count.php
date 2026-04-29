<?php
// inisialisasi history utk simpan data konversi
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

// rumus konversi suhu
if (!function_exists('konversi_cToF')) {
    function format_angka_suhu($angka) {
        return floor($angka) == $angka ? $angka : number_format($angka, 2);
    }

    function konversi_cToF($c){ return ($c*9/5)+32; }
    function konversi_cToK($c){ return $c+273.15; }
    function konversi_cToR($c){ return $c*4/5; }

    function konversi_fToC($f){ return ($f-32)*5/9; }
    function konversi_fToK($f){ return ($f-32)*5/9+273.15; }
    function konversi_fToR($f){ return ($f-32)*4/9; }

    function konversi_rToC($r){ return $r*5/4; }
    function konversi_rToF($r){ return ($r*9/4)+32; }
    function konversi_rToK($r){ return ($r*5/4)+273.15; }

    function konversi_kToC($k){ return $k-273.15; }
    function konversi_kToF($k){ return ($k-273.15)*9/5+32; }
    function konversi_kToR($k){ return ($k-273.15)*4/5; }
}

$hasil = "";
$error = "";
$suhu = "";
$jenis = "";
$label = "";
$satuan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suhu = $_POST['suhu'] ?? "";
    $jenis = $_POST['jenis'] ?? "";

    if (!is_numeric($suhu)) {
        $error = "Input harus angka!";
    } else {
        switch ($jenis) {
            case "c_f": $hasil = konversi_cToF($suhu); $label = "Celsius → Fahrenheit"; $satuan = "°F"; break;
            case "c_k": $hasil = konversi_cToK($suhu); $label = "Celsius → Kelvin"; $satuan = "K"; break;
            case "c_r": $hasil = konversi_cToR($suhu); $label = "Celsius → Reamur"; $satuan = "°R"; break;

            case "f_c": $hasil = konversi_fToC($suhu); $label = "Fahrenheit → Celsius"; $satuan = "°C"; break;
            case "f_k": $hasil = konversi_fToK($suhu); $label = "Fahrenheit → Kelvin"; $satuan = "K"; break;
            case "f_r": $hasil = konversi_fToR($suhu); $label = "Fahrenheit → Reamur"; $satuan = "°R"; break;

            case "r_c": $hasil = konversi_rToC($suhu); $label = "Reamur → Celsius"; $satuan = "°C"; break;
            case "r_f": $hasil = konversi_rToF($suhu); $label = "Reamur → Fahrenheit"; $satuan = "°F"; break;
            case "r_k": $hasil = konversi_rToK($suhu); $label = "Reamur → Kelvin"; $satuan = "K"; break;

            case "k_c": $hasil = konversi_kToC($suhu); $label = "Kelvin → Celsius"; $satuan = "°C"; break;
            case "k_f": $hasil = konversi_kToF($suhu); $label = "Kelvin → Fahrenheit"; $satuan = "°F"; break;
            case "k_r": $hasil = konversi_kToR($suhu); $label = "Kelvin → Reamur"; $satuan = "°R"; break;
        }

        // save ke history
        $_SESSION['history'][] = [
            "input" => format_angka_suhu($suhu),
            "jenis" => $label,
            "hasil" => format_angka_suhu($hasil) . " " . $satuan
        ];
    }
}
?>

<div class="box">
    <h2>Konversi Suhu</h2>

    <form method="POST" action="?page=count">
        <input type="text" name="suhu" value="<?= htmlspecialchars($suhu) ?>" placeholder="Masukkan suhu (contoh: 200)">

        <select name="jenis">
            <optgroup label="Dari Celsius">
                <option value="c_f" <?= ($jenis == "c_f") ? "selected" : "" ?>>Celsius → Fahrenheit</option>
                <option value="c_k" <?= ($jenis == "c_k") ? "selected" : "" ?>>Celsius → Kelvin</option>
                <option value="c_r" <?= ($jenis == "c_r") ? "selected" : "" ?>>Celsius → Reamur</option>
            </optgroup>
            
            <optgroup label="Dari Fahrenheit">
                <option value="f_c" <?= ($jenis == "f_c") ? "selected" : "" ?>>Fahrenheit → Celsius</option>
                <option value="f_k" <?= ($jenis == "f_k") ? "selected" : "" ?>>Fahrenheit → Kelvin</option>
                <option value="f_r" <?= ($jenis == "f_r") ? "selected" : "" ?>>Fahrenheit → Reamur</option>
            </optgroup>

            <optgroup label="Dari Reamur">
                <option value="r_c" <?= ($jenis == "r_c") ? "selected" : "" ?>>Reamur → Celsius</option>
                <option value="r_f" <?= ($jenis == "r_f") ? "selected" : "" ?>>Reamur → Fahrenheit</option>
                <option value="r_k" <?= ($jenis == "r_k") ? "selected" : "" ?>>Reamur → Kelvin</option>
            </optgroup>

            <optgroup label="Dari Kelvin">
                <option value="k_c" <?= ($jenis == "k_c") ? "selected" : "" ?>>Kelvin → Celsius</option>
                <option value="k_f" <?= ($jenis == "k_f") ? "selected" : "" ?>>Kelvin → Fahrenheit</option>
                <option value="k_r" <?= ($jenis == "k_r") ? "selected" : "" ?>>Kelvin → Reamur</option>
            </optgroup>
        </select>

        <button type="submit">Konversi</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($hasil !== ""): ?>
        <div class="hasil"><?= $label ?> = <?= format_angka_suhu($hasil) ?> <?= $satuan ?></div>
    <?php endif; ?>
</div>
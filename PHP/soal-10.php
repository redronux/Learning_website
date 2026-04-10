<h2>Program Penilaian Siswa</h2>
<form method="post">
Nama Siswa: <input type="text" name="nama" require><br>
Nilai : <input type="number" name="nilai" require><br>
<button type="submit" name="cek">cek status</button>
</form>

<?php
if (isset($_POST['cek'])) {
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    echo "<h3> Hasil Penilaian:<h3>";
    echo "nama: <b>" . $nama . "</b><br>";
    echo "nilai: <b>" . $nilai . "</b><br>";

    if ($nilai < 70) {
        echo "status: <span style='color:red;'> Remedial </span>";
    } elseif ($nilai > 85) {
        echo "status: <span style='color:green;'> Lulus (sangat memuaskan)</span>";
    } else {
        echo "status: <span style='color:blue;'> Lulus (memuaskan)</span>";
    }

}
?>
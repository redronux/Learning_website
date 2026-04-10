<form method="post">  
    Nama : <input type="text" name="nama_user"><br>
    Kelas : <input type="text" name="kelas_user"><br>
    <button type="submit" name="proses">Kirim</button>
</form</button>
</form>

<?php
if (isset($_POST['proses'])) {

    $nama = $_POST['nama_user'];
    $kelas = $_POST['kelas_user'];

    echo "HI". $nama . ", Kelas" . $kelas;
}


?>

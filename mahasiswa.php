
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("312510256", "Ramadan", "Informatika");
$mahasiswa2 = new Mahasiswa("312510257", "Andi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510258", "Budi", "Manajemen Informatika");

echo "<h3>Data Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Data Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Data Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Data Mahasiswa 1 Setelah Diubah</h3>";
$mahasiswa1->tampilkanData();
?>

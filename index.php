<?php
include "Mahasiswa.php";

echo "Data Mahasiswa:<br>"; 

// objek pertama (Fulan)
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
$mahasiswaTI->tampilData(); 

// objek kedua (Junior)
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');
$mahasiswaSI->tampilData(); 

// objek ketiga (random data(bebas))
$mahasiswaMN = new Mahasiswa();
$mahasiswaMN->setData('B11.2000.00002', 'Siti', 'Manajemen');
$mahasiswaMN->tampilData(); 
?>
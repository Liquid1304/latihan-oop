<?php
require_once 'Mahasiswa.php';
require_once 'Dosen.php';
require_once 'Staff.php';

$mahasiswa = new Mahasiswa("Winda Amelia");
$dosen = new Dosen("Budi");
$staff = new Staff("Citra", "Keuangan");

echo "<b>Info User:</b><br>";
echo $mahasiswa->getUsername() . " adalah seorang " . $mahasiswa->getRole() . "<br>";
echo $dosen->getUsername() . " adalah seorang " . $dosen->getRole() . "<br>";
echo $staff->getUsername() . " adalah seorang " . $staff->getRole() . " di departemen " . $staff->getDepartemen() . "<br>";
echo "<hr>";

function tampilkanInfoUser(User $user)
{
    echo "Polymorphism: " . $user->getUsername() . " memiliki peran sebagai " . $user->getRole() . "<br>";
}

$users = [$mahasiswa, $dosen, $staff];

foreach ($users as $user) {
    tampilkanInfoUser($user);

    if ($user instanceof Login) {
        $user->login($user->getUsername(), "1234");
    }
}

echo "<hr>";
$dosen->kirimNotifikasi("Jadwal kuliah besok dibatalkan.");
?>

<?php
$naz = $_GET["nazwisko"];
$hob = $_GET["hobby"];
$szama = $_GET["ulubjedz"];
$lat = $_GET["lat"];
$roku = $_GET["roku"];
$distro = $_GET["distro"];

echo "Witaj, $naz<br>";
echo "Twoje hobby to: $hob<br>";
echo "Lubisz jeść: $szama<br>";
echo "Masz $lat lat<br>";
echo "Urodziłeś się w $roku roku<br>";
echo "A twoja ulubiona dystrybucja Linuxa to: $distro<br>";
?>

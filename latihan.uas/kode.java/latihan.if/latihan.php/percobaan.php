<?php
$hari = "Senin";

switch ($hari) {
    case "Senin":
        echo "Hari ini adalah hari kerja.";
        break;
    case "Sabtu":
    case "Minggu":
        echo "Hari ini adalah hari libur!";
        break;
    default:
        echo "Hari biasa, tetap semangat.";
        break;
}

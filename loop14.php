<?php
function cekBilangan($angka) {
    if ($angka % 2 == 0) {
        return "Genap";
    } else {
        return "Ganjil";
    }
}
echo cekBilangan(8);
?>
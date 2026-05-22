<?php
function totalNilai($data) {
    $total = 0;
    foreach ($data as $nilai) {
        $total += $nilai;
    }
    return $total;
}
$nilaiSiswa = [80, 90, 75];
echo "Total Nilai: " . totalNilai($nilaiSiswa);
?>
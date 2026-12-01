<?php
function gettel($chu) {
    $hello = "Xin chao " . $chu;
    return $hello;
}

echo gettel("PNV");

function gettel2() {
    echo "Xin chao PNV";
}

gettel2();
?>
<?php

$faturamento = 100000;
$tempo = 2;

if ($faturamento <= 36000) {
    echo "Porte: Pequeno Porte";
} elseif ($faturamento <= 48000) {
    echo "Porte: Médio Porte";
} else {
    echo "Porte: Grande Porte";
}

switch ($tempo) {
    case 0:
    case 1:
        echo "Status: Empresa nova";
        break;
    default:
        echo "Status: Empresa consolidada";
}
?>
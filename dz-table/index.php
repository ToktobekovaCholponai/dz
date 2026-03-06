<?php
$size = 11;

echo "<table>";

for ($i = 0; $i <= $size; $i++) {
    echo "<tr>";
    for ($j = 0; $j <= $size; $j++) {
        if ($i == 0 || $j == 0) {
            echo "<td class='yellow'></td>"; 
        } else {
            $isBlack = ($i + $j) % 2 == 0;
            $class = $isBlack ? "black" : "white";
            echo "<td class='$class'></td>";
        }
    }
    echo "</tr>";
}

echo "</table>";
?>

<style>
    table {
        border-collapse: collapse;
    }

    td {
        width: 30px;
        height: 30px;
    }

    .yellow {
        background: yellow;
    }

    .black {
        background: black;
    }

    .white {
        background: white;
    }
</style>
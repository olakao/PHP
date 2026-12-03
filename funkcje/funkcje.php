<?php
// Definicje funkcji
function f($x) {
    return ($x ** 2) - 5;
}

function g($x) {
    return 3 * sin($x) + cos($x);
}

function h($x) {
    return (0.5 * $x) + 1;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funkcje</title>
    <link rel="stylesheet" href="funkcje.css">
</head>

<body>
    <h1>Obliczanie wartości funkcji</h1>
    
    <p>Dla następujących funkcji obliczono ich wartości w zakresie od -3 do 3 co 0.5:</p>
    
    <ul>
        <li>f(x) = x<sup>2</sup> - 5</li>
        <li>g(x) = 3sin(x) + cos(x)</li>
        <li>f(x) = ½x + 1</li>
    </ul>

    <p><span>Zielonym</span> kolorem oznaczono najwyższą wartość z 3 funkcji w kolumnie.</p>

    <table>
        <tr>
            <th>x</th>

            <?php
            for ($x = -3; $x <= 3; $x += 0.5) {
                echo "<th>$x</th>";
            }
            ?>
        </tr>

        <tr>
            <td>f(x)</td>

            <?php
            for ($x = -3; $x <= 3; $x += 0.5) {
                if (f($x) == max(f($x), g($x), h($x))) {
                    echo "<td class='max'>", round(f($x), 2), "</td>";
                } else {
                    echo "<td>", round(f($x), 2), "</td>";
                }
            }
            ?>
        </tr>

        <tr>
            <td>g(x)</td>

            <?php
            for ($x = -3; $x <= 3; $x += 0.5) {
                if (g($x) == max(f($x), g($x), h($x))) {
                    echo "<td class='max'>", round(g($x), 2), "</td>";
                } else {
                    echo "<td>", round(g($x), 2), "</td>";
                }
            }
            ?>
        </tr>

        <tr>
            <td>g(x)</td>

            <?php
            for ($x = -3; $x <= 3; $x += 0.5) {
                if (h($x) == max(f($x), g($x), h($x))) {
                    echo "<td class='max'>", round(h($x), 2), "</td>";
                } else {
                    echo "<td>", round(h($x), 2), "</td>";
                }
            }
            ?>
        </tr>
    </table>
</body>
</html>
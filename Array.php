<!DOCTYPE html>
<html>
<head>
    <title>Merge Sort</title>
</head>
<body>
    <form method="post">
        <label>Ingrese números separados por espacios:</label><br>
        <input type="text" name="numeros" required>
        <button type="submit">Ordenar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        function mergeSort($arr) {
            $n = count($arr);
            if ($n <= 1) return $arr;

            $mid = intdiv($n, 2);
            $left = mergeSort(array_slice($arr, 0, $mid));
            $right = mergeSort(array_slice($arr, $mid));

            return merge($left, $right);
        }

        function merge($left, $right) {
            $result = [];
            while (count($left) > 0 && count($right) > 0) {
                if ($left[0] <= $right[0]) {
                    $result[] = array_shift($left);
                } else {
                    $result[] = array_shift($right);
                }
            }
            return array_merge($result, $left, $right);
        }

        $input = trim($_POST["numeros"]);
        $numeros = array_map('intval', explode(" ", $input));
        $ordenado = mergeSort($numeros);

        echo "<h3>Ordenado:</h3>";
        echo implode(" ", $ordenado);
    }
    ?>
</body>
</html>

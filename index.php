<?php
require 'vendor/autoload.php';
use MathParser\StdMathParser;
use MathParser\Interpreting\Evaluator;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $expression = trim($_POST['expression']);
        $a = trim(htmlspecialchars($_POST['inputA']));
        $b = trim(htmlspecialchars($_POST['inputB']));

if (empty($expression)) {
        $errors[] = "Expression cannot be empty!";
} else {
    $expression = filter_var($expression, FILTER_SANITIZE_STRING);

    echo fParser($expression, 2);
        }
    }

    function fParser(string $expression, int | float $value) 
    {
        $parser = new StdMathParser();

        $AST = $parser -> parse($expression);

        $evaluator = new Evaluator();

        $evaluator -> setVariables(['x' => $value]);
        $result = $AST -> accept($evaluator);
        return $result;
    }

    $midPoints = [];
    $notClose = true;
    $i = 0;
    $epsilon = 0.00000000000001;

?>

<?php
/*
while($notClose) {
    $imageAtA = f($a);
    $imageAtB = f($b);
    $midPoint = ($a + $b) / 2;
    $imageAtMid = f($midPoint);
    echo "({$i} ,{$a}, {$b}, {$midPoint}, {$imageAtMid})", "<br>";
    $midPoints[] = $midPoint;
    if (($imageAtA * $imageAtB) > 0) {
        break;
    }

    if(($imageAtMid * $imageAtA) < 0) {
        $b = $midPoint;
    } elseif(($imageAtMid * $imageAtB) < 0) {
        $a = $midPoint;
    }

    if( abs($a - $b) <= $epsilon) {
        echo "The root is {$midPoint}", "<br>";
        $notClose = false;
    }
    $i++;
}

print_r($midPoints);
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bisetion Method Computer</title>

    <style>
        table {
            width: 100%;
        }

        td {
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
        <div class="">
            <label for="expression">Expression</label>
            <input type="text" id="expression" value="<?= $_POST['expression'] ?? '' ?>" name="expression">
        </div>
        <div class="">
            <span>(</span>
            <span class="">
                <label for="inputA">a</label>
                <input type="text" id="inputA" value="<?= $_POST['inputA'] ?? '' ?>" name="inputA">
            </span>
            <span class="">
                <label for="inputB">b</label>
                <input type="text" id="inputB" value="<?= $_POST['inputB'] ?? '' ?>" name="inputB">
            </span>
            <span>)</span>
        </div>
        <button>Calculate</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>n</th>
                <th>a<sub>n</sub></th>
                <th>b<sub>n</sub></th>
                <th>x<sub>n + 1</sub> = (<span>a<sub>n</sub></span> + <span>b<sub>n</sub></span>)/2</th>
                <th>f(x<sub>n + 1</sub>)</th>
            </tr>
        </thead>
        <?php if (isset($expression) && isset($a) && isset($b)): ?>
        <tbody>
            <?php while($notClose): 
                    $imageAtA = fParser($expression, $a);
                    $imageAtB = fParser($expression, $b);
                    $midPoint = ($a + $b) / 2;
                    $imageAtMid = fParser($expression, $midPoint);
                ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= $a ?></td>
                    <td><?= $b ?></td>
                    <td><?= $midPoint ?></td>
                    <td><?= $imageAtMid ?></td>
                </tr>
                <?php
                    if (($imageAtA * $imageAtB) > 0) {
                        break;
                    }

                    if(($imageAtMid * $imageAtA) < 0) {
                        $b = $midPoint;
                    } elseif(($imageAtMid * $imageAtB) < 0) {
                        $a = $midPoint;
                    }

                    if( abs($a - $b) <= $epsilon) {
                        echo "The root is {$midPoint}", "<br>";
                        $notClose = false;
                    }

                    $i++;
                ?>
            <?php endwhile ?>
        </tbody>
        <?php endif ?>
    </table>
</body>
</html>
<?php

require_once __DIR__ . '/Calculator.php';
use src\Calculator;

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["operation"]) && isset($_POST["a"]) && isset($_POST["b"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $op = $_POST["operation"];

    $calc = new Calculator();
    switch($op) {
        case "add": {
            $result = $calc->add($a, $b);
            break;
        }
        case "sub": {
            $result = $calc->subtract($a, $b);
            break;
        }
        case "mul": {
            $result = $calc->multiply($a, $b);
            break;
        }
        case "div": {
            $result = $calc->divide($a, $b);
            break;
        }
        default: {
            $error = "Invalid operation!";
            break;
        }
    }
}
?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lb3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
<div class="d-flex justify-content-center align-items-center h-100">
    <form action="" method="POST" class="d-flex flex-column gap-2 w-75">
        <div class="mb-3">
            <label for="num-a" class="form-label">First number</label>
            <input type="number" placeholder="First number" name="a" required id="num-a" class="form-control" <?php if (isset($a)) { ?> value="<?php echo $a; ?>" <?php } ?>>
        </div>

        <select name="operation" required class="form-select" aria-label="Operation">
            <option value="add" <?php if(isset($op) && $op === "add") echo "selected" ?> >Add</option>
            <option value="sub" <?php if(isset($op) && $op === "sub") echo "selected" ?> >Subtract</option>
            <option value="mul" <?php if(isset($op) && $op === "mul") echo "selected" ?> >Multiply</option>
            <option value="div" <?php if(isset($op) && $op === "div") echo "selected" ?> >Divide</option>
        </select>

        <div class="mb-3">
            <label for="num-b" class="form-label">Second number</label>
            <input type="number" placeholder="Second number" name="b" required id="num-b" class="form-control" <?php if (isset($b)) { ?> value="<?php echo $b; ?>" <?php } ?>>
        </div>

        <button type="submit" class="btn btn-primary">Calculate</button>

        <?php if (isset($result)) { ?>
            <div class="mb-3">
                <label for="num-result" class="form-label">Result</label>
                <input type="number" placeholder="Result" id="num-result" class="form-control" disabled value="<?php echo $result; ?>">
            </div>
        <?php } ?>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</div>
</body>
</html>

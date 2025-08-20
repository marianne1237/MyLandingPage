<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];

    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operator) {
            case "+":
                $result = $num1 + $num2;
                break;
            case "-":
                $result = $num1 - $num2;
                break;
            case "×":
                $result = $num1 * $num2;
                break;
            case "÷":
                if ($num2 == 0) {
                    $result = "Error: Division by zero!";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            default:
                $result = "Invalid operation!";
        }
    } else {
        $result = "Please enter valid numbers!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Colorful PHP Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .calculator {
            width: 350px;
            padding: 25px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            color: #333;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 10px;
            border: 2px solid #4facfe;
            outline: none;
            text-align: center;
        }
        .buttons {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
        }
        button {
            width: 60px;
            height: 50px;
            font-size: 20px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            transform: scale(1.1);
        }
        .add { background: #4caf50; color: white; }
        .subtract { background: #f44336; color: white; }
        .multiply { background: #ff9800; color: white; }
        .divide { background: #2196f3; color: white; }
        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            background: #f1f1f1;
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="calculator">
    <h2>Calculator</h2>
    <form method="post">
        <input type="text" name="num1" placeholder="Enter first number" required>
        <input type="text" name="num2" placeholder="Enter second number" required>

        <div class="buttons">
            <button type="submit" name="operator" value="+" class="add">+</button>
            <button type="submit" name="operator" value="-" class="subtract">-</button>
            <button type="submit" name="operator" value="×" class="multiply">×</button>
            <button type="submit" name="operator" value="÷" class="divide">÷</button>
        </div>
    </form>

    <?php if ($result !== ""): ?>
        <div class="result">Result: <?= htmlspecialchars($result) ?></div>
    <?php endif; ?>
</div>

</body>
</html>

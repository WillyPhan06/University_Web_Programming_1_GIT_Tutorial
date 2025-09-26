<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calculator Form</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>Simple Calculator</h1>
    <form action="" method="post">
        <label for="val1">Value 1:</label>
        <input type="number" name="val1" id="val1" required>
        <br><br>

        <label for="val2">Value 2:</label>
        <input type="number" name="val2" id="val2" required>
        <br><br>

        <label>Operation:</label><br>
        <input type="radio" name="calc" value="add" required> Add (+)<br>
        <input type="radio" name="calc" value="sub"> Subtract (−)<br>
        <input type="radio" name="calc" value="mul"> Multiply (×)<br>
        <input type="radio" name="calc" value="div"> Divide (÷)<br>
        <br>

        <button type="submit">Calculate</button>
    </form>
</body>
</html>

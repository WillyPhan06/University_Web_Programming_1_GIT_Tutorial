<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1 style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></h1>
    <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Back to calculator</a>
</body>
</html>

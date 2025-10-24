<?php
if (isset($_POST['joketext'])) {
    try {
        include 'includes/DatabaseConnection.php';

        $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext'], PDO::PARAM_STR);
        $stmt->bindValue(':id', $_POST['id'], PDO::PARAM_INT);
        $stmt->execute();

        header('Location: jokes.php');
        exit;
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    if (!isset($_GET['id'])) {
        header('Location: jokes.php');
        exit;
    }

    try {
        include 'includes/DatabaseConnection.php';

        $sql = 'SELECT id, joketext FROM joke WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        $joke = $stmt->fetch();

        if (!$joke) {
            throw new Exception('Joke not found');
        }

        $title = 'Edit joke';
        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    } catch (Exception $e) {
        $title = 'An error has occurred';
        $output = 'Unable to load joke: ' . $e->getMessage();
    }
}

include 'templates/layout.html.php';
?>

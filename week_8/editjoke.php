<?php
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunctions.php';

if (isset($_POST['joketext'])) {
    try {
        updateJoke($pdo, $_POST['id'], $_POST['joketext']);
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
        $joke = getJoke($pdo, $_GET['id']);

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

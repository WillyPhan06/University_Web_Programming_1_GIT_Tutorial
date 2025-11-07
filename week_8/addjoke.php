<?php
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunctions.php';

// Fetch authors and categories for dropdowns
try {
    $authors = query($pdo, 'SELECT id, name FROM author ORDER BY name')->fetchAll();
    $categories = query($pdo, 'SELECT id, name FROM category ORDER BY name')->fetchAll();
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}

if(isset($_POST['joketext'])){
    try{
        $imageFileName = null;
        if (!empty($_FILES['jokeimage']) && $_FILES['jokeimage']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['jokeimage'];
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if ($file['error'] === UPLOAD_ERR_OK && in_array(mime_content_type($file['tmp_name']), $allowed)) {
                if ($file['size'] <= 2 * 1024 * 1024) {
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $imageFileName = uniqid('img_', true) . '.' . $ext;
                    $destination = __DIR__ . '/images/' . $imageFileName;
                    move_uploaded_file($file['tmp_name'], $destination);
                } else {
                    throw new Exception('Uploaded file is too large. Max 2MB.');
                }
            } else {
                throw new Exception('Invalid image file uploaded.');
            }
        }

        $authorid = !empty($_POST['authorid']) ? $_POST['authorid'] : null;
        $categoryid = !empty($_POST['categoryid']) ? $_POST['categoryid'] : null;
        
        insertJoke($pdo, $_POST['joketext'], $authorid, $categoryid, $imageFileName);

        header('Location: jokes.php');
        exit;

    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';
?>

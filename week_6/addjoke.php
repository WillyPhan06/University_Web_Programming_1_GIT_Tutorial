<?php
if(isset($_POST['joketext'])){
    try{
        include 'includes/DatabaseConnection.php';

        $joketext = $_POST['joketext'];
        $imageFileName = null;
        // Handle file upload if present
        if (!empty($_FILES['jokeimage']) && $_FILES['jokeimage']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['jokeimage'];
            // Basic validation
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if ($file['error'] === UPLOAD_ERR_OK && in_array(mime_content_type($file['tmp_name']), $allowed)) {
                if ($file['size'] <= 2 * 1024 * 1024) { // 2MB limit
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

        $sql = 'INSERT INTO joke SET 
        joketext = :joketext,
        jokedate = CURDATE(),
        jokeimage = :jokeimage';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $joketext, PDO::PARAM_STR);
        $stmt->bindValue(':jokeimage', $imageFileName, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: jokes.php');
        
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
        
    }
}else{
    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
    
}
include 'templates/layout.html.php';
?>
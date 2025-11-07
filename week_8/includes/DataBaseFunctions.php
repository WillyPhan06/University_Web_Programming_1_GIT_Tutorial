<?php

function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function totalJokes($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}

function getJoke($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameters);
    return $query->fetch();
}

function updateJoke($pdo, $id, $joketext) {
    $parameters = [
        ':id' => $id,
        ':joketext' => $joketext
    ];
    query($pdo, 'UPDATE joke SET joketext = :joketext WHERE id = :id', $parameters);
}

function deleteJoke($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM joke WHERE id = :id', $parameters);
}

function insertJoke($pdo, $joketext, $authorid = null, $categoryid = null, $jokeimage = null) {
    $parameters = [
        ':joketext' => $joketext,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid,
        ':jokeimage' => $jokeimage
    ];
    
    $sql = 'INSERT INTO joke SET 
            joketext = :joketext,
            jokedate = CURDATE(),
            authorid = :authorid,
            categoryid = :categoryid,
            jokeimage = :jokeimage';
            
    query($pdo, $sql, $parameters);
}

function allJokes($pdo) {
    $sql = 'SELECT joke.id, joketext, jokeimage, jokedate, 
            author.name AS authorname, category.name AS categoryname
            FROM joke
            LEFT JOIN author ON joke.authorid = author.id
            LEFT JOIN category ON joke.categoryid = category.id';
    return query($pdo, $sql);
}
?>
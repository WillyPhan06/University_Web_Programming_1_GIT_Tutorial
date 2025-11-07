<h2>Edit joke</h2>

<form action="" method="post">
    <label for="joketext">Joke text</label>
    <textarea name="joketext" rows="5" cols="60"><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></textarea>
    <input type="hidden" name="id" value="<?=htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8')?>">
    <input type="submit" value="Update">
    <a href="jokes.php" style="margin-left:1em;">Cancel</a>
</form>

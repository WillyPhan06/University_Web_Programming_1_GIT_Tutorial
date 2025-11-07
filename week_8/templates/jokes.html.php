<p><?=$totalJokes?> jokes have been submitted to the Internet Joke Database.</p>

<?php foreach ($jokes as $joke): ?>
    <blockquote>
        <?php if (!empty($joke['jokeimage'])): ?>
            <div class="joke-image">
                <img src="images/<?=htmlspecialchars($joke['jokeimage'], ENT_QUOTES, 'UTF-8')?>" alt="Joke image" style="max-width:200px; display:block; margin-bottom:0.5em;">
            </div>
        <?php endif; ?>

        <?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?><br>
        <?=htmlspecialchars($joke['categoryname'], ENT_QUOTES, 'UTF-8')?><br>

        <!-- Author name and Edit link -->
        (by 
            <a href="#" style="color:blue; text-decoration:underline;">
                <?= htmlspecialchars($joke['authorname'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?>
            </a>
        )
        &nbsp;
        <a href="editjoke.php?id=<?=htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8')?>" style="color:purple; text-decoration:underline;">Edit</a>

        <br>

        <small>Posted on: <?=htmlspecialchars($joke['jokedate'], ENT_QUOTES, 'UTF-8')?></small>

    <form action="deletejoke.php" method="post" style="margin-top:0.5em;">
        <input type="hidden" name="id" value="<?=$joke['id']?>">
        <input type="submit" value="Delete">
    </form>
    </blockquote>
<?php endforeach; ?>
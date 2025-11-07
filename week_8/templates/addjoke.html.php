<form action="" method="post" enctype="multipart/form-data">
    <label for="joketext">Type your joke here:</label>
    <textarea name="joketext" rows="3" cols="40"></textarea>

    <label for="jokeimage">Optional image:</label>
    <input type="file" name="jokeimage" accept="image/*">

    <label for="authorid">Author:</label>
    <select name="authorid">
        <option value="">None</option>
        <?php foreach($authors as $author): ?>
            <option value="<?= htmlspecialchars($author['id']) ?>"><?= htmlspecialchars($author['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="categoryid">Category:</label>
    <select name="categoryid">
        <option value="">None</option>
        <?php foreach($categories as $category): ?>
            <option value="<?= htmlspecialchars($category['id']) ?>"><?= htmlspecialchars($category['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Add">
</form>

<link rel="stylesheet" href="style.css">

<h2>Employee Database</h2>

<a href="index.php?action=create">Add Employee</a>

<ul>
<?php foreach ($employees as $e): ?>
    <li>
        <strong><?= $e['name'] ?></strong> – <?= $e['title'] ?>
        <br>
        Skills:
        <ul>
        <?php foreach (explode(',', $e['skills']) as $skill): ?>
            <li><?= trim($skill) ?></li>
        <?php endforeach; ?>
        </ul>

        <a href="index.php?action=edit&id=<?= $e['id'] ?>">Edit</a> |
        <a href="index.php?action=delete&id=<?= $e['id'] ?>">Delete</a>
    </li>
<?php endforeach; ?>
</ul>

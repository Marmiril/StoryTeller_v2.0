<?php 
require_once "./includes/db_connection.php";
// DATA 
$stmt = $pdo->prepare("
    SELECT t.id, t.title, t.theme, t.createdAt, t.current_step,
        u.username AS author
    FROM tales t
    JOIN users u ON t.author = u.id
    ORDER BY t.createdAt DESC
");
$stmt->execute();
$tales = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="column-left"> 
    <h2>Unfinished Tales</h2>

    <table>
        <thead>
            <tr>
                <th>TITLE</th>
                <th>THEME</th>
                <th>AUTHOR</th>
                <th>STEP</th>
                <th>CREATED</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($tales as $tale): ?>
            <tr>
                <td>
                    <a href="/StoryTeller_v2.0/views/tale-fragment.php" data-tale="<?= $tale['id']; ?>">
                        <?= htmlspecialchars($tale['title']); ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($tale['theme']); ?></td>
                <td><?= htmlspecialchars($tale['author']); ?></td>
                <td><?= htmlspecialchars($tale['current_step']); ?></td>
                <td><?= htmlspecialchars($tale['createdAt']); ?></td>
            </tr>
            <?php endforeach; ?>            
        </tbody>
    </table>

</section>
<?php
declare(strict_types=1);
require 'includes/database-connection.php';
require 'includes/functions.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    include 'page-not-found.php';
    exit;
}

$sql = "SELECT b.typeOfBirds, b.summary, b.content, b.created, b.category_id, b.member_id,
            c.name AS category,
            CONCAT(m.forename, ' ', m.surname) AS author,
            i.file AS image_file,
            i.alt  AS image_alt
          FROM birds AS b
          JOIN category AS c ON b.category_id = c.id
          JOIN member   AS m ON b.member_id   = m.id
          LEFT JOIN image AS i ON b.image_id  = i.id
         WHERE b.id = :id AND b.published = 1;";

$article = pdo($pdo, $sql, [$id])->fetch();
if (!$article) {
    include 'page-not-found.php';
    exit;
}

$sql        = "SELECT id, name FROM category WHERE navigation = 1;";
$navigation = pdo($pdo, $sql)->fetchAll();

$section     = $article['category_id'];
$title       = $article['typeOfBirds'];
$description = $article['summary'];

include 'includes/header.php';
?>

<main class="article container" id="content">
    <section class="image">
        <img src="uploads/<?= html_escape($article['image_file'] ?? 'blank.png') ?>"
             alt="<?= html_escape($article['image_alt']) ?>">
    </section>
    <section class="text">
        <h1><?= html_escape($article['typeOfBirds']) ?></h1>
        <div class="date"><?= format_date($article['created']) ?></div>
        <div class="content"><?= html_escape($article['content']) ?></div>
        <p class="credit">
            Posted in
            <a href="category.php?id=<?= $article['category_id'] ?>">
                <?= html_escape($article['category']) ?>
            </a>
            by
            <a href="#">
                <?= html_escape($article['author']) ?>
            </a>
        </p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
<?php
declare(strict_types=1);
require 'includes/database-connection.php';
require 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    include 'page-not-found.php';
    exit;
}

$sql    = "SELECT forename, surname, joined, picture FROM member WHERE id = :id;";
$member = pdo($pdo, $sql, [$id])->fetch();
if (!$member) {
    include 'page-not-found.php';
    exit;
}

$sql = "SELECT b.id, b.typeOfBirds, b.summary, b.category_id, b.member_id,
               c.name AS category,
               CONCAT(m.forename, ' ', m.surname) AS author,
               i.file AS image_file,
               i.alt  AS image_alt
          FROM birds    AS b
          JOIN category AS c ON b.category_id = c.id
          JOIN member   AS m ON b.member_id   = m.id
          LEFT JOIN image AS i ON b.image_id  = i.id
         WHERE b.member_id = :id AND b.published = 1
         ORDER BY b.id DESC;";
$articles = pdo($pdo, $sql, [$id])->fetchAll();

$sql        = "SELECT id, name FROM category WHERE navigation = 1;";
$navigation = pdo($pdo, $sql)->fetchAll();

$section     = null;
$title       = $member['forename'] . ' ' . $member['surname'];
$description = $title . ' on Birds of the World';

include 'includes/header.php';
?>

<main class="container" id="content">
    <section class="header">
        <h1><?= html_escape($member['forename'] . ' ' . $member['surname']) ?></h1>
        <p class="member"><b>Member since:</b> <?= format_date($member['joined']) ?></p>
        <img src="uploads/<?= html_escape($member['picture'] ?? 'member.png') ?>"
             alt="<?= html_escape($member['forename']) ?>" class="profile"><br>
    </section>

    <section class="grid">
        <?php foreach ($articles as $article) { ?>
            <article class="summary">
                <a href="article.php?id=<?= $article['id'] ?>">
                    <img src="uploads/<?= html_escape($article['image_file'] ?? 'blank.png') ?>"
                         alt="<?= html_escape($article['image_alt']) ?>">
                    <h2><?= html_escape($article['typeOfBirds']) ?></h2>
                    <p><?= html_escape($article['summary']) ?></p>
                </a>
                <p class="credit">
                    Posted in
                    <a href="category.php?id=<?= $article['category_id'] ?>">
                        <?= html_escape($article['category']) ?>
                    </a>
                    by
                    <a href="member.php?id=<?= $article['member_id'] ?>">
                        <?= html_escape($article['author']) ?>
                    </a>
                </p>
            </article>
        <?php } ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
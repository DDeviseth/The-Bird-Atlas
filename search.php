<?php
declare(strict_types = 1);
require 'includes/database-connection.php';
require 'includes/functions.php';


$term     = filter_input(INPUT_GET, 'term');
$show     = filter_input(INPUT_GET, 'show', FILTER_VALIDATE_INT) ?? 3;
$from     = filter_input(INPUT_GET, 'from', FILTER_VALIDATE_INT) ?? 0;
$count    = 0;
$articles = [];

if ($term) {
    $arguments['term1'] = '%' . $term . '%';
    $arguments['term2'] = '%' . $term . '%';
    $arguments['term3'] = '%' . $term . '%';

    $sql = "SELECT COUNT(typeOfBirds) FROM birds
             WHERE typeOfBirds LIKE :term1
                OR summary     LIKE :term2
                OR content     LIKE :term3
               AND published = 1;";
    $count = pdo($pdo, $sql, $arguments)->fetchColumn();

    if ($count > 0) {
        $arguments['show'] = $show;
        $arguments['from'] = $from;

        $sql = "SELECT b.id, b.typeOfBirds, b.summary, b.category_id, b.member_id,
                       c.name AS category,
                       CONCAT(m.forename, ' ', m.surname) AS author,
                       i.file AS image_file,
                       i.alt  AS image_alt
                  FROM birds      AS b
                  JOIN category   AS c ON b.category_id = c.id
                  JOIN member     AS m ON b.member_id   = m.id
                  LEFT JOIN image AS i ON b.image_id    = i.id
                 WHERE b.typeOfBirds LIKE :term1
                    OR b.summary     LIKE :term2
                    OR b.content     LIKE :term3
                   AND b.published = 1
              ORDER BY b.id DESC
                 LIMIT :show
                OFFSET :from;";
        $articles = pdo($pdo, $sql, $arguments)->fetchAll();
    }
}

if ($count > $show) {
    $total_pages  = ceil($count / $show);
    $current_page = ceil($from / $show) + 1;
}

$sql         = "SELECT id, name FROM category WHERE navigation = 1;";
$navigation  = pdo($pdo, $sql)->fetchAll();
$section     = '';
$title       = 'Search results for ' . $term;
$description = $title . ' on Birds of the World';
?>
<?php include 'includes/header.php'; ?>
  <main class="container" id="content">
    <section class="header">
      <form action="search.php" method="get" class="form-search">
        <label for="search"><span>Search for: </span></label>
        <input type="text" name="term" value="<?= html_escape($term) ?>"
               id="search" placeholder="Enter search term"
        /><input type="submit" value="Search" class="btn btn-search" />
      </form>
      <?php if ($term) { ?><p><b>Matches found:</b> <?= $count ?></p><?php } ?>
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
          Posted in <a href="category.php?id=<?= $article['category_id'] ?>">
          <?= html_escape($article['category']) ?></a>
          by <a href="member.php?id=<?= $article['member_id'] ?>">
          <?= html_escape($article['author']) ?></a>
        </p>
      </article>
      <?php } ?>
    </section>

    <?php if ($count > $show) { ?>
    <nav class="pagination" role="navigation" aria-label="Pagination Navigation">
      <ul>
      <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
        <li>
          <a href="?term=<?= $term ?>&show=<?= $show ?>&from=<?= (($i - 1) * $show) ?>"
            class="btn <?= ($i == $current_page) ? 'active" aria-current="true' : '' ?>">
            <?= $i ?>
          </a>
        </li>
      <?php } ?>
      </ul>
    </nav>
    <?php } ?>

  </main>
<?php include 'includes/footer.php'; ?>
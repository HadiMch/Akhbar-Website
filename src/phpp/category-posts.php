<?php
require_once __DIR__ . '/partials/header.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: ' . ROOT_URL . 'blog.php');
    exit();
}

$categoryStmt = $connection->prepare(
    'SELECT categories_title FROM categories WHERE categories_id = ? LIMIT 1'
);
$categoryStmt->bind_param('i', $id);
$categoryStmt->execute();
$category = $categoryStmt->get_result()->fetch_assoc();
$categoryStmt->close();

if (!$category) {
    header('Location: ' . ROOT_URL . 'blog.php');
    exit();
}

$stmt = $connection->prepare(
    'SELECT posts.*, categories.categories_title,
            users.users_firstname, users.users_lastname, users.users_avatar
     FROM posts
     LEFT JOIN categories ON categories.categories_id = posts.category_id
     LEFT JOIN users ON users.users_id = posts.author_id
     WHERE posts.category_id = ?
     ORDER BY posts.posts_datetime DESC'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$posts = $stmt->get_result();
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<header class="category-title">
    <h2><?= $escape($category['categories_title']) ?></h2>
</header>
<section class="posts">
    <div class="container posts-container">
        <?php while ($post = $posts->fetch_assoc()) : ?>
            <article class="post">
                <div class="post-thumbnail">
                    <img src="./images/<?= $escape($post['posts_thumbnail']) ?>" alt="">
                </div>
                <div class="post-info">
                    <a href="<?= $escape(ROOT_URL) ?>category-posts.php?id=<?= (int) $post['category_id'] ?>" class="category-button"><?= $escape($post['categories_title']) ?></a>
                    <h3 class="post-title"><a href="<?= $escape(ROOT_URL) ?>post.php?id=<?= (int) $post['posts_id'] ?>"><?= $escape($post['posts_title']) ?></a></h3>
                    <p class="post-body"><?= $escape(substr((string) $post['posts_body'], 0, 100)) ?>...</p>
                    <div class="post-author">
                        <div class="post-author-avatar">
                            <img src="images/<?= $escape($post['users_avatar']) ?>" alt="">
                        </div>
                        <div class="post-author-info">
                            <h5>By: <?= $escape($post['users_firstname'] . ' ' . $post['users_lastname']) ?></h5>
                            <small><?= $escape(date('M d, Y - H:i', strtotime($post['posts_datetime']))) ?></small>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<section class="category-buttons">
    <div class="container category-buttons-container">
        <?php
        $allCategories = $connection->query('SELECT categories_id, categories_title FROM categories');
        while ($item = $allCategories->fetch_assoc()) :
        ?>
            <a href="<?= $escape(ROOT_URL) ?>category-posts.php?id=<?= (int) $item['categories_id'] ?>" class="category-button"><?= $escape($item['categories_title']) ?></a>
        <?php endwhile; ?>
    </div>
</section>
<?php
$stmt->close();
include __DIR__ . '/partials/footer.php';

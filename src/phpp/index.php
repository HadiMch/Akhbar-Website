<?php
require_once __DIR__ . '/partials/header.php';

$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$renderPostCard = static function ($post) use ($escape) {
?>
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
<?php
};

$featuredStmt = $connection->prepare(
    'SELECT posts.*, categories.categories_title,
            users.users_firstname, users.users_lastname, users.users_avatar
     FROM posts
     LEFT JOIN categories ON categories.categories_id = posts.category_id
     LEFT JOIN users ON users.users_id = posts.author_id
     WHERE posts.posts_isfeatured = 1
     ORDER BY posts.posts_datetime DESC
     LIMIT 1'
);
$featuredStmt->execute();
$featured = $featuredStmt->get_result()->fetch_assoc();

$postsStmt = $connection->prepare(
    'SELECT posts.*, categories.categories_title,
            users.users_firstname, users.users_lastname, users.users_avatar
     FROM posts
     LEFT JOIN categories ON categories.categories_id = posts.category_id
     LEFT JOIN users ON users.users_id = posts.author_id
     ORDER BY posts.posts_datetime DESC
     LIMIT 9'
);
$postsStmt->execute();
$posts = $postsStmt->get_result();
?>
<?php if ($featured) : ?>
<section class="featured">
    <div class="container featured-container">
        <div class="post-thumbnail">
            <img src="./images/<?= $escape($featured['posts_thumbnail']) ?>" alt="">
        </div>
        <div class="post-info">
            <a href="<?= $escape(ROOT_URL) ?>category-posts.php?id=<?= (int) $featured['category_id'] ?>" class="category-button"><?= $escape($featured['categories_title']) ?></a>
            <h2 class="post-title"><a href="<?= $escape(ROOT_URL) ?>post.php?id=<?= (int) $featured['posts_id'] ?>"><?= $escape($featured['posts_title']) ?></a></h2>
            <p class="post-body"><?= $escape(substr((string) $featured['posts_body'], 0, 100)) ?>...</p>
            <div class="post-author">
                <div class="post-author-avatar">
                    <img src="images/<?= $escape($featured['users_avatar']) ?>" alt="">
                </div>
                <div class="post-author-info">
                    <h5>By: <?= $escape($featured['users_firstname'] . ' ' . $featured['users_lastname']) ?></h5>
                    <small><?= $escape(date('M d, Y - H:i', strtotime($featured['posts_datetime']))) ?></small>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
<section class="posts">
    <div class="container posts-container">
        <?php while ($post = $posts->fetch_assoc()) { $renderPostCard($post); } ?>
    </div>
</section>
<section class="category-buttons">
    <div class="container category-buttons-container">
        <?php
        $allCategories = $connection->query('SELECT categories_id, categories_title FROM categories');
        while ($category = $allCategories->fetch_assoc()) :
        ?>
            <a href="<?= $escape(ROOT_URL) ?>category-posts.php?id=<?= (int) $category['categories_id'] ?>" class="category-button"><?= $escape($category['categories_title']) ?></a>
        <?php endwhile; ?>
    </div>
</section>
<?php
$featuredStmt->close();
$postsStmt->close();
include __DIR__ . '/partials/footer.php';

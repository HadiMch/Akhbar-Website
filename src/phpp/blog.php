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

$stmt = $connection->prepare(
    'SELECT posts.*, categories.categories_title,
            users.users_firstname, users.users_lastname, users.users_avatar
     FROM posts
     LEFT JOIN categories ON categories.categories_id = posts.category_id
     LEFT JOIN users ON users.users_id = posts.author_id
     ORDER BY posts.posts_datetime DESC'
);
$stmt->execute();
$posts = $stmt->get_result();
?>
<section class="search-bar">
    <form class="container search-bar-container" action="<?= $escape(ROOT_URL) ?>search.php" method="get">
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="search" name="search" placeholder="Search">
        </div>
        <button type="submit" name="submit" class="btn">Go</button>
    </form>
</section>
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
$stmt->close();
include __DIR__ . '/partials/footer.php';

<?php
require_once __DIR__ . '/partials/header.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: ' . ROOT_URL . 'blog.php');
    exit();
}

$stmt = $connection->prepare(
    'SELECT posts.*, users.users_firstname, users.users_lastname, users.users_avatar
     FROM posts
     LEFT JOIN users ON users.users_id = posts.author_id
     WHERE posts.posts_id = ?
     LIMIT 1'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) {
    header('Location: ' . ROOT_URL . 'blog.php');
    exit();
}

$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<section class="singlepost">
    <div class="container singlepost-container">
        <h2><?= $escape($post['posts_title']) ?></h2>
        <div class="post-author">
            <div class="post-author-avatar">
                <img src="./images/<?= $escape($post['users_avatar']) ?>" alt="">
            </div>
            <div class="post-author-info">
                <h5>By: <?= $escape($post['users_firstname'] . ' ' . $post['users_lastname']) ?></h5>
                <small><?= $escape(date('M d, Y - H:i', strtotime($post['posts_datetime']))) ?></small>
            </div>
        </div>
        <div class="singlepost-thumbnail">
            <img src="images/<?= $escape($post['posts_thumbnail']) ?>" alt="">
        </div>
        <p><?= nl2br($escape($post['posts_body'])) ?></p>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>

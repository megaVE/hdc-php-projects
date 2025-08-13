<?php
include "templates/header.php";

$post_id = $_GET['id'];
foreach ($posts as $post) {
    if ($post['id'] == $post_id) {
        $current_post = $post;
        break;
    }
}
?>
<main id="post-container">
    <div class="content-container">
        <h1 id="main-title">
            <?= $current_post['title'] ?>
        </h1>
        <p id="post-description">
            <?= $current_post['description'] ?>
        </p>
        <div class="img-container">
            <img src="<?= $BASE_URL ?>/img/<?= $current_post['img'] ?>" alt="<?= $current_post['title'] ?>">
        </div>
        <p class="post-content">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corrupti sit quos voluptatum voluptate ipsum,
            dolorem ipsam distinctio eaque voluptatem id aspernatur repellat dolorum incidunt harum eius dolores ad!
            Porro, incidunt?
            Optio, vel dolorum! Tenetur sapiente dolorem in earum suscipit aliquid quo reiciendis error alias, dolor
            voluptatem quod, tempore voluptatum necessitatibus, atque incidunt ratione. Beatae optio quis maiores.
            Optio, doloribus enim!
            Ab quibusdam, delectus harum corrupti itaque libero qui officiis eaque eos aspernatur molestias omnis
            commodi at consectetur vero ad dolore. Laborum veritatis, explicabo modi maiores nesciunt ipsam distinctio
            odio consequatur.
        </p>
    </div>
    <aside class="nav-container">
        <h3 id="tags-title">
            Tags
        </h3>
        <ul id="tags-list">
            <?php foreach ($current_post['tags'] as $tag): ?>
                <li>
                    <a href="#">
                        <?= $tag ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <h3 id="categories-title">
            Categorias
        </h3>
        <ul id="categories-list">
            <?php foreach ($categories as $category): ?>
                <li>
                    <a href="#">
                        <?= $category ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>
</main>
<?php
include "templates/footer.php";
?>
<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
$logged = true;
$user_id = $_SESSION['user_id'];
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0"); 
$notFound = 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
        if (isset($_GET['search'])) {
            echo "search '" . htmlspecialchars($_GET['search']) . "'";
        } else {
            echo "index";
        } ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script>
      function preventBack(){window.history.forward();}
      setTimeout(preventBack, 0);
      window.onunload = function(){};
    </script>
</head>
<body>
    <?php 
    include 'inc/NavBar.php';
    include_once("admin/data/Post.php");
    include_once("db_conn.php");

    if (isset($_GET['search'])) {
        $key = $_GET['search'];
        $posts = serach($conn, $key);
        if ($posts == 0) {
            $notFound = 1;
        }
    } else {
        $posts = getAll($conn);
    }
    $categories = get5Categoies($conn); 
    if ($posts != 0) {
        $posts = array_reverse($posts);
    }
    ?>

    <div class="container mt-5">
        <div class="row">
            <!-- Main Blog Section -->
            <main class="col-md-8">
                <h1 class="mb-4 fs-3">
                    <?php 
                    if (isset($_GET['search'])) {
                        echo "Search <b>'" . htmlspecialchars($_GET['search']) . "'</b>";
                    }
                    ?>
                </h1>

                <?php if ($posts != 0) { ?>
                    <div class="row">
                    <?php foreach ($posts as $post) { ?>
                        <div class="col-12 mb-4">
                            <div class="card main-blog-card">
                                <img src="upload/blog/<?= $post['cover_url'] ?>" class="card-img-top" alt="Post Image">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $post['post_title'] ?></h5>
                                    <p class="card-text"><?= substr(strip_tags($post['post_text']), 0, 200) ?>...</p>
                                    <a href="index-view.php?post_id=<?= $post['post_id'] ?>" class="btn btn-primary">Read more</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-warning">
                        <?php if ($notFound) { ?>
                            No search results found - <b>key = '<?= htmlspecialchars($_GET['search']) ?>'</b>
                        <?php } else { ?>
                            No posts yet.
                        <?php } ?>
                    </div>
                <?php } ?>
            </main>

            <!-- Sidebar -->
            <aside class="col-md-4">
                <div class="list-group category-aside">
                    <a href="#" class="list-group-item list-group-item-action active">Category</a>
                    <?php foreach ($categories as $category) { ?>
                        <a href="category.php?category_id=<?= $category['id'] ?>" class="list-group-item list-group-item-action">
                            <?= $category['category'] ?>
                        </a>
                    <?php } ?>
                </div>
            </aside>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
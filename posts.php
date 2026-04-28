<?php include('layouts/navbar.php');
include('model/posts/select_posts.php');
include('model/categories/select_category.php');

?>

<div class="categories">
<a href="posts.php">All</a>
 <?php foreach ($select_cate as $cats): ?>
<a href="posts.php?id=<?php echo $cats['id'];?>"><?php echo $cats['name'];?></a>
  <?php endforeach ?>
</div>

<!-- <h1 class="title">All Posts</h1> -->
<div class="container">

  <?php foreach ($select_posts as $posts): ?>
    <div class="blog-card">
    <div class="blog-img">
            <img src="Admin/uploads/<?php echo $posts['image']; ?>" alt="">
        </div>

      <div class="blog-content">
        <span class="tag"><?php echo $posts['category_name']; ?></span>

        <h3><?php echo $posts['title']; ?></h3>

          <?php
          $content = $posts['content'];

          $short_content = substr($content, 0, 200);
          ?>
        <p>
          <?php echo $short_content ?>
        </p>

        <div class="blog-footer">
          <span><?php echo $posts['created_at']; ?></span>
          <a href="post.php?id=<?php echo $posts['id'];?>">Read More</a>
        </div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<?php include('layouts/footer.php'); ?>
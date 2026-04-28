<?php include('layouts/navbar.php');
include('model/posts/select_posts.php');
include('model/users/show_user.php');
?>

<div class="container-profile">

    <!-- بيانات المستخدم -->
    <div class="profile">
        <h2><?php echo $user['name'];?></h2>
        <p><?php echo $user['email'];?></p>
    </div>

</div>

    <h1 class="title">Show Posts</h1>
<div class="container">

  <?php foreach ($posts_user as $posts): ?>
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

        <span><?php echo $posts['created_at']; ?></span>
        <div class="blog-footer">
          <a href="post.php?id=<?php echo $posts['id'];?>">Read More</a>
          <a href="edit_post.php?id=<?php echo $posts['id'];?>">Edit</a>
          <a href="model/posts/delete_post.php?id=<?php echo $posts['id'];?>">Delete</a>
        </div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<?php include('layouts/footer.php');?>
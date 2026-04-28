<?php 
include('layouts/navbar.php');
include('admin/config/connect.php');

$search = $_POST['search'];


$sql = "SELECT posts.*, users.name as user_name, categories.name as category_name
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        INNER JOIN categories ON posts.category_id = categories.id
        WHERE title = '$search'";

$select = mysqli_query($connect,$sql);

$num = mysqli_num_rows($select);

if($num >0)
    {
        $row = mysqli_fetch_assoc($select);
    }

?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="posts-search text-center">
        <div class="container">
            
            <h2>posts on Your Search <a href="#" class="text-white"><?php echo $search?></a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



<div class="container">

    <div class="blog-card">
    <div class="blog-img">
            <img src="Admin/uploads/<?php echo $row['image']; ?>" alt="">
        </div>

      <div class="blog-content">
        <span class="tag"><?php echo $row['category_name']; ?></span>

        <h3><?php echo $row['title']; ?></h3>

          <?php
          $content = $row['content'];

          $short_content = substr($content, 0, 200);
          ?>
        <p>
          <?php echo $short_content ?>
        </p>

        <span><?php echo $row['created_at']; ?></span>
        <div class="blog-footer">
          <a href="post.php?id=<?php echo $row['id'];?>">Read More</a>
        </div>
      </div>
    </div>
</div>


   <?php include('layouts/footer.php');?>
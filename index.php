<?php include('layouts/navbar.php');
include('model/categories/select_category.php');


?>
  <main id="content" class="site-main">
    <section class="hero">
      <div class="container hero-inner">
        <div class="hero-copy">
          <h1 class="hero-title">Clean modern reading.</h1>
          <p class="hero-subtitle">
            A modern blog platform built for easy writing, editing, and publishing with a simple and efficient admin
            experience.</p>
        </div>

        <form action="search_post.php" method="POST" class="search" role="search" data-search>
          <label class="sr-only" for="searchInput">Search posts</label>
          <input id="searchInput" class="search-input" type="search" name="search"
            placeholder="Search by title or description…" autocomplete="off" data-search-input />
          <button class="btn btn-primary search-btn" type="4">Search</button>
        </form>
      </div>
    </section>

    <h1 class="title">Show Categories</h1>
    <div class="container">
    <?php 
    
    foreach(getlatest('*','categories','3') as $categories):?>

    <div class="blog-card">
        <div class="blog-img">
            <img src="Admin/uploads/<?php echo $categories['image']; ?>" alt="">
        </div>

      <div class="blog-content">
        <h3><?php echo $categories['name']; ?></h3>

        <p>
          <?php echo $categories['description']; ?>
        </p>

        <div class="blog-footer">
          <span><?php echo $categories['created_at']; ?></span>
        </div>
      </div>
    </div>
<?php endforeach?>
    </div>

    <h1 class="title">Show Posts</h1>
    <div class="container">
      <?php 
    foreach(getlatest('*','posts','6') as $posts):?>
      <div class="blog-card">
        <div class="blog-img">
            <img src="Admin/uploads/<?php echo $posts['image']; ?>" alt="">
        </div>
      <div class="blog-content">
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
<?php endforeach;?>
        </div>
        
  </main>

<?php include('layouts/footer.php');?>

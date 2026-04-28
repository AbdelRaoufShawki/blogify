<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SoftBlog — Home</title>
  <meta name="description" content="A simple, clean blog layout built with HTML, CSS, and a little JavaScript." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  
  <link rel="stylesheet" href="css/styles.css" />
  <script defer src="./js/main.js"></script>
</head>

<body>
  <a class="skip-link" href="#content">Skip to content</a>

  <header class="site-header" data-header>
    <div class="container header-inner">
      <a class="brand" href="./index.html" aria-label="SoftBlog home">
        <span class="brand-mark" aria-hidden="true">SB</span>
        <span class="brand-name">SoftBlog</span>
      </a>

      <button class="icon-btn nav-toggle" type="button" data-nav-toggle aria-expanded="false">
        <span class="sr-only">Toggle menu</span>
        <span class="hamburger" aria-hidden="true"></span>
      </button>

      <nav class="nav" data-nav>
        <a class="nav-link is-active" href="index.php">Home</a>
        <a class="nav-link" href="categories.php" aria-disabled="true">Categories</a>
        <a class="nav-link" href="posts.php" aria-disabled="true">Posts</a>
        <?php 
        session_start();
        if(isset($_SESSION['user'])):?>
        <a class="nav-link" href="add_post.php" aria-disabled="true">Add Post</a>
        <a class="nav-link" href="profile.php" aria-disabled="true">Profile</a>
        <a class="nav-link" href="model/users/logout.php" aria-disabled="true">logout</a>
        <?php else:?>
        <a class="nav-link" href="login.php" aria-disabled="true">Login</a>
        <?php endif?>
      </nav>
    </div>
  </header>

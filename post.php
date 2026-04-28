<?php include('layouts/navbar.php');
include('model/posts/show_user.php');
include('model/comments/select_comment.php');
?>

    <main id="content" class="site-main">
      <article class="post">
        <a class="back-link" href="index.php">← Back to Home</a>
        
        <div class="post-hero">
          <img src="Admin/uploads/<?php echo $post['image']; ?>" alt="">
        </div>
        <div class="container post-inner" data-post-root>

          <header class="post-head">
            <p>Content writer "  <?php echo $post['user_name'];?> "</p>
            <h1><?php echo $post['title'];?></h1>
          </header>

          <div>
            <?php echo $post['content'];?>
          </div>


    <!-- comments list -->
    <div class="comments-box">
      
      <h2 class="comments-title">Comments</h2>
      
      <ul class="comments-list">
        <?php foreach($select_comments as $comment):?>
        <li class="comment-item">
          <div class="comment-header">
            <div class="avatar">U</div>
            <strong><?php echo $comment['name'];?></strong>
          </div>
          <p><?php echo $comment['content'];?></p>
        </li>
        
<?php endforeach;?>
        
      </ul>
      
    </div>
    <section class="comments" aria-labelledby="commentsTitle">

            <div class="comments-head">
              <h2 id="commentsTitle" class="comments-title">Comments</h2>
            </div>

            <ul class="comments-list" data-comments-list></ul>

            <form action="model/comments/insert_comments.php" method="POST" class="comment-form" >
              <div class="form-grid">
                <label class="field">
                  <span class="field-label">Comment</span>
                  <input type="text" name="content" placeholder="Write something kind and useful…"></input>
                  <input type="hidden" name="id" value="<?php echo $post['id'];?>"></input>
                </label>
              </div>

              <div class="form-actions">
                <button class="btn btn-primary" type="submit">Add comment</button>
              </div>
            </form>
          </section>
        </div>
      </article>
    </main>

<?php include('layouts/footer.php');?>

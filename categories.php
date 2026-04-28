<?php include('layouts/navbar.php');

include('model/categories/select_category.php');

?>







<h1 class="title">All Categories</h1>

<div class="container">
    <?php foreach($select_cate as $category):?>
    <div class="blog-card">
        <div class="blog-img">
            <img src="Admin/uploads/<?php echo $category['image']; ?>" alt="">
        </div>


        <div class="blog-content">

            <h3><?php echo $category['name'];?></h3>

            <p>
                <?php echo $category['description'];?>
            </p>


        </div>
    </div>
    <?php endforeach?>
</div>












<?php include('layouts/footer.php');?>
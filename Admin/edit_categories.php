<?php
include('layouts/navbar.php');
include('config/connect.php');

// $id = $_GET['id'];

$sql = "SELECT * FROM `categories`";
$res = mysqli_query($connect, $sql);

if (mysqli_num_rows($res) > 0) {

  $cate = mysqli_fetch_assoc($res);
}
?>

<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-10">
        <div class="row align-items-center my-4">
          <div class="col">
            <h2 class="h3 mb-0 page-title">Edit Categories</h2>
          </div>

        </div>
        <form action="controller/categories/update_cate.php" method="POST" enctype="multipart/form-data">
          <hr class="my-4"><br>
          <div class="form-group col-md-9 ml-5">
            <input type="hidden" id="id" name="id" class="form-control" value="<?php echo $cate['id'];?>">
          </div>
          <div class="form-row">
            <div class="form-group col-md-9 ml-5">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" class="form-control" value="<?php echo $cate['name'];?>">
            </div>
            <div class="form-group col-md-9 ml-5">
              <label for="description">Description</label>
              <input type="text" id="description" name="description" class="form-control" value="<?php echo $cate['description'];?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-9 ml-5">
              <label for="image">Image</label>
              <input type="file" class="form-control" name="image" id="image">
            </div>
          </div>

          <br>
          <div class="form-row">
            <div class="col-md-6">
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customPass" checked>
                <label class="custom-control-label" for="customPass">Edit account and email generated password</label>
              </div>
            </div>
            <div class="col-md-6 text-right">
              <button type="submit" class="btn btn-primary">Save Change</button>
            </div>
          </div>
        </form>
      </div> <!-- .col-12 -->
    </div> <!-- .row -->
  </div> <!-- .container-fluid -->
  
</main> <!-- main -->
</div> <!-- .wrapper -->

<?php include('layouts/footer.php'); ?>
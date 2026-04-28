<?php
include('layouts/navbar.php');
include('controller/categories/select_cate.php');
?>
<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="row align-items-center my-4">
          <div class="col">
            <h2 class="h3 mb-0 page-title">Categories</h2>
          </div>
          <div class="col-auto">
            <a href="add_categories.php" type="button" class="btn btn-primary"><span class="fe fe-filter fe-12 mr-2"></span>Create</a>
          </div>
        </div>
        <!-- table -->
        <div class="card shadow">
          <div class="card-body">
            <table class="table table-borderless table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>name</th>
                  <th>Description</th>
                  <th>Image</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>

                <?php foreach ($select_cate as $category): ?>
                  <tr>
                    <td><?php echo $category['id']; ?></td>
                    <td>
                      <p class="mb-0 text-muted"><strong><?php echo $category['name']; ?></strong></p>
                    </td>
                    <td>
                      <p class="mb-0 text-muted"><strong><?php echo $category['description']; ?></strong></p>
                    </td>
                    <td><img src="uploads/<?php echo $category['image']; ?>" alt=""
                        height="100px" width="100px"></td>
                    <td class="text-muted"><?php echo $category['created_at'];?></td>
                    <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text-muted sr-only">Action</span>
                      </button>
                      <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="edit_categories.php?id=<?php echo $category['id'];?>">Edit</a>
                        <a class="dropdown-item" href="controller/categories/delete_cate.php?id=<?php echo $category['id'];?>">Delete</a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>

              </tbody>
            </table>
          </div>
        </div>

        <nav aria-label="Table Paging" class="my-3">
          <ul class="pagination justify-content-end mb-0">
            <li class="page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div> <!-- .col-12 -->
    </div> <!-- .row -->
  </div> <!-- .container-fluid -->
</main> <!-- main -->

</div> <!-- .wrapper -->


<?php include('layouts/footer.php'); ?>
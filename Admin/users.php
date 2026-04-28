<?php 
include('layouts/navbar.php');

include('controller/users/select_users.php');
?>
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="row align-items-center my-4">
                <div class="col">
                  <h2 class="h3 mb-0 page-title">Users</h2>
                </div>
                <div class="col-auto">
                  <a href="add_users.php" type="button" class="btn btn-primary"><span class="fe fe-filter fe-12 mr-2"></span>Create</a>
                </div>
              </div>


              <!-- table -->
              <div class="card shadow">
                <div class="card-body">
                  <table class="table table-borderless table-hover">
                    <thead>
                      <tr>
                        <th>
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="all2">
                            <label class="custom-control-label" for="all2"></label>
                          </div>
                        </th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>email</th>
                        <th>Role</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($select_user as $users):?>
                      <tr>
                        <td>
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="2474">
                            <label class="custom-control-label" for="2474"></label>
                          </div>
                        </td>
                        <td>
                          <div class="avatar avatar-sm">
                            <?php echo $users['id'];?>
                          </div>
                        </td>
                        <td>
                          <p class="mb-0 text-muted"><strong><?php echo $users['name'];?></strong></p>
                        </td>
                        <td>
                          <p class="mb-0 text-muted"><?php echo $users['email'];?></p>
                        </td>
                      <td><?php echo $users['role'];?></td>
                        <td class="text-muted"><?php echo $users['created_at']?></td>
                        <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="text-muted sr-only">Action</span>
                          </button>
                          <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="edit_users.php?id=<?php echo $users['id'];?>">Edit</a>
                            <a class="dropdown-item" href="controller/users/delete_user.php?id=<?php echo $users['id'];?>">Delete</a>
                            <!-- <a class="dropdown-item" href="show_users.php">View</a> -->
                          </div>
                        </td>
                      </tr>
                      <?php endforeach;?>
 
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
        </div>
      </main> <!-- main -->
    </div> <!-- .wrapper -->

<?php include('layouts/footer.php');?>
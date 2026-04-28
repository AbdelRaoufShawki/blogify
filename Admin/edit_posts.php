<?php include('layouts/navbar.php');

include('config/connect.php');




// select users 

$sql_user = "SELECT * FROM `users`";
$users = mysqli_query($connect,$sql_user);

// select categories

$sql_cate = "SELECT * FROM `categories`";

$cats = mysqli_query($connect,$sql_cate);


$id = $_GET['id'];


$sql = "SELECT posts.*, users.name as name, categories.name as category_name
    FROM posts
    INNER JOIN users ON posts.user_id = users.id 
    INNER JOIN categories ON posts.category_id = categories.id 
    WHERE posts.id = $id";
    
    $res = mysqli_query($connect, $sql);

if (mysqli_num_rows($res) > 0) {

  $post = mysqli_fetch_assoc($res);
}


?>
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
              <div class="row align-items-center my-4">
                <div class="col">
                  <h2 class="h3 mb-0 page-title">Edit Posts</h2>
                </div>

              </div>

              <form action="controller/posts/update_posts.php" method="POST" enctype="multipart/form-data">
                <hr class="my-4">

                <div class="form-row">
                      <input type="hidden" name="id" id="id" class="form-control" value="<?php echo $post['id'];?>">
                  <div class="form-group col-md-6">
                    <label for="user_id">UserName</label>
                    <select name="user_id" id="user_id" class="form-control">
                      <?php foreach($users as $users):?>
                      <option value="<?php echo $users['id'];?>" <?php if($users['id'] == $post['user_id'])
                      {
                        echo 'selected';
                      } ?>><?php echo $users['name'];?></option>
                      <?php endforeach;?>
                    </select>

                  </div>
                  <div class="form-group col-md-6">
                    <label for="category_id">category_name</label>
                    <select name="category_id" id="category_id" class="form-control">
                      <?php foreach($cats as $cats):?>
                         <option value="<?php echo $cats['id'];?>" <?php if($cats['id'] == $post['category_id'])
                      {
                        echo 'selected';
                      } ?>><?php echo $cats['name'];?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="title">title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?php echo $post['title'];?>">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="content">content</label>
                    <input type="text" class="form-control" name="content" id="content" value="<?php echo $post['content'];?>">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6 ">
                    <label for="image">image</label>
                    <input class="form-control" id="image" type="file" name="image">
                  </div>
                </div>    
<br>
                <div class="form-row">
                  <div class="col-md-6">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customPass" checked>
                      <label class="custom-control-label" for="customPass"></label>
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
        <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="list-group list-group-flush my-n3">
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-box fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Package has uploaded successfull</strong></small>
                        <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                        <small class="badge badge-pill badge-light text-muted">1m ago</small>
                      </div>
                    </div>
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-download fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Widgets are updated successfull</strong></small>
                        <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                        <small class="badge badge-pill badge-light text-muted">2m ago</small>
                      </div>
                    </div>
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-inbox fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Notifications have been sent</strong></small>
                        <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                        <small class="badge badge-pill badge-light text-muted">30m ago</small>
                      </div>
                    </div> <!-- / .row -->
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-link fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Link was attached to menu</strong></small>
                        <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                        <small class="badge badge-pill badge-light text-muted">1h ago</small>
                      </div>
                    </div>
                  </div> <!-- / .row -->
                </div> <!-- / .list-group -->
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body px-5">
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-success justify-content-center">
                      <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Control area</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Activity</p>
                  </div>
                </div>
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Droplet</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Upload</p>
                  </div>
                </div>
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-users fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Users</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Settings</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main> <!-- main -->
    </div> <!-- .wrapper -->

<?php include('layouts/footer.php');?>
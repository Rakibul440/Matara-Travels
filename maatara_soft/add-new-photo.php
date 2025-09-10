<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
include "include/login-check.php";
include "class/token.php";
$token = new token ();
$is_edit=0;
$file_name = "";
$order = "";
if(pisset('btn_submit')){
    $is_error = 0;
    foreach($_FILES['photos']['name'] as $f => $name){        
      if ($_FILES['photos']['error'][$f] == 4) {
        $is_error = 1;
          continue; // Skip file if any error found
      }
      if($_FILES['photos']['error'][$f] == 0) {
        if(valid_file_arr("photos",$f,array("images"))){
          $img_tmp_1 = $_FILES['photos']['tmp_name'][$f];
          $path_1 = "../photos/".rand().$_FILES['photos']['name'][$f];
          if(move_uploaded_file($img_tmp_1, $path_1)){
            list($width, $height) = getimagesize($path_1);
            $height_limit         = 800;
            $rate_of_width        = $height/$width;
            $new_width            = $height_limit/$rate_of_width;
            $file_name            = time().rand().$_FILES['photos']['name'][$f];
            $target_location      = "../photos/".$file_name;
            image_resize($path_1,$target_location,$new_width,$height_limit);
            unlink($path_1);
            $site = post('page_id');
            //Inserting the details//
            $insert_slide = mysqli_query($conn,"INSERT INTO `photo_gallery` (`photo_name`) VALUES ('$file_name')");
          }else{
            $is_error = 1;
          }
        }else{
          $is_error = 1;
        }
      }else{
        $is_error = 1;
      }
    }
    if($is_error == 1){
      warning("Some of the Images unable to upload!");
      redirect("");
    }else{
      success("All Images are uploaded!");
      redirect("");
    }
    die();
  }
if (pisset('edit_id')){
  $photo_gallery_id=post('photo_gallery_id');
  if($_FILES['photos']['name'] != ""){
    $file_name = upload_gallery('photos');
    if(post('old_img_name')){
      if(file_exists('../photos/'.post('old_img_name'))){
        unlink("../photos/".post('old_img_name'));        
      }
    }
  }else{
    $file_name = post('old_img_name');
  } 
  $update = q("UPDATE `photo_gallery` SET `photo_name`='$file_name' WHERE photo_gallery_id=$photo_gallery_id");
  success("Your Photo has been Updated!");
  redirect("add-new-photo?token=".sess('token')."");
  die();
}
if(gisset('edit_id')){
  $is_edit = 1;
  $edit_id = get('edit_id');
  $fetch_data = qf("SELECT * FROM `photo_gallery` WHERE photo_gallery_id=$edit_id");
  $old_file_name=$fetch_data['photo_name'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $company_name;?> | Add New Photo </title>
  <?php include 'include/link.php'; ?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
   <?php include 'include/header.php'; ?>
   <?php include 'include/menu.php'; ?>
   <div class="content-wrapper">
    <section class="content-header">
     <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Add New Photo</li>
    </ol>
  </section>
  <?php include "alerts.php"; ?>
  <!-- Main content -->
  <section class="content">
   <!-- Info boxes -->
   <div class="row">
    <div>&nbsp;</div>
    <div class="col-md-12 col-sm-12">
     <div class="panel panel-primary">
      <div class="panel-heading">
       <i class="fa fa-plus-circle">
        <?php
        if (gisset('edit_id')) {
          echo "Update Current Photo";
        }else{
          echo "Add New Photo";
        }
        ?>
      </i> 
    </div>
    <div class="panel-body">
     <?php echo alert_msg();?>
     <form action="" method="POST" enctype="multipart/form-data">
      <?php 
      if($is_edit == 1){
        ?>
        <input type="hidden" name="old_img_name" value="<?php echo $old_file_name?>">  
        <input type="hidden" name="photo_gallery_id" value="<?php echo $edit_id; ?>">
      <?php } ?>
      <div class="row">
        <?php
        if ($is_edit == 1) {
          ?>
          <div class="col-md-12">
            <img style="width: 200px; height: 200px;" src="../photos/<?php echo $old_file_name?>">
          </div>
        <?php }?>
        <div class="col-md-12">
         <div class="form-group">
          <label for="">Photo</label>
          <?php if($is_edit == 0){?>
            <input type="file" class="form-control" name="photos[]" multiple="">
          <?php }else{?>
            <input type="file" class="form-control" name="photos">
          <?php }?>
        </div>
      </div>
      
      <?php
  if($is_edit == 1){?>
    <input type="submit" class="btn btn-primary btn-sm" name="edit_id" style="margin-left: 12px;">
  <?php }else{?>
    <input type="submit" class="btn btn-primary btn-sm" name="btn_submit" style="margin-left: 12px;">
  <?php }
?> 
</div> 
</div> 
</form>
</div>
</div>
</div>
</div>
</section>
<!-- /.content -->
</div>
<?php include "include/footer.php";?>
<script type="text/javascript">
    $(".select2").select2({
        
    });
</script>
</div>
<!-- Control Sidebar -->
<div class="control-sidebar-bg"></div>
</body>
</html>
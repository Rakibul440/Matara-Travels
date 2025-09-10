<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
include "class/token.php";
$token = new token ();
$is_edit=0;
$Order = "";
$video_name ="";
if(pisset('btn_submit')){
  $Order             = post('order_by');
  $video_name        = post('video_name');
  $sql = q("INSERT INTO `video_gallery`(`video_name`, `order_by`) VALUES ('$video_name', '$Order')");
  success("Your Video has been saved!");  
  redirect("video-gallery?token=".sess('token')."");
  die();
}
if (pisset('edit_id')){
  $Order        = post('order_by');
  $video_name        = post('video_name');
  $video_gallery_id = post('video_gallery_id');
  $update = q("UPDATE `video_gallery` SET `order_by`='$Order', `video_name`='$video_name' WHERE video_gallery_id=$video_gallery_id");
  success("Video has been Updated!");
  redirect("video-gallery?token=".sess('token')."");
  die();
}

 
if(isset($_GET['delete_id'])){
    $sl_no = $_GET['delete_id'];
    $delete_user = mysqli_query($conn,"DELETE FROM `video_gallery` WHERE video_gallery_id=$sl_no");
    success("Video has been deleted!");
    redirect("");
    die();
  }
  if(gisset('edit_id')){
  $is_edit = 1;
  $edit_id = get('edit_id');
  $fetch_data = qf("SELECT * FROM `video_gallery` WHERE video_gallery_id=$edit_id");
  $video_name=$fetch_data['video_name'];
  $Order       = $fetch_data['order_by'];
 }
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $company_name; ?> | Video Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include 'include/link.php'?>

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
    <?php include 'include/header.php'?>
    <!-- Left side column. contains the logo and sidebar -->
    <?php include 'include/menu.php'?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <?php include "alerts.php"; ?>
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Video Gallery </li>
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
          echo "Update Video Details";
        }else{
          echo "Add New Video";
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
         
        <input type="hidden" name="video_gallery_id" value="<?php echo $edit_id; ?>">
      <?php } ?>
     
        <?php
        if ($is_edit == 1) {
          ?>

          <div class="col-md-12">
            <img style="width: 100px; height: 50px;" src="https://img.youtube.com/vi/<?php echo $video_name; ?>/maxresdefault.jpg">
          </div>

        <?php }?>
      <div class="row">
            <div class="col-md-12">
             <div class="form-group">
              <label for="">Please Enter The Source Of Video</label>
              <input type="text" autocomplete="off" class="form-control" name="video_name" value="<?php echo $video_name; ?>">
              
            </div>
          </div>
      
   <div class="col-md-12">
      <div class="form-group">
      <label for="">Order</label>
      <input type="text"  class="form-control" autocomplete="off" name="order_by" value="<?php echo $Order?>">
      
      </div>
    </div>
  </div> 
    <?php
  if($is_edit == 1){?>
    <input type="submit" class="btn btn-primary btn-sm" name="edit_id">
  <?php }else{?>
    <input type="submit" class="btn btn-primary btn-sm" name="btn_submit">
  <?php }
?>
   <?php 
      if($is_edit == 1){
        ?>
         
        <input type="hidden" name="photo_gallery_id" value="<?php echo $edit_id; ?>">
      <?php } ?>
</form>
</div>
</div>
</div>
</div>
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
                           <i class="fa fa-plus-circle"></i> Video List
                        </div>
                        <div class="panel-body">
                          
                          <div class="table-responsive">
                         <table class="table">
                           <tr>
                            <th>Id</th>
                            <th>Videos</th>
                            <th>Action</th>
                           </tr>
                            <?php 
                           $i=0;

                              $dealer_query = q("SELECT * FROM `video_gallery` WHERE `is_vlog`=0 ORDER BY order_by ASC");
                              while ($row=mysqli_fetch_assoc($dealer_query)){
$i++;
                                ?>
                                                                  
                                 <tr>
                                                          <td><?php echo $i;?>)</td>
                           
                             <td><img style="width: 150px;" src="https://img.youtube.com/vi/<?php echo $row['video_name']; ?>/maxresdefault.jpg"></td>
                            
                             
                             <td>
                              <a href="video-gallery?token=<?php echo $_SESSION['token']?>&edit_id=<?php echo($row['video_gallery_id'])?>"><button type="button" class="btn btn-primary btn-sm" >Edit</button></a>
                              <a onclick="confirm_delete(<?php echo($row['video_gallery_id'])?>)"><button type="button" class="btn btn-danger btn-sm ">Delete</button></a>
                            </td>
                            <?php } ?>
                         </table>
                         </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
        

        
    </div>
    <!-- /.content-wrapper -->
</div>
<!-- Control Sidebar -->
<div class="control-sidebar-bg"></div>
<?php include 'include/footer.php'?>

<script type="text/javascript">
    $('.date-picker').datepicker({
        autoclose: true
    });

    $(document).ready(function(){
        $('[data-toggle="popover"]').popover();
    });
</script>
 <script type="text/javascript">
           function confirm_delete(ID){
              if(confirm("Are you sure?")){
                location.replace("video-gallery?token=<?php echo $_SESSION['token']; ?>&delete_id="+ID);
              }
           }
         </script>
</body>
</html>

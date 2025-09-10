<?php
   session_start();
   include "include/url-checker.php";
   include "include/connection.php";
   include "include/login-check.php";
   include "class/token.php";
   $token = new token ();
   if(isset($_GET['delete_id'])){
    $sl_no = $_GET['delete_id'];
    $img = $_GET['img'];
     $delete_user = mysqli_query($conn,"DELETE FROM `photo_gallery` WHERE photo_gallery_id=$sl_no");
    success("Your Photo has been deleted!");
    unlink("../photos/".$img);
    redirect("");
    die();
  }

?>
<!DOCTYPE html>
<html>
   <head>
      <title><?php echo $company_name;?> | Image Gallery</title>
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
                  <li class="active"> Image Gallery</li>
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
                           <i class="fa fa-plus-circle"></i> Image Gallery
                        </div>
                        <div class="panel-body">
                          
                          <div class="table-responsive">
                         <table class="table">
                           <tr>
                            <th>Id</th>
                            <th>Photo</th>
                             <th>Action</th>
                           </tr>
                           <?php 
                           $i=0;

                              $dealer_query = q("SELECT * FROM `photo_gallery`");
                              while ($row=mysqli_fetch_assoc($dealer_query)){
$i++;
                                ?>
                                                                  
                                 <tr>
                                                          <td><?php echo $i;?>)</td>
                             <td><img style="width: 150px;" src="../photos/<?php echo $row['photo_name']; ?>"></td>
                             
                             
                             <td>
                              <a href="add-new-photo?token=<?php echo $_SESSION['token']?>&edit_id=<?php echo($row['photo_gallery_id'])?>"><button type="button" class="btn btn-primary btn-sm" >Edit</button></a>
                              <a onclick="confirm_delete(<?php echo($row['photo_gallery_id'])?>,'<?php echo $row['photo_name']?>')"><button type="button" class="btn btn-danger btn-sm ">Delete</button></a>
                            </td>
                              
                           </tr>


                            <?php } ?>
                         </table>
                         </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <!-- /.content -->
         </div>
         <?php include "include/footer.php";?>
         <script type="text/javascript">
           function confirm_delete(ID,img){
              if(confirm("Are you sure?")){
                location.replace("image-gallery?token=<?php echo $_SESSION['token']; ?>&delete_id="+ID+"&img="+img);
              }
           }
         </script>
      </div>
      <!-- Control Sidebar -->
      <div class="control-sidebar-bg"></div>
   </body>
</html>

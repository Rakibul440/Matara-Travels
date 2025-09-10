<?php
   session_start();
   include "include/url-checker.php";
   include "include/connection.php";
   include "class/token.php";
   $token = new token ();
   if (isset($_POST['add_package'])) {
       if (1) {
            $itenary_row = escape($_POST['itenary_row']);
            for ($i = 1; $i <= $itenary_row; $i++) {
            $order_by = escape($_POST['order_by' . $i]);
            $slider_img = upload_slider('slider_img' . $i);
                if ($slider_img != '') {
                $insert_itinerary = mysqli_query($conn, "INSERT INTO `slider` (`order_by`,`slider_img`) VALUES ('$order_by','$slider_img')");
                }
            }
            $_SESSION['success'] = 1;
            $_SESSION['message'] = "Slider has been added successfully!";
            header("Location: slider-master?token=$_SESSION[token]");
            die();
       }
   }
  $is_edit=0;
  if(gisset('edit_id')){
    $is_edit =1;
  }
  if (isset($_POST['update_slider'])) {
    $itenary_row = escape($_POST['itenary_row']);
    $all_iti_id = "";

    for ($i = 1; $i <= $itenary_row; $i++) {
        $order_by = escape($_POST['order_by' . $i]);
        $slider_id = escape($_POST['id' . $i]);

        if (isset($_FILES['slider_img' . $i]) && $_FILES['slider_img' . $i]['error'] === UPLOAD_ERR_OK) {
            // Process the uploaded image
            $temp_file = $_FILES['slider_img' . $i]['tmp_name'];
            $original_name = $_FILES['slider_img' . $i]['name'];
            $extension = pathinfo($original_name, PATHINFO_EXTENSION);

            // Generate a unique filename
            $new_filename = "slider_" . uniqid() . "." . $extension;

            // Move the uploaded image to the desired location
            $destination = "../images/slider/" . $new_filename;
            move_uploaded_file($temp_file, $destination);

            // Delete old image for the current slider
            $old_image_path = "../images/slider/" . escape($_POST['old_slider_image' . $i]);
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }

            $slider_img = $new_filename;
        } else {
            $slider_img = escape($_POST['old_slider_image' . $i]);
        }

        if (!empty($slider_id)) {
            // Existing slider: update order and image
            $update_itinerary = mysqli_query($conn, "UPDATE `slider` SET `slider_img`='$slider_img', `order_by`='$order_by' WHERE `id`='$slider_id'");
        } else {
            // New slider: insert into database
            $insert_itinerary = mysqli_query($conn, "INSERT INTO `slider` (`slider_img`, `order_by`) VALUES ('$slider_img', '$order_by')");
            $slider_id = mysqli_insert_id($conn);
        }

        $all_iti_id .= ($all_iti_id ? "," : "") . $slider_id;
    }

    if (!empty($all_iti_id)) {
        $delete_itinerary = mysqli_query($conn, "DELETE FROM `slider` WHERE `id` NOT IN ($all_iti_id)");
    }
    $_SESSION['success'] = 1;
    $_SESSION['message'] = "Slider has been Updated successfully!";
    header("Location: slider-master?token=$_SESSION[token]&edit_id=1");
    die();
}


   ?>
<!DOCTYPE html>
<html>
   <head>
      <title><?php echo $company_name; ?> | ADD SLIDER</title>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <?php include 'include/link.php'; ?>
   </head>
   <body class="hold-transition skin-blue sidebar-mini">
      <div class="wrapper">
         <?php include 'include/header.php'; ?>
         <style type="text/css">
            /* Chrome, Safari, Edge, Opera */
            input::-webkit-outer-spin-button,
            input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
            }
            /* Firefox */
            input[type=number] {
            -moz-appearance: textfield;
            }
         </style>
         <?php include 'include/menu.php'; ?>
         <div class="content-wrapper">
            <?php include "alerts.php"; ?>
            <section class="content-header">
               <ol class="breadcrumb">
                  <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                  <li class="active">Add Slider</li>
               </ol>
            </section>
            <div style="clear:both;"> </div>
            <div style="clear:both;"> </div>
            <div class="row">
               <div class="container" style="background-color: #F5F8FA;">
                  <h3 style="text-align:center; clear:both;">Add Slider</h3>
                  <script>
                     function valid_form() {
                         $("#loading_id").show();
                         $("#submit_id").hide();
                         return true;
                     }
                  </script>
                  <form action="#" method="post" enctype="multipart/form-data"
                     onSubmit="return valid_form()">
                     <div style="clear:both;"></div>
                     <div class="col-md-2"></div>
                     <div class="col-md-8">
                        <div class="form-group">
                           <table class="table table-bordered" id="itenarty_id_tab">
                            <?php 
                                $sel_itinerary  =   mysqli_query($conn,"SELECT * FROM `slider` WHERE id>0");
                                $r =0;
                                while($fetch_itinerary = mysqli_fetch_assoc($sel_itinerary)){
                                $r++;
                            ?>
                              <tr id="rowid<?php echo $r; ?>">
                                 <td width='15%'><strong>Slider <?php echo $r; ?> : </strong></td>
                                 <td>Order <input required value="<?php echo $fetch_itinerary['order_by']; ?>" type="Number" name="order_by<?php echo $r; ?>" class="form-control" autocomplete="off"><br>
                                    <strong>Slider Image (Size should be: 1880x1150)</strong><br>
                                    <a target="_blank" href="../images/slider/<?php echo $fetch_itinerary['slider_img']; ?>">
                                        <button type="button" class="btn btn-primary btn-xs">
                                            View Image
                                        </button>
                                    </a><br><br>
                                    <input type="file" name="slider_img<?php echo $r; ?>" class="form-control" autocomplete="off">
                                    <span style="color: red;">(Choose only if you want to change current image)</span>
                                    <input type="hidden" name="id<?php echo $r; ?>" value="<?php echo $fetch_itinerary['id']; ?>">
                                    <input type="hidden" name="old_slider_image<?php echo $r; ?>" value="<?php echo $fetch_itinerary['slider_img']; ?>">
                                 </td>
                              </tr>
                          <?php }?>
                           </table>
                           <button style="margin-left:5px;" type="button" onClick="remove_row()"
                              class="btn btn-danger btn-sm pull-right"><i class="fa fa-remove"></i> Remove
                           Slider
                           </button>
                           <button style="margin-left:5px;" type="button" onClick="add_itenary()"
                              class="btn btn-danger btn-sm pull-right"><i class="fa fa-plus"></i> Add Slider
                           </button>
                        </div>
                     </div>
                     <div style="clear:both;"></div>
                     <div class="col-md-6"></div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <input type="hidden" name="itenary_row" id="itenary_id" value="<?php echo $r; ?>">
                           <?php if($is_edit == 0){?>
                               <button type="submit" id="submit_id" class="btn btn-primary btn-sm text-center"
                                  name="add_package"><i class="fa fa-check-circle"></i> Add Slider
                               </button>
                           <?php }elseif($is_edit ==1){?>
                            <button type="submit" id="submit_id" class="btn btn-primary btn-sm text-center"
                                  name="update_slider"><i class="fa fa-check-circle"></i> Update Slider
                               </button>
                           <?php }?>
                           <button style="display: none;" type="button" id="loading_id" class="btn btn-primary btn-sm text-center"
                              > Please Wait...<i class="fa fa-spinner"></i>
                           </button>
                        </div>
                     </div>
                     <div style="clear:both;"></div>
                     <br/>
                  </form>
               </div>
            </div>
         </div>
         <footer class="main-footer">
            <div class="pull-right hidden-xs">
               <b></b>
            </div>
            <strong>Copyright &copy; 2021. All rights reserved.
         </footer>
      </div>
      <!-- Control Sidebar -->
      <div class="control-sidebar-bg"></div>
      <?php include 'include/footer.php' ?>
      <script type="text/javascript">
         function add_itenary() {
             var itenary_row = Number($("#itenary_id").val());
             itenary_row = itenary_row + 1;
             $("#itenarty_id_tab").append("<tr id='rowid" + itenary_row + "'><td width='15%'><strong>Slider " + itenary_row + " : </strong></td><td>Order <input type='Number' name='order_by" + itenary_row + "' class='form-control'><br><strong>Slider Image (Size should be: 1880x1150)</strong><br><input type='file' name='slider_img" + itenary_row + "' class='form-control'></td></tr>");
             $("#itenary_id").val(itenary_row);
         }
         function remove_row() {
             if (confirm("Are you sure?")) {
                 var itenary_row = Number($("#itenary_id").val());
                 $("#rowid" + itenary_row + "").remove();
                 itenary_row = itenary_row - 1;
                 $("#itenary_id").val(itenary_row);
             }
         }
      </script>
   </body>
</html>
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
        $slider_id = escape($_POST['id' . $i]);

        if (isset($_FILES['popup_img' . $i]) && $_FILES['popup_img' . $i]['error'] === UPLOAD_ERR_OK) {
            // Process the uploaded image
            $temp_file = $_FILES['popup_img' . $i]['tmp_name'];
            $original_name = $_FILES['popup_img' . $i]['name'];
            $extension = pathinfo($original_name, PATHINFO_EXTENSION);

            // Generate a unique filename
            $new_filename = "slider_" . uniqid() . "." . $extension;

            // Move the uploaded image to the desired location
            $destination = "../images/popup/" . $new_filename;
            move_uploaded_file($temp_file, $destination);

            // Delete old image for the current slider
            $old_image_path = "../images/popup/" . escape($_POST['old_popup_img' . $i]);
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }

            $slider_img = $new_filename;
        } else {
            $slider_img = escape($_POST['old_popup_img' . $i]);
        }

        if (!empty($slider_id)) {
            // Existing slider: update order and image
            $update_itinerary = mysqli_query($conn, "UPDATE `popup` SET `popup_img`='$slider_img' WHERE `id`='$slider_id'");
        } else {
            // New slider: insert into database
            $insert_itinerary = mysqli_query($conn, "INSERT INTO `popup` (`popup_img`) VALUES ('$slider_img')");
            $slider_id = mysqli_insert_id($conn);
        }

        $all_iti_id .= ($all_iti_id ? "," : "") . $slider_id;
    }

    if (!empty($all_iti_id)) {
        $delete_itinerary = mysqli_query($conn, "DELETE FROM `popup` WHERE `id` NOT IN ($all_iti_id)");
    }
    $_SESSION['success'] = 1;
    $_SESSION['message'] = "Popup has been Updated successfully!";
    header("Location: popup-master?token=$_SESSION[token]&edit_id=1");
    die();
}


   ?>
<!DOCTYPE html>
<html>
   <head>
      <title><?php echo $company_name; ?> | ADD POPUP</title>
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
                  <li class="active">Add Popup</li>
               </ol>
            </section>
            <div style="clear:both;"> </div>
            <div style="clear:both;"> </div>
            <div class="row">
               <div class="container" style="background-color: #F5F8FA;">
                  <h3 style="text-align:center; clear:both;">Add Popup</h3>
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
                                $sel_itinerary  =   mysqli_query($conn,"SELECT * FROM `popup` WHERE id>0");
                                $r =0;
                                while($fetch_itinerary = mysqli_fetch_assoc($sel_itinerary)){
                                $r++;
                            ?>
                              <tr id="rowid<?php echo $r; ?>">
                                 <td width='15%'><strong>Popup : </strong></td>
                                 <td>
                                    <strong>Popup Image</strong><br>
                                    <a target="_blank" href="../images/popup/<?php echo $fetch_itinerary['popup_img']; ?>">
                                        <button type="button" class="btn btn-primary btn-xs">
                                            View Image
                                        </button>
                                    </a><br><br>
                                    <input type="file" name="popup_img<?php echo $r; ?>" class="form-control" autocomplete="off">
                                    <span style="color: red;">(Choose only if you want to change current image)</span>
                                    <input type="hidden" name="id<?php echo $r; ?>" value="<?php echo $fetch_itinerary['id']; ?>">
                                    <input type="hidden" name="old_popup_img<?php echo $r; ?>" value="<?php echo $fetch_itinerary['popup_img']; ?>">
                                 </td>
                              </tr>
                          <?php }?>
                           </table>
                        </div>
                     </div>
                     <div style="clear:both;"></div>
                     <div class="col-md-6"></div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <input type="hidden" name="itenary_row" id="itenary_id" value="<?php echo $r; ?>">
                           <?php if($is_edit == 0){?>
                               <button type="submit" id="submit_id" class="btn btn-primary btn-sm text-center"
                                  name="add_package"><i class="fa fa-check-circle"></i> Add Popup
                               </button>
                           <?php }elseif($is_edit ==1){?>
                            <button type="submit" id="submit_id" class="btn btn-primary btn-sm text-center"
                                  name="update_slider"><i class="fa fa-check-circle"></i> Update Popup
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
   </body>
</html>
<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
include "class/token.php";
$token = new token ();
if (isset($_POST['add_package'])) {
    if (1) {
        $room_name              = escape($_POST['room_name']);
        $location               = escape($_POST['location']);
        $creation_date          = date("Y-m-d");
        $is_destination_holiday = escape($_POST['is_destination_holiday']);
        $is_govt_resort         = escape($_POST['is_govt_resort']);
        $summary                = escape($_POST['summary']);
        $address                = escape($_POST['address']);
        $area                   = escape($_POST['area']);
        $font_image_name        = $_FILES['font_image']['name'];
        $allow = 1;
        if ($font_image_name != "") {
            $ext = pathinfo($font_image_name, PATHINFO_EXTENSION);
            if (check_if_img($ext)) {
                $allow   = 0;
                $img_tmp = $_FILES['font_image']['tmp_name'];
                $photo   = time() . rand() . "." . $ext;
                $path    = "../font_img/" . $photo;
                if (move_uploaded_file($img_tmp, $path)) {
                    $allow = 1;
                }
                $tlocation = "../font_img/thumbs/" . $photo;
            }
        } else {
            $allow = 0;
            $photo = "";
        }
        $image1 = "";
        $image2 = "";
        $image3 = "";
        $image4 = "";
        $image5 = "";
        $image6 = "";
        $image7 = "";
        for ($i = 1; $i <= 7; $i++) {
            $image = $_FILES['slide' . $i]['name'];
            if ($image != '') {
                $ext_1 = pathinfo($image, PATHINFO_EXTENSION);
                $img_tmp_1 = $_FILES['slide' . $i]['tmp_name'];
                $photo_1 = rand() . time() . $image;
                $path_1 = "../file_store/products/hotels/" . $photo_1;
                if (move_uploaded_file($img_tmp_1, $path_1)) {
                    $allow_1 = 1;
                    $tlocation = "../content_img/thumbs/" . $photo_1;
                    
                    if ($i == 1) {
                        $image1 = $photo_1;
                    } else if ($i == 2) {
                        $image2 = $photo_1;
                    } else if ($i == 3) {
                        $image3 = $photo_1;
                    } else if ($i == 4) {
                        $image4 = $photo_1;
                    } else if ($i == 5) {
                        $image5 = $photo_1;
                    } else if ($i == 6) {
                        $image6 = $photo_1;
                    } else {
                        $image7 = $photo_1;
                    }
                }
            }
        }
        if ($allow && $allow_1) {
            $insert_package = mysqli_query($conn, "INSERT INTO `hotels`(`room_name`, `font_image`, `create_date_time`,`summary`,`image_1`,`image_2`,`image_3`,`image_4`,`image_5`,`image_6`,`image_7`,`location`,`is_destination_holiday`,`is_govt_resort`, `address`,`area`)
                 VALUES ('$room_name','$photo','$creation_date','$summary','$image1','$image2','$image3','$image4','$image5','$image6','$image7','$location','$is_destination_holiday','$is_govt_resort', '$address','$area')");
            $room_id = mysqli_insert_id($conn);
            if ($insert_package) {
                $itenary_row = escape($_POST['itenary_row']);
                for ($i = 1; $i <= $itenary_row; $i++) {
                    $room_name  = escape($_POST['hotel_room_name' . $i]);
                    $room_desc  = escape($_POST['hotel_room_desc' . $i]);
                    $room_price = escape($_POST['room_price' . $i]);
                    if ($room_desc != '') {
                        $insert_itinerary = mysqli_query($conn, "INSERT INTO `hotel_rooms` (`room_name`,`room_desc`,`room_id`,`room_price`) VALUES ('$room_name','$room_desc','$room_id', '$room_price')");
                    }
                }
                $_SESSION['success'] = 1;
                $_SESSION['message'] = "Hotel has been added successfully!";
                header("Location: add-hotel?token=$_SESSION[token]");
                die();
            }
        } else {
            $_SESSION['warning'] = 1;
            $_SESSION['message'] = "Oops! something went wrong!";
            header("Location: add-hotel?token=$_SESSION[token]");
            die();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $company_name; ?> | ADD HOTEl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include 'include/link.php'; ?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
    <?php include 'include/header.php'; ?>
    <style type="text/css">
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }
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
                <li class="active">Add Hotel</li>
            </ol>
        </section>
        <section class="content">
            <div class="row">
                <div>&nbsp;</div>
                <div class="col-md-12 col-sm-12">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                               <i class="fa fa-plus-circle">
                               Add New Room
                              </i> 
                            </div>
                            <div class="panel-body">
                                <?php echo alert_msg();?>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <strong>Hotel Name</strong>
                                            <input type="text" name="room_name" class="form-control"
                                                   placeholder="Enter Hotel Name" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <strong>District</strong>
                                            <select name="location" onchange="get_brand(this.value)" class="form-control select2" required>
                                                <option value="">Select District</option>
                                                <?php hotel_location_list('','Tour'); ?>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <strong>Locality</strong>
                                            <select name="area" id="area_id" class="form-control select2" required>
                                                <option value="">Select Locality</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <strong>Hotel Address</strong>
                                            <input type="text" name="address" class="form-control"
                                                   placeholder="Enter Hotel Address" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong> Front Image Upload (Size Should Be: 825x550) </strong>
                                            <input type="file" name="font_image" required class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 1 Upload</strong><br>
                                            <input type="file" name="slide1" required class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 2 Upload</strong><br>
                                            <input type="file" name="slide2" required class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 3 Upload</strong><br>
                                            <input type="file" name="slide3" required class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 4 Upload</strong><br>
                                            <input type="file" name="slide4" class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 5 Upload</strong><br>
                                            <input type="file" name="slide5" class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 6 Upload</strong><br>
                                            <input type="file" name="slide6" class="form-control">(1220x800)
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Slide Image 7 Upload</strong><br>
                                            <input type="file" name="slide7" class="form-control">(1220x800)
                                        </div>
                                    </div>
                					<div class="col-md-2">
                                        <div>&nbsp;</div>
                					    <div class="form-group">
                					    	<input type="checkbox" name="is_destination_holiday" value="1" >
                					    	<label for="is_destination_holiday">Is Best Hotel?</label>
                					    </div>
                					</div>
                                    <div class="col-md-2">
                                        <div>&nbsp;</div>
                                        <div class="form-group">
                                            <input type="checkbox" name="is_govt_resort" value="1" >
                                            <label for="is_govt_resort">Is Govt Resort?</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <strong>Hotel Overview </strong><br>
                                            <textarea name="summary" class="form-control ckeditor" rows="10" placeholder="Hotel Overview" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <h4 style="text-align:center;"><strong>ROOMS</strong></h4>
                                        <div class="form-group">
                                            <table class="table table-bordered" id="itenarty_id_tab">
                                                <tr>
                                                    <td width='15%'><strong>Room- 1 : </strong></td>
                                                    <td>Room Name <input type="text" name="hotel_room_name1" class="form-control" autocomplete="off"><br> Room Price <input type="text" name="room_price1" class="form-control" autocomplete="off"><br>
                                                    <strong>Room Details</strong><br>
                                                    <textarea name="hotel_room_desc1" class="form-control ckeditor"></textarea>
                                                    </td>
                                                </tr>
                                            </table>
                                            <div class="text-center">
                                                <button style="margin-left:5px;" type="button" onClick="add_itenary()"
                                                        class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add Room
                                                </button>
                                                <button style="margin-left:5px;" type="button" onClick="remove_row()"
                                                    class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Remove
                                                    Room
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-center">
                                            <input type="hidden" name="itenary_row" id="itenary_id" value="1">
                                            <button type="submit" id="submit_id" class="btn btn-primary btn-md"
                                                    name="add_package"><i class="fa fa-check-circle"></i> ADD HOTEL
                                            </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                </div>
            </div>
        </section>
    </div>
    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            <b></b>
        </div>
        <strong>Copyright &copy; 2021. All rights reserved.
    </footer>
</div>
<div class="control-sidebar-bg"></div>
<?php include 'include/footer.php' ?>
<script type="text/javascript">
        function get_brand(DEPT_ID){
            $("#area_id").html("<option value=''>Please wait...</option>");
            var url = "get_brand&cat_id="+DEPT_ID;
            $.ajax({
                type:"GET",
                url:"ajax_get_area.php",
                data:url,
                success:function(result){
                    $("#area_id").html("<option value=''>Select Locality</option>"+result);
                }
            })
        }
    </script>
<script type="text/javascript">
    function remove_row_tab() {
        if (confirm("Are you sure?")) {
            var extra_tab_row = Number($("#extra_tab_row").val());
            $("#extra_tab_row" + extra_tab_row + "").remove();
            extra_tabs_id_tabs = extra_tabs_id_tabs - 1;
            $("#extra_tab_row").val(extra_tab_row);
        }
    }
    function add_itenary() {
        var itenary_row = Number($("#itenary_id").val());
        itenary_row = itenary_row + 1;
        $("#itenarty_id_tab").append("<tr id='rowid" + itenary_row + "'><td width='15%'><strong>Room- " + itenary_row + " : </strong></td><td>Room Name <input type='text' name='hotel_room_name" + itenary_row + "' class='form-control'><br>Room Price <input type='text' name='room_price" + itenary_row + "' class='form-control'><br><strong>Room Details</strong><br><textarea id='editor" + itenary_row + "' name='hotel_room_desc" + itenary_row + "' class='form-control'></textarea></td></tr>");
        CKEDITOR.replace( 'editor'+itenary_row, {
         uiColor: '#CCEAEE'
         } );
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
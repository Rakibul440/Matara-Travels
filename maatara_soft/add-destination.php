<?php
   session_start();
   include "include/url-checker.php";
   include "include/connection.php";
   include "include/login-check.php";
   include "class/token.php";
   $token = new token ();
   if(pisset('add_destination')){
   	if($token->validate2()){
   		//Inserting destination//
   		$table 			  = "destinations";
   		$values['desti_name'] = post('destination_name');
   		$values['parent'] = post('parent');
   		$values['heading'] = post('heading');
   		$values['is_popular'] = post('is_popular');
   		$values['is_offbeat'] = post('is_offbeat');
   		$values['home_img']   = upload_deatination_home_img('home_img');
   		if(pisset('destination_id')){
   			$destination_id = post('destination_id');
   			if($_FILES['home_img1']['name'] != ""){
   		    $values['home_img1'] = upload_deatination_home_img('home_img1');
   		    if(post('old_img_name')){
   		      if(file_exists('../file_store/products/deatination_home_img/'.post('old_img_name'))){
   		        unlink("../file_store/products/deatination_home_img/".post('old_img_name'));        
   		      }
   		    }
   		  }else{
   		    $values['home_img1'] = post('old_img_name');
   		  } 
   			$update_details = q("UPDATE $table SET `desti_name`='".$values['desti_name']."',`parent`='".$values['parent']."',`heading`='".$values['heading']."',`is_popular`='".$values['is_popular']."',`is_offbeat`='".$values['is_offbeat']."',`home_img`='".$values['home_img1']."' WHERE `did`='".$destination_id."'");
   			if($update_details){					
   				redirect("destination_para?token=".sess('token')."&destination_id=".$destination_id."");
   				die();
   			}
   		}else{
   			$insert_desti 	  = insert($table,$values);
   			if($insert_desti){
   				$destination_id   = mysqli_insert_id($conn);
   				redirect("destination_para?token=".sess('token')."&destination_id=".$destination_id."");
   				die();
   			}else{
   				warning("Something went wrong!");
   				redirect("");
   				die();
   			}
   		}
   	}
   }
   $destination_id   = "";
   $is_edit 		  = 0;
   $destination_name = "";
   $parent           = "";
   $heading          = "";
   $is_popular       = "";
   $is_offbeat       = "";
   if(gisset('edit_id')){
   	$destination_id = get('edit_id');
   	$is_edit        = 1;
   	$get_destination = qf("SELECT * FROM `destinations` WHERE `did`='".$destination_id."'");
   	$destination_name = $get_destination['desti_name'];
   	$parent          = $get_destination['parent'];
   	$heading        =  $get_destination['heading'];
   	$is_popular     =  $get_destination['is_popular'];
   	$home_img       =  $get_destination['home_img'];
   	$is_offbeat     = $get_destination['is_offbeat'];
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <title><?php echo $company_name;?> | Add Destination</title>
      <?php include 'include/link.php'; ?>
   </head>
   <body class="hold-transition skin-blue sidebar-mini">
      <div class="wrapper">
         <?php include 'include/header.php'; ?>
         <!-- Left side column. contains the logo and sidebar -->
         <?php include 'include/menu.php'; ?>
         <!-- Content Wrapper. Contains page content -->
         <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
               <ol class="breadcrumb">
                  <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                  <li class="active">Add Destination</li>
               </ol>
            </section>
            <?php include "alerts.php"; ?>
            <!-- Main content -->
            <section class="content">
               <!-- Info boxes -->
               <div class="row">
                  <div>&nbsp;</div>
                  <div class="col-md-1 col-sm-1"></div>
                  <div class="col-md-10 col-sm-10">
                     <div class="panel panel-primary">
                        <div class="panel-heading">
                           <i class="fa fa-plus-circle"></i> Add Destination
                        </div>
                        <div class="panel-body">
                           <form method="post" enctype="multipart/form-data">
                              <?php $token->outputtoken(); ?>
                              <?php 
                                 if($is_edit==1){
                                 	?>
                              <input type="hidden" name="old_img_name" value="<?php echo $home_img?>">
                              <input type="hidden" name="destination_id" value="<?php echo get('edit_id'); ?>">
                              <?php }?>
                              <table class="table table-striped" >
                                 <tr>
                                    <td><strong>Destination Name</strong></td>
                                    <td><input value="<?php echo $destination_name; ?>" type="text" name="destination_name" class="form-control" placeholder="Destination Name" autocomplete="off" ></td>
                                 </tr>
                                 <tr>
                                    <td><strong>Heading</strong></td>
                                    <td>
                                       <input type="text" placeholder="Heading" value="<?php echo $heading; ?>" name="heading" class="form-control" autocomplete="off">
                                    </td>
                                 </tr>
                                 <tr>
                                    <td><strong>Is Offbeat Destinations</strong></td>
                                    <td>
                                       <select name="is_offbeat" class="form-control" onchange="get_brand(this.value)">
                                          <option value="">Select a value</option>
                                          <option value="1" <?php if($is_offbeat==1){?> Selected <?php }?>>YES</option>
                                          <option value="2" <?php if($is_offbeat==2){?> Selected <?php }?>>NO</option>
                                       </select>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td><strong>Parent</strong></td>
                                    <td>
                                       <select name="parent" id="category_id" class="form-control">
                                          <?php if($is_edit == 1){?>
                                          <option value="">Select Type</option>
                                          <?php echo sub_category_dropdown($parent,$is_offbeat)?>
                                          <?php } else{?>
                                          <option value="">Select Type</option>
                                          <?php }?>
                                       </select>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td><strong>Is Popular Destinations</strong></td>
                                    <td>
                                       <select name="is_popular" class="form-control" required="" onchange="open_img(this.value)">
                                          <option value="">Select a value</option>
                                          <option value="1" <?php if($is_popular==1){?> Selected <?php }?>>YES</option>
                                          <option value="2" <?php if($is_popular==2){?> Selected <?php }?>>NO</option>
                                       </select>
                                    </td>
                                 </tr>
                                 <?php if($is_edit==1){?>
                                 <tr>
                                    <td><strong>Image For Home Page(Size: 390x550) </strong></td>
                                    <td>
                                       <?php if(!empty($home_img)){?>
                                       <img src="../file_store/products/deatination_home_img/<?php echo $home_img?>" class="img-responsive" width="100"><br>
                                       <?php }?>
                                       <input type="file" name="home_img1" class="form-control"> 
                                       <?php if(!empty($home_img)){?>
                                       <span style="color: red;">(Choose Only If You Want To Change Current Image)</span>
                                       <?php }?>
                                    </td>
                                 </tr>
                                 <?php }else{?>
                                 <tr style="display: none;" class="home_img">
                                    <td><strong>Image For Home Page(Size: 390x550) </strong></td>
                                    <td><input type="file" name="home_img" class="form-control"> </td>
                                 </tr>
                                 <?php }?>
                                 <tr>
                                    <td></td>
                                    <td><button class="btn btn-primary" type="submit" name="add_destination">Proceed</button></td>
                                 </tr>
                              </table>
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
            <strong>Copyright &copy; 2016-2017.</strong>All rights reserved.
         </footer>
      </div>
      <div class="control-sidebar-bg"></div>
      <?php include 'include/footer.php'; ?>
      <script src="ckeditor/ckeditor.js"></script>
      <script type="text/javascript">
         function open_img(is_popular){
             var p_type = is_popular;
             if(p_type){
                $('.home_img').toggle();
             }
          }
      </script>
      <script type="text/javascript">
         function get_brand(DEPT_ID){
             $("#category_id").html("<option value=''>Please wait...</option>");
             var url = "get_brand&cat_id="+DEPT_ID;
             $.ajax({
                 type:"GET",
                 url:"ajax_get_category.php",
                 data:url,
                 success:function(result){
                     $("#category_id").html("<option value=''>Select Type</option>"+result);
                 }
             })
         }
      </script>
   </body>
</html>
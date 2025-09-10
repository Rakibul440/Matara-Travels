<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	$dynamic_page = "hotel-booking-query.php";
	if(isset($_GET['booking_id'])){
		$booking_id=get('booking_id');
		$delete_query =  q("DELETE FROM `flight_bookings` WHERE `id`='".$booking_id."'");
		if($delete_query){
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Query Has Been Deleted";
				redirect("");
				die();
		}
	}
$from_date = "";
$to_date   = "";
if(isset($_GET['filter'])){
		if(isset($_GET['from_date'])){
	    $from_date = $_GET['from_date'];
	}
	if(isset($_GET['to_date'])){
	    $to_date   = $_GET['to_date'];
	}
}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Hotel Booking Query</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'; ?>
 <style type="text/css">
 	.paging{ text-decoration:none; color:#fff; background-color:#0078BE; margin-left:5px; padding:5px;}
	.pageactive{ background-color:#EA1A42;}
	.paging:hover{ background-color:#EA1A42;}
				.report_table td{
					text-align:center;	
					padding:2px !important;
				}
				.report_table td:nth-child(1){
					width:8%;
				}
				.report_table td:nth-child(2){
					width:15%;
				}
				.report_table td:nth-child(3){
					width:10%;
				}
				.report_table td:nth-child(4){
					width:8%;
				}
				.report_table td:nth-child(5){
					width:8%;
				}
				.report_table td:nth-child(6){
					width:6%;
				}
				
				.report_table td:nth-child(7){
					width:8%;
				}
				.report_table td:nth-child(8){
					width:8%;
				}
				.report_table td:nth-child(9){
					width:8%;
				}
				.report_table td:nth-child(10){
					width:8%;
				}
			</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'; ?>
 <?php include 'include/menu.php'; ?>
  <div class="content-wrapper">
	<?php include "alerts.php"; ?>
	    <section class="content-header">     
	      <ol class="breadcrumb">
	        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
	        <li class="active">Hotel Booking Query</li>
	      </ol>
	    </section>
	    <div class="row">
			   <div class="container">
			      <div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> </div>
			      <br><br>
			      <div style="clear:both;"></div>
			      <div class="col-md-12">
			         <div class="box-header with-border">
			            <h3 class="box-title">Hotel Booking Query</h3>
			         </div>
			         <div class="box">
			            <div class="box-body">
			               <form method="GET" action="#">
			                  <table class="table" >
			                     <tr>
			                        <th>Date</th>
			                        <th>Filter</th>
			                     </tr>
			                     <tr>
			                        <td>From: <input value="<?php echo $from_date; ?>" class="datepicker" type="text" name="from_date"  data-date-format="dd-mm-yyyy" autocomplete="off">
			                           To: <input class="datepicker" type="text" name="to_date" data-date-format="dd-mm-yyyy" autocomplete="off" value="<?php echo $to_date; ?>"> 
			                        </td>
			                        <td>
			                           <input type="hidden" name="token" value="<?php echo($_SESSION['token'])?>"> 
			                           <button type="submit" class="btn btn-primary btn-sm" name="filter">
			                           <i class="fa fa-filter" aria-hidden="true"></i>
			                           </button>
			                           <a href="hotel-booking-query?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-danger btn-sm" name="filter">
			                           <i class="fa fa-remove" aria-hidden="true"></i>
			                           </button></a>
			                        </td>
			                     </tr>
			                  </table>
			               </form>
			               <form method="post">
			                  <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px; width:98.5%;">
			                     <tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
			                        <td style="text-align:center;">Sl.No.</td>
			                        <td style="text-align:center;">Enquiry Date</td>
			                        <td style="text-align: center;">Name</td>
			                        <td style="text-align: center;">Contact No.</td>
			                        <td style="text-align: center;">Destination</td>
			                        <td style="text-align:center;">CheckIn Date</td>
			                        <td style="text-align:center;">CheckOut Date</td>
			                        <td style="text-align:center;">No. Of People</td>
			                        <td style="text-align:center;">No. Of Rooms</td>
			                        <td style="text-align:center;">Options</td>
			                     </tr>
			                  </table>
			                  <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
			                     <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			                        <?php 
			                           $i=0;
			                           $sel_category = "SELECT * FROM `flight_bookings` WHERE  `id`>0 AND `type`=4";
			                           $url = "";          
			                            if(!empty($from_date) && !empty($to_date)){
			                              $url .= " AND enquiry_date BETWEEN '".dateu($from_date)."' AND '".dateu($to_date)."'";
			                            }
			                           $per_page	   = 10;
			                           $pg_count	   = mysqli_num_rows(mysqli_query($conn,$sel_category.$url));
			                           $pages		   = ceil($pg_count/$per_page);
			                           $page		   = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; //simple if _else function 
			                           $start		   = ($page-1) * $per_page;
			                                 $url .= " ORDER BY id  DESC LIMIT $start, $per_page";
			                                 $sel_category  = q($sel_category.$url);
			                           while($fetch_cat	=	mysqli_fetch_assoc($sel_category)){
			                           	$i++;
			                           	?>
			                        <tr>
			                           <td><?php echo ($per_page*($page-1))+$i;?>)</td>
			                           <td><?php echo dateu($fetch_cat['enquiry_date']);?></td>
			                           <td><?php echo $fetch_cat['cx_name'] ?></td>
			                           <td><?php echo $fetch_cat['cx_phone'] ?></td>
			                           <td><?php echo $fetch_cat['destination']?></td>
			                           <td><?php echo $fetch_cat['check_in'];?></td>
			                           <td><?php echo $fetch_cat['check_out'];?></td>
			                           <td><?php echo $fetch_cat['peoples_count'];?></td>
			                           <td><?php echo $fetch_cat['rooms_count'];?></td>
			                           <td>
			                              <div class="dropdown" >
			                                <a onclick="return confirm('Are You Sure?')" href="hotel-booking-query?booking_id=<?php echo $fetch_cat['id']; ?>">
			                                	 <button type="button" class="btn btn-danger btn-xs">Delete</button>
			                                </a>
			                              </div>
			                           </td>
			                        </tr>
			                        <?php
			                           }
			                           ?>
			                     </table>
			                  </div>
			               </form>
			               <div style="float:right; margin-top:15px; height:30px; font-size:13px;">
			               	Page:<?php echo $page."/".$pages; ?>
			                  <?php
									        $parts = parse_url($url);
									        $queryParams = array();
									        unset($queryParams['page']);
									        $queryString = http_build_query($queryParams);
									        $url = "".$queryString."&".$_SERVER['QUERY_STRING'];
									        if(isset($_GET['page'])){
									            $url = str_replace("page=".$_GET['page'], "", $url);
									        }
									        $url = str_replace("&&","&",$url);
									        if($pages>=1 && $page<=$pages)
									        {
									            if($page>=2)
									            {
									                echo '<a class="paging" href="'.$dynamic_page.'?page=1'.$url.'">First Page '.'</a>';
									            }
									            if($page<=3)
									            {
									                for($x=1; $x<=$page+2; $x++)
									                {
									                    if($x<=$pages)
									                    {
									                        echo ($x==$page) ? '<strong> <a class="paging pageactive" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a></strong>' : '<a class="paging" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a>';
									                    }
									                }
									            }else{
									                for($x=$page-2; $x<=$page+2; $x++)
									                {
									                    if($x<=$pages)
									                    {
									                        echo ($x==$page) ? '<strong> <a class="paging pageactive" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a></strong>' : '<a class="paging" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a>';
									                    }
									                }
									            }
									            $lastcount=$pages-$page;
									            if($lastcount>2)
									            {
									                echo '<a class="paging" href="'.$dynamic_page.'?page='.$pages.''.$url.'">Last Page '.'</a>';
									            }
									        }
									        ?>
			               </div>
			            </div>
			         </div>
			      </div>
			   </div>
			</div>
  </div>
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b></b> 
    </div>
    <strong>Copyright &copy; 2016-2017. All rights reserved.
  </footer>
</div>
  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
 
 <script type="text/javascript">
 	function cancel_package(delete_id){
		if(confirm("Are you sure?")){
			location.replace("hotel-booking-query?token=<?php echo $_SESSION['token']; ?>&delete_id="+delete_id+"&cancel_package");
		}
	}
 </script>
<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true,
      todayHighlight: true
    });
</script>
</body>
</html>
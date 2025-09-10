<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
$dynamic_page = "enquiries.php";
if(isset($_GET['filter']))
    {
        if(isset($_GET['f_date'])){
        $f_date      =   escape($_GET['f_date']);
        }else{
        $f_date      = '' ;  
        }
        if(isset($_GET['t_date'])){
        $t_date  =   escape($_GET['t_date']);
        }else{
        $t_date  = '' ;  
        }
    }else{
        $f_date        = '';
        $t_date        = '';
    }
if(isset($_GET['delete_id'])){
    $sl_no = $_GET['delete_id'];
    $delete_user = mysqli_query($conn,"DELETE FROM `enquiries` WHERE enquiry_id=$sl_no");
    success("Enquiry has been deleted!");
    redirect("");
    die();
  }
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $company_name; ?> | Enquiries</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include 'include/link.php'?>
   <style type="text/css">
      .input-group-addon {
    padding: 6px 12px;
    font-size: 14px;
    font-weight: 400;
    line-height: 1;
    color: #555;
    text-align: center;
    background-color: #eee;
    border: 1px solid #ccc;
    width: 1%;
    white-space: nowrap;
    vertical-align: middle;
    display: table-cell;
}

input {
    position: relative;
    z-index: 2;
    float: left;
    width: 100%;
    margin-bottom: 0;
    display: table-cell;
    padding: 6px 12px;
    border: 1px solid #ccc;
    margin: 0;
}
.dropdown-menu li a{
    color: #000;
    cursor: pointer;
}

</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
    <?php include 'include/header.php'?>
    <?php include 'include/menu.php'?>
    <div class="content-wrapper">
        <?php include "alerts.php"; ?>
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Enquiries </li>
            </ol>
        </section>
        <div style="clear:both;">&nbsp;</div>
         <div class="content">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                   <div class="panel panel-primary">
                      <div class="panel-heading">
                         <i class="fa fa-plus-circle"></i> Filters
                      </div>
                      <div class="panel-body">
                         <form method="get">
                               <input type="hidden" name="token" value="<?php  echo  $_SESSION['token']; ?>">
                             <div class="col-md-4">
                                 <div class="form-group">
                                     <strong>From Date</strong>
                                     <input type="text" name="f_date" class="form-control date-picker" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php echo $f_date?>">
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="form-group">
                                     <strong>To Date</strong>
                                     <input type="text" name="t_date" placeholder="dd-mm-yyyy" autocomplete="off" class="form-control date-picker" data-date-format="dd-mm-yyyy" value="<?php echo $t_date?>">
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="form-group">
                                    <div>&nbsp;</div>
                                     <button name="filter" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> FILTER</button>
                                            <button name="reset" class="btn btn-danger btn-sm" type="button" onClick="location.replace('enquiries?token=<?php echo $_SESSION['token'];?>')">
                                              <i class="fa fa-times" aria-hidden="true"></i> RESET
                                            </button>
                                 </div>
                             </div>
                         </form>
                       </div>
                   </div>
                </div>
               <div class="col-md-12 col-sm-12">
                  <div class="panel panel-primary">
                     <div class="panel-heading">
                        <i class="fa fa-plus-circle"></i> Enquiries
                     </div>
                     <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table">
                              <tr>
                                 <th>Id</th>
                                 <th>Enquiry Date</th>
                                 <th>Customer name</th>
                                 <th>Contact Number</th>
                                 <th>Mail Id</th>
                                 <th>Query</th>
                                 <th>Action</th>
                              </tr>
                              <?php 
                                 $i=0;
                                    $dealer_query = "SELECT * FROM `enquiries` WHERE `enquiry_id`>'0'";
                                    if(!empty($f_date) && !empty($t_date)){
                                       $dealer_query .= " AND enquiry_date BETWEEN '".$f_date."' AND '".$t_date."'";
                                    }
                                    $per_page      = 10;
                                    $seltransac    = mysqli_query($conn,$dealer_query);
                                    $pg_count      = mysqli_num_rows($seltransac);
                                    $pages         = ceil($pg_count/$per_page);
                                    $page          = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; 
                                    $start         = ($page-1) * $per_page;
                                    $dealer_query .= " ORDER BY enquiry_id DESC LIMIT $start,$per_page";
                                    $dealer_query  = mysqli_query($conn,$dealer_query);
                                    while ($row=mysqli_fetch_assoc($dealer_query)){
                                    $i++;
                                      ?>
                              <tr>
                                 <td><?php echo ($per_page*($page-1))+$i;?>)</td>
                                 <td><?php echo dateu($row['enquiry_date']); ?></td>
                                 <td><?php echo $row['cx_name']; ?></td>
                                 <td><?php echo $row['cx_phone']; ?></td>
                                 <td><?php echo $row['cx_mail']; ?></td>
                                 <td><?php echo $row['cx_query']; ?></td>
                                 <td>
                                     <div class="dropdown" >
                                        <a onclick="confirm_delete(<?php echo($row['enquiry_id'])?>)">
                                            <button class="btn btn-danger  btn-sm" type="button" style="text-align:center;">Delete
                                            </button>
                                        </a>
                                       
                                     </div>  
                                  </td>
                              </tr>
                              <?php } ?>
                           </table>
                           <?php include 'pagination.php'?>
                        </div>
                     </div>
                  </div>
               </div>
           </div>
        </div>
    </div>
</div>
<div class="control-sidebar-bg"></div>
<?php include 'include/footer.php'?>
<script type="text/javascript">
     function confirm_delete(ID){
              if(confirm("Are you sure?")){
                location.replace("enquiries?token=<?php echo $_SESSION['token']; ?>&delete_id="+ID);
              }
           }
           $('.date-picker').datepicker({
        autoclose: true,
        todayHighlight: true
    });

</script>
</body>
</html>
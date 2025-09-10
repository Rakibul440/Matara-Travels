<?php
function conn(){
	$conn = new connection();
	$conn = $conn->conn();
	return $conn;
}
//Function for SQL Injection//
function escape($data){
	global $conn;
	$data = mysqli_real_escape_string($conn,$data);
	$data = trim($data);
	return $data;
}
function alert_msg(){
    if (isset($_SESSION['success'])) {
        ?>
        <div class="alert alert-success fade in " style="text-align:center;padding: 5px;color:#000;margin-top: 5px;opacity: unset;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true" >×</button>
            <i class="fa fa-check-circle"></i>
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php
        unset($_SESSION['success']);
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['warning'])) {
        ?>
        <div class="alert alert-danger fade in"  style="text-align:center;padding: 5px;color:#D60D45;margin-top: 5px;opacity: unset;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="fa fa-exclamation-circle"></i>
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php
        unset($_SESSION['warning']);
        unset($_SESSION['message']);
    }
}
//Function For Query//
function q($query){
	global $conn;
	$exe_q	=	mysqli_query($conn,$query);
	return	$exe_q;
}
function q_last_id($query){
	global $conn;
	$exe_q	=	mysqli_query($conn,$query);
	return	mysqli_insert_id();
}
function validate_email($email){
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		  return 0;
		}else{
			return 1;
		}
	}
//Function for Query Count//
function qc($query){
	global $conn;
	$exe_q	=	mysqli_query($conn,$query);
	$count  =  mysqli_num_rows($exe_q);
	return	$count;
}
function compressImage($source, $destination, $quality) {

	$info = getimagesize($source);
  
	if ($info['mime'] == 'image/jpeg') 
	  $image = imagecreatefromjpeg($source);
  
	elseif ($info['mime'] == 'image/gif') 
	  $image = imagecreatefromgif($source);
  
	elseif ($info['mime'] == 'image/png') 
	  $image = imagecreatefrompng($source);
  
	imagejpeg($image, $destination, $quality);
	return $destination; 
  
  }
function upload_gallery_pic($file_name){
        $banner_file        = $_FILES[$file_name]['name'];
        $tmp_file           = $_FILES[$file_name]['tmp_name'];
        $ext                = strtolower(pathinfo($_FILES[$file_name]['name'], PATHINFO_EXTENSION));
        if(valid_file($file_name, array("images","pdf")) == 1) {
            $pro_ori_dir    = "../images/destination/";
            $random         = rand();            
            $new_token      = time();
            $get_name       = explode(".", $banner_file);
            $get_first_name = $get_name[0];
            $first_one_char = substr($get_first_name, 0, 1);
            $last_one_char  = substr($get_first_name, -1);
            $banner_file    = $random.".".$ext; 
            move_uploaded_file($tmp_file, $pro_ori_dir.$banner_file);                     
        }                
    return $banner_file;
}
function upload_gallery($file_name){
        $banner_file        = $_FILES[$file_name]['name'];
        $tmp_file           = $_FILES[$file_name]['tmp_name'];
        $ext                = strtolower(pathinfo($_FILES[$file_name]['name'], PATHINFO_EXTENSION));
        if(valid_file($file_name, array("images","pdf")) == 1) {
            $pro_ori_dir    = "../photos/";
            $random         = rand();            
            $new_token      = time();
            $get_name       = explode(".", $banner_file);
            $get_first_name = $get_name[0];
            $first_one_char = substr($get_first_name, 0, 1);
            $last_one_char  = substr($get_first_name, -1);
            $banner_file    = $random.".".$ext; 
            move_uploaded_file($tmp_file, $pro_ori_dir.$banner_file);                     
        }                
    return $banner_file;
}
function upload_slider($file_name_new){
  $file_name = $_FILES[$file_name_new]['name'];
  // echo $file_name; 
  $file_type = $_FILES[$file_name_new]['type']; 
  $tmp_location = $_FILES[$file_name_new]['tmp_name'];
  $uploadPath = '../images/slider/';
  $rand_file_name = (rand(100000,9999999));
  $dotposition = strpos($file_name,'.');
  $ext =  substr($file_name,$dotposition);
  $new_file_name = "$rand_file_name".$ext;
   if(!empty($_FILES[$file_name_new]["name"])) { 
        // File info 
        $fileName = basename($_FILES[$file_name_new]["name"]); 
        $imageUploadPath = $uploadPath . $new_file_name; 
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 
         
        // Allow certain file formats 
        $allowTypes = array('jpg','png','jpeg','gif'); 
        if(in_array($fileType, $allowTypes)){ 
            // Image temp source and size 
            $imageTemp = $_FILES[$file_name_new]["tmp_name"]; 
           // $imageSize = convert_filesize($_FILES["img"]["size"]); 
             
            // Compress size and upload image 
            $compressedImage = compressImage($imageTemp, $imageUploadPath, 70); 
             
            if($compressedImage){ 
             //   $compressedImageSize = filesize($compressedImage); 
               // $compressedImageSize = convert_filesize($compressedImageSize); 
                 
                $status = 'success'; 
                $statusMsg = "Image compressed successfully."; 
            }else{ 
                $statusMsg = "Image compress failed!"; 
            } 
        }else{ 
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.'; 
        } 
    }   
    return $new_file_name;
}
function upload_deatination_home_img($file_name){
        $banner_file        = $_FILES[$file_name]['name'];
        $tmp_file           = $_FILES[$file_name]['tmp_name'];
        $ext                = strtolower(pathinfo($_FILES[$file_name]['name'], PATHINFO_EXTENSION));
        if(valid_file($file_name, array("images","pdf")) == 1) {
            $pro_ori_dir    = "../file_store/products/deatination_home_img/";
            $random         = rand();            
            $new_token      = time();
            $get_name       = explode(".", $banner_file);
            $get_first_name = $get_name[0];
            $first_one_char = substr($get_first_name, 0, 1);
            $last_one_char  = substr($get_first_name, -1);
            $banner_file    = $random.".".$ext; 
            move_uploaded_file($tmp_file, $pro_ori_dir.$banner_file);                     
        }                
    return $banner_file;
}
//Function for Fetch//
function f($query){
	return mysqli_fetch_assoc($query);
}
//Function For Post With Sql Injection
function post($pname){
	if(isset($_POST[$pname])){
		$data = escape($_POST[$pname]);
	}else{
		$data = "";
	}
	return $data;
}
//Function For GET With Sql Injection
function get($pname){
	if(isset($_GET[$pname])){
		$data = escape($_GET[$pname]);
	}else{
		$data = "";
	}
	return $data;
}
//Function For POST Isset
function pisset($fname){
	if(isset($_POST[$fname])){
		return true;
	}else{
		return false;
	}
}
//Function For GET Isset
function gisset($fname){
	if(isset($_GET[$fname])){
		return true;
	}else{
		return false;
	}
}
//Function For Query And Fetch
function qf($query){
	$data = q($query);
	$fdata = mysqli_fetch_assoc($data);
	return $fdata;
}

function date_for_user($date){
	$date 		=	explode("-",$date);
	$new_date	=	$date[2]."-".$date[1]."-".$date[0];
	return $new_date;
}
//Function For Shuffling Date Format
function dateu($date){
	$date 		=	explode("-",$date);
	$new_date	=	$date[2]."-".$date[1]."-".$date[0];
	return $new_date;
}
function dateu_slash($date){
	$date 		=	explode("/",$date);
	$new_date	=	$date[2]."-".$date[1]."-".$date[0];
	return $new_date;
}
function user_access($page_id,$role){
	if(isset($_SESSION['permission'][$page_id])){
		if($_SESSION['permission'][$page_id][$role]==1){
			return 1;
		}else{
			return 0;
		}
	}else{
		return 0;
	}
}
function date_for_db($date_val)
{
	$expdate = explode("-",$date_val);
	return $expdate['2']."-".$expdate['1']."-".$expdate['0'];
}
function datedb($date_val)
{
	$expdate = explode("-",$date_val);
	return $expdate['2']."-".$expdate['1']."-".$expdate['0'];
}

function check_if_img($ext){
	$ext 	=	strtolower($ext);
	if($ext=='jpg' || $ext=='jpeg' || $ext=='png' || $ext=='gif'){
		return 1;
	}else{
		return 0;
	}
}


function convertNumberToWord($num = false)
{
	$num = str_replace(array(',', ' '), '' , trim($num));
	if(! $num) {
		return false;
	}
	$num = (int) $num;
	$words = array();
	$list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven',
			'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
	);
	$list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety', 'hundred');
	$list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion',
			'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion', 'quattuordecillion',
			'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion', 'vigintillion'
	);
	$num_length = strlen($num);
	$levels = (int) (($num_length + 2) / 3);
	$max_length = $levels * 3;
	$num = substr('00' . $num, -$max_length);
	$num_levels = str_split($num, 3);
	for ($i = 0; $i < count($num_levels); $i++) {
		$levels--;
		$hundreds = (int) ($num_levels[$i] / 100);
		$hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' hundred' . ( $hundreds == 1 ? '' : 's' ) . ' ' : '');
		$tens = (int) ($num_levels[$i] % 100);
		$singles = '';
		if ( $tens < 20 ) {
			$tens = ($tens ? ' ' . $list1[$tens] . ' ' : '' );
		} else {
			$tens = (int)($tens / 10);
			$tens = ' ' . $list2[$tens] . ' ';
			$singles = (int) ($num_levels[$i] % 10);
			$singles = ' ' . $list1[$singles] . ' ';
		}
		$words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] ) ) ? ' ' . $list3[$levels] . ' ' : '' );
	} //end for loop
	$commas = count($words);
	if ($commas > 1) {
		$commas = $commas - 1;
	}
	return implode(' ', $words);
}


//Updated Function For Gender//
function gender_name($gender){
	if($gender== 'm' )
	{
		return "Male";
	}
	else if($gender=='f'){
		return "Female";
	}
	else if($gender=='M')
	{
		return "Male";
	}
	else if($gender=='F'){
		return "Female";
	}
	else if($gender=='Male')
	{
		return "Male";
	}
	else if($gender=='Female'){
		return "Female";
	}
	else if($gender=='male')
	{
		return "Male";
	}
	else if($gender=='female'){
		return "Female";
	}
}

function gender_list($sel_gender)
{
	?>
	<option <?php if($sel_gender== 'm'){ echo "selected";}?> value="m">Male</option>
	<option <?php if($sel_gender== 'f'){ echo "selected";}?> value="f">Female</option>
	<option <?php if($sel_gender== 'M'){ echo "selected";}?> value="m">Male</option>
	<option <?php if($sel_gender== 'F'){ echo "selected";}?> value="f">Female</option>

	<?php
}

function month_list($sel_month){
	?>
	<option <?php if($sel_month==1) { echo "selected"; }?> value="1">January</option>
	<option <?php if($sel_month==2) { echo "selected"; }?> value="2">February</option>
	<option <?php if($sel_month==3) { echo "selected"; }?> value="3">March</option>
	<option <?php if($sel_month==4) { echo "selected"; }?> value="4">April</option>
	<option	<?php if($sel_month==5) { echo "selected"; }?> value="5">May</option>
	<option	<?php if($sel_month==6) { echo "selected"; }?> value="6">June</option>
	<option	<?php if($sel_month==7) { echo "selected"; }?> value="7">July</option>
	<option	<?php if($sel_month==8) { echo "selected"; }?> value="8">August</option>
	<option	<?php if($sel_month==9) { echo "selected"; }?> value="9">September</option>
	<option	<?php if($sel_month==10) { echo "selected"; }?> value="10">October</option>
	<option	<?php if($sel_month==11) { echo "selected"; }?> value="11">November</option>
	<option	<?php if($sel_month==12) { echo "selected"; }?> value="12">December</option>
	<?php
}


function month_name($selected_month){
	if($selected_month==1){
		return "Jan";
	}else if($selected_month==2){
		return "Feb";
	}else if($selected_month==3){
		return "March";
	}else if($selected_month==4){
		return "April";
	}else if($selected_month==5){
		return "May";
	}else if($selected_month==6){
		return "June";
	}else if($selected_month==7){
		return "July";
	}else if($selected_month==8){
		return "Aug";
	}else if($selected_month==9){
		return "Sept";
	}else if($selected_month==10){
		return "Oct";
	}else if($selected_month==11){
		return "Nov";
	}else if($selected_month==12){
		return "Dec";
	}
}
//start code of S gi.
function sex_list($sel_sex){
	?>
	<option <?php if($sel_sex=='M') {echo "selected";}?> value="M" >Male</option>
	<option <?php if($sel_sex=='F') {echo "selected";}?> value="F">Female</option>
	<?php
}
function sex_name($sel_sex_list)
{
	if($sel_sex_list=='M')
	{
		return "Male";
	}else if($sel_sex_list=='F')
	{
		return "Female";
	}
}


function county_name_list($conn,$sel_country){
	?>
	<option <?php if($sel_country==0) { echo "selected"; }?> value="0">India</option>
	<option <?php if($sel_country==1) { echo "selected"; }?> value="1">Bangladesh</option>
	<option <?php if($sel_country==2) { echo "selected"; }?> value="2">America</option>
	<option <?php if($sel_country==3) { echo "selected"; }?> value="3">Australia</option>
	<option <?php if($sel_country==3) { echo "selected"; }?> value="4">South Affrica</option>

	<?php
}


function country_name($selected_country){
	if($selected_country==0){
		return "India";
	}else if($selected_country==1){
		return "Bangladesh";
	}else if($selected_country==2){
		return "America";
	}else if($selected_country==3){
		return "Australia";
	}else if($selected_country==4){
		return "South Affrica";
	}
}

function stock($item_id,$rack_id,$stock,$stock_type,$rate){
	global $conn;
	//Assumed That -1 Is Subtraction and +1 Will Be Addition//
	//Checking Stock Present Or Not//
	$rate			=	round($rate);
	$sel_stock_avl	=	mysqli_query($conn,"SELECT * FROM stock WHERE `item_id`='$item_id' AND `rack_id`='$rack_id' AND `rate`='$rate'");
	$stock	=	$stock*$stock_type;
	if(mysqli_num_rows($sel_stock_avl)==0){
		//Inserting Item And Stock Row//
		$insert_stock	=	mysqli_query($conn,"INSERT INTO `stock` (`item_id`,`rack_id`,`stock_left`,`rate`) VALUES ('$item_id','$rack_id','$stock','$rate')");
	}else{
		$update_stock	=	mysqli_query($conn,"UPDATE `stock` SET `stock_left`=stock_left+$stock WHERE `item_id`='$item_id' AND `rack_id`='$rack_id' AND `rate`='$rate'");
	}
}
//Function to analize the subtract stocks in FIFO Method//
function stock_fifo($item,$rack,$req_qnty){
	global $conn;
	$ids	=	array();
	//Checking weather the stock has more than one row//
	$sel_stock_avl	=	mysqli_query($conn,"SELECT * FROM `stock` WHERE `item_id`='$item' AND `rack_id`='$rack' AND stock_left>'0' ORDER BY stock_id ASC");
	while($fetchstock_avl	=	mysqli_fetch_assoc($sel_stock_avl)){
		$avl_stock	=	$fetchstock_avl['stock_left'];
		if($req_qnty>$avl_stock){
			$ids[] = array($avl_stock,$fetchstock_avl['rate']);
			$req_qnty = $req_qnty-$avl_stock;
		}else{
			$ids[] = array($req_qnty,$fetchstock_avl['rate']);
			break;
		}
	}
	return $ids;
}

function stock_left($rack_id,$rate,$item_id){
	global $conn;
	$sel_stock = ("SELECT SUM(stock_left) as tot_stk_left FROM `stock` WHERE `item_id`='".$item_id."' ");
	if(!empty($rate)){
		$sel_stock .= " AND `rate`='".$rate."'";
	}
	if(!empty($rack_id)){
		$sel_stock  .= " AND `rack_id`='".$rack_id."'";
	}

	$sel_stock = q($sel_stock);
	$fetch_stock = mysqli_fetch_assoc($sel_stock);
	return $fetch_stock['tot_stk_left'];
}

function calculate_tax($tax_percent,$item_rate,$tax_type,$discount){
	$return = array();
	$discount_amt = 0;
	if($discount>0){
		$discount_amt = round($item_rate*$discount/100,2);
	}
	if($tax_type=="E"){
		$return['rate'] = $item_rate;
		$return['tax_amount'] = round(($item_rate-$discount_amt)*($tax_percent/100),2);
		$return['tot_amount'] = round(($return['rate']-$discount_amt)+$return['tax_amount'],2);
		$return['discount_amt'] = $discount_amt;
	}else if($tax_type=="I"){
		$tax_amt	 =	round(($item_rate-$discount_amt)*($tax_percent/(100+$tax_percent)),2);
		$rate 		 =	$item_rate-$tax_amt;
		$return['rate'] = $rate;
		$return['tax_amount'] = $tax_amt;
		$return['tot_amount'] = $item_rate-$discount_amt;
		$return['discount_amt'] = $discount_amt;
	}
	return $return;
}

function date_min($date){
	$date = explode("-",$date);
	if ($date[1]<9) {
		$date[1] = '0'.(int)($date[1]);
	}
	if($date[2]<9){
		$date[2] = '0'.(int)($date[2]);
	}
	return $date[0].$date[1].$date[2];
}

function payment_method($selected){
	global $conn;
	$sel_payment_method = q("SELECT * FROM `paid_by` WHERE `is_deleted`='0'");
	while($fetch_payment_method = mysqli_fetch_assoc($sel_payment_method)){
		?>
		<option <?php if($selected==$fetch_payment_method['paid_by_id']){ echo "selected"; } ?> value="<?php echo $fetch_payment_method['paid_by_id']; ?>"><?php echo $fetch_payment_method['pay_method']; ?></option>
		<?php
	}
}
function paid_by($paid_id){
	global $conn;
	$fetch_paymethod = qf("SELECT pay_method FROM `paid_by` WHERE `paid_by_id`='".$paid_id."'");
	return $fetch_paymethod['pay_method'];
}
function current_fyear(){
	global $conn;
	$sel_fyear = qf("SELECT * FROM `financial_year` WHERE `is_current`='1'");
	return $sel_fyear['fy_id'];
}
function current_fyear_year_list($selected){
	global $conn;
	$sel_fyear = qf("SELECT * FROM `financial_year` WHERE `is_current`='1'");
	?>
	<option <?php if($selected==$sel_fyear['syear']){ echo "selected"; } ?> value="<?php echo $sel_fyear['syear']; ?>"><?php echo $sel_fyear['syear']; ?></option>
	<option <?php if($selected==$sel_fyear['eyear']){ echo "selected"; } ?> value="<?php echo $sel_fyear['eyear']; ?>"><?php echo $sel_fyear['eyear']; ?></option>
	<?php
}
function select_query($table,$where){
	global $conn;
	$sel_tab = "SELECT * FROM $table";
	if(!empty($where)){
		$i=0;
		foreach ($where as $key => $value) {
			$i++;
			if($i==1){
				$sel_tab .= " WHERE $key $value[0] '".$value[1]."'";
			}else{
				$sel_tab .= " AND $key $value[0] '".$value[1]."'";
			}
		}
	}

	$sel_tab = mysqli_query($conn,$sel_tab);
	return $sel_tab;
}
//Function for checking exist or Not//
function count_rows($table,$where){
	global $conn;
	$sel_tab = "SELECT * FROM $table";
	if(!empty($where)){
		$i=0;
		foreach ($where as $key => $value) {
			$i++;
			if($i==1){
				$sel_tab .= " WHERE $key $value[0] '".$value[1]."'";
			}else{
				$sel_tab .= " AND $key $value[0] '".$value[1]."'";
			}
		}
	}
	//echo $sel_tab; die();
	$no_of_rows = qc($sel_tab);
	return $no_of_rows;
}
function destiny_name($id){
    global $conn;
    $sel_doctor = qf("SELECT * FROM `destination_para` WHERE `des_id`='".$id."'");
    return $sel_doctor['dp_id'];
}
function insert($table,$values){
	global $conn;
	$query = "INSERT INTO $table ";
	$fields = array();
	$query_values = "";
	foreach($values as $key => $value){
		$fields[]  = $key;
		if(empty($query_values)){
			$query_values = "'".$value."'";
		}else{
			$query_values .= ",'".$value."'";
		}
	}
	$fields  = implode(",",$fields);
	$query .= "($fields) VALUES ($query_values)";

	//echo $query;
	return q($query);
}
function redirect($url){
	$redirect_url = $_SERVER['HTTP_REFERER'];
	if(!empty($url)){
		$redirect_url = $url;
	}
	header("Location: ".$redirect_url."");
	die();
}
function success($msg){
	$_SESSION['success'] = 1;
	$_SESSION['message'] = $msg;
}
function warning($msg){
	$_SESSION['warning'] = 1;
	$_SESSION['message'] = $msg;
}
function clean_string($str) {
	$clean = preg_replace("/[^a-zA-Z0-9/_|+ -]/", '', $str);
	$clean = strtolower(trim($clean, '-'));
	$clean = preg_replace("/[/_|+ -]+/", '-', $clean);
	return $clean;
}
function cleanurl($url){
	$url = str_replace("etc","",$url);
	$url = str_replace("&","",$url);
	$url = str_replace(",","",$url);
	$url = str_replace("&nbsp","-",$url);
	$url = str_replace("?","-",$url);
	$url = str_replace(" ","-",$url);
	$url = str_replace("---","-",$url);
	$url = str_replace("--","-",$url);
	$url = str_replace(".","",$url);
	$url = utf8_encode($url);
	return $url;
}

function gen_token(){
	$token = str_shuffle("abc1l2o3i4j5p6u6y7h8b9g0fr0058ecxzloir");
	$token = substr($token,6);
	return $token;
}
function getUserIP()
{
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP))
    {
        $ip = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP))
    {
        $ip = $forward;
    }
    else
    {
        $ip = $remote;
    }

    return $ip;
}
function all_destiny_name($selected){
		global $conn;

		$sel_state	=	mysqli_query($conn,"SELECT * FROM `destinations` ORDER BY did ASC");
		while($fetch_state = mysqli_fetch_assoc($sel_state)){
			?>
            <option <?php if($selected==$fetch_state['did']){ echo "selected"; } ?> value="<?php echo $fetch_state['did']; ?>"><?php echo $fetch_state['desti_name']; ?></option>
            <?php
		}
	}
	function dest_name($seldestiny){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `destinations` WHERE `did` = '$seldestiny'"));
		return $get_state['desti_name'];
	}
	function loc_name($id){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `package` WHERE `package_id` = '$id'"));
		return location_nam($get_state['location']);
	}
	function location_nam($id){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `location` WHERE `loc_id` = '$id'"));
		return $get_state['loc_name'];
	}
	function loc_name1($id){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `package` WHERE `package_id` = '$id'"));
		return location_nam1($get_state['location']);
	}
	function location_nam1($id){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `location` WHERE `loc_id` = '$id'"));
		return $get_state['loc_id'];
	}
function state_list($selected){
		global $conn;

		$sel_state	=	mysqli_query($conn,"SELECT * FROM `states` ORDER BY state_name ASC");
		while($fetch_state = mysqli_fetch_assoc($sel_state)){
			?>
            <option <?php if($selected==$fetch_state['state_id']){ echo "selected"; } ?> value="<?php echo $fetch_state['state_id']; ?>"><?php echo $fetch_state['state_name']; ?></option>
            <?php
		}
	}
	function state_name($selstate){
		global $conn;
		$get_state = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `states` WHERE `state_id` = '$selstate'"));
		return $get_state['state_name'];
	}
	function sess($session_name){
		return $_SESSION[$session_name];
	}
	function valid_file($file_name,$allowed_type){
		//Simple Extension Validation File Types: images,pdf,word//
		$extension_allowed['images'] = array("jpg","jpeg","gif","png");
		$extension_allowed['pdf'] 	 = array("pdf");
		$extension_allowed['word'] 	 = array("docx","doc","docm","dotx","dotm","docb","ppt","pptx","pptm","potx","potm","ppam","ppsx","ppsm","sldx","sldm");
		$extension_allowed['excel']   = array("xls","xlt","xlsx","xlsm","xltx","xltm");
		$extension = strtolower(pathinfo($_FILES[$file_name]['name'], PATHINFO_EXTENSION));
		$is_exist  = 0;
		foreach ($allowed_type AS $type) {
			if(in_array($extension, $extension_allowed[$type])){
				$is_exist = 1;
			}
		}
    	return $is_exist;
	}

/***************************************************************************************************/
function fw($icon){
	echo "<i class='fa fa-".$icon."'></i>";
}
function valid_file_arr($file_name,$arr,$allowed_type){
		//Simple Extension Validation File Types: images,pdf,word//
		$extension_allowed['images'] = array("jpg","jpeg","gif","png");
		$extension_allowed['pdf'] 	 = array("pdf");
		$extension_allowed['word'] 	 = array("docx","doc","docm","dotx","dotm","docb","ppt","pptx","pptm","potx","potm","ppam","ppsx","ppsm","sldx","sldm");
		$extension_allowed['excel']   = array("xls","xlt","xlsx","xlsm","xltx","xltm");
		$extension = strtolower(pathinfo($_FILES[$file_name]['name'][$arr], PATHINFO_EXTENSION));
		$is_exist  = 0;
		foreach ($allowed_type AS $type) {
			if(in_array($extension, $extension_allowed[$type])){
				$is_exist = 1;
			}
		}
		if($is_exist==1){
			$is_exist = 0;
			//Fileinfo Validation//
			$fileinfo_allowed['images'] = array("image/jpeg","image/jpg","image/png","image/gif");
			$fileinfo_allowed['pdf'] 	 = array("application/pdf");
			$fileinfo_allowed['word'] 	 = array("application/vnd.openxmlformats-officedocument.wordprocessingml.document","application/msword","application/msword","application/vnd.openxmlformats-officedocument.wordprocessingml.template","application/vnd.ms-word.document.macroEnabled.12","application/vnd.ms-word.template.macroEnabled.12","application/vnd.ms-powerpoint","application/vnd.openxmlformats-officedocument.presentationml.presentation","application/vnd.openxmlformats-officedocument.presentationml.template","application/vnd.openxmlformats-officedocument.presentationml.slideshow","application/vnd.ms-powerpoint.addin.macroEnabled.12","application/vnd.ms-powerpoint.presentation.macroEnabled.12","application/vnd.ms-powerpoint.template.macroEnabled.12","application/vnd.ms-powerpoint.slideshow.macroEnabled.12");
			$fileinfo_allowed['excel']   = array("application/vnd.ms-excel","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","application/vnd.openxmlformats-officedocument.spreadsheetml.template","application/vnd.ms-excel.sheet.macroEnabled.12","application/vnd.ms-excel.template.macroEnabled.12","application/vnd.ms-excel.addin.macroEnabled.12","application/vnd.ms-excel.sheet.binary.macroEnabled.12");
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
	        $mime = finfo_file($finfo, $_FILES[$file_name]['tmp_name'][$arr]);
	        foreach ($allowed_type AS $type) {
				if(in_array($mime, $fileinfo_allowed[$type])){
					$is_exist = 1;
				}
			}
    	}
    	return $is_exist;
	}
	

function upload_multiple_img($file_post,$qs_id) {
	//q("DELETE FROM `qei_images` WHERE `qs_id`='".$qs_id."'");


	$file_ary = array();
	$countfiles = count($_FILES['images']['name']);
	$file_keys = array_keys($file_post);
  
	for($i=0;$i<$countfiles;$i++){

		   $filename = $_FILES['images']['name'][$i];
			  compressImage($_FILES['images']['tmp_name'][$i],'../images/review/'.$filename,10);
			q("INSERT INTO `review_images`(`rev_id`, `image`) VALUES ('".$qs_id."','".$filename."')");		  
		}

}
function upload_multiple_vid($file_post,$qs_id) {
	//q("DELETE FROM `qei_images` WHERE `qs_id`='".$qs_id."'");

	$bitrate="350k";
	$file_ary = array();
	$countfiles = count($_FILES['video']['name']);
	$file_keys = array_keys($file_post);
  
	for($i=0;$i<$countfiles;$i++){
			$dir="../images/video/";
		   $video = $_FILES['video']['name'][$i];
		   	  move_uploaded_file($_FILES['video']['tmp_name'][$i], $dir.$video);
			q("INSERT INTO `review_video`(`rev_id`, `video`) VALUES ('".$qs_id."','".$video."')");		  
		}

}
function location_lists($selected){
		global $conn;

		$sel_state	=	mysqli_query($conn,"SELECT * FROM `package` ORDER BY package_id ASC");
		while($fetch_state = mysqli_fetch_assoc($sel_state)){
			?>
            <option <?php if($selected==$fetch_state['package_id']){ echo "selected"; } ?> value="<?php echo $fetch_state['package_id']; ?>"><?php echo $fetch_state['package_name']; ?></option>
            <?php
		}
	}
	function package_lists($selected){
		global $conn;

		$sel_state	=	mysqli_query($conn,"SELECT * FROM `package` ORDER BY package_id ASC");
		while($fetch_state = mysqli_fetch_assoc($sel_state)){
			?>
            <option <?php if($selected==$fetch_state['package_id']){ echo "selected"; } ?> value="<?php echo $fetch_state['package_id']; ?>"><?php echo $fetch_state['package_name']; ?></option>
            <?php
		}
	}
function did_count($did){
  global $conn;
  $sel_destiny	=	mysqli_query($conn,"SELECT * FROM `destinations` WHERE `parent`='".$did."'");
  $did_row_count = mysqli_num_rows($sel_destiny);
  return $did_row_count;
}
function destiny_para($did){
	global $conn;
  $sel_destiny	=	qf("SELECT `para` FROM `destination_para` WHERE `des_id`='".$did."'");
  return $sel_destiny['para'];
}
function destiny_parent($did){
	global $conn;
  $sel_destiny	=	qf("SELECT `desti_name` FROM `destinations` WHERE `did`='".$did."'");
  return $sel_destiny['desti_name'];
}
function destiny_image($did){
	global $conn;
  $sel_destiny	=	qf("SELECT `image_link` FROM `destination_para` WHERE `des_id`='".$did."'");
  return $sel_destiny['image_link'];
}
function sub_category_dropdown($selected,$is_offbeat)
{

    global $conn;
 if($is_offbeat == '1'){?>
 	<option <?php if($selected==0){ echo "selected"; } ?>  value="0">Parent</option>
 	<?php 
    $department	=	mysqli_query($conn,"SELECT * FROM `destinations` WHERE parent = 0 AND is_offbeat=1");

    while($fetch_department = mysqli_fetch_assoc($department)){
        ?>
        $option=<option <?php if($selected==$fetch_department['did']){ echo "selected"; } ?> value="<?php echo $fetch_department['did']; ?>"><?php echo $fetch_department['desti_name']; ?></option>
        <?php
    }
}elseif($is_offbeat == '2'){?>
	<option <?php if($selected==0){ echo "selected"; } ?>  value="0">Parent</option>
	<?php $department	=	mysqli_query($conn,"SELECT * FROM `destinations` WHERE parent = 0 AND is_offbeat=2");
    while($fetch_department = mysqli_fetch_assoc($department)){
        ?>
        
        $option=<option value="<?php echo $fetch_department['did']; ?>"><?php echo $fetch_department['desti_name']; ?></option>
        <?php
    }
}

}
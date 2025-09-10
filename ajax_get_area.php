<?php
$conn = mysqli_connect("localhost","u442385118_maatara","84ffkn9]B","u442385118_maatara");
if(isset($_GET['get_brand'])){
    $cat_id = $_GET['cat_id'];
    $type = $_GET['type'];
    $excluded_areas_query = "SELECT `area` FROM `hotels` WHERE `is_govt_resort` = '".$type."'"; 
    $excluded_areas_result = mysqli_query($conn, $excluded_areas_query);
    $excluded_area_ids = array();
    while($row = mysqli_fetch_assoc($excluded_areas_result)){
            $excluded_area_ids[] = $row['area'];
    }
    $excluded_areas = implode(',', $excluded_area_ids);
    $sel_brand = mysqli_query($conn,"SELECT * FROM `hotel_area` WHERE `loc_id` = $cat_id AND `area_id` IN ($excluded_areas) ORDER BY `area_name` ASC");
    while($fetch_brand = mysqli_fetch_assoc($sel_brand)){
        ?>
        <option value="<?php echo $fetch_brand['area_id']?>"><?php echo $fetch_brand['area_name']?></option>
        <?php
    }
}
?>
<?php
$conn = mysqli_connect("localhost","u442385118_maatara","84ffkn9]B","u442385118_maatara");
if(isset($_GET['get_brand'])){
    $cat_id = $_GET['cat_id'];
    $sel_brand = mysqli_query($conn,"SELECT * FROM `hotel_area` WHERE `loc_id` = $cat_id");
    while($fetch_brand = mysqli_fetch_assoc($sel_brand)){
        ?>
        <option value="<?php echo $fetch_brand['area_id']?>"><?php echo $fetch_brand['area_name']?></option>
        <?php
    }
}
?>
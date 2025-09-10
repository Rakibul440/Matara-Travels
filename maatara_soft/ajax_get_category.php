<?php
$conn = mysqli_connect("localhost","u442385118_maatara","84ffkn9]B","u442385118_maatara");
if(isset($_GET['get_brand'])){
    $cat_id = $_GET['cat_id'];
    if($cat_id == '1'){?>
        <option value="0">Parent</option>
        <?php
        $sel_brand = mysqli_query($conn,"SELECT * FROM `destinations` WHERE parent = 0 AND is_offbeat=1");
    while($fetch_brand = mysqli_fetch_assoc($sel_brand)){
        ?>
        <option value="<?php echo $fetch_brand['did']?>"><?php echo $fetch_brand['desti_name']?></option>
        <?php
    }
}elseif($cat_id == '2'){?>
        <option value="0">Parent</option>
        <?php
    $sel_brand = mysqli_query($conn,"SELECT * FROM `destinations` WHERE parent = 0 AND is_offbeat=2");
    while($fetch_brand = mysqli_fetch_assoc($sel_brand)){
        ?>
        <option value="<?php echo $fetch_brand['did']?>"><?php echo $fetch_brand['desti_name']?></option>
        <?php
    }
}
}
?>
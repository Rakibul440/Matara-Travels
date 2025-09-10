<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Image Gallery Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/breadcrumb.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0">Image Gallery</h2>
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
        <div class="gallery pt-3 pb-4">
            <div class="container">
                <div class="row mt-3">
                    <?php 
                        $dealer_query = q("SELECT * FROM `photo_gallery` ORDER BY photo_gallery_id DESC");
                        while ($row=mysqli_fetch_assoc($dealer_query)){
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                        <a href="photos/<?php echo $row['photo_name']?>" data-lightbox="gallery" data-title="Title">
                            <div class="gallery-item mb-4">
                                <div class="gallery-image img_glry" style="border: 4px solid #ffc800;">
                                    <img src="photos/<?php echo $row['photo_name']?>" alt="image">
                                    <div class="overlay"></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php }?>
                </div>
            </div>
        </div>
      <?php include 'includes/footer.php'?>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
   </body>
</html>
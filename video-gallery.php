<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Video Gallery Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/breadcrumb.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0">Video Gallery</h2>
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
        <div class="gallery pt-3 pb-4">
            <div class="container">
                <div class="row mt-3">
                    <?php 
                        $dealer_query = q("SELECT * FROM `video_gallery` ORDER BY video_gallery_id DESC");
                        while ($row=mysqli_fetch_assoc($dealer_query)){
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                        <iframe width="100%" height="200"
                        src="https://www.youtube.com/embed/<?php echo $row['video_name'] ?>" allowfullscreen>
                        </iframe>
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
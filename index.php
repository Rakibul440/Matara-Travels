<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 function f_from()
   {
      $conn = conn();
   $data = mysqli_query($conn,"SELECT * FROM `flight` WHERE `is_delete`='0' GROUP BY `f_from`");
      while ($row = mysqli_fetch_assoc($data)) {
         echo "<option value='".$row['f_from']."'>".$row['f_from']."</option>";
      }
   }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
<style type="text/css">
   .modal-open .modal .modal-dialog {
    top: 8%;
}
@media(max-width: 767px){
   .modal-open .modal .modal-dialog {
    top: 15%;
}
}
</style>
      <?php include 'includes/slider.php'?>
      <?php include 'includes/form.php'?>
      <?php include 'includes/about.php'?>
      <?php include 'includes/destinations.php'?>
      <?php include 'includes/explore.php'?>
      <?php include 'includes/packages.php'?>
      <?php include 'includes/hotels.php'?>
      <?php include 'includes/counter.php'?>
      <?php include 'includes/feedback.php'?>
      <?php include 'includes/footer.php'?>
      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
           <div class="modal-dialog" role="document">
             <div class="modal-content">
               <div class="modal-header" style="padding: 0;">
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">&times;</span>
                 </button>
               </div>
               <div class="modal-body" style="padding: 2px;">
                  <?php $popup_img = qf("SELECT * FROM `popup`"); ?>
                  <a href="<?php echo $popup_img['popup']; ?>" target="_blank">
                     <img class="img-responsive" src="images/popup/<?php echo $popup_img['popup_img']; ?>">
                  </a>
               </div>
             </div>
           </div>
      </div>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
      <script type="text/javascript">
         setTimeout(function() {
          var popupImg = "<?php echo $popup_img['popup_img']; ?>";
          if (popupImg !== "") {
              $('#exampleModal').modal();
          }
      }, 1500);
         function get_to_locations(id) {
      $.ajax({
         url:"get_to_locations.php?id="+id,
      }).done(function(done){
          $('#f_to2').html('');
         var data = JSON.parse(done);
         for (var i in data) {
            console.log("<option value='"+i+"'>"+data[i]+"</option>");
            $('#f_to2').append("<option value='"+i+"'>"+data[i]+"</option>");
         }
         // console.log(data.keys());
      })
   }
   $(".select2").select2();
      </script>
   </body>
</html>
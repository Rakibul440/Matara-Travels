<?php
	if(isset($_SESSION['success']))
	{
?>

<div class="alert alert-success fade in " style="text-align:center;">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times" aria-hidden="true"></i></button>
    <i class="fa fa-check"></i>
    <?php echo $_SESSION['message']; ?>
</div>
<?php unset($_SESSION['success']); unset($_SESSION['message']); }?>
<?php
	if(isset($_SESSION['warning']))
	{
?>
	<div class="alert alert-danger fade in">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times" aria-hidden="true"></i></button>
    <i class="glyphicon glyphicon-exclamation-sign"></i>
    <?php echo $_SESSION['message']; ?>
</div>
<?php unset($_SESSION['warning']); unset($_SESSION['message']);  } ?>

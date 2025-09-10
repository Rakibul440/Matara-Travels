	 <?php 
		$url = $_SERVER['PHP_SELF'];
		//$url = str_replace(".php","",$url);
	?>
	<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <i class="fa fa-user" style="color:#fff; font-size:36px;"></i>
        </div>
        <div class="pull-left info">
          <p>Hi <?php echo 'Admin'; ?></p>
        </div>
      </div>
    
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li class="<?php if(strpos($url,"dashboard.php")){ echo "active";}?> treeview">
          <a href="dashboard.php?token=<?php echo $_SESSION['token'];?>">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span></i>
          </a>
        </li>
        <li class="treeview <?php if( strpos($url,"booking-list.php") || strpos($url,"view_package.php") || strpos($url,"tours-booking-query.php") || strpos($url,"flight-booking-query.php") || strpos($url,"cab-booking-query.php") || strpos($url,"hotel-booking-query.php") || strpos($url,"fixed_flight.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Booking Master</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"booking-list.php")){ echo "active";}?>"><a href="booking-list.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Package Booking List</a></li>
                     <li class="<?php if(strpos($url,"tours-booking-query")){ echo "active";}?>"><a href="tours-booking-query.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Tours Booking Query</a></li>
                     <li class="<?php if(strpos($url,"flight-booking-query")){ echo "active";}?>"><a href="flight-booking-query.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Flight Booking Query</a></li>
                     <li class="<?php if(strpos($url,"cab-booking-query")){ echo "active";}?>"><a href="cab-booking-query.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Cab Booking Query</a></li>
                     <li class="<?php if(strpos($url,"hotel-booking-query")){ echo "active";}?>"><a href="hotel-booking-query.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Hotel Booking Query</a></li>
                     <li class="<?php if(strpos($url,"fixed_flight")){ echo "active";}?>"><a href="fixed_flight.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Fixed Flight Query</a></li>
                  </ul>
        </li>
        <li class="<?php if(strpos($url,"enquiries.php")){ echo "active";}?> treeview">
          <a href="enquiries.php?token=<?php echo $_SESSION['token'];?>">
            <i class="fa fa-dashboard"></i> <span>Enquiries</span>
          </a>
        </li>
        <li class="treeview <?php if( strpos($url,"add-package.php") || strpos($url,"package-list.php") || strpos($url,"package-plan-details.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-suitcase"></i> <span>Package</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"add-package.php")){ echo "active";}?>"><a href="add-package.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Package Add</a></li>
                    <li class="<?php if(strpos($url,"package-list.php")){ echo "active";}?>"><a href="package-list.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Package List</a></li>
                    
                  </ul>
        </li>
        <li class="treeview <?php if( strpos($url,"add-hotel.php") || strpos($url,"hotel-list.php") || strpos($url,"edit-hotel-list.php") || strpos($url,"hotel-location-master.php") || strpos($url,"h_bookings_query.php") || strpos($url,"hotel-area-master.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-home"></i> <span>Hotel</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"add-hotel.php")){ echo "active";}?>"><a href="add-hotel.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Add Hotel</a></li>
                    <li class="<?php if(strpos($url,"hotel-list.php")){ echo "active";}?>"><a href="hotel-list.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Hotel List</a></li>
                     
                     <li class="<?php if(strpos($url,"hotel-area-master.php")){ echo "active";}?>"><a href="hotel-area-master.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Hotel Locality Master</a></li>

                     <li class="<?php if(strpos($url,"hotel-location-master.php")){ echo "active";}?>"><a href="hotel-location-master.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Hotel District Master</a></li>
                     <li class="<?php if(strpos($url,"h_bookings_query.php")){ echo "active";}?>"><a href="h_bookings_query.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Hotel Bookings Query</a></li>
                  </ul>
        </li>
        
        <li class="treeview <?php if( strpos($url,"add-destination.php") || strpos($url,"destination-list.php") || strpos($url,"destination_para.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Destinations</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"add-destination.php")){ echo "active";}?>"><a href="add-destination.php?token=<?php echo $_SESSION['token'];?>&type=1&flight=0"><i class="fa fa-circle-o"></i>Destination Add</a></li>
                    <li class="<?php if(strpos($url,"destination-list.php")){ echo "active";}?>"><a href="destination-list.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Destination List</a></li>
                  </ul>
        </li>
         <li class="treeview <?php if( strpos($url,"add_flight.php") || strpos($url,"flight_list.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Fixed Flight</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"add_flight.php")){ echo "active";}?>"><a href="add_flight.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Flight Add</a></li>
                    <li class="<?php if(strpos($url,"flight_list.php")){ echo "active";}?>"><a href="flight_list.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i>Flight List</a></li>
                  </ul>
        </li>
          <li class="treeview <?php if( strpos($url,"type.php") || strpos($url,"duration.php") || strpos($url,"location.php") || strpos($url,"event.php") || strpos($url,"popup-master.php") || strpos($url,"slider-master.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Master</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"location.php")){ echo "active";}?>"><a href="location.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Location</a></li>
                    <li class="<?php if(strpos($url,"duration.php")){ echo "active";}?>"><a href="duration.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Duration </a></li>
                    <li class="<?php if(strpos($url,"slider-master.php")){ echo "active";}?>"><a href="slider-master.php?token=<?php echo $_SESSION['token'];?>&edit_id=1"><i class="fa fa-circle-o"></i> Slider Master </a></li>
                    <li class="<?php if(strpos($url,"popup-master.php")){ echo "active";}?>"><a href="popup-master.php?token=<?php echo $_SESSION['token'];?>&edit_id=1"><i class="fa fa-circle-o"></i> PopUp Master </a></li>
                  </ul>
        </li>
        <li class="treeview <?php if( strpos($url,"type.php") || strpos($url,"category.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Categories</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
                    <li class="<?php if(strpos($url,"category.php")){ echo "active";}?>"><a href="category.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Category</a></li>
                  </ul>
        </li>
        <li class="treeview <?php if( strpos($url,"type.php") || strpos($url,"image-gallery.php") || strpos($url,"image-category-master.php") || strpos($url,"video-gallery.php") || strpos($url,"add-new-photo.php") || strpos($url,"vlogs.php")){ echo "active"; }?>">
            <a href="#"><i class="fa fa-folder"></i> <span>Gallery Master</span> <i class="fa fa-angle-left pull-right"></i></a>
            <ul class="treeview-menu">
              <li class="<?php if(strpos($url,"add-new-photo.php")){ echo "active";}?>"><a href="add-new-photo.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Add New Images</a></li>
                    <li class="<?php if(strpos($url,"image-gallery.php")){ echo "active";}?>"><a href="image-gallery.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Image Gallery</a></li>
                    <li class="<?php if(strpos($url,"video-gallery.php")){ echo "active";}?>"><a href="video-gallery.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Video Gallery</a></li>
                    <!-- <li class="<?php if(strpos($url,"vlogs")){ echo "active";}?>"><a href="vlogs.php?token=<?php echo $_SESSION['token'];?>"><i class="fa fa-circle-o"></i> Vlogs</a></li> -->
                  </ul>
        </li>
       <!--  <li class="<?php if(strpos($url,"customer")){ echo "active";}?> treeview">
          <a href="customer?token=<?php echo $_SESSION['token'];?>">
            <i class="fa fa-dashboard"></i> <span>Customer Master</span>
          </a>
        </li> -->
        <li class="treeview <?php if(strpos($url,"change-password.php") || strpos($url,"edit-member-list.php")){ echo "active";}?> ">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Account</span>
            <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li class="<?php if(strpos($url,"change-password.php")){ echo "active";}?>"><a href="change-password.php?token=<?php echo $_SESSION['token']; ?>"><i class="fa fa-circle-o"></i>Change Password</a></li>
      
          </ul>
        </li>
        <!-- <li class="treeview <?php if(strpos($url,"company-setting") || strpos($url,"add-user") || strpos($url,"user-list") || strpos($url,"role-list")){ echo "active"; }?>">
          <a href="#">
            <i class="fa fa-folder"></i> <span>Setting</span>
            <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu ">
            <li class="<?php if(strpos($url,"company-setting")){ echo "active";}?>"><a href="company-setting?token=<?php echo $_SESSION['token']; ?>"><i class="fa fa-circle-o"></i>Company setting</a></li>
            <li class="<?php if(strpos($url,"add-user")){ echo "active";}?>"><a href="add-user?token=<?php echo $_SESSION['token']; ?>"><i class="fa fa-circle-o"></i>Add User</a></li>
            <li class="<?php if(strpos($url,"user-list")){ echo "active";}?>"><a href="user-list?token=<?php echo $_SESSION['token']; ?>"><i class="fa fa-circle-o"></i>User List</a></li>
            <li class="<?php if(strpos($url,"role-list")){ echo "active";}?>"><a href="role-list?token=<?php echo $_SESSION['token']; ?>"><i class="fa fa-circle-o"></i>User Permission</a></li>
            </ul>
          </li> -->
		<li class="treeview">
          <a href="logout.php">
            <i class="fa fa-lock"></i> <span>Logout</span>
          </a>
        </li>
       
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>
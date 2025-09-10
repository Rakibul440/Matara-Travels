<div class="form-main">
         <div class="container">
            <div class="form-content form-content1 w-100 transparent p-0 shadow-none position-relative">
               <div class="form-navtab text-center">
                  <ul class="nav nav-tabs">
                     <li class="active"><a data-toggle="tab" href="#tour"><i class="flaticon-global"></i> Tours</a></li>
                     <li><a data-toggle="tab" href="#flight"><i class="fa fa-plane"></i> Flight</a></li>
                     <li><a data-toggle="tab" href="#flight_fixed"><i class="fa fa-plane"></i> Flight Fixed Route</a></li>
                     <li><a data-toggle="tab" href="#car"><i class="fa fa-car"></i> Cab</a></li>
                     <li><a data-toggle="tab" href="#train"><i class="fa fa-hotel"></i> Hotel</a></li>
                  </ul>
               </div>
               <div class="tab-content flght">
                  <div id="tour" class="tab-pane in active">
                     <form method="post" action="flight_booking.php">
                        <div class="row d-flex align-items-center justify-content-between">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Name</label>
                                 <div class="input-box">
                                    <i class="flaticon-user"></i>
                                    <input type="text" name="cx_name" class="from-control" autocomplete="off" required placeholder="Your name">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Phone No.</label>
                                 <div class="input-box">
                                    <i class="flaticon-call"></i>
                                    <input type="Number" name="cx_phone" class="from-control" autocomplete="off" required placeholder="Contact Number">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Destination</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <input type="text" placeholder="Enter Destination" name="destination" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Check In</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" name="check_in" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" class="date-picker1" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Check Out</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" name="check_out" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" class="date-picker1" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type" value="1">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. Of People</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" name="peoples_count" autocomplete="off" required autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="form-group mb-0 mt-3">
                                 <button type="submit" name="tour_bookings" class="nir-btn w-100">
                                    <i class="fa fa-search mr-2"></i> Search Now
                                 </button>
                           </div>
                           </div>
                        </div>
                     </form>
                  </div>
                  <div id="flight" class="tab-pane">
                     <form method="post" action="flight_booking.php">
                        <div class="row d-flex align-items-center justify-content-between">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Name</label>
                                 <div class="input-box">
                                    <i class="flaticon-user"></i>
                                    <input type="text" name="cx_name" class="from-control" autocomplete="off" required placeholder="Your name">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Phone No.</label>
                                 <div class="input-box">
                                    <i class="flaticon-call"></i>
                                    <input type="Number" name="cx_phone" class="from-control" autocomplete="off" required placeholder="Contact Number">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Flying From</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <input type="text" name="destination" required class="from-control" placeholder="Flying From" autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Flying To</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <input type="text" name="flying_to" required class="from-control" placeholder="Flying To" autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Depart Date</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" name="check_in" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" class="date-picker1" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type" value="2">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. of People</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" autocomplete="off" required name="peoples_count" autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="form-group mb-0 mt-3">
                                 <button type="submit" name="flight_bookings" class="nir-btn w-100">
                                    <i class="fa fa-search mr-2"></i> Search Now
                                 </button>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
                  <div id="flight_fixed" class="tab-pane">
                     <form method="post" action="flight_booking.php">
                        <div class="row d-flex align-items-center justify-content-between">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Name</label>
                                 <div class="input-box">
                                    <i class="flaticon-user"></i>
                                    <input type="text" name="cx_name" class="from-control" autocomplete="off" required placeholder="Your name">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Phone No.</label>
                                 <div class="input-box">
                                    <i class="flaticon-call"></i>
                                    <input type="Number" name="cx_phone" class="from-control" autocomplete="off" required placeholder="Contact Number">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Flying From</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <select name="f_from" class="from-control select2" required onchange="get_to_locations(this.value)">
                                       <option>Select Bording Airport</option>
                                       <?php echo f_from(); ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Flying To</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <select name="f_to" id="f_to2" class="from-control" required>
                                       
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Depart Date</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" name="check_in" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" class="date-picker1" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type" value="2">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. of People</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" autocomplete="off" required name="peoples_count" autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="form-group mb-0 mt-3">
                                 <button type="submit" name="flight_fixed" class="nir-btn w-100">
                                    <i class="fa fa-search mr-2"></i> Search Now
                                 </button>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
                  <div id="car" class="tab-pane">
                     <form method="post" action="flight_booking.php">
                        <div class="row d-flex align-items-center justify-content-between">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Name</label>
                                 <div class="input-box">
                                    <i class="flaticon-user"></i>
                                    <input type="text" name="cx_name" class="from-control" autocomplete="off" required placeholder="Your name">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Phone No.</label>
                                 <div class="input-box">
                                    <i class="flaticon-call"></i>
                                    <input type="Number" name="cx_phone" class="from-control" autocomplete="off" required placeholder="Contact Number">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Car Types</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <select class="from-control" required name="destination" required autocomplete="off">
                                       <option value="">Select Car</option>
                                       <option value="Small Car">Small Car</option>
                                       <option value="Xuv">Xuv</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Pick Up Date</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" required class="from-control date-picker1" name="check_in" autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. of People</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" name="peoples_count" required autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type" value="3">
                           <div class="col-lg-12">
                              <div class="form-group mb-0 mt-3">
                                 <button type="submit" name="cab_bookings" class="nir-btn w-100">
                                    <i class="fa fa-search mr-2"></i> Search Now
                                 </button>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
                  <div id="train" class="tab-pane">
                     <form method="post" action="flight_booking.php">
                        <div class="row d-flex align-items-center justify-content-between">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Your Name</label>
                                 <div class="input-box">
                                    <i class="flaticon-user"></i>
                                    <input type="text" name="cx_name" class="from-control" autocomplete="off" required placeholder="Your name">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Phone No.</label>
                                 <div class="input-box">
                                    <i class="flaticon-call"></i>
                                    <input type="Number" name="cx_phone" class="from-control" autocomplete="off" required placeholder="Contact Number">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Destination</label>
                                 <div class="input-box">
                                    <i class="flaticon-placeholder"></i>
                                    <input type="text" placeholder="Enter Destination" name="destination" required autocomplete="off">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>Checkin Date</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" required autocomplete="off" placeholder="dd-mm-yyyy" name="check_in" data-date-format="dd-mm-yyyy" class="date-picker1">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>CheckOut Date</label>
                                 <div class="input-box">
                                    <i class="flaticon-calendar"></i>
                                    <input type="text" required autocomplete="off" placeholder="dd-mm-yyyy" name="check_out" data-date-format="dd-mm-yyyy" class="date-picker1">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. Of People</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" name="peoples_count" required autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type" value="4">
                           <div class="col-lg">
                              <div class="form-group mb-0">
                                 <label>No. Of Rooms</label>
                                 <div class="input-box">
                                    <i class="flaticon-add-user"></i>
                                    <select class="niceSelect" name="rooms_count" required autocomplete="off">
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="More Than 5">More Than 5</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="form-group mb-0 mt-3">
                                 <button type="submit" name="hotel_bookings" class="nir-btn w-100">
                                    <i class="fa fa-search mr-2"></i> Search Now
                                 </button>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
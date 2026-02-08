<?php include"common/connect.php";  ?> 
<!DOCTYPE html>
<html>
<head>
	<?php include"common/headsecond.php"; ?>
</head>
<body>
  <?php include"common/header.php"?>
  <div class="col-lg-8">
  	 <div class="border border-1">
  	 	<h6>Delivery To</h6>
  	 	<h6>+ Add New Address</h6>
  	 	  <form action="delivery-address.php" method="post">
  	 	  	 <div class="pt-1 pb-1">
  	 	  	 	 <input class="rounded-3 pt-1 pb-1" type="text" name="Flat_No" placeholder="Flat_No/Building/Company" style="width: 100%;">
  	 	  	 </div>
  	 	  	 <div class="pt-1 pb-1">
  	 	  	 	 <input type="text" class="rounded-3 pt-1 pb-1" name="street_name" placeholder="street_Name,Area" style="width: 100%;">
  	 	  	 </div>
  	 	  	 <div class="pt-1 pb-1">
  	 	  	 	 <input type="text" class="rounded-3 pt-1 pb-1" name="landmark" placeholder="landmark" style="width: 100%;">
  	 	  	 </div>
  	 	  	 <div class="pt-1 pb-1">
  	 	  	 	 <div class="d-inline-block">
  	 	  	 	     <input type="number" class="rounded-3 pt-1 pb-1" name="pincode" placeholder="pincode" style="width: 100%;">
  	 	  	     </div>
  	 	  	     <div class="d-inline-block">
  	 	  	 	     <input type="text" class="rounded-3 pt-1 pb-1" name="city/district" placeholder="city/district" style="width: 100%">
  	 	  	     </div>
  	 	  	 </div>	
  	 	  	 <div class="pt-1 pb-1">
  	 	  	 	 <div class="d-inline-block">
  	 	  	 	     <input type="text" class="rounded-3 pt-1 pb-1" name="india" placeholder="india" style="width: 100%">
  	 	  	     </div>
  	 	  	     <div class="d-inline-block">
  	 	  	 	     <input type="text" class="rounded-3 pt-1 pb-1" name="state" placeholder="state" style="width: 100%">
  	 	  	     </div>
  	 	  	 </div>
  	 	  	 <div>
  	 	  	 	 <h6>Contact Details</h6>
  	 	  	 	 <input type="text" class="rounded-3 pt-1 pb-1" name="username">
  	 	  	 	 <input type="number" class="rounded-3 pt-1 pb-1" name="phone_number">
  	 	  	 </div>
  	 	    <div>
  	 	  	 <h6>Contact Details</h6>
  	 	  	 <input class="text-white" type="text" name="user_name" placeholder="cancel">
  	 	  	 <input class="text-white" type="number" name="phone_number" placeholder="save">
  	 	    </div>
  	 	  </form>
  	 	  <div>
  	 	  	  <h6>Save Address As</h6>
  	 	  	  <button class="btn btn-secondary">Home</button>
  	 	  	  <button class="btn btn-secondary">Work</button>
  	 	  	  <button class="btn btn-secondary">Other</button>
  	 	  	  <p><input type="checkbox" name="save_details"></p>
  	 	  	  <hr>
  	 	  	  <button>Cancel</button>
  	 	  	  <button>Save</button>
  	 	  </div>
  	 </div>
  </div>
  <div class="col-lg-4">
  	 <div>
  	 	<h6>text here</h6>
  	 </div>
  </div>
  <!----- delivery page end here ----->
       <?php include 'common/footer.php'; ?>
</body>
</html>
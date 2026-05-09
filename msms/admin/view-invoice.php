<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['bpmsaid']==0)) {
  header('location:logout.php');
} else {
?>
<!DOCTYPE HTML>
<html>
<head>
<title>MSMS || Invoice List</title>
<script type="application/x-javascript"> 
  addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); 
  function hideURLbar(){ window.scrollTo(0,1); } 
</script>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/modernizr.custom.js"></script>
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,300,300italic,400italic,700,700italic' rel='stylesheet' type='text/css'>
<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
<script src="js/wow.min.js"></script>
<script> new WOW().init(); </script>
<script src="js/metisMenu.min.js"></script>
<script src="js/custom.js"></script>
<link href="css/custom.css" rel="stylesheet">
</head> 
<body class="cbp-spmenu-push">
<div class="main-content">
  <?php include_once('includes/sidebar.php');?>
  <?php include_once('includes/header.php');?>

  <div id="page-wrapper">
    <div class="main-page">
      <div class="tables" id="exampl">
        <h3 class="title1">Invoice Details</h3>
        
        <?php
        $invid=intval($_GET['invoiceid']);
        $ret=mysqli_query($con,"SELECT DISTINCT tblinvoice.PostingDate, tblcustomers.Name, tblcustomers.Email, tblcustomers.MobileNumber, tblcustomers.Gender
          FROM tblinvoice 
          JOIN tblcustomers ON tblcustomers.ID = tblinvoice.Userid 
          WHERE tblinvoice.BillingId = '$invid'");
        while ($row=mysqli_fetch_array($ret)) {
        ?>				
        
        <div class="table-responsive bs-example widget-shadow">
          <h4>Invoice #<?php echo $invid;?></h4>
          <table class="table table-bordered" width="100%" border="1"> 
            <tr><th colspan="6">Customer Details</th></tr>
            <tr> 
              <th>Name</th> 
              <td><?php echo $row['Name']?></td> 
              <th>Contact no.</th> 
              <td><?php echo $row['MobileNumber']?></td>
              <th>Email</th> 
              <td><?php echo $row['Email']?></td>
            </tr> 
            <tr> 
              <th>Gender</th> 
              <td><?php echo $row['Gender']?></td> 
              <th>Invoice Date</th> 
              <td colspan="3"><?php echo $row['PostingDate']?></td> 
            </tr> 
          </table> 
          <?php } ?>

          <table class="table table-bordered" width="100%" border="1"> 
            <tr><th colspan="3">Services Details</th></tr>
            <tr>
              <th>#</th>	
              <th>Service</th>
              <th>Cost</th>
            </tr>
            <?php
            $ret=mysqli_query($con,"SELECT tblservices.ServiceName, tblservices.Cost  
              FROM tblinvoice 
              JOIN tblservices ON tblservices.ID = tblinvoice.ServiceId 
              WHERE tblinvoice.BillingId = '$invid'");
            $cnt=1;
            $gtotal = 0;
            while ($row=mysqli_fetch_array($ret)) {
            ?>
            <tr>
              <th><?php echo $cnt;?></th>
              <td><?php echo $row['ServiceName']?></td>	
              <td><?php echo $subtotal = $row['Cost']?></td>
            </tr>
            <?php 
              $cnt++;
              $gtotal += $subtotal;
            } 
            ?>
          </table>

          <table class="table table-bordered" width="100%" border="1"> 
            <tr>
              <th colspan="2">Grand Total</th>	
              <td><?php echo number_format($gtotal, 2); ?> LKR</td>
            </tr>
          </table>

          <div style="margin-top: 20px;">
            <button class="btn btn-primary" onclick="togglePaymentOptions()">Payment Options</button>
            <div id="paymentOptions" style="display:none; margin-top:10px;">
              <label><input type="radio" name="payment" value="cod" onclick="toggleCardForm()"> Cash Payment</label><br>
              <label><input type="radio" name="payment" value="card" onclick="toggleCardForm()"> Credit Card</label><br><br>

              <div id="paymentSuccess" style="display:none; margin-top:15px; padding:10px; background-color:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">
                ✔️ Payment successful! Thank you.
              </div>

              <div id="cardForm" style="display:none; margin-top:10px;">
                <input type="text" id="cardNumber" placeholder="Card Number" class="form-control" style="margin-bottom:5px;">
                <input type="text" id="cardHolder" placeholder="Card Holder Name" class="form-control" style="margin-bottom:5px;">
                <input type="text" id="expiry" placeholder="Expiry Date (MM/YY)" class="form-control" style="margin-bottom:5px;">
                <input type="text" id="cvv" placeholder="CVV" class="form-control" style="margin-bottom:10px;">
              </div>

              <button class="btn btn-success" onclick="confirmPayment()">Confirm Payment</button>
            </div>
          </div>

          <script>
            function togglePaymentOptions() {
              var x = document.getElementById("paymentOptions");
              x.style.display = (x.style.display === "none") ? "block" : "none";
              document.getElementById("paymentSuccess").style.display = "none";
              document.getElementById("cardForm").style.display = "none";
            }

            function toggleCardForm() {
              const selected = document.querySelector('input[name="payment"]:checked');
              const cardForm = document.getElementById("cardForm");
              if (selected && selected.value === "card") {
                cardForm.style.display = "block";
              } else {
                cardForm.style.display = "none";
              }
            }

            function confirmPayment() {
              const selected = document.querySelector('input[name="payment"]:checked');
              const msgBox = document.getElementById("paymentSuccess");

              if (!selected) {
                msgBox.style.display = "none";
                alert("Please select a payment method.");
                return;
              }

              if (selected.value === "card") {
                const cardNumber = document.getElementById("cardNumber").value.trim();
                const cardHolder = document.getElementById("cardHolder").value.trim();
                const expiry = document.getElementById("expiry").value.trim();
                const cvv = document.getElementById("cvv").value.trim();

                if (cardNumber === "" || cardHolder === "" || expiry === "" || cvv === "") {
                  msgBox.style.display = "none";
                  alert("Please fill in all credit card details.");
                  return;
                }
              }

              msgBox.style.display = "block";
            }
          </script>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<?php } ?>




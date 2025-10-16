<?php 
session_start();
if (isset($_SESSION['page_main'])) {

echo header("Location:".$_SESSION['page_main']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aquila System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #F6F6F9;
            font-family: 'Arial', sans-serif;
        }
        .card-custom {
            border: none;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .card-custom .card-body {
            background-color: #202241;
            color: white;
            border-radius: 10px 10px 0 0;
            padding: 1.5rem;
            display: flex;
            align-items: center;
        }
        .card-custom .card-body i {
            color: #01ABE6;
            margin-right: 1rem;
            font-size: 2rem;
        }
        .card-custom .card-body span {
            font-size: 1.5rem;
        }
        .card-custom .card-footer {
            background-color: #F6F6F9;
            border-radius: 0 0 10px 10px;
            padding: 1rem;
            text-align: center;
        }
        .card-custom .card-footer a {
            color: #01ABE6;
            text-decoration: none;
            font-weight: bold;
        }
        .card-custom .card-footer a:hover {
            text-decoration: underline;
        }
        .title-custom {
            background-color: #202241;
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        .title-custom i {
            color: #01ABE6;
            margin-right: 0.5rem;
        }

        img{
            height: 100px;
            width: 150px;           
        }
    </style>
</head>
<div class="modal fade" id="viewAllModal" tabindex="-1" aria-labelledby="viewAllLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewAllLabel">View All Records</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="viewAllContent" class="table-responsive">
          <!-- Data will be injected here -->
          <div class="text-center p-4 text-muted">Loading...</div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<body>
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h1 class="title-custom">
                <i class="fa fa-list"></i>Select Page
            </h1>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2 g-4">
            <div class="col">
                <div class="card card-custom h-100">
                    <div class="card-body">
                       <img  src="SPOT_CHECK360\images\logo-white.png">                       
                        <span>Spot Check360</span>
                    </div>
                    <div class="card-footer">
                        <a href="enter_page.php?page_main=SPOT_CHECK360" >Visit Site</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card card-custom h-100">
                    <div class="card-body">
                       <img src="PQR\images\pqr_icon.png">
                        <span>PQR Incentive</span>
                    </div>
                    <div class="card-footer">                
                        <a href="enter_page.php?page_main=PQR">Visit Site</a>                
                    </div>
                </div>
            </div>
                        <div class="col">
                <div class="card card-custom h-100">
                    <div class="card-body">
                       <img style="background-color: white; border-radius:100%; height: 100px; width: 100px;margin-right: 10px;" src="TMS\images\bluesys_icon.png">                       
                        <span>Truck Management System</span>
                    </div>
                    <div class="card-footer">
                        <a href="enter_page.php?page_main=TMS" >Visit Site</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// stock_return.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Return | HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#0dcaf0,#17a2b8);">
<div class="container-fluid px-4">
<a class="navbar-brand fw-bold" href="dashboard.php">🛏️ Mattress Stock System</a>
<div class="d-flex align-items-center">
<span class="navbar-text text-white me-3">Hello, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</span>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container mt-5">
<div class="card mx-auto" style="max-width:800px;">
<div class="card-header text-center py-3" style="background:linear-gradient(90deg,#17a2b8,#0dcaf0);">🔁 Record Stock Return</div>
<div class="card-body px-4 py-4">

<form id="stockReturnForm" method="POST">
<div class="row g-4">
<div class="col-md-6">
<label class="form-label">📏 Dimension</label>
<select name="dimension" class="form-select" required>
<option value="">-- Select Dimension --</option>
<option>72*8</option><option>72*6</option><option>60*8</option><option>60*6</option>
<option>54*8</option><option>54*6</option><option>48*8</option><option>48*6</option>
<option>42*8</option><option>42*6</option><option>36*8</option><option>36*6</option>
<option>36*4</option><option>30*4</option><option>30*3</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">🏷️ Brand</label>
<select name="brand" class="form-select" required>
<option value="">-- Select Brand --</option>
<option>Salama</option><option>Sunshine</option><option>Fiber</option><option>Rafiki Faiba</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">⭐ Quality</label>
<select name="quality" class="form-select" required>
<option value="">-- Select Quality --</option>
<option>Standard</option><option>Medium</option><option>High Quality</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">📦 Quantity</label>
<input type="number" name="quantity" class="form-control" min="1" required>
</div>
<div class="col-12 text-center mt-3">
<button type="submit" class="btn btn-info px-5 py-2">🔁 Record Return</button>
<a href="dashboard.php" class="btn btn-secondary ms-2">⬅ Dashboard</a>
</div>
</div>
</form>
</div>
</div>
</div>

<script>
document.getElementById('stockReturnForm').addEventListener('submit',function(e){
    e.preventDefault();
    const formData=new FormData(this);
    fetch('process_stock_return.php',{method:'POST',body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            Swal.fire('Success',data.message,'success').then(()=>this.reset());
        } else {
            Swal.fire('Error',data.message,'error');
        }
    }).catch(()=>Swal.fire('Error','Something went wrong!','error'));
});
</script>
</body>
</html>

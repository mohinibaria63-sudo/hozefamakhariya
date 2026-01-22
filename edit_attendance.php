<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Attendance | Admin Panel</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}
.content-wrapper{margin-left:250px;}

.topbar{
    background:#fff;padding:18px 30px;
    display:flex;justify-content:space-between;align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
.main{padding:30px;}

.section{
    background:#fff;padding:25px;border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    max-width:700px;
}

.form-group{margin-bottom:18px;}
label{display:block;font-weight:500;margin-bottom:6px;}
input,select,textarea{
    width:100%;padding:10px;border-radius:8px;
    border:1px solid #d1d5db;outline:none;
}

button{
    background:#10b981;color:#fff;
    border:none;padding:10px 22px;
    border-radius:8px;cursor:pointer;
}
button:hover{background:#059669;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Edit Attendance Record</h2>
</div>

<div class="main">

<div class="section">

<h3>Correction Form</h3><br>

<form>

<div class="form-group">
    <label>Employee ID</label>
    <input type="text" value="101" readonly>
</div>

<div class="form-group">
    <label>Date</label>
    <input type="date">
</div>

<div class="form-group">
    <label>Status</label>
    <select>
        <option>Present</option>
        <option>Absent</option>
        <option>Half Day</option>
        <option>Leave</option>
    </select>
</div>

<div class="form-group">
    <label>Check In Time</label>
    <input type="time">
</div>

<div class="form-group">
    <label>Check Out Time</label>
    <input type="time">
</div>

<div class="form-group">
    <label>Reason for Correction *</label>
    <textarea rows="3" placeholder="Example: biometric failure, manual entry approval..."></textarea>
</div>

<button type="submit">Submit Correction</button>

</form>

</div>
</div>
</div>

</body>
</html>

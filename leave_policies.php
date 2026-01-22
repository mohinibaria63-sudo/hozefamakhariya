<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Leave Policies | Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}
.content-wrapper{margin-left:250px;}

.topbar{
    background:#fff;padding:18px 30px;display:flex;justify-content:space-between;align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
.main{padding:30px;}

.section{
    background:#fff;padding:25px;border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

table{width:100%;border-collapse:collapse;font-size:14px;}
th,td{padding:12px;border-bottom:1px solid #e5e7eb;}
th{background:#f9fafb;text-align:left;color:#374151;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Leave Policies</h2>
</div>

<div class="main">

<div class="section">

<h3>Leave Policies & Rules</h3><br>

<table>
<tr>
    <th>Leave Type</th>
    <th>Total Days/Year</th>
    <th>Carry Forward</th>
    <th>Approval Required</th>
</tr>

<tr>
    <td>Casual Leave</td>
    <td>12</td>
    <td>Yes, up to 5 days</td>
    <td>Yes</td>
</tr>

<tr>
    <td>Sick Leave</td>
    <td>10</td>
    <td>No</td>
    <td>Yes</td>
</tr>

<tr>
    <td>Earned Leave</td>
    <td>15</td>
    <td>Yes, full</td>
    <td>Yes</td>
</tr>

<tr>
    <td>Maternity Leave</td>
    <td>90</td>
    <td>No</td>
    <td>Yes</td>
</tr>

</table>

</div>
</div>
</div>

</body>
</html>

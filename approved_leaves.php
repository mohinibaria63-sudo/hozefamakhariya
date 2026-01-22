<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approved Leaves | Admin Panel</title>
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

.status-approved{color:#10b981;font-weight:600;}
.status-rejected{color:#ef4444;font-weight:600;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Approved Leaves</h2>
</div>

<div class="main">

<div class="section">

<h3>Approved Leaves</h3><br>

<table>
<tr>
    <th>Emp ID</th>
    <th>Name</th>
    <th>Leave Type</th>
    <th>From</th>
    <th>To</th>
    <th>Reason</th>
    <th>Status</th>
</tr>

<tr>
    <td>103</td>
    <td>Amit Joshi</td>
    <td>Casual Leave</td>
    <td>15-01-2026</td>
    <td>17-01-2026</td>
    <td>Marriage</td>
    <td class="status-approved">Approved</td>
</tr>

<tr>
    <td>104</td>
    <td>Pooja Patel</td>
    <td>Sick Leave</td>
    <td>12-01-2026</td>
    <td>13-01-2026</td>
    <td>Flu</td>
    <td class="status-approved">Approved</td>
</tr>

</table>

</div>
</div>
</div>

</body>
</html>

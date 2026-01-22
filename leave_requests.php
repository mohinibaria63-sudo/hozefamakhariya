<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Leave Requests | Admin Panel</title>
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

.btn{
    padding:6px 14px;border:none;border-radius:6px;
    cursor:pointer;font-size:13px;background:#3b82f6;color:#fff;margin-right:5px;
}
.status-approved{color:#10b981;font-weight:600;}
.status-pending{color:#f59e0b;font-weight:600;}
.status-rejected{color:#ef4444;font-weight:600;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Leave Requests</h2>
</div>

<div class="main">

<div class="section">

<h3>Pending Leave Requests</h3><br>

<table>
<tr>
    <th>Emp ID</th>
    <th>Name</th>
    <th>Leave Type</th>
    <th>From</th>
    <th>To</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<tr>
    <td>101</td>
    <td>Rahul Patel</td>
    <td>Casual Leave</td>
    <td>22-01-2026</td>
    <td>24-01-2026</td>
    <td>Family function</td>
    <td class="status-pending">Pending</td>
    <td>
        <button class="btn">Approve</button>
        <button class="btn" style="background:#ef4444;">Reject</button>
    </td>
</tr>

<tr>
    <td>102</td>
    <td>Anita Shah</td>
    <td>Sick Leave</td>
    <td>21-01-2026</td>
    <td>22-01-2026</td>
    <td>Flu</td>
    <td class="status-pending">Pending</td>
    <td>
        <button class="btn">Approve</button>
        <button class="btn" style="background:#ef4444;">Reject</button>
    </td>
</tr>

</table>

</div>
</div>
</div>

</body>
</html>

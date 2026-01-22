<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Audit Log | Admin Panel</title>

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
}

table{width:100%;border-collapse:collapse;font-size:14px;}
th,td{padding:12px;border-bottom:1px solid #e5e7eb;}
th{background:#f9fafb;text-align:left;color:#374151;}

.tag{
    padding:4px 10px;border-radius:20px;font-size:12px;color:#fff;
}
.tag-approved{background:#10b981;}
.tag-pending{background:#f59e0b;}
.tag-rejected{background:#dc2626;}

.btn{
    padding:6px 14px;border:none;border-radius:6px;
    cursor:pointer;font-size:13px;background:#3b82f6;color:#fff;
}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Attendance Audit Log</h2>
</div>

<div class="main">

<div class="section">

<h3>Attendance Modification History</h3><br>

<table>
<tr>
    <th>Log ID</th>
    <th>Employee</th>
    <th>Date</th>
    <th>Old Entry</th>
    <th>New Entry</th>
    <th>Edited By</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<tr>
    <td>#A101</td>
    <td>Rahul Patel</td>
    <td>18-01-2026</td>
    <td>Absent</td>
    <td>Present</td>
    <td>HR Admin</td>
    <td>Medical proof submitted</td>
    <td><span class="tag tag-approved">Approved</span></td>
    <td><button class="btn">View</button></td>
</tr>

<tr>
    <td>#A102</td>
    <td>Anita Shah</td>
    <td>19-01-2026</td>
    <td>Missing Checkout</td>
    <td>Full Day</td>
    <td>HR Admin</td>
    <td>System punch failure</td>
    <td><span class="tag tag-pending">Pending</span></td>
    <td><button class="btn">Review</button></td>
</tr>

<tr>
    <td>#A103</td>
    <td>Amit Verma</td>
    <td>20-01-2026</td>
    <td>Half Day</td>
    <td>Full Day</td>
    <td>Manager</td>
    <td>Approved overtime work</td>
    <td><span class="tag tag-rejected">Rejected</span></td>
    <td><button class="btn">View</button></td>
</tr>

</table>

</div>

</div>
</div>

</body>
</html>

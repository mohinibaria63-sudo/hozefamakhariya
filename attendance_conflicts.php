<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Conflicts | Admin Panel</title>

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
th{background:#f9fafb;text-align:left;}

.conflict{color:#ef4444;font-weight:600;}

.btn{
    padding:6px 14px;border:none;border-radius:6px;
    cursor:pointer;font-size:13px;
}
.btn-fix{background:#10b981;color:#fff;}
.btn-ignore{background:#f59e0b;color:#fff;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

<div class="topbar">
    <h2>Attendance Conflict Resolver</h2>
</div>

<div class="main">

<div class="section">

<h3>Detected Attendance Issues</h3><br>

<table>
<tr>
    <th>Emp ID</th>
    <th>Name</th>
    <th>Date</th>
    <th>Issue Type</th>
    <th>Details</th>
    <th>Action</th>
</tr>

<tr>
    <td>104</td>
    <td>Neha Mehta</td>
    <td>20-01-2026</td>
    <td class="conflict">Missing Check-Out</td>
    <td>Check-in at 9:05 AM but no checkout</td>
    <td>
        <button class="btn btn-fix">Fix</button>
        <button class="btn btn-ignore">Ignore</button>
    </td>
</tr>

<tr>
    <td>109</td>
    <td>Karan Desai</td>
    <td>19-01-2026</td>
    <td class="conflict">Duplicate Entry</td>
    <td>Two check-ins found</td>
    <td>
        <button class="btn btn-fix">Fix</button>
        <button class="btn btn-ignore">Ignore</button>
    </td>
</tr>

<tr>
    <td>112</td>
    <td>Pooja Patel</td>
    <td>18-01-2026</td>
    <td class="conflict">Half Day Confusion</td>
    <td>Short work duration detected</td>
    <td>
        <button class="btn btn-fix">Fix</button>
        <button class="btn btn-ignore">Ignore</button>
    </td>
</tr>

</table>

</div>
</div>
</div>

</body>
</html>

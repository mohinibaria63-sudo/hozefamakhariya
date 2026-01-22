=<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Integrity Alerts | Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}
.content-wrapper{margin-left:250px;}
.topbar{background:#fff;padding:18px 30px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.main{padding:30px;}
.section{background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,0.08);}
table{width:100%;border-collapse:collapse;font-size:14px;}
th,td{padding:12px;border-bottom:1px solid #e5e7eb;}
th{background:#f9fafb;text-align:left;color:#374151;}
.status-alert{color:#ef4444;font-weight:600;}
.status-warning{color:#f59e0b;font-weight:600;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">
    <div class="topbar">
        <h2>Integrity Alerts</h2>
    </div>

    <div class="main">
        <div class="section">
            <h3>Suspicious Attendance Patterns</h3><br>

            <table>
                <tr>
                    <th>Emp ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Issue</th>
                    <th>Severity</th>
                </tr>

                <tr>
                    <td>101</td>
                    <td>Rahul Patel</td>
                    <td>20-01-2026</td>
                    <td>Frequent Late Check-in</td>
                    <td class="status-warning">Warning</td>
                </tr>

                <tr>
                    <td>102</td>
                    <td>Anita Shah</td>
                    <td>19-01-2026</td>
                    <td>Duplicate Punch</td>
                    <td class="status-alert">High</td>
                </tr>

                <tr>
                    <td>103</td>
                    <td>Amit Joshi</td>
                    <td>18-01-2026</td>
                    <td>Missing Check-out</td>
                    <td class="status-alert">High</td>
                </tr>

            </table>
        </div>
    </div>
</div>

</body>
</html>

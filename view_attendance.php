<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Attendance | Admin Panel</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}
.content-wrapper{margin-left:250px;}

.sidebar{
    width:250px;height:100vh;background:#1f2937;
    position:fixed;top:0;left:0;color:#fff;
}
.sidebar .logo{
    text-align:center;font-size:22px;font-weight:600;
    color:#10b981;padding:20px 0;border-bottom:1px solid #374151;
}
.sidebar ul{list-style:none;padding-top:10px;}
.sidebar ul li a{
    color:#fff;text-decoration:none;padding:14px 25px;
    display:flex;align-items:center;justify-content:space-between;
}
.sidebar ul li:hover,.sidebar ul li.active{background:#10b981;}
.submenu{display:none;background:#111827;}
.menu-item.active .submenu{display:block;}

.topbar{
    background:#fff;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
.topbar h2{font-size:22px;color:#111827;}

.main{padding:30px;}
.section{
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}
th,td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #e5e7eb;
}
th{background:#f9fafb;color:#374151;}
.status-present{color:#10b981;font-weight:600;}
.status-absent{color:#ef4444;font-weight:600;}
.status-leave{color:#f59e0b;font-weight:600;}
</style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-wrapper">

    <!-- TOPBAR -->
    <div class="topbar">
        <h2>Daily Attendance Records</h2>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="section">
            <h3>Attendance List</h3>

            <br>

            <table>
                <tr>
                    <th>Emp ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>

                <tr>
                    <td>101</td>
                    <td>Rahul Patel</td>
                    <td>21-01-2026</td>
                    <td>09:02 AM</td>
                    <td>06:01 PM</td>
                    <td class="status-present">Present</td>
                </tr>

                <tr>
                    <td>102</td>
                    <td>Anita Shah</td>
                    <td>21-01-2026</td>
                    <td>—</td>
                    <td>—</td>
                    <td class="status-absent">Absent</td>
                </tr>

                <tr>
                    <td>103</td>
                    <td>Amit Joshi</td>
                    <td>21-01-2026</td>
                    <td>09:25 AM</td>
                    <td>06:00 PM</td>
                    <td class="status-leave">Late</td>
                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>

<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel | Payroll System</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}

.sidebar{
    width:250px;height:100vh;background:#1f2937;
    position:fixed;top:0;left:0;color:#fff;
}

.sidebar .logo{
    text-align:center;font-size:22px;font-weight:600;
    color:#10b981;padding:20px 0;border-bottom:1px solid #374151;
}

.sidebar ul{list-style:none;padding-top:10px;}
.sidebar ul li{position:relative;}

.sidebar ul li a{
    color:#fff;text-decoration:none;padding:14px 25px;
    display:flex;align-items:center;justify-content:space-between;
    font-size:15px;
}

.sidebar ul li a i{margin-right:10px;}

.sidebar ul li:hover{background:#10b981;}
.sidebar ul li.active{background:#10b981;}

.submenu{display:none;background:#111827;}
.submenu li a{
    padding:10px 45px;font-size:14px;color:#d1d5db;
}
.submenu li a:hover{color:#10b981;background:none;}
.menu-item.active .submenu{display:block;}
.arrow{font-size:12px;}

@media(max-width:900px){
    .sidebar{display:none;}
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">Payroll System</div>

    <ul>

        <!-- DASHBOARD -->
        <li class="menu-item active">
            <a href="admin_dashboard.php">
                <div><i class="fas fa-tachometer-alt"></i> Dashboard</div>
            </a>
        </li>

        <!-- EMPLOYEES -->
        <li class="menu-item">
            <a href="employee.php">
                <div><i class="fas fa-users"></i> Employees</div>
            </a>
        </li>

        <!-- ATTENDANCE MENU -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-calendar-check"></i> Attendance</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <!-- Attendance Management -->
                <li><a href="view_attendance.php">View Daily Attendance</a></li>
                <li><a href="edit_attendance.php">Edit Attendance (With Reason)</a></li>
                <li><a href="daily_attendance.php">Daily Attendance Log</a></li>

                <!-- Conflict Resolver -->
                <li><a href="attendance_conflicts.php">Resolve Conflicts</a></li>

                <!-- Audit -->
                <li><a href="attendance_audit.php">Attendance Audit Log</a></li>
            </ul>
        </li>

        <!-- MONITORING MENU -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-shield-alt"></i> Monitoring</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="integrity_alerts.php">Integrity Alerts</a></li>
                <li><a href="suspicious_logs.php">Suspicious Activity Logs</a></li>
                <li><a href="attendance_confidence.php">Confidence Scores</a></li>
            </ul>
        </li>

        <!-- LEAVE MANAGEMENT -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-plane-departure"></i> Leave Management</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <!-- Leave Management Submenu -->
                <li><a href="leave_requests.php">Leave Requests</a></li>
                <li><a href="approved_leaves.php">Approved Leaves</a></li>
                <li><a href="leave_policies.php">Leave Policies</a></li>
            </ul>
        </li>
     
        <!-- PAYROLL -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-money-bill-wave"></i> Payroll</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="salary_structure.php">Salary Structure</a></li>
                <li><a href="generate_salary.php">Process Payroll</a></li>
                <li><a href="salary_history.php">Payroll History</a></li>
                <li><a href="payslip.php">Payslips</a></li>
                <li><a href="daily_wage.php">Micro Payroll</a></li>
            </ul>
        </li>

        <!-- REPORTS -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-file-alt"></i> Reports</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="employee_report.php">Employee Report</a></li>
                <li><a href="attendance_report.php">Attendance Report</a></li>
                <li><a href="salary_report.php">Payroll Report</a></li>
                <li><a href="performance_report.php">Performance Report</a></li>
            </ul>
        </li>

        <!-- ORGANIZATION -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-building"></i> Organization</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="departments.php">Departments</a></li>
                <li><a href="designation.php">Designations</a></li>
                <li><a href="shifts.php">Shifts</a></li>
                <li><a href="branches.php">Branches</a></li>
                <li><a href="holidays.php">Holidays</a></li>
            </ul>
        </li>

        <!-- SETTINGS -->
        <li class="menu-item has-submenu">
            <a href="#">
                <div><i class="fas fa-cog"></i> Settings</div>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="profile.php">Admin Profile</a></li>
                <li><a href="change_password.php">Change Password</a></li>
                <li><a href="policy_settings.php">Payroll Policies</a></li>
            </ul>
        </li>

        <!-- LOGOUT -->
        <li>
            <a href="logout.php">
                <div><i class="fas fa-sign-out-alt"></i> Logout</div>
            </a>
        </li>

    </ul>
</div>

<script>
document.querySelectorAll('.has-submenu > a').forEach(menu => {
    menu.addEventListener('click', function(e){
        e.preventDefault();
        this.parentElement.classList.toggle('active');
    });
});
</script>

</body>
</html>

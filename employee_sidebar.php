<style>
/* ===== SIDEBAR ===== */
.sidebar{
    width:250px;
    height:100vh;
    background:#1f2937;
    position:fixed;
    top:0;left:0;
    color:#fff;
}

.sidebar .logo{
    text-align:center;
    font-size:22px;
    font-weight:600;
    color:#10b981;
    padding:20px 0;
    border-bottom:1px solid #374151;
}

.sidebar ul{list-style:none;padding-top:10px;}

.sidebar ul li a{
    color:#fff;
    text-decoration:none;
    padding:14px 25px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:15px;
}

.sidebar ul li:hover,
.sidebar ul li.active{
    background:#10b981;
}
</style>

<div class="sidebar">
    <div class="logo">Employee Panel</div>

    <ul>
        <li class="active"><a href="employee_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a></li>
        <li><a href="leave.php"><i class="fas fa-file-alt"></i> Leave</a></li>
        <li><a href="salary.php"><i class="fas fa-money-bill-wave"></i> Salary</a></li>
        <li><a href="payslip.php"><i class="fas fa-receipt"></i> Payslip</a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Panel | Payroll System</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;}

/* ===== LAYOUT ===== */
.content-wrapper{margin-left:250px;}

/* ===== TOPBAR ===== */
.topbar{
    background:#fff;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
.topbar h2{font-size:22px;color:#111827;}
.topbar-right{
    font-size:15px;color:#374151;
    display:flex;align-items:center;gap:20px;
}

.clock-mini{
    background:#111827;
    color:#fff;
    padding:6px 14px;
    border-radius:8px;
    font-size:14px;
}

/* ===== MAIN ===== */
.main{padding:30px;}
.dashboard-container{max-width:1200px;margin:0 auto;}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    position:relative;
    transition:.3s;
}
.card:hover{transform:translateY(-5px);}
.card h3{font-size:15px;color:#6b7280;margin-bottom:8px;}
.card span{font-size:28px;font-weight:600;}
.card::before{
    content:'';
    width:50px;height:50px;border-radius:50%;
    position:absolute;top:-15px;right:-15px;opacity:.2;
}

.present::before{background:#10b981;}
.absent::before{background:#ef4444;}
.leave::before{background:#f59e0b;}
.salary::before{background:#3b82f6;}
.score::before{background:#6366f1;}
.alerts::before{background:#dc2626;}

/* ===== SECTIONS ===== */
.section{
    margin-top:35px;
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.section h3{
    margin-bottom:15px;
    font-size:18px;
    color:#111827;
}

/* ===== TABLE ===== */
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

.status-ok{color:#10b981;font-weight:500;}
.status-pending{color:#f59e0b;font-weight:500;}
.status-alert{color:#dc2626;font-weight:500;}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
    .content-wrapper{margin-left:0;}
}
</style>
</head>

<body>

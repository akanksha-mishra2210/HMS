<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .page-content {
            padding: 30px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-weight: 700;
        }

        .welcome p {
            color: #777;
        }

        .date-card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            border: 1px solid #eee;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .05);
        }

        /* .stat-card {

            background: #fff;

            border-radius: 15px;

            padding: 20px;

            border: 1px solid #e9ecef;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .05);

            transition: .3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

        } */


            .stat-card{
    background:#fff;
    border-radius:15px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);

    min-height:180px;      /* Fixed minimum height */
    height:180px;          /* Fixed height */

    display:flex;
    align-items:center;
    justify-content:center;

    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card .card-body{
    width:100%;
    text-align:center;
}

.stat-card h3{
    font-size:32px;
    font-weight:700;
    margin:10px 0;
    white-space:nowrap;      /* Prevents number wrapping */
    overflow:hidden;
    text-overflow:ellipsis;
}

.stat-card p{
    margin-bottom:5px;
    font-weight:600;
}

.stat-card small{
    color:#6c757d;
}


        .icon-box {

            width: 60px;

            height: 60px;

            border-radius: 15px;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 28px;

        }

        .blue {

            background: #e9f2ff;
            color: #0d6efd;

        }

        .green {

            background: #e7fff3;
            color: #198754;

        }

        .orange {

            background: #fff4e8;
            color: #fd7e14;

        }

        .purple {

            background: #f5ebff;
            color: #6f42c1;

        }

        .red {

            background: #ffecec;
            color: #dc3545;

        }

        .card-title {

            font-size: 15px;

            color: #777;

        }

        .count {

            font-size: 34px;

            font-weight: bold;

        }

        .small-text {

            color: #888;

            font-size: 14px;

        }

        .main-content {
            margin-left: 70px;
            padding: 20px;
        }



        .card {

            transition: .3s;

        }

        .card:hover {

            transform: translateY(-6px);

            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);

        }

        .table tbody tr:hover {

            background: #f8f9fa;

        }

        .list-group-item {

            border: none;

            padding: 18px;

        }

        .list-group-item:hover {

            background: #f8f9fa;

        }



        .chart-container{
    position: relative;
    height:300px;
    width:100%;
}
    </style>

</head>

<body>

    <div class="main-content">

        <div class="row mb-4">

            <div class="col-lg-8">

                <div class="welcome">

                    <h2>Welcome Back, Admin 👋</h2>

                    <p>Here's what's happening in your hospital today.</p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="date-card d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="mb-1">Today's Date</h6>

                        <span id="todayDate"></span>

                    </div>

                    <i class="bi bi-calendar-event fs-2 text-primary"></i>

                </div>

            </div>

        </div>

<!-- <div class="col-lg-3 col-md-6 mb-4 d-flex">
    <div class="stat-card w-100">
        <div class="card-body">
            <div class="icon">
                <i class="fas fa-user"></i>
            </div>

            <h3>1245</h3>

            <p>Total Patients</p>

            <small>Updated Today</small>
        </div>
    </div>
</div> -->


        <div class="row g-4 d-flex">

            <div class="col-md-2">

                <div class="stat-card w-100">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">Total Patients</div>

                            <div class="count">1254</div>

                            <div class="small-text text-success">

                                <i class="bi bi-arrow-up"></i>

                                12% from last month

                            </div>

                        </div>

                        <div class="icon-box blue">

                            <i class="bi bi-people-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-2">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">

                                Today's Appointments

                            </div>

                            <div class="count">

                                48

                            </div>

                            <!-- <div class="small-text text-success">

                                <i class="bi bi-arrow-up"></i>

                                8 Today

                            </div> -->

                        </div>

                        <div class="icon-box green">

                            <i class="bi bi-calendar-check"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-2">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">

                                Doctors

                            </div>

                            <div class="count">

                                32

                            </div>

                            <div class="small-text">

                                Active Doctors

                            </div>

                        </div>

                        <div class="icon-box orange">

                            <i class="bi bi-person-badge"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-2">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">

                                Staff

                            </div>

                            <div class="count">

                                86

                            </div>

                            <div class="small-text">

                                Hospital Staff

                            </div>

                        </div>

                        <div class="icon-box purple">

                            <i class="bi bi-person-workspace"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-2">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">

                                Revenue

                            </div>

                            <div class="count">

                                ₹2.45L

                            </div>

                            <div class="small-text text-success">

                                This Month

                            </div>

                        </div>

                        <div class="icon-box red">

                            <i class="bi bi-currency-rupee"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-2">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="card-title">

                                Revenue

                            </div>

                            <div class="count">

                                ₹2.45L

                            </div>

                            <div class="small-text text-success">

                                This Month

                            </div>

                        </div>

                        <div class="icon-box red">

                            <i class="bi bi-currency-rupee"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <div class="row mt-4">

            <!-- OPD Overview -->
            <div class="col-lg-6 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5>OPD Overview</h5>

                        <select class="form-select form-select-sm w-auto">
                            <option>This Month</option>
                        </select>

                    </div>

                    <div class="card-body">

                        <canvas id="opdChart" height="120"></canvas>

                    </div>

                </div>

            </div>

            <!-- Appointment Overview -->

            <div class="col-lg-3 mb-2">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white">

                        <h5>Appointments</h5>

                    </div>

                    <!-- <div class="card-body"> -->
<div class="chart-container">
                        <canvas id="appointmentChart"  style="height:100px !important;"></canvas>

                        <!-- <hr> -->

                        <!-- <h4 class="text-center">

                            630

                        </h4> -->

                        <!-- <p class="text-center text-muted">

                            Total Appointments

                        </p> -->

                    </div>

                </div>

            </div>

            <!-- Recent Appointments -->

            <div class="col-lg-3 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5>Recent Appointments</h5>

                        <button class="btn btn-sm btn-primary">

                            View All

                        </button>

                    </div>

                    <div class="card-body p-0">

                        <table class="table table-hover mb-0">

                            <thead>

                                <tr>

                                    <th>Patient</th>

                                    <th>Doctor</th>

                                    <th>Status</th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>Ramesh</td>

                                    <td>Dr Sharma</td>

                                    <td><span class="badge bg-success">Confirmed</span></td>

                                </tr>

                                <tr>

                                    <td>Anjali</td>

                                    <td>Dr Mehta</td>

                                    <td><span class="badge bg-warning text-dark">Pending</span></td>

                                </tr>

                                <tr>

                                    <td>Priya</td>

                                    <td>Dr Singh</td>

                                    <td><span class="badge bg-success">Completed</span></td>

                                </tr>

                                <tr>

                                    <td>Rahul</td>

                                    <td>Dr Patel</td>

                                    <td><span class="badge bg-danger">Cancelled</span></td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <div class="row mt-4">

            <!-- Department Wise Patient Count -->

            <div class="col-lg-4 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">Department Wise Patient Count</h5>

                    </div>

                    <div class="card-body">

                        <canvas id="departmentChart" height="240"></canvas>

                    </div>

                </div>

            </div>

            <!-- Revenue Overview -->

            <div class="col-lg-4 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5 class="mb-0">Revenue Overview</h5>

                        <select class="form-select form-select-sm w-auto">
                            <option>This Month</option>
                        </select>

                    </div>

                    <div class="card-body">

                        <div class="row mb-4">

                            <div class="col-4">

                                <div class="border rounded p-2 text-center">

                                    <small>Total Revenue</small>

                                    <h6 class="text-success mt-2">₹2.45L</h6>

                                </div>

                            </div>

                            <div class="col-4">

                                <div class="border rounded p-2 text-center">

                                    <small>Expenses</small>

                                    <h6 class="text-danger mt-2">₹1.25L</h6>

                                </div>

                            </div>

                            <div class="col-4">

                                <div class="border rounded p-2 text-center">

                                    <small>Profit</small>

                                    <h6 class="text-primary mt-2">₹1.20L</h6>

                                </div>

                            </div>

                        </div>

                        <canvas id="revenueChart" height="180"></canvas>

                    </div>

                </div>

            </div>

            <!-- Recent Patients -->

            <div class="col-lg-4 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5 class="mb-0">Recent Patients</h5>

                        <button class="btn btn-sm btn-primary">

                            View All

                        </button>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover mb-0">

                            <thead>

                                <tr>

                                    <th>Name</th>

                                    <th>Age</th>

                                    <th>Gender</th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>Ramesh Kumar</td>

                                    <td>45</td>

                                    <td>Male</td>

                                </tr>

                                <tr>

                                    <td>Anjali Verma</td>

                                    <td>31</td>

                                    <td>Female</td>

                                </tr>

                                <tr>

                                    <td>Priya Sharma</td>

                                    <td>28</td>

                                    <td>Female</td>

                                </tr>

                                <tr>

                                    <td>Mohit Gupta</td>

                                    <td>37</td>

                                    <td>Male</td>

                                </tr>

                                <tr>

                                    <td>Suresh Patel</td>

                                    <td>54</td>

                                    <td>Male</td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        <div class="row mt-2">

            <!-- Quick Summary -->

            <div class="col-lg-8 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">Quick Summary</h5>

                    </div>

                    <div class="card-body">

                        <div class="row text-center">

                            <div class="col">

                                <i class="bi bi-hospital text-primary fs-2"></i>

                                <h3 class="mt-2 counter">120</h3>

                                <small>Total Beds</small>

                            </div>

                            <div class="col">

                                <i class="bi bi-hospital-fill text-danger fs-2"></i>

                                <h3 class="mt-2 counter">85</h3>

                                <small>Occupied Beds</small>

                            </div>

                            <div class="col">

                                <i class="bi bi-heart-pulse text-success fs-2"></i>

                                <h3 class="mt-2 counter">35</h3>

                                <small>Available Beds</small>

                            </div>

                            <div class="col">

                                <i class="bi bi-person-check text-warning fs-2"></i>

                                <h3 class="mt-2 counter">26</h3>

                                <small>Patients Admitted</small>

                            </div>

                            <div class="col">

                                <i class="bi bi-box-arrow-right text-info fs-2"></i>

                                <h3 class="mt-2 counter">8</h3>

                                <small>Discharged Today</small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- System Alerts -->

            <div class="col-lg-4 mb-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5 class="mb-0">System Alerts</h5>

                        <button class="btn btn-sm btn-outline-primary">

                            View All

                        </button>

                    </div>

                    <div class="list-group list-group-flush">
                        <!-- <div class="row"> -->

                        <div class="list-group-item col-md-6">

                            🔴 Low Stock Medicine

                            <br>

                            <small class="text-muted">

                                Crocin Tablet (10 Left)

                            </small>

                        </div>

                        <div class="list-group-item col-md-6">

                            🟠 Payment Pending

                            <br>

                            <small class="text-muted">

                                12 invoices remaining

                            </small>

                        </div>
                    <!-- </div> -->
                    <!-- <div class="row"> -->
                        <div class="list-group-item col-md-6">

                            🟢 Backup Completed

                            <br>

                            <small class="text-muted">

                                Server backup completed successfully

                            </small>

                        </div>

                        <div class="list-group-item col-md-6">

                            🔵 New Doctor Joined

                            <br>

                            <small class="text-muted">

                                Dr. Mehta (Cardiology)

                            </small>

                        </div>
                    <!-- </div> -->
                    </div>

                </div>

            </div>

        </div>

    </div>








    <script>
        let options = {

            weekday: 'long',

            year: 'numeric',

            month: 'long',

            day: 'numeric'

        };

        document.getElementById("todayDate").innerHTML = new Date().toLocaleDateString('en-IN', options);
    </script>

    <script>
        const opd = document.getElementById('opdChart');

        new Chart(opd, {

            type: 'line',

            data: {

                labels: ['1', '5', '10', '15', '20', '25', '30'],

                datasets: [{

                    label: 'Patients',

                    data: [20, 150, 90, 170, 70, 160, 120],

                    borderColor: '#2563eb',

                    backgroundColor: 'rgba(37,99,235,.1)',

                    fill: true,

                    tension: .4

                }]

            },

            options: {

                plugins: {

                    legend: {

                        display: false

                    }

                }

            }

        });

        const appointment = document.getElementById('appointmentChart');

        new Chart(appointment, {

            type: 'doughnut',

            data: {

                labels: ['Completed', 'Confirmed', 'Pending', 'Cancelled'],

                datasets: [{

                    data: [320, 180, 90, 40],

                    backgroundColor: [

                        '#22c55e',

                        '#3b82f6',

                        '#f59e0b',

                        '#ef4444'

                    ]

                }]

            },

            options: {

                plugins: {

                    legend: {

                        position: 'bottom'

                    }

                }

            }

        });
    </script>

    <script>
        // Department Chart

        new Chart(document.getElementById("departmentChart"), {

            type: "bar",

            data: {

                labels: [
                    "Cardiology",
                    "Neurology",
                    "Orthopedics",
                    "Pediatrics",
                    "General",
                    "Gynecology"
                ],

                datasets: [{

                    data: [410, 320, 260, 210, 180, 150],

                    backgroundColor: [
                        "#3b82f6",
                        "#22c55e",
                        "#f59e0b",
                        "#8b5cf6",
                        "#ef4444",
                        "#06b6d4"
                    ],

                    borderRadius: 8

                }]

            },

            options: {

                plugins: {

                    legend: {
                        display: false
                    }

                }

            }

        });

        // Revenue Chart

        new Chart(document.getElementById("revenueChart"), {

            type: "line",

            data: {

                labels: ["1", "5", "10", "15", "20", "25", "30"],

                datasets: [{

                    label: "Revenue",

                    data: [20, 35, 30, 50, 45, 60, 85],

                    borderColor: "#22c55e",

                    backgroundColor: "rgba(34,197,94,.10)",

                    fill: true,

                    tension: .4

                }]

            },

            options: {

                plugins: {

                    legend: {
                        display: false
                    }

                }

            }

        });
    </script>

    <script>
        document.querySelectorAll(".counter").forEach(counter => {

            let target = parseInt(counter.innerText);

            let count = 0;

            let speed = 25;

            counter.innerText = 0;

            let update = setInterval(() => {

                count++;

                counter.innerText = count;

                if (count >= target)

                    clearInterval(update);

            }, speed);

        });
    </script>

</body>

</html>
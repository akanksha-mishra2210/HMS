<!DOCTYPE html>
<html>
<head>

    <title>HMS Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            background:#f5f7fa;
        }

        .main-content{
            margin-left:90px;
            padding:20px;
        }

        .welcome-box{
            margin-bottom:20px;
        }

        .card-box{
            border:none;
            border-radius:15px;
            padding:15px;
            color:#333;
        }

        .patients{
            background:#dff3ff;
        }

        .oldpatients{
            background:#ffe1f3;
        }

        .newpatients{
            background:#dcffe5;
        }

        .appointments{
            background:#fff0d9;
        }

        .chart-box{
            background:white;
            border-radius:15px;
            padding:20px;
            margin-top:20px;
        }

        .table-box{
            background:white;
            border-radius:15px;
            padding:20px;
            margin-top:20px;
        }

    </style>

</head>
<body>

<div class="main-content">

    <div class="welcome-box">
        <h3>Welcome Back  <?= session()->get('userdata')['username'] ?? 'Admin'; ?> 👋</h3>
        <p>Hospital Management Dashboard</p>
    </div>

    <div class="row">

        <div class="col-md-3">
            <div class="card card-box patients">
                <h5>Total Patients</h5>
                <h2>1644</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box oldpatients">
                <h5>Old Patients</h5>
                <h2>300</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box newpatients">
                <h5>New Patients</h5>
                <h2>100</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box appointments">
                <h5>Appointments</h5>
                <h2>355</h2>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="chart-box">
    <h5>Daily Appointment Stats</h5>

    <canvas id="appointmentChart"></canvas>
</div>


<script>

const ctx = document.getElementById('appointmentChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],

        datasets: [{
            label: 'Appointments',

            data: [12,19,8,15,22,18,10],

            backgroundColor: [
                '#4dc9f6',
                '#f67019',
                '#f53794',
                '#537bc4',
                '#acc236',
                '#166a8f',
                '#00a950'
            ],

            borderRadius:10
        }]
    },

    options:{
        responsive:true,
        plugins:{
            legend:{
                display:false
            }
        }
    }

});

</script>


        </div>

        <div class="col-md-6">

            <div class="chart-box">
    <h5>Patient Overview</h5>

    <canvas id="patientChart"></canvas>
</div>


<script>

const patient = document.getElementById('patientChart');

new Chart(patient, {

    type:'doughnut',

    data:{

        labels:['Adult','Teen','Child','Older'],

        datasets:[{

            data:[40,30,20,10],

            backgroundColor:[
                '#00b894',
                '#0984e3',
                '#fdcb6e',
                '#e84393'
            ]
        }]
    },

    options:{

        responsive:true,

        plugins:{
            legend:{
                position:'bottom'
            }
        }

    }

});

</script>

        </div>




           <div class="row">

        <div class="col-md-6">

            <div class="chart-box">
    <h5>Appointment Trend</h5>

    <canvas id="lineChart"></canvas>
</div>


<script>

const line = document.getElementById('lineChart');

new Chart(line, {

    type:'line',

    data:{

        labels:['Jan','Feb','Mar','Apr','May','Jun'],

        datasets:[{

            label:'Appointments',

            data:[50,80,60,120,90,150],

            borderColor:'#00b894',

            fill:false,

            tension:0.4
        }]
    },

    options:{
        responsive:true
    }

});

</script>




        </div>

    </div>

    <div class="table-box">

        <h5>Recent Patients</h5>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Date</th>
                    <th>Doctor</th>
                </tr>
            </thead>

            <tbody>
                <pre>
<?php


//                die; ?>
                <?php 
                if(isset($users) && !empty($users)){
                foreach($users as $data){
                    ?>
                <tr>
                    <td><?=  $data['name'];?></td>
                </tr>
                <?php } 
                }else{
                    echo "no record found";
                }
                ?>
               
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
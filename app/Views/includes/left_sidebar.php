
<html>
    <body>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <div class="sidebar">

    <!-- <div class="logo-section">
        <img src="<?= base_url('public/assets/images/hms-logo.png') ?>">
        <span class="menu-text">HMS</span>
    </div> -->

    <ul>

        <li>
            <a href="#">
                <i class="fas fa-home"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fas fa-user-injured"></i>
                <span class="menu-text">Patients</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fas fa-user-md"></i>
                <span class="menu-text">Doctors</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fas fa-calendar-check"></i>
                <span class="menu-text">Appointments</span>
            </a>
        </li>

        <li>
            <a href="<?= site_url('logout') ?>">
                <i class="fas fa-sign-out-alt"></i>
                <span class="menu-text">Logout</span>
            </a>
        </li>

    </ul>

</div>
    </body>
</html>
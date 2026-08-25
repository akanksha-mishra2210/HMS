<?php


// die;       
?>
<!DOCTYPE html>
<html>
<head>
    <title>AHC</title>

    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>
<style>
    /* .icon-wrapper{
    position:relative;
    display:inline-block;
    cursor:pointer;
}

.icon-wrapper i{
    font-size:28px;
    color:#212529;
} */

.badge-count{
    position:absolute;
    top:3px;
    right:59px;

    min-width:20px;
    height:20px;

    background:#ff3b30;
    color:#fff;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:11px;
    font-weight:600;

    /* border:2px solid #fff; */
    padding:0 5px;
    line-height:1;
}

.icon-text{
    /* text-align:center; */
    margin-top:5px;
    font-size:13px;
}
</style>
<header class="main-header">
    <div class="container-fluid">

        <div class="header-wrapper">

            <!-- Logo -->
            <div class="logo">
                <a href="<?= base_url('userlogin') ?>" class="logo-container">
                    <img src="<?= base_url('public/assets/images/hms-logo.png') ?>" alt="AHC Logo">
                    <span>AHC</span>
                </a>
            </div>

            <!-- Menu -->
            <nav>
                <ul class="menu">
                    <li><a href="<?= base_url('userlogin#home') ?>">Home</a></li>
                    <li><a href="<?= base_url('userlogin#about') ?>">About Us</a></li>
                    <li><a href="<?= base_url('userlogin#appointment') ?>">Appointments</a></li>
                    <li><a href="<?= base_url('userlogin#contact') ?>">Contact Us</a></li>
                </ul>
            </nav>

            <!-- User Icon -->
<?php if(session()->get('isLoggedIn')): ?>
<div class="position-relative">
    <?php echo '<img src="'.base_url('public/assets/images/envelope.svg').'" style="width: 30px; height: 25px;">';?>
<span class="badge-count">5</span>
    <?php echo '<img src="'.base_url('public/assets/images/bell.svg').'" style="width: 30px; height: 25px;">';?>
    <span class="badge-count">50</span>
   
    <button class="btn border-0"
            id="userIconBtn">
            <?php //echo session()->get('user_gender'); 
            if(session()->get('user_gender') == 'male'){
                echo '<img src="'.base_url('public/assets/images/admin.png').'" style="width: 40px; height: 40px;">';
            }else if(session()->get('user_gender') == 'female'){
                echo '<img src="'.base_url('public/assets/images/woman.png').'" style="width: 40px; height: 40px;">';
            }else{
                echo '<i class="fa fa-user-circle fa-2x"></i>';
            }
                
            ?>
                <!-- <i class="fa fa-user-circle fa-2x"></i> -->
    </button>

    <div id="userCard" class="card shadow position-absolute"
         style="width:250px;right:0;top:50px;display:none;z-index:9999;">

        <div class="card-body text-center">

            <?php //echo session()->get('user_gender'); 
            if(session()->get('user_gender') == 'male'){
                echo '<img src="'.base_url('public/assets/images/admin.png').'" style="width: 40px; height: 40px;">';
            }else if(session()->get('user_gender') == 'female'){
                echo '<img src="'.base_url('public/assets/images/woman.png').'" style="width: 40px; height: 40px;">';
            }else{
                echo '<i class="fa fa-user-circle fa-2x"></i>';
            }
                
            ?>

            <h5>
                <?= esc(session()->get('user_name')); ?>
            </h5>

            <p class="text-muted">
                <?= esc(session()->get('user_email')); ?>
            </p>

            <hr>

            <a href="<?= base_url('Auth/logout'); ?>"
               class="btn btn-danger w-100">
                Logout
            </a>

        </div>

    </div>

</div>


<?php else: ?>
<div class="user-icon">
    <a href="#" data-bs-toggle="modal"
        data-bs-target="#authModal">
        <i class="fas fa-user-circle"></i>
    </a>
</div>

<?php endif; ?>





            <!-- <div class="user-icon">
                <a href="#" data-bs-toggle="modal"
                   data-bs-target="#authModal">
                    <i class="fas fa-user-circle"></i>
                </a>
            </div> -->
        </div>
    </div>
</header>



<!-- Login/Register Modal -->
 <div class="modal fade"
     id="forgotPasswordModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5>Forgot Password</h5>

            </div>

            <div class="modal-body">

                <!-- <form id="forgotPasswordForm"> -->

                    <input type="email"
                           name="femail" id="femail"
                           class="form-control"
                           placeholder="Enter Registered Email">

                    <button type="button" onclick="sendmail()"
                            class="btn btn-success mt-3">

                        Send Reset Link

                    </button>

                <!-- </form> -->

                <div id="forgotMsg"
                     class="mt-3"></div>

            </div>

        </div>

    </div>

</div>
<div class="modal fade" id="authModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Login</h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3">
                    <li class="nav-item">
                        <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#loginTab">
                            Login
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#registerTab">
                            Register
                        </button>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- Login -->
                    <div class="tab-pane fade show active"
                         id="loginTab">

                        <form id="loginForm" method="post" >

                            <div class="mb-3">
                                <input type="username" name="username" id="username" class="form-control" placeholder="Username" value="">
                            </div>

                            <div class="mb-3">
                                <input type="lpassword" name="lpassword" id="lpassword" class="form-control" placeholder="Password" value="">
                            </div>

                            <div id="loginError" class="text-danger mb-2"></div>
                            
                            <button type="button" class="btn btn-primary w-100" id="loginbtn" onclick="login()">Login</button>
<a href="#"
           data-bs-toggle="modal"
           data-bs-target="#forgotPasswordModal">

            Forgot Password?

        </a>
                        </form>
                    </div>

                    <!-- Register -->
                    <div class="tab-pane fade"
                         id="registerTab">

                        <form id="registerForm">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <input type="text"
                                        name="name" id="name"
                                        class="form-control"
                                        placeholder="Full Name" value="">
                                </div>

                                <div class="col-md-6">
                                    <input type="email"
                                        name="email" id="email"
                                        class="form-control"
                                        placeholder="Email" value="">
                            </div>

                            </div>
                            <div class="row pt-2">

                            
                            <div class="col-md-6">
                                <input type="password"
                                       name="password" id="password" 
                                       class="form-control"
                                       placeholder="Password" value="">
                            </div>

                            <div class="col-md-6">
                                <input type="cnfpassword"
                                       name="cnfpassword" id="cnfpassword"
                                       class="form-control"
                                       placeholder="Confirm Password" value="">
                            </div>
                            <small id="passwordError"></small>
                        </div>
                        <div class="row pt-3">
                            <div class="col-md-12">
                                <button onclick="registeruser()" class="btn btn-success w-100" type="button" id="registerBtn" 
                                    name="registerBtn">
                                    Register
                                </button>
                        </div>
                    </div>
                        </form>

                        <div id="registerMsg" class="mt-2"></div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>


</body>

<script>




//     $("#forgotPasswordForm").submit(function(e){
//         e.preventDefault();
//         // alert("hiiiiielllooo");

//     $.ajax({

//         url: "<?= base_url('Auth/forgotpassword') ?>",

//         type: "POST",

//         data: $(this).serialize(),

//         dataType: "json",

//         success:function(msg){
//             alert(msg);

//             $("#forgotMsg").html(
//                 msg.message
//             );

//         }

//     });

// });





function sendmail(){
    var femail = $('#femail').val();

    if(femail ==''){
        $('#femail').css('border-color','red');
        document.getElementById('femail').focus();
        alert('Please enter email');
        return false;
    }
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(femail)) {
        $('#femail').css('border-color','red');
        document.getElementById('femail').focus();
        alert('Please enter a valid email address');
        return false;
    }
    $.ajax({
        url: "<?= base_url('Auth/sendmail') ?>",
        type: "POST",
        data: {femail:femail},

        success: function(msg)
        {
            console.log();
            // alert(msg)
            $('#forgotMsg').html(msg).css("color", "green");
            // $('#name').val('');
            // $('#email').val('');
            // $('#password').val('');
            // $('#cnfpassword').val('');
        },

        error: function(xhr, status, error)
        {
            console.log(xhr.responseText);
            alert(xhr.responseText);
        }
    });
}


</script>

<script>
function registeruser()
{
    var name = $('#name').val();
    var email = $('#email').val();
    var password = $('#password').val();
    var cnfpassword = $('#cnfpassword').val();

    if(name ==''){
        $('#name').css('border-color','red');
        document.getElementById('name').focus();
        alert('Please enter name');
        return false;
    }
    if(email ==''){
        $('#email').css('border-color','red');
        document.getElementById('email').focus();
        alert('Please enter email');
        return false;
    }
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        $('#email').css('border-color','red');
        document.getElementById('email').focus();
        alert('Please enter a valid email address');
        return false;
    }
    if(password == "")
    {
        $('#password').css('border-color','red');
        document.getElementById('password').focus();
        alert('Please enter password');
        return false;
    }
    if(cnfpassword == "")
    {
        $('#cnfpassword').css('border-color','red');
        document.getElementById('cnfpassword').focus();
        alert('Please enter confirm password');
        return false;
    }

    $.ajax({
        url: "<?= base_url('registeruser') ?>",
        type: "POST",
        data: {name:name, email:email, password:password, cnfpassword:cnfpassword},

        success: function(msg)
        {
            $('#registerMsg').html(msg).css("color", "green");
            $('#name').val('');
            $('#email').val('');
            $('#password').val('');
            $('#cnfpassword').val('');
        },

        error: function(xhr, status, error)
        {
            console.log(xhr.responseText);
            alert(xhr.responseText);
        }
    });
}
</script>
<script>
$("#cnfpassword").keyup(function(){

    let password = $("#password").val();
    let confirmPassword = $(this).val();

    if(confirmPassword.length > 0 || password.length > 0)
    {
        if(password == confirmPassword)
        {
            $("#passwordError").text("✓ Password & confirm password are matching").css("color", "green");
            $("#registerBtn").prop("disabled", false);
        }
        else
        {
            $("#passwordError").text("✗ Password & confirm password does not match").css("color", "red");
            $("#registerBtn").prop("disabled", true);
        }
        
    }
    else
    {
        $("#passwordError").text("");
    }

});
</script>
<script>

function login()
{
    var username = $('#username').val();
    var lpassword = $('#lpassword').val();
    // alert(username);

    if(username ==''){
        $('#username').css('border-color','red');
        document.getElementById('username').focus();
        alert('Please enter username');
        return false;
    }
    if(lpassword ==''){
        $('#lpassword').css('border-color','red');
        document.getElementById('lpassword').focus();
        alert('Please enter valid password');
        return false;
    }

    $("#loginError").html("");
    
    $.ajax({
        url: "<?= base_url('login') ?>",
        type: "POST",
        data: {username:username, 
            lpassword:lpassword},

        success: function(msg)
        {
            alert(msg);
            if(msg.status)
            {
                window.location.href = msg.redirect;
            }
        },

        error: function(xhr, status, error)
        {
            console.log(xhr.responseText);
            alert(xhr.responseText);
        }
    });
}



</script>

<script>
    $(document).ready(function(){

    $("#userIconBtn").click(function(e){

        e.stopPropagation();

        $("#userCard").toggle();

    });

    $(document).click(function(){

        $("#userCard").hide();

    });

});
</script>

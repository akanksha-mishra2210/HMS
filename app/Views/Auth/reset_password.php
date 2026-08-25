<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | HMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
            font-family:Arial, Helvetica, sans-serif;
        }

        .reset-card{
            width:420px;
            border:none;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,.15);
        }

        .logo{
            width:70px;
            height:70px;
            background:#0d6efd;
            color:#fff;
            font-size:30px;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
        }

        .form-control{
            height:48px;
        }

        .btn-primary{
            height:48px;
            font-size:17px;
        }

        .password-toggle{
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="card reset-card">

            <div class="card-body p-4">

                <div class="text-center">

                    <div class="logo mb-3">
                        🔒
                    </div>

                    <h3>Reset Password</h3>

                    <p class="text-muted">
                        Enter your new password below.
                    </p>

                </div>

                <form action="<?= base_url('update_password') ?>" method="post">

                    <!-- Hidden Token -->
                    <input type="hidden"
                           name="token"
                           value="">
                    
                    <!-- <input type="" name="uname" value="<?= esc(session()->get('user_name'));   ?>"> -->
                    
                    <!-- Password -->

                    <div class="mb-3">

                        <label class="form-label">New Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="Enter new password"
                                required>

                            <span class="input-group-text password-toggle"
                                  onclick="togglePassword('password',this)">
                                👁
                            </span>

                        </div>

                    </div>

                    <!-- Confirm Password -->

                    <div class="mb-4">

                        <label class="form-label">
                            Confirm Password
                        </label>

                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                        <div class="input-group">



                            <input
                                type="password"
                                class="form-control"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm password"
                                required>

                            <span class="input-group-text password-toggle"
                                  onclick="togglePassword('confirm_password',this)">
                                👁
                            </span>
                            
                            

                        </div>

                    </div>

                    <button class="btn btn-primary w-100" type="submit">

                        Reset Password

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword(id,icon){

    let field=document.getElementById(id);

    if(field.type==="password"){

        field.type="text";
        icon.innerHTML="🙈";

    }else{

        field.type="password";
        icon.innerHTML="👁";

    }

}

</script>

</body>
</html>
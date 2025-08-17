<div class="container-fluid d-flex justify-content-center align-items-center"
    style="min-height: 100vh;  background-color: #f2eeecff;">
    <div class="login-box">
        <div class="login-logo">
            <a href=""><b>Login</a>
        </div>
        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <form action="<?= base_url("login/cek_login") ?>" method="post">
                    <div class="input-group mb-3">
                        <input type="text" name="username" class="form-control" placeholder="username">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>

                        <!-- /.col -->
                    </div>
                </form>
            </div>

            <!-- /.login-card-body -->

        </div>
        <div class="">
            <p>
                <center>
                    Made by Lexca
                </center>
            </p>
        </div>
    </div>

    <!-- /.login-box -->
</div>
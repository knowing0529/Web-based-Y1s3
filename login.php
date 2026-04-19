<?php
include '_base.php';

if (is_post()) {
    $email = req('email');
    $password = req('password');
    
    if ($email == '') $_err['email'] = 'Required';
    elseif (!is_email($email)) $_err['email'] = 'Invalid email';
    
    if ($password == '') $_err['password'] = 'Required';
    
    if (!$_err) {
        $stm = $_db->prepare('SELECT * FROM user WHERE email = ?');
        $stm->execute([$email]);
        $u = $stm->fetch();
        
        if ($u && password_verify($password, $u->password)) {
            temp('info', 'Login successful');
            login($u);
        } else {
            $_err['password'] = 'Invalid email or password';
        }
    }
}

$_title = 'Login';
include '_head.php';
?>

<style>
    .login-container {
        max-width: 450px;
        margin: 0 auto;
    }
    
    .login-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .login-header {
        background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .login-header h1 {
        margin: 0 0 8px 0;
        font-size: 28px;
    }
    
    .login-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 14px;
    }
    
    .login-body {
        padding: 30px;
    }
    
    .form-group {
        margin-bottom: 22px;
    }
    
    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-group label i {
        margin-right: 8px;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        font-size: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        transition: all 0.2s;
        box-sizing: border-box;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #2e7d32;
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }
    
    .error-message {
        color: #f44336;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
    
    .btn-login {
        background: #2e7d32;
        color: white;
        border: none;
        padding: 14px 24px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        width: 100%;
        transition: background 0.2s;
        margin-bottom: 12px;
    }
    
    .btn-login:hover {
        background: #1b5e20;
    }
    
    .btn-reset {
        background: #666;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        width: 100%;
        transition: background 0.2s;
    }
    
    .btn-reset:hover {
        background: #555;
    }
    
    .register-link {
        text-align: center;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    
    .register-link p {
        margin: 0;
        font-size: 14px;
        color: #666;
    }
    
    .register-link a {
        color: #2e7d32;
        text-decoration: none;
        font-weight: bold;
    }
    
    .register-link a:hover {
        text-decoration: underline;
    }
    
    .demo-credentials {
        background: #e8f5e9;
        border-radius: 8px;
        padding: 12px 15px;
        margin-top: 20px;
        text-align: center;
    }
    
    .demo-credentials p {
        margin: 0 0 5px 0;
        font-size: 12px;
        color: #666;
    }
    
    .demo-credentials .demo-user {
        font-size: 11px;
        color: #888;
    }
    
    .demo-credentials .demo-user span {
        color: #2e7d32;
        font-weight: bold;
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>🛒 Welcome Back!</h1>
            <p>Sign in to continue shopping</p>
        </div>
        
        <div class="login-body">
            <form method="post" class="login-form">
                <div class="form-group">
                    <label><i>📧</i> Email Address</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email" value="<?= encode($GLOBALS['email'] ?? '') ?>">
                    <?= err('email') ?>
                </div>
                
                <div class="form-group">
                    <label><i>🔒</i> Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password">
                    <?= err('password') ?>
                </div>
                
                <button type="submit" class="btn-login">🔓 Login</button>
                <button type="reset" class="btn-reset">⟳ Reset</button>
                
                <div class="register-link">
                    <p>Don't have an account? <a href="/register.php">Create one now</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '_foot.php'; ?>
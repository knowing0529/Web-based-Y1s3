<?php
include '_base.php';

if (is_post()) {
    $name = req('name');
    $email = req('email');
    $password = req('password');
    $confirm = req('confirm');
    
    if ($name == '') $_err['name'] = 'Required';
    if ($email == '') $_err['email'] = 'Required';
    elseif (!is_email($email)) $_err['email'] = 'Invalid email';
    elseif (!is_unique($email, 'user', 'email')) $_err['email'] = 'Email already registered';
    if ($password == '') $_err['password'] = 'Required';
    elseif (strlen($password) < 6) $_err['password'] = 'Min 6 characters';
    elseif ($password != $confirm) $_err['confirm'] = 'Passwords do not match';
    
    if (!$_err) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stm = $_db->prepare("INSERT INTO user (email, password, name, photo, role) VALUES (?, ?, ?, 'default.jpg', 'Member')");
        $stm->execute([$email, $hashed, $name]);
        temp('info', 'Registration successful. Please login.');
        redirect('/login.php');
    }
}

$_title = 'Register';
include '_head.php';
?>

<style>
    .register-container {
        max-width: 500px;
        margin: 0 auto;
    }
    
    .register-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .register-header {
        background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
        color: white;
        padding: 25px 30px;
        text-align: center;
    }
    
    .register-header h1 {
        margin: 0 0 5px 0;
        font-size: 24px;
    }
    
    .register-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 14px;
    }
    
    .register-body {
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
    
    .password-requirements {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 22px;
    }
    
    .password-requirements p {
        margin: 0 0 8px 0;
        font-size: 13px;
        font-weight: 600;
        color: #666;
    }
    
    .password-requirements ul {
        margin: 0;
        padding-left: 20px;
    }
    
    .password-requirements li {
        font-size: 12px;
        color: #888;
        margin: 4px 0;
    }
    
    .password-requirements li.valid {
        color: #4caf50;
    }
    
    .btn-register {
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
    
    .btn-register:hover {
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
    
    .login-link {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    
    .login-link p {
        margin: 0;
        font-size: 14px;
        color: #666;
    }
    
    .login-link a {
        color: #2e7d32;
        text-decoration: none;
        font-weight: bold;
    }
    
    .login-link a:hover {
        text-decoration: underline;
    }
</style>

<script>
$(function() {
    // 实时验证密码强度
    $('#password').on('keyup', function() {
        var val = $(this).val();
        var $req = $('.password-requirements li');
        
        if (val.length >= 6) {
            $req.eq(0).addClass('valid').html('✓ At least 6 characters');
        } else {
            $req.eq(0).removeClass('valid').html('✗ At least 6 characters');
        }
        
        if (/\d/.test(val)) {
            $req.eq(1).addClass('valid').html('✓ Contains a number');
        } else {
            $req.eq(1).removeClass('valid').html('✗ Contains a number');
        }
        
        if (/[a-zA-Z]/.test(val)) {
            $req.eq(2).addClass('valid').html('✓ Contains a letter');
        } else {
            $req.eq(2).removeClass('valid').html('✗ Contains a letter');
        }
    });
    
    // 确认密码匹配验证
    $('#confirm').on('keyup', function() {
        var newPwd = $('#password').val();
        var confirmPwd = $(this).val();
        if (confirmPwd !== '' && newPwd !== confirmPwd) {
            $('#confirm-error').text('Passwords do not match');
        } else {
            $('#confirm-error').text('');
        }
    });
    
    // 重置按钮清空所有错误提示
    $('.btn-reset').on('click', function() {
        setTimeout(function() {
            $('.error-message').text('');
            $('.password-requirements li').removeClass('valid');
            $('.password-requirements li').each(function(index) {
                var texts = ['✗ At least 6 characters', '✗ Contains a number', '✗ Contains a letter'];
                $(this).html(texts[index]);
            });
            $('#confirm-error').text('');
        }, 10);
    });
});
</script>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h1>📝 Create Account</h1>
            <p>Join us and start shopping!</p>
        </div>
        
        <div class="register-body">
            <form method="post" class="register-form">
                <div class="form-group">
                    <label><i>👤</i> Full Name</label>
                    <input type="text" name="name" id="name" placeholder="Enter your full name" value="<?= encode($GLOBALS['name'] ?? '') ?>">
                    <?= err('name') ?>
                </div>
                
                <div class="form-group">
                    <label><i>📧</i> Email Address</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email" value="<?= encode($GLOBALS['email'] ?? '') ?>">
                    <?= err('email') ?>
                </div>
                
                <div class="form-group">
                    <label><i>🔒</i> Password</label>
                    <input type="password" name="password" id="password" placeholder="Create a password">
                    <?= err('password') ?>
                </div>
                
                <div class="password-requirements">
                    <p>Password requirements:</p>
                    <ul>
                        <li>✗ At least 6 characters</li>
                        <li>✗ Contains a number</li>
                        <li>✗ Contains a letter</li>
                    </ul>
                </div>
                
                <div class="form-group">
                    <label><i>✅</i> Confirm Password</label>
                    <input type="password" name="confirm" id="confirm" placeholder="Confirm your password">
                    <span id="confirm-error" class="error-message"></span>
                    <?= err('confirm') ?>
                </div>
                
                <button type="submit" class="btn-register">🚀 Register</button>
                <button type="reset" class="btn-reset">⟳ Reset</button>
                
                <div class="login-link">
                    <p>Already have an account? <a href="/login.php">Login here</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '_foot.php'; ?>
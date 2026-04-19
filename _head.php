<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_title ?? 'Online Grocery' ?></title>
    <link rel="stylesheet" href="/css/app.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/js/app.js"></script>
</head>
<body>
    <div id="info"><?= temp('info') ?></div>
    <header>
        <h1><a href="/">🛒 Online Grocery</a></h1>
        <?php if ($_user): ?>
            <div class="user-info">
                <?= $_user->name ?> (<?= $_user->role ?>)
                <img src="/uploads/<?= $_user->photo ?>" width="40" height="40">
            </div>
        <?php endif ?>
    </header>
    <nav>
        <a href="/product/list.php">Products</a>
        <?php if ($_user): ?>
            <?php if ($_user->role == 'Member'): ?>
                <a href="/order/cart.php">Cart <?php $c = get_cart(); if(count($c)) echo '(' . count($c) . ')'; ?></a>
                <a href="/wishlist/index.php">Wishlist</a>
                <a href="/order/history.php">Order History</a>
            <?php endif ?>
            <?php if ($_user->role == 'Admin'): ?>
                <a href="/admin/index.php">Dashboard</a>
                <a href="/admin/members.php">Members</a>
                <a href="/admin/vouchers.php">Vouchers</a>
                <a href="/admin/products.php">Manage Products</a>
            <?php endif ?>
                <a href="/user/profile.php">Profile</a>
                <a href="/user/password.php">Change Password</a>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/register.php">Register</a>
                <a href="/login.php">Login</a>
            <?php endif ?>
        <div></div>
    </nav>
    <main>
        <h1><?= $_title ?? 'Welcome' ?></h1>
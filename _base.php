<?php

// ============================================================================
// PHP Setups
// ============================================================================
date_default_timezone_set('Asia/Kuala_Lumpur');
session_start();

// ============================================================================
// General Page Functions
// ============================================================================
function is_get() { return $_SERVER['REQUEST_METHOD'] == 'GET'; }
function is_post() { return $_SERVER['REQUEST_METHOD'] == 'POST'; }
function get($key, $value = null) { $value = $_GET[$key] ?? $value; return is_array($value) ? array_map('trim', $value) : trim($value); }
function post($key, $value = null) { $value = $_POST[$key] ?? $value; return is_array($value) ? array_map('trim', $value) : trim($value); }
function req($key, $value = null) { $value = $_REQUEST[$key] ?? $value; return is_array($value) ? array_map('trim', $value) : trim($value); }
function redirect($url = null) { $url ??= $_SERVER['REQUEST_URI']; header("Location: $url"); exit(); }
function temp($key, $value = null) { if ($value !== null) { $_SESSION["temp_$key"] = $value; } else { $value = $_SESSION["temp_$key"] ?? null; unset($_SESSION["temp_$key"]); return $value; } }
function get_file($key) { $f = $_FILES[$key] ?? null; if ($f && $f['error'] == 0) return (object)$f; return null; }

function save_photo($f, $width = 200, $height = 200) {
    $upload_dir = __DIR__ . '/uploads/';
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    $ext = strtolower(pathinfo($f->name, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) $ext = 'jpg';
    $photo = uniqid() . '.' . $ext;
    move_uploaded_file($f->tmp_name, $upload_dir . $photo);
    return $photo;
}

function is_email($value) { return filter_var($value, FILTER_VALIDATE_EMAIL) !== false; }

// ============================================================================
// HTML Helpers
// ============================================================================
function encode($value) { return htmlentities($value); }
function html_hidden($key, $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<input type='hidden' id='$key' name='$key' value='$value' $attr>"; }
function html_text($key, $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<input type='text' id='$key' name='$key' value='$value' $attr>"; }
function html_password($key, $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<input type='password' id='$key' name='$key' value='$value' $attr>"; }
function html_number($key, $min = '', $max = '', $step = '', $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<input type='number' id='$key' name='$key' value='$value' min='$min' max='$max' step='$step' $attr>"; }
function html_search($key, $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<input type='search' id='$key' name='$key' value='$value' $attr>"; }
function html_textarea($key, $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<textarea id='$key' name='$key' $attr>$value</textarea>"; }
function html_checkbox($key, $label = '', $attr = '') { $value = encode($GLOBALS[$key] ?? ''); $status = $value == 1 ? 'checked' : ''; echo "<label><input type='checkbox' id='$key' name='$key' value='1' $status $attr>$label</label>"; }
function html_radios($key, $items, $br = false) { $value = encode($GLOBALS[$key] ?? ''); echo '<div>'; foreach ($items as $id => $text) { $state = $id == $value ? 'checked' : ''; echo "<label><input type='radio' id='{$key}_$id' name='$key' value='$id' $state>$text</label>"; if ($br) echo '<br>'; } echo '</div>'; }
function html_select($key, $items, $default = '- Select One -', $attr = '') { $value = encode($GLOBALS[$key] ?? ''); echo "<select id='$key' name='$key' $attr>"; if ($default !== null) echo "<option value=''>$default</option>"; foreach ($items as $id => $text) { $state = $id == $value ? 'selected' : ''; echo "<option value='$id' $state>$text</option>"; } echo '</select>'; }
function html_file($key, $accept = '', $attr = '') { echo "<input type='file' id='$key' name='$key' accept='$accept' $attr>"; }

// ============================================================================
// Error Handling
// ============================================================================
$_err = [];
function err($key) { global $_err; if ($_err[$key] ?? false) echo "<span class='err'>$_err[$key]</span>"; else echo '<span></span>'; }

// ============================================================================
// Security
// ============================================================================
$_user = $_SESSION['user'] ?? null;
function login($user, $url = '/') { $_SESSION['user'] = $user; redirect($url); }
function logout($url = '/') { unset($_SESSION['user']); redirect($url); }
function auth(...$roles) { global $_user; if ($_user) { if ($roles) { if (in_array($_user->role, $roles)) return; } else return; } redirect('/login.php'); }

// ============================================================================
// Shopping Cart
// ============================================================================
function get_cart() { return $_SESSION['cart'] ?? []; }
function set_cart($cart = []) { $_SESSION['cart'] = $cart; }
function update_cart($id, $unit) {
    $cart = get_cart();
    global $_db;
    $stm = $_db->prepare("SELECT stock FROM product WHERE id = ?");
    $stm->execute([$id]);
    $product = $stm->fetch();
    if ($product) {
        $max_unit = min(10, $product->stock);
        if ($unit >= 1 && $unit <= $max_unit) $cart[$id] = $unit;
        else unset($cart[$id]);
    } else {
        unset($cart[$id]);
    }
    ksort($cart);
    set_cart($cart);
}

// ============================================================================
// Additional Helpers
// ============================================================================
function is_low_stock($product) { return $product->stock <= $product->low_stock_threshold; }

function apply_voucher($code, $subtotal) {
    global $_db;
    $stm = $_db->prepare("SELECT * FROM voucher WHERE code = ? AND active = 1 AND expiry_date >= CURDATE() AND (usage_limit IS NULL OR used_count < usage_limit)");
    $stm->execute([$code]);
    $v = $stm->fetch();
    if (!$v) return false;
    if ($subtotal < $v->min_spend) return false;
    $discount = ($v->discount_type == 'percentage') ? $subtotal * $v->discount_value / 100 : min($v->discount_value, $subtotal);
    return (object)['voucher' => $v, 'discount' => round($discount, 2)];
}

function cancel_order($order_id, $reason) {
    global $_db;
    $stm = $_db->prepare("SELECT * FROM `order` WHERE id = ? AND status = 'pending'");
    $stm->execute([$order_id]);
    $order = $stm->fetch();
    if (!$order) return false;
    $items = $_db->prepare("SELECT product_id, unit FROM order_item WHERE order_id = ?");
    $items->execute([$order_id]);
    foreach ($items->fetchAll() as $item) {
        $upd = $_db->prepare("UPDATE product SET stock = stock + ? WHERE id = ?");
        $upd->execute([$item->unit, $item->product_id]);
    }
    $upd = $_db->prepare("UPDATE `order` SET status = 'cancelled', cancel_reason = ?, cancelled_at = NOW() WHERE id = ?");
    $upd->execute([$reason, $order_id]);
    return true;
}

// ============================================================================
// Database Setup
// ============================================================================
$_db = new PDO('mysql:dbname=grocery', 'root', '', [ PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ ]);

function is_unique($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() == 0;
}

function is_exists($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() > 0;
}
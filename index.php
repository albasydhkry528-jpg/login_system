<?php
session_start();

// التحقق مما إذا كان المستخدم مسجلاً بالفعل
if (isset($_SESSION['username'])) {
    header('Location: welcome.php');
    exit();
}

// التحقق مما إذا كان هناك كوكي محفوظ
if (isset($_COOKIE['username'])) {
    $cookie_username = $_COOKIE['username'];
} else {
    $cookie_username = '';
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
   
    if (empty($username)) {
        $error = 'يرجى إدخال اسم المستخدم';
    } else {
        // تخزين البيانات في الجلسة
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
       
        // إنشاء كوكي لمدة ساعة واحدة
        setcookie('username', $username, time() + 3600, '/');
       
        // التوجيه إلى صفحة الترحيب
        header('Location: welcome.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="header">
                <i class="fas fa-user-circle"></i>
                <h1>تسجيل الدخول</h1>
            </div>
           
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
           
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> اسم المستخدم
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?php echo htmlspecialchars($cookie_username); ?>"
                        placeholder="أدخل اسم المستخدم"
                        required
                    >
                </div>
               
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </button>
            </form>
           
            <div class="footer">
                <p>سيتم حفظ بيانات تسجيل الدخول لمدة ساعة واحدة</p>
            </div>
        </div>
    </div>
</body>
</html>
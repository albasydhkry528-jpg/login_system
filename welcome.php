<?php
session_start();

// التحقق مما إذا كان المستخدم مسجلاً
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

$username = $_SESSION['username'];
$login_time = $_SESSION['login_time'];
$formatted_time = date('Y-m-d H:i:s', $login_time);
$current_time = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحبًا <?php echo htmlspecialchars($username); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="welcome-card">
            <div class="header welcome-header">
                <i class="fas fa-handshake"></i>
                <h1>مرحبًا بك <?php echo htmlspecialchars($username); ?>!</h1>
            </div>
           
            <div class="welcome-content">
                <div class="info-box">
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <div class="info-text">
                            <span class="info-label">اسم المستخدم:</span>
                            <span class="info-value"><?php echo htmlspecialchars($username); ?></span>
                        </div>
                    </div>
                   
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div class="info-text">
                            <span class="info-label">وقت تسجيل الدخول:</span>
                            <span class="info-value"><?php echo $formatted_time; ?></span>
                        </div>
                    </div>
                   
                    <div class="info-item">
                        <i class="fas fa-calendar-check"></i>
                        <div class="info-text">
                            <span class="info-label">الوقت الحالي:</span>
                            <span class="info-value"><?php echo $current_time; ?></span>
                        </div>
                    </div>
                   
                    <div class="info-item">
                        <i class="fas fa-hourglass-half"></i>
                        <div class="info-text">
                            <span class="info-label">مدة التسجيل:</span>
                            <span class="info-value">
                                <?php
                                $duration = time() - $login_time;
                                $hours = floor($duration / 3600);
                                $minutes = floor(($duration % 3600) / 60);
                                $seconds = $duration % 60;
                                echo sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
               
                <div class="actions">
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </a>
                </div>
            </div>
           
            <div class="footer">
                <p>تم تسجيل دخولك باستخدام الجلسات والكوكيز</p>
            </div>
        </div>
    </div>
</body>
</html>
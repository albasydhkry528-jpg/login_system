<?php
session_start();

// حذف جميع بيانات الجلسة
$_SESSION = array();

// إذا كان المستخدم يريد حذف الكوكيز أيضاً
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// حذف كوكي اسم المستخدم إذا كان موجودًا
if (isset($_COOKIE['username'])) {
    setcookie('username', '', time() - 3600, '/');
}

// تدمير الجلسة
session_destroy();

// التوجيه إلى صفحة تسجيل الدخول
header('Location: index.php');
exit();
?>
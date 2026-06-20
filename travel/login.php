<?php
require "settings.php"; // استدعاء ملف الإعدادات للاتصال بقاعدة البيانات
session_start(); // بدء جلسة جديدة أو استئناف الجلسة الحالية

$error = ""; // متغير لتخزين رسائل الخطأ

// التحقق إذا تم إرسال النموذج باستخدام POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام القيم المدخلة من النموذج
    $username = $_POST['username'];
    $password = $_POST['password'];

    // التحقق إذا كانت الحقول فارغة
    if (empty($username)) {
        $error = "Username field is required.";
    } elseif (empty($password)) {
        $error = "Password field is required.";
    } else {
        // استعلام SQL للتحقق من وجود المستخدم
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            // التحقق من تطابق كلمة المرور
            if (password_verify($password, $user["password"])) {
                // إذا كان تسجيل الدخول ناجحًا
                $_SESSION["user"] = $user; // تخزين بيانات المستخدم في الجلسة
                header("Location: home.php"); // إعادة التوجيه إلى الصفحة الرئيسية
                exit();
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "User not found. Please check your username.";
        }
    }

    // إغلاق الاتصال بقاعدة البيانات
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <title>Login Page</title>
</head>
<body>
<section>
    <div class="form-box">
        <div class="form-value">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <h2>Login</h2>

                <!-- عرض رسالة الخطأ -->
                <?php if (!empty($error)) { ?>
                    <p style="color: red; text-align: center;"><?php echo $error; ?></p>
                <?php } ?>

                <div class="inputbox">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="text" name="username" required>
                    <label for="">Username</label>
                </div>

                <div class="inputbox">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" name="password" required>
                    <label for="">Password</label>
                </div>

                <button type="submit">Log in</button>
                <div class="register">
                    <p>Don't have an account? <a href="signup.php">Sign up</a></p>
                </div>
            </form>
        </div>
    </div>
</section>

<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
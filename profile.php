<?php
// تأكد من تضمين ملف التحقق من الصلاحيات أولاً
include_once 'auth_check.php';
// ثم تضمين ملف الاتصال بقاعدة البيانات
include_once 'db_connection.php';

$user_id = $_SESSION['user_id'];
$username = '';
$email = '';
$message = ''; // رسالة للتأكيد أو الخطأ عند التعديل

// جلب بيانات المستخدم الحالية
$stmt = $conn->prepare("SELECT username, email FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $user_data = $result->fetch_assoc();
    $username = htmlspecialchars($user_data['username']);
    $email = htmlspecialchars($user_data['email']);
} else {
    // هذا السيناريو لا ينبغي أن يحدث إذا كان user_id موجوداً في الجلسة
    // ولكن للتأمين
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
$stmt->close();

// معالجة طلب تحديث البيانات (إذا تم إرسال النموذج)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_email = trim($_POST['email']);
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // التحقق من صحة البريد الإلكتروني
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger text-center' role='alert'>الرجاء إدخال بريد إلكتروني صالح.</div>";
    }
    // التحقق من أن البريد الإلكتروني غير مستخدم بالفعل من قبل مستخدم آخر
    else {
        $stmt_check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt_check_email->bind_param("si", $new_email, $user_id);
        $stmt_check_email->execute();
        $check_email_result = $stmt_check_email->get_result();
        if ($check_email_result->num_rows > 0) {
            $message = "<div class='alert alert-danger text-center' role='alert'>هذا البريد الإلكتروني مستخدم بالفعل من قبل حساب آخر.</div>";
        }
        $stmt_check_email->close();
    }


    // التحقق من كلمة المرور إذا تم إدخالها
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $message = "<div class='alert alert-danger text-center' role='alert'>كلمتا المرور غير متطابقتين.</div>";
        } elseif (strlen($new_password) < 6) {
            $message = "<div class='alert alert-danger text-center' role='alert'>يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.</div>";
        }
    }

    // إذا لم تكن هناك رسائل خطأ، قم بالتحديث
    if (empty($message)) {
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_update = $conn->prepare("UPDATE users SET email = ?, password = ? WHERE user_id = ?");
            $stmt_update->bind_param("ssi", $new_email, $hashed_password, $user_id);
        } else {
            // لا يتم تحديث كلمة المرور إذا كانت فارغة
            $stmt_update = $conn->prepare("UPDATE users SET email = ? WHERE user_id = ?");
            $stmt_update->bind_param("si", $new_email, $user_id);
        }

        if ($stmt_update->execute()) {
            $message = "<div class='alert alert-success text-center' role='alert'>تم تحديث معلومات حسابك بنجاح!</div>";
            $_SESSION['email'] = $new_email; // تحديث الإيميل في الجلسة إذا تغير
            // إعادة جلب البريد الإلكتروني المعروض بعد التحديث
            $email = htmlspecialchars($new_email);
        } else {
            $message = "<div class='alert alert-danger text-center' role='alert'>حدث خطأ أثناء التحديث. الرجاء المحاولة مرة أخرى.</div>";
        }
        $stmt_update->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - ملفي الشخصي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;700&display=swap');

        :root {
            --primary-color: #3f51b5;
            --secondary-color: #4CAF50;
            --text-color-dark: #333;
            --text-color-light: #f8f9fa;
            --bg-light: #f4f7fa;
            --bg-dark: #2c3e50;
            --gradient-start: #3f51b5;
            --gradient-end: #673ab7;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            direction: rtl;
            text-align: right;
            color: var(--text-color-dark);
            padding-top: 80px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--text-color-dark);
        }
        body:lang(en) {
            font-family: 'Poppins', sans-serif;
        }
        

        /* Profile Page Styles */
        .profile-section {
            padding: 50px 0;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .profile-header h2 {
            color: var(--primary-color);
            font-size: 2.5em;
            margin-bottom: 10px;
            position: relative;
            padding-bottom: 10px;
            display: inline-block; /* لجعل الخط تحت العنوان فقط */
        }
        /* .profile-header h2::after {
            content: '';
            position: absolute;
            right: 0;
            left: 0;
            margin: auto;
            bottom: 0;
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        } */

        .profile-card {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
            text-align: right; /* لإعادة المحاذاة لليمين داخل البطاقة */
        }
        .profile-card .form-label {
            font-weight: 600;
            color: var(--text-color-dark);
        }
        .profile-card .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ddd;
        }
        .profile-card .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }
        .btn-primary-custom:hover {
            background-color: #303f9f;
            border-color: #303f9f;
        }
        .profile-card .alert {
            margin-top: 20px;
        }

        /* Footer styles */
        .footer {
            background-color: var(--bg-dark);
            color: var(--text-color-light);
            padding: 40px 0;
            text-align: center;
            margin-top: 60px;
            border-top-left-radius: 80px;
            border-top-right-radius: 80px;
        }
        .footer p {
            margin-bottom: 0;
            font-size: 0.9em;
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>

   <?php include 'navbar.php'; ?>

    <section class="profile-section container">
        <div class="profile-header">
            <h2>ملفي الشخصي</h2>
            <p class="lead">يمكنك تحديث بريدك الإلكتروني أو كلمة المرور هنا.</p>
        </div>

        <div class="profile-card">
            <?php echo $message; // لعرض رسائل النجاح أو الخطأ ?>
            <form action="profile.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">اسم المستخدم:</label>
                    <input type="text" class="form-control" id="username" value="<?php echo $username; ?>" disabled>
                    <div class="form-text">لا يمكن تغيير اسم المستخدم حالياً.</div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني:</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور الجديدة (اتركها فارغة لعدم التغيير):</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">تأكيد كلمة المرور الجديدة:</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                </div>
                <button type="submit" class="btn btn-primary-custom">تحديث الملف</button>
            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Engly. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
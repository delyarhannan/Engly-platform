<?php
include_once 'db_connection.php'; // تضمين ملف الاتصال بقاعدة البيانات

$message = ''; // متغير لتخزين رسائل النجاح أو الخطأ

// التحقق مما إذا كان النموذج قد أُرسل (submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جمع البيانات من النموذج
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // الجزء الجديد: تحديد ما إذا كان الحساب هو حساب مدير أم لا
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    // التحقق من أن جميع الحقول ليست فارغة
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "<div class='alert alert-danger text-center' role='alert'>الرجاء ملء جميع الحقول.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // التحقق من صحة البريد الإلكتروني
        $message = "<div class='alert alert-danger text-center' role='alert'>صيغة البريد الإلكتروني غير صحيحة.</div>";
    } elseif ($password !== $confirm_password) {
        // التحقق من تطابق كلمتي المرور
        $message = "<div class='alert alert-danger text-center' role='alert'>كلمتا المرور غير متطابقتين.</div>";
    } elseif (strlen($password) < 6) {
        // التحقق من طول كلمة المرور
        $message = "<div class='alert alert-danger text-center' role='alert'>يجب أن تكون كلمة المرور 6 أحرف على الأقل.</div>";
    } else {
        // التحقق مما إذا كان البريد الإلكتروني موجودًا بالفعل
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<div class='alert alert-warning text-center' role='alert'>هذا البريد الإلكتروني مسجل بالفعل. الرجاء تسجيل الدخول أو استخدام بريد إلكتروني آخر.</div>";
        } else {
            // تشفير كلمة المرور قبل حفظها في قاعدة البيانات
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // إعداد استعلام الإدخال
            // **التعديل هنا:** أضفنا عمود 'is_admin' إلى الاستعلام
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $username, $email, $hashed_password, $is_admin);

            // تنفيذ الاستعلام والتحقق من النجاح
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success text-center' role='alert'>تم إنشاء حسابك بنجاح! يمكنك الآن <a href='login.php' class='alert-link'>تسجيل الدخول</a>.</div>";
                // اختياري: يمكنك إعادة توجيه المستخدم مباشرة إلى صفحة تسجيل الدخول
                // header("Location: login.php");
                // exit();
            } else {
                $message = "<div class='alert alert-danger text-center' role='alert'>حدث خطأ أثناء إنشاء الحساب. الرجاء المحاولة مرة أخرى.</div>";
            }
        }
        $stmt->close();
    }
}
// إغلاق الاتصال بقاعدة البيانات في نهاية الصفحة
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - إنشاء حساب جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;700&display=swap');

        :root {
            --primary-color: #3f51b5; /* أزرق داكن جذاب */
            --secondary-color: #4CAF50; /* أخضر للانجاز والنجاح */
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* لجعل الصفحة تأخذ ارتفاع الشاشة بالكامل */
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--text-color-dark);
        }
        body:lang(en) {
            font-family: 'Poppins', sans-serif;
        }

        .register-container {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .register-container h2 {
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 2.2em;
            position: relative;
            padding-bottom: 10px;
        }
        .register-container h2::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        .form-label {
            font-weight: 700;
            color: var(--text-color-dark);
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(63, 81, 181, 0.25); /* ظل أزرق متناسق */
        }
        
        /* هذا هو الجزء الجديد للتحكم في تصميم مربع الاختيار */
        .form-check {
            text-align: right;
            margin-bottom: 15px;
        }

        .btn-register {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            font-size: 1.1em;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .btn-register:hover {
            background-color: #388e3c;
            border-color: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .login-link {
            margin-top: 25px;
            font-size: 0.95em;
        }
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }
        .login-link a:hover {
            color: #5c6bc0;
            text-decoration: underline;
        }

        .alert {
            margin-top: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h2>إنشاء حساب جديد</h2>

        <?php echo $message; // لعرض رسائل النجاح أو الخطأ ?>

        <form action="register.php" method="POST">
            <div class="mb-3 text-end">
                <label for="username" class="form-label">الاسم الكامل:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3 text-end">
                <label for="email" class="form-label">البريد الإلكتروني:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3 text-end">
                <label for="password" class="form-label">كلمة المرور:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3 text-end">
                <label for="confirm_password" class="form-label">تأكيد كلمة المرور:</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            
            <!-- **الجزء الجديد: مربع اختيار لإنشاء حساب مدير** -->
            <!-- <div class="form-check text-end"> -->
                <!-- <input class="form-check-input" type="checkbox" value="1" id="is_admin" name="is_admin"> -->
                <!-- <label class="form-check-label" for="is_admin"> -->
                    <!-- إنشاء حساب كمسؤول (مدير) -->
                <!-- </label> -->
            <!-- </div> -->

            <button type="submit" class="btn btn-register w-100">إنشاء حساب</button>
        </form>

        <div class="login-link">
            هل لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

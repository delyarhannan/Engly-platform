<?php
// ابدأ الجلسة (Session) قبل أي إخراج HTML
session_start();

include_once 'db_connection.php'; // تضمين ملف الاتصال بقاعدة البيانات

$message = ''; // متغير لتخزين رسائل النجاح أو الخطأ

// التحقق مما إذا كان المستخدم مسجل الدخول بالفعل
if (isset($_SESSION['user_id'])) {
    header("Location: index.php"); // أو لوحة التحكم dashboard.php
    exit();
}

// التحقق مما إذا كان النموذج قد أُرسل (submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جمع البيانات من النموذج
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // التحقق من أن جميع الحقول ليست فارغة
    if (empty($email) || empty($password)) {
        $message = "<div class='alert alert-danger text-center' role='alert'>الرجاء ملء جميع الحقول.</div>";
    } else {
        // إعداد استعلام لجلب معلومات المستخدم بناءً على البريد الإلكتروني
        $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // التحقق مما إذا تم العثور على مستخدم بالبريد الإلكتروني المدخل
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc(); // جلب بيانات المستخدم
            
            // التحقق من صحة كلمة المرور المشفرة
            if (password_verify($password, $user['password'])) {
                // كلمة المرور صحيحة، ابدأ الجلسة
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_level'] = $user['level']; // تخزين المستوى في الجلسة

                // إعادة توجيه المستخدم إلى الصفحة الرئيسية أو لوحة التحكم
                header("Location: index.php"); // يمكن تغييرها لاحقًا إلى dashboard.php
                exit();
            } else {
                $message = "<div class='alert alert-danger text-center' role='alert'>البريد الإلكتروني أو كلمة المرور غير صحيحة.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger text-center' role='alert'>البريد الإلكتروني أو كلمة المرور غير صحيحة.</div>";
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
    <title>Engly - تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--text-color-dark);
        }
        body:lang(en) {
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            max-width: 450px; /* أصغر قليلاً من صفحة التسجيل */
            width: 100%;
            text-align: center;
        }

        .login-container h2 {
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 2.2em;
            position: relative;
            padding-bottom: 10px;
        }
        .login-container h2::after {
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
            box-shadow: 0 0 0 0.25rem rgba(63, 81, 181, 0.25);
        }

        .btn-login {
            background-color: var(--primary-color); /* لون أساسي */
            border-color: var(--primary-color);
            color: white;
            font-size: 1.1em;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .btn-login:hover {
            background-color: #4CAF50; /* أغمق قليلاً عند التحويم */
            border-color: #4CAF50;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .register-link, .forgot-password-link {
            margin-top: 15px;
            font-size: 0.95em;
        }
        .register-link a, .forgot-password-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }
        .register-link a:hover, .forgot-password-link a:hover {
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

    <div class="login-container">
        <h2>تسجيل الدخول</h2>

        <?php echo $message; // لعرض رسائل النجاح أو الخطأ ?>

        <form action="login.php" method="POST">
            <div class="mb-3 text-end">
                <label for="email" class="form-label">البريد الإلكتروني:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3 text-end">
                <label for="password" class="form-label">كلمة المرور:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-login w-100">تسجيل الدخول</button>
        </form>

        <!-- <div class="forgot-password-link">
            <a href="#">هل نسيت كلمة المرور؟</a>
        </div> -->
        <div class="register-link">
            ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
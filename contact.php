<?php
session_start();
include_once 'db_connection.php'; // ✨ تأكد من تضمين ملف اتصال قاعدة البيانات هنا

$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if (empty($name) || empty(trim($email)) || empty($subject) || empty(trim($message))) {
        $error_message = 'الرجاء تعبئة جميع الحقول المطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'الرجاء إدخال عنوان بريد إلكتروني صحيح.';
    } else {
        // ✨ منطق حفظ الرسالة في قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $message_sent = true;
            // يمكنك إرسال إشعار بالبريد الإلكتروني لنفسك هنا أيضًا،
            // لكن الرسالة الرئيسية ستكون في قاعدة البيانات
        } else {
            $error_message = 'حدث خطأ أثناء إرسال الرسالة إلى قاعدة البيانات. الرجاء المحاولة مرة أخرى.';
            // يمكنك تسجيل خطأ قاعدة البيانات هنا للمراجعة
            // error_log("Database error in contact form: " . $stmt->error);
        }
        $stmt->close();
    }
    $conn->close(); // أغلق الاتصال بعد الانتهاء
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - اتصل بنا</title>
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

        /* Navbar styles */
        .navbar {
            background: var(--gradient-start);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--text-color-light) !important;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover {
            color: rgba(255,255,255,0.8) !important;
        }
        .nav-link {
            color: var(--text-color-light) !important;
            font-weight: 400;
            margin-inline-start: 15px;
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -5px;
            right: 0;
            background-color: var(--secondary-color);
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }
        .nav-link:hover {
            color: rgba(255,255,255,0.8) !important;
        }
        .btn-navbar-outline {
            border: 1px solid var(--text-color-light);
            color: var(--text-color-light);
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
            margin-inline-start: 10px;
        }
        .btn-navbar-outline:hover {
            background-color: var(--text-color-light);
            color: var(--primary-color) !important;
        }
        .btn-navbar-fill {
            background-color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
            color: white;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        .btn-navbar-fill:hover {
            background-color: #388e3c;
            border-color: #388e3c;
        }

        .navbar-nav {
            list-style: none;
            padding-right: 0;
            margin-right: 0;
            display: flex;
            align-items: center;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                flex-direction: column;
                align-items: flex-end;
            }
            .navbar-nav .nav-item {
                width: 100%;
                text-align: right;
                margin-inline-start: 0;
            }
            .navbar-nav .nav-link {
                padding: 10px 15px;
            }
        }

        /* Contact Section Styles */
        .contact-section {
            padding: 60px 0;
        }
        .contact-section h2 {
            text-align: center;
            color: var(--primary-color);
            font-size: 2.8em;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
            display: inline-block;
            width: fit-content; /* لضمان أن يكون الخط تحت العنوان فقط */
            margin-right: auto;
            margin-left: auto;
        }
        .contact-section h2::after {
            content: '';
            position: absolute;
            right: 0;
            left: 0;
            margin: auto;
            bottom: 0;
            width: 100px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        .contact-form {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 30px auto; /* توسيط النموذج */
        }
        .contact-form .form-label {
            font-weight: 600;
            color: var(--text-color-dark);
            margin-bottom: 8px;
        }
        .contact-form .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .contact-form .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(63, 81, 181, 0.25);
        }
        .contact-form .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .contact-form .btn-primary:hover {
            background-color: #303f9f;
            border-color: #303f9f;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: right;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: right;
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

    <section class="contact-section container">
        <div class="row">
            <div class="col-12">
                <h2>اتصل بنا</h2>
                <p class="lead text-center">
                    إذا كان لديك أي أسئلة، اقتراحات، أو تحتاج إلى مساعدة، فلا تتردد في التواصل معنا عبر النموذج أدناه.
                </p>

                <div class="contact-form">
                    <?php if ($message_sent): ?>
                        <div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle"></i> تم إرسال رسالتك بنجاح! سنقوم بالرد عليك في أقرب وقت ممكن.
                        </div>
                    <?php elseif (!empty($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">الاسم الكامل:</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">الموضوع:</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">رسالتك:</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">إرسال الرسالة <i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
            </div>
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
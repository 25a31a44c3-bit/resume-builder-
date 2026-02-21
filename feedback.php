<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RB - Feedback | Resume Builder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .header {
            background-color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            border-bottom: 1px solid #e9eef2;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-box {
            background: linear-gradient(145deg, #1e3c72, #2a5298);
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 600;
        }
        .logo-text span {
            color: #2563eb;
        }

        .nav-links {
            display: flex;
            gap: 1.25rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #334155;
            font-weight: 500;
            padding: 0.5rem 0.75rem;
            border-radius: 40px;
            transition: 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background-color: #eef2ff;
            color: #1e4fd9;
        }

        .page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 2rem;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .title-logo {
            background: linear-gradient(145deg, #1e3c72, #2a5298);
            color: white;
            font-weight: 700;
            font-size: 1.6rem;
            width: 50px;
            height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
        }

        .section-sub {
            color: #475569;
            margin-bottom: 2.5rem;
            border-left: 5px solid #2563eb;
            padding-left: 1.2rem;
            font-size: 1.2rem;
        }

        .feedback-form {
            background: white;
            border-radius: 32px;
            padding: 2.5rem;
            max-width: 700px;
            margin: 2rem auto 0;
            border: 1px solid #e7edf4;
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-group label {
            font-weight: 600;
            display: block;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }

        .form-group input, 
        .form-group textarea, 
        .form-group select {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 2px solid #e2e8f0;
            border-radius: 22px;
            font-size: 1rem;
            transition: 0.15s;
            background: #fafdff;
        }

        .form-group input:focus, 
        .form-group textarea:focus {
            border-color: #2563eb;
            outline: none;
            background: white;
        }

        .btn-primary {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 1rem 2.2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 8px 18px -6px #1e3c72;
        }

        .btn-primary:hover {
            background: #143157;
            transform: scale(1.02);
        }

        .feedback-note {
            margin-top: 1.5rem;
            color: #2e7d32;
            font-weight: 500;
            background: #e8f5e9;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            display: inline-block;
        }

        .privacy-note {
            margin-top: 2rem;
            font-size: 0.95rem;
            color: #4b5563;
        }

        .footer {
            text-align: center;
            padding: 2rem;
            color: #62748c;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
        }

        .error-message {
            color: #dc2626;
            background: #fee2e2;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            margin-top: 1.5rem;
            display: inline-block;
        }

        .success-message {
            color: #2e7d32;
            background: #e8f5e9;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            margin-top: 1.5rem;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php
    // Initialize variables
    $name = $email = $template = $feedback = "";
    $nameErr = $emailErr = $feedbackErr = "";
    $successMessage = $errorMessage = "";
    $formSubmitted = false;

    // Include database configuration if needed
    // require_once 'config/database.php';

    // Function to sanitize input data
    function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // Process form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $formSubmitted = true;
        $isValid = true;

        // Validate name
        if (empty($_POST["userName"])) {
            $nameErr = "Name is required";
            $isValid = false;
        } else {
            $name = sanitizeInput($_POST["userName"]);
            if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $name)) {
                $nameErr = "Only letters, spaces, apostrophes, and hyphens allowed";
                $isValid = false;
            }
        }

        // Validate email
        if (empty($_POST["email"])) {
            $emailErr = "Email is required";
            $isValid = false;
        } else {
            $email = sanitizeInput($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Invalid email format";
                $isValid = false;
            }
        }

        // Get template (optional)
        $template = isset($_POST["templateSelect"]) ? sanitizeInput($_POST["templateSelect"]) : "Not specified";

        // Validate feedback
        if (empty($_POST["feedbackText"])) {
            $feedbackErr = "Feedback is required";
            $isValid = false;
        } else {
            $feedback = sanitizeInput($_POST["feedbackText"]);
            if (strlen($feedback) < 10) {
                $feedbackErr = "Feedback must be at least 10 characters long";
                $isValid = false;
            }
        }

        // If all validations pass, process the feedback
        if ($isValid) {
            // Here you can:
            // 1. Save to database
            // 2. Send email notification
            // 3. Save to file
            
            // Example: Save to file
            $feedbackData = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Template: $template | Feedback: $feedback" . PHP_EOL;
            file_put_contents('feedback.log', $feedbackData, FILE_APPEND | LOCK_EX);

            // Example: Send email (uncomment and configure)
            /*
            $to = "admin@resumebuilder.com";
            $subject = "New Feedback from $name";
            $message = "Name: $name\nEmail: $email\nTemplate: $template\nFeedback: $feedback";
            $headers = "From: noreply@resumebuilder.com";
            mail($to, $subject, $message, $headers);
            */

            // Example: Save to database (uncomment and configure database connection)
            /*
            $sql = "INSERT INTO feedback (name, email, template, feedback, submitted_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $name, $email, $template, $feedback);
            $stmt->execute();
            $stmt->close();
            */

            $successMessage = "✅ Thanks for your feedback, $name! We appreciate your input.";
            
            // Clear form data after successful submission
            $name = $email = $template = $feedback = "";
        } else {
            $errorMessage = "⚠️ Please fix the errors below.";
        }
    }
    ?>

    <header class="header">
        <div class="nav-container">
            <div class="logo-area">
                <div class="logo-box">RB</div>
                <div class="logo-text">resume<span>builder</span></div>
            </div>
            <nav class="nav-links">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="templates.php"><i class="fas fa-file-alt"></i> Templates</a>
                <a href="services.php"><i class="fas fa-cog"></i> Services</a>
                <a href="feedback.php" class="active"><i class="fas fa-star"></i> Feedback</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <h2 class="section-title">
            <span class="title-logo">RB</span> feedback
        </h2>
        <div class="section-sub">We'd love to hear your thoughts — help us improve.</div>

        <?php if ($successMessage): ?>
            <div class="success-message"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="error-message"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <div class="feedback-form">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="feedbackForm">
                <div class="form-group">
                    <label><i class="far fa-smile"></i> Your name *</label>
                    <input type="text" name="userName" id="userName" placeholder="e.g. Alex Rivera" 
                           value="<?php echo htmlspecialchars($name); ?>" required>
                    <?php if ($nameErr): ?>
                        <small style="color: #dc2626; margin-top: 5px; display: block;"><?php echo $nameErr; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label><i class="far fa-envelope"></i> Email address *</label>
                    <input type="email" name="email" placeholder="hello@domain.com" 
                           value="<?php echo htmlspecialchars($email); ?>" required>
                    <?php if ($emailErr): ?>
                        <small style="color: #dc2626; margin-top: 5px; display: block;"><?php echo $emailErr; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-layer-group"></i> Which template did you use?</label>
                    <select name="templateSelect" id="templateSelect">
                        <option value="Corporate Classic" <?php echo ($template == "Corporate Classic") ? "selected" : ""; ?>>Corporate Classic</option>
                        <option value="Creative Edge" <?php echo ($template == "Creative Edge") ? "selected" : ""; ?>>Creative Edge</option>
                        <option value="Tech Minimal" <?php echo ($template == "Tech Minimal") ? "selected" : ""; ?>>Tech Minimal</option>
                        <option value="Harvard style" <?php echo ($template == "Harvard style") ? "selected" : ""; ?>>Harvard style</option>
                        <option value="Combination" <?php echo ($template == "Combination") ? "selected" : ""; ?>>Combination</option>
                        <option value="Other / not sure" <?php echo ($template == "Other / not sure") ? "selected" : ""; ?>>Other / not sure</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-star"></i> Your feedback / rating *</label>
                    <textarea name="feedbackText" rows="4" placeholder="What did you like? What can be better?" required><?php echo htmlspecialchars($feedback); ?></textarea>
                    <?php if ($feedbackErr): ?>
                        <small style="color: #dc2626; margin-top: 5px; display: block;"><?php echo $feedbackErr; ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> send feedback</button>
            </form>
            
            <p class="privacy-note">
                <i class="fas fa-lock" style="color: #2563eb;"></i> Your privacy matters — we only use this to improve RB.
            </p>
        </div>
    </main>

    <footer class="footer">
        <i class="fas fa-crown"></i> resume builder · RB logo · <?php echo date('Y'); ?>
    </footer>

    <!-- Optional JavaScript for additional client-side validation -->
    <script>
        document.getElementById('feedbackForm')?.addEventListener('submit', function(e) {
            // You can add additional client-side validation here if needed
            // This won't interfere with PHP validation
        });
    </script>
</body>
</html>
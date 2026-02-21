<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RB - Services | Resume Builder</title>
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
        }
        .section-sub {
            color: #475569;
            margin-bottom: 2.5rem;
            border-left: 5px solid #2563eb;
            padding-left: 1.2rem;
            font-size: 1.2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .card {
            background: white;
            padding: 2rem 1.5rem;
            border-radius: 28px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.04);
            transition: 0.2s;
            border: 1px solid #f0f4f9;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 35px -12px rgba(30,60,114,0.15);
        }

        .service-icon {
            font-size: 2.4rem;
            color: #0f2b4b;
            background: #dee8fc;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
        }

        .footer {
            text-align: center;
            padding: 2rem;
            color: #62748c;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
        }

        /* Additional PHP-friendly styles */
        .service-cta {
            margin-top: 3rem;
            text-align: center;
            background: linear-gradient(145deg, #1e3c72, #2a5298);
            color: white;
            padding: 3rem;
            border-radius: 28px;
        }

        .service-cta h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .btn-service {
            display: inline-block;
            background: white;
            color: #1e3c72;
            padding: 1rem 2.5rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 1.5rem;
            transition: 0.2s;
        }

        .btn-service:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <?php
    // PHP initialization
    $pageTitle = "Our Services";
    $currentYear = date('Y');
    
    // Service data array for easy management
    $services = [
        [
            'icon' => 'fa-pen-fancy',
            'title' => 'Professional writing',
            'description' => 'Expert writers fine-tune your experience for maximum impact.'
        ],
        [
            'icon' => 'fa-search',
            'title' => 'ATS optimization',
            'description' => 'Keywords & formatting to pass applicant tracking systems.'
        ],
        [
            'icon' => 'fa-file-pdf',
            'title' => 'PDF & Word export',
            'description' => 'Download in multiple formats, ready to submit.'
        ],
        [
            'icon' => 'fa-user-check',
            'title' => 'Cover letter match',
            'description' => 'We pair your resume with a tailored cover letter.'
        ],
        [
            'icon' => 'fa-link',
            'title' => 'Online portfolio page',
            'description' => 'Get a sharable link to your resume + portfolio.'
        ],
        [
            'icon' => 'fa-comments',
            'title' => 'Interview coaching',
            'description' => 'Practice with pros and boost your confidence.'
        ]
    ];

    // You can add more PHP logic here
    // For example: Fetch additional services from database
    // $services = getServicesFromDB();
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
                <a href="services.php" class="active"><i class="fas fa-cog"></i> Services</a>
                <a href="feedback.php"><i class="fas fa-star"></i> Feedback</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <h2 class="section-title">⚡ <?php echo $pageTitle; ?></h2>
        <div class="section-sub">Everything you need to create a winning resume.</div>
        
        <div class="grid-3">
            <?php foreach ($services as $service): ?>
            <div class="card">
                <div class="service-icon"><i class="fas <?php echo $service['icon']; ?>"></i></div>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Optional: Add a call-to-action section -->
        <div class="service-cta">
            <h3>Ready to boost your career?</h3>
            <p>Choose any service and get started today</p>
            <a href="templates.php" class="btn-service"><i class="fas fa-rocket"></i> Get Started Now</a>
        </div>

        <!-- Optional: Add pricing information or additional features -->
        <?php if (false): // Set to true to show testimonials ?>
        <div style="margin-top: 3rem;">
            <h3 style="text-align: center; margin-bottom: 2rem;">What our clients say</h3>
            <!-- Add testimonials here -->
        </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <i class="fas fa-crown"></i> resume builder · RB logo · <?php echo $currentYear; ?>
    </footer>

    <?php
    // Optional: Add tracking or analytics code
    // if ($currentYear == '2025') {
    //     echo '<!-- Analytics code here -->';
    // }
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RB - Home | Resume Builder</title>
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
            line-height: 1.5;
        }

        .header {
            background-color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            position: sticky;
            top: 0;
            z-index: 10;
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
            box-shadow: 0 8px 14px -6px rgba(30,60,114,0.3);
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.5px;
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
            font-size: 1rem;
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

        .hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 3rem;
            margin: 2rem 0 3rem;
        }
        .hero-left {
            flex: 1 1 300px;
        }
        .hero-left h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-left p {
            font-size: 1.2rem;
            color: #334155;
            margin: 1.2rem 0 2rem;
        }
        .hero-right {
            flex: 1 1 300px;
            background: #d9e2ef;
            border-radius: 48px;
            padding: 2rem;
            text-align: center;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #1e3c72;
            border: 5px dashed white;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.02);
        }
        .hero-right i {
            font-size: 6rem;
            opacity: 0.8;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 1.5rem;
        }

        .card {
            background: white;
            padding: 2rem 1.5rem;
            border-radius: 28px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s;
            border: 1px solid #f0f4f9;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 35px -12px rgba(30,60,114,0.15);
        }

        .template-icon {
            font-size: 2.8rem;
            color: #2563eb;
            background: #e6edfc;
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
        }

        .btn-outline {
            background: #2563eb;
            color: white;
            border: none;
            padding: 0.9rem 2.5rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s;
            display: inline-block;
            text-decoration: none;
            font-size: 1rem;
            box-shadow: 0 8px 18px -6px #1e3c72;
        }

        .btn-outline:hover {
            background: #143157;
            transform: scale(1.02);
        }

        .template-badge {
            display: inline-block;
            background: #f1f5f9;
            color: #1e293b;
            font-size: 0.85rem;
            padding: 0.25rem 1rem;
            border-radius: 30px;
            margin-top: 0.8rem;
            font-weight: 500;
        }

        .footer {
            text-align: center;
            padding: 2rem;
            color: #62748c;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <div class="logo-area">
                <div class="logo-box">RB</div>
                <div class="logo-text">resume<span>builder</span></div>
            </div>
            <nav class="nav-links">
                <a href="index.html" class="active"><i class="fas fa-home"></i> Home</a>
                <a href="templates.html"><i class="fas fa-file-alt"></i> Templates</a>
                <a href="services.html"><i class="fas fa-cog"></i> Services</a>
                <a href="feedback.html"><i class="fas fa-star"></i> Feedback</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <div class="hero">
            <div class="hero-left">
                <h1>Build your future,<br>one resume at a time.</h1>
                <p><i class="fas fa-check-circle" style="color:#2563eb;"></i> Choose from expert templates & land your dream job.</p>
                <a href="templates.html" class="btn-outline">Explore templates →</a>
            </div>
            <div class="hero-right">
                <i class="fas fa-file-signature"></i>
            </div>
        </div>

        <h2 class="section-title">✨ popular resume types</h2>
        <div class="grid-3">
            <div class="card">
                <div class="template-icon"><i class="fas fa-briefcase"></i></div>
                <h3>Corporate Classic</h3>
                <p>Clean, ATS-friendly layout. Perfect for finance, law, management.</p>
                <span class="template-badge">180+ uses</span>
            </div>
            <div class="card">
                <div class="template-icon"><i class="fas fa-paint-brush"></i></div>
                <h3>Creative Edge</h3>
                <p>Stand out with subtle colors and modern typography. For design & marketing.</p>
                <span class="template-badge">120+ uses</span>
            </div>
            <div class="card">
                <div class="template-icon"><i class="fas fa-microchip"></i></div>
                <h3>Tech Minimal</h3>
                <p>Skill-focused, one-page. Favored by engineers and IT professionals.</p>
                <span class="template-badge">290+ uses</span>
            </div>
        </div>
    </main>

    <footer class="footer">
        <i class="fas fa-crown"></i> resume builder · RB logo · 2025
    </footer>
</body>
</html>
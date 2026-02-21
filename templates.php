<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RB - Templates | Resume Builder</title>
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

        .filter-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.6rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 40px;
            background: white;
            cursor: pointer;
            font-weight: 500;
            transition: 0.2s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #1e3c72;
            color: white;
            border-color: #1e3c72;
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
            position: relative;
            overflow: hidden;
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

        .popular-tag {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #fbbf24;
            color: #1e293b;
            padding: 0.25rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .new-tag {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #34d399;
            color: #1e293b;
            padding: 0.25rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stats-box {
            text-align: center;
            margin-top: 2.5rem;
            background: #ebf2fe;
            padding: 1.8rem;
            border-radius: 70px;
        }

        .template-count {
            font-size: 1.2rem;
            color: #2563eb;
            font-weight: 600;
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
    <?php
    // PHP initialization
    $currentYear = date('Y');
    $pageTitle = "Resume Templates";
    
    // Template categories for filtering
    $categories = ['All', 'Chronological', 'Functional', 'Creative', 'Technical', 'Executive'];
    
    // Templates data array with additional metadata
    $templates = [
        [
            'icon' => 'fa-file-pdf',
            'title' => 'Harvard style',
            'description' => 'Reverse-chronological, highly professional. Trusted by recruiters.',
            'badge' => 'chronological',
            'category' => 'Chronological',
            'popular' => true,
            'new' => false,
            'uses' => 15420
        ],
        [
            'icon' => 'fa-layer-group',
            'title' => 'Combination',
            'description' => 'Hybrid layout: skills panel + work history. Best for career change.',
            'badge' => 'functional + chrono',
            'category' => 'Functional',
            'popular' => true,
            'new' => false,
            'uses' => 8930
        ],
        [
            'icon' => 'fa-graduation-cap',
            'title' => 'Academic / CV',
            'description' => 'Publications, research, teaching experience. Detailed sections.',
            'badge' => 'publication ready',
            'category' => 'Functional',
            'popular' => false,
            'new' => true,
            'uses' => 5620
        ],
        [
            'icon' => 'fa-chart-pie',
            'title' => 'Infographic',
            'description' => 'Visual timelines, progress bars. Perfect for creative roles.',
            'badge' => 'visual',
            'category' => 'Creative',
            'popular' => true,
            'new' => false,
            'uses' => 12340
        ],
        [
            'icon' => 'fa-user-tie',
            'title' => 'Executive',
            'description' => 'For senior positions: achievements, board memberships, metrics.',
            'badge' => 'leadership',
            'category' => 'Executive',
            'popular' => false,
            'new' => false,
            'uses' => 4320
        ],
        [
            'icon' => 'fa-code',
            'title' => 'Developer portfolio',
            'description' => 'With GitHub integration, tech stack tags, and project highlights.',
            'badge' => 'tech',
            'category' => 'Technical',
            'popular' => true,
            'new' => true,
            'uses' => 8750
        ],
        [
            'icon' => 'fa-briefcase',
            'title' => 'Modern Minimal',
            'description' => 'Clean, minimalist design with focus on achievements and metrics.',
            'badge' => 'modern',
            'category' => 'Creative',
            'popular' => false,
            'new' => true,
            'uses' => 3210
        ],
        [
            'icon' => 'fa-flask',
            'title' => 'Research Scientist',
            'description' => 'Lab experience, publications, grants, and technical skills.',
            'badge' => 'scientific',
            'category' => 'Technical',
            'popular' => false,
            'new' => false,
            'uses' => 2980
        ],
        [
            'icon' => 'fa-paint-brush',
            'title' => 'Creative Portfolio',
            'description' => 'Visual showcase with project galleries and design highlights.',
            'badge' => 'creative',
            'category' => 'Creative',
            'popular' => true,
            'new' => false,
            'uses' => 6780
        ]
    ];

    // Calculate total templates
    $totalTemplates = count($templates);
    $popularTemplates = count(array_filter($templates, function($t) { return $t['popular']; }));
    $newTemplates = count(array_filter($templates, function($t) { return $t['new']; }));

    // Handle template filtering (if filter is applied)
    $selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'All';
    
    // Function to format numbers
    function formatUses($num) {
        if ($num >= 1000) {
            return round($num/1000, 1) . 'k+';
        }
        return $num;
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
                <a href="templates.php" class="active"><i class="fas fa-file-alt"></i> Templates</a>
                <a href="services.php"><i class="fas fa-cog"></i> Services</a>
                <a href="feedback.php"><i class="fas fa-star"></i> Feedback</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <h2 class="section-title">📄 resume templates <span style="color:#2563eb;">(types)</span></h2>
        <div class="section-sub">Choose from a wide variety — classic, modern, skill-based & more.</div>
        
        <!-- Template Statistics -->
        <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <span class="template-count"><i class="fas fa-file"></i> Total: <?php echo $totalTemplates; ?> templates</span>
            <span class="template-count"><i class="fas fa-fire"></i> Popular: <?php echo $popularTemplates; ?> templates</span>
            <span class="template-count"><i class="fas fa-star"></i> New: <?php echo $newTemplates; ?> templates</span>
        </div>

        <!-- Category Filters -->
        <div class="filter-bar">
            <?php foreach ($categories as $category): ?>
                <a href="?category=<?php echo urlencode($category); ?>" 
                   class="filter-btn <?php echo ($selectedCategory == $category) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category); ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <div class="grid-3">
            <?php foreach ($templates as $template): 
                // Apply category filter
                if ($selectedCategory != 'All' && $template['category'] != $selectedCategory) {
                    continue;
                }
            ?>
            <div class="card">
                <?php if ($template['popular']): ?>
                    <span class="popular-tag"><i class="fas fa-fire"></i> Popular</span>
                <?php elseif ($template['new']): ?>
                    <span class="new-tag"><i class="fas fa-star"></i> New</span>
                <?php endif; ?>
                
                <div class="template-icon"><i class="fas <?php echo $template['icon']; ?>"></i></div>
                <h3><?php echo htmlspecialchars($template['title']); ?></h3>
                <p><?php echo htmlspecialchars($template['description']); ?></p>
                <span class="template-badge"><?php echo htmlspecialchars($template['badge']); ?></span>
                
                <!-- Template metadata -->
                <div style="margin-top: 1rem; font-size: 0.9rem; color: #64748b;">
                    <i class="fas fa-users"></i> <?php echo formatUses($template['uses']); ?> uses
                </div>
                
                <!-- Action buttons -->
                <div style="margin-top: 1.2rem; display: flex; gap: 0.5rem;">
                    <a href="preview.php?template=<?php echo urlencode($template['title']); ?>" 
                       style="flex: 1; padding: 0.5rem; border: 2px solid #e2e8f0; border-radius: 30px; text-decoration: none; color: #334155; text-align: center; font-size: 0.9rem;">
                        <i class="fas fa-eye"></i> Preview
                    </a>
                    <a href="use-template.php?template=<?php echo urlencode($template['title']); ?>" 
                       style="flex: 1; padding: 0.5rem; background: #1e3c72; color: white; border-radius: 30px; text-decoration: none; text-align: center; font-size: 0.9rem;">
                        <i class="fas fa-pen"></i> Use
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="stats-box">
            <i class="fas fa-magic" style="color:#2563eb;"></i> 
            <strong><?php echo $totalTemplates; ?>+ total templates</strong> — all customizable with our builder.
            <br>
            <small style="display: block; margin-top: 0.5rem;">Last updated: <?php echo date('F j, Y'); ?></small>
        </div>

        <!-- Pagination if needed -->
        <?php
        // Simple pagination info
        $displayedTemplates = 0;
        foreach ($templates as $template) {
            if ($selectedCategory == 'All' || $template['category'] == $selectedCategory) {
                $displayedTemplates++;
            }
        }
        ?>
        <div style="text-align: center; margin-top: 1rem; color: #64748b;">
            Showing <?php echo $displayedTemplates; ?> of <?php echo $totalTemplates; ?> templates
        </div>
    </main>

    <footer class="footer">
        <i class="fas fa-crown"></i> resume builder · RB logo · <?php echo $currentYear; ?>
    </footer>

    <?php
    // Optional: Add database connection code
    /*
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=resume_builder', 'username', 'password');
        $stmt = $pdo->query('SELECT * FROM templates WHERE active = 1 ORDER BY sort_order');
        $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        // Fall back to static templates
    }
    */
    ?>
</body>
</html>
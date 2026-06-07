<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($company['name']) ?> — <?= htmlspecialchars($company['tagline']) ?>. Solusi teknologi terdepan untuk transformasi digital bisnis Anda.">
    <meta name="keywords" content="software development, cloud solutions, IT consulting, digital transformation, NovaTech">
    <meta name="author" content="<?= htmlspecialchars($company['name']) ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($company['name']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($company['tagline']) ?>">
    <meta property="og:type" content="website">
    
    <title><?= htmlspecialchars($company['name']) ?> — <?= htmlspecialchars($company['tagline']) ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon (text-based) -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='15' fill='%23c9a84c'/><text x='50' y='68' font-size='50' font-family='Arial' font-weight='bold' text-anchor='middle' fill='%230a0f1c'>NT</text></svg>">
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="navbar">
    <div class="container">
        <a href="#home" class="nav-logo">
            <span class="nav-logo-icon"><?= $company['logo'] ?></span>
            <?= htmlspecialchars($company['name']) ?>
        </a>
        
        <div class="nav-links" id="navLinks">
            <?php foreach ($nav_items as $item): ?>
                <a href="<?= $item['href'] ?>"><?= $item['label'] ?></a>
            <?php endforeach; ?>
        </div>
        
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

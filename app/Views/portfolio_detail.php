<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio Showcase – <?= esc($biodata['nama'] ?? 'Projects') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style {csp-style-nonce}>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --bg: #09090b;
            --panel: #141418;
            --accent: #5c6cff;
            --accent-soft: rgba(92, 108, 255, 0.18);
            --text-primary: #f7f7fb;
            --text-secondary: rgba(247, 247, 251, 0.7);
            --border: rgba(255, 255, 255, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: 
                radial-gradient(ellipse 90% 55% at 50% 0%, rgba(92, 108, 255, 0.2) 0%, transparent 55%),
                radial-gradient(ellipse 65% 45% at 10% 100%, rgba(92, 108, 255, 0.12) 0%, transparent 50%),
                radial-gradient(ellipse 65% 45% at 90% 100%, rgba(168, 85, 247, 0.1) 0%, transparent 50%),
                linear-gradient(180deg, #12121a 0%, #0d0d12 35%, #0a0a0f 70%, #060608 100%);
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            padding: 56px 18px 80px;
            animation: fadeIn 0.6s ease-out;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.018) 1px, transparent 0);
            background-size: 22px 22px;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .wrapper {
            max-width: 1140px;
            width: 100%;
            display: grid;
            gap: 28px;
            position: relative;
            z-index: 1;
        }

        header {
            background: linear-gradient(128deg, rgba(92, 108, 255, 0.22), rgba(92, 108, 255, 0.08));
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 42px 48px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(92,108,255,0.08), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        header:hover::before {
            opacity: 1;
        }

        header:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(92, 108, 255, 0.15);
        }

        header nav {
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 18px;
        }

        header nav a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.3s ease;
            position: relative;
        }

        header nav a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        header nav a:hover {
            color: var(--accent);
        }

        header nav a:hover::after {
            width: 100%;
        }

        header h1 {
            margin: 0 0 12px;
            font-size: clamp(2.1rem, 3.2vw, 2.8rem);
            font-weight: 600;
            background: linear-gradient(135deg, #ffffff 0%, rgba(255, 255, 255, 0.85) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        header p {
            margin: 0;
            max-width: 720px;
            line-height: 1.7;
            color: var(--text-secondary);
        }

        .section {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 26px;
            padding: 34px 38px;
            display: grid;
            gap: 24px;
            opacity: 0;
            animation: slideUp 0.6s ease-out forwards;
            animation-delay: calc(var(--delay, 0) * 0.1s);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .section:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: clamp(0.9rem, 1.2vw, 1.05rem);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(180deg, var(--accent), rgba(92, 108, 255, 0.5));
            border-radius: 2px;
        }

        .portfolio-grid {
            display: grid;
            gap: 22px;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .portfolio-card {
            display: grid;
            gap: 12px;
            padding: 24px 26px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
        }

        .portfolio-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(92, 108, 255, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .portfolio-card:hover::after {
            opacity: 1;
        }

        .portfolio-card:hover,
        .portfolio-card:focus {
            transform: translateY(-4px);
            border-color: rgba(92, 108, 255, 0.35);
            background: rgba(92, 108, 255, 0.12);
            box-shadow: 0 12px 32px rgba(92, 108, 255, 0.25);
        }

        .portfolio-card h3,
        .portfolio-card p,
        .portfolio-card .link-label {
            position: relative;
            z-index: 1;
        }

        .portfolio-card h3 {
            margin: 0;
            font-size: clamp(1.1rem, 1.5vw, 1.2rem);
            font-weight: 600;
        }

        .portfolio-card p {
            margin: 0;
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .entry-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: rgba(92, 108, 255, 0.12);
            font-size: 1.4rem;
        }

        .link-label {
            color: var(--accent);
            font-weight: 600;
            letter-spacing: 0.04em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s ease;
        }

        .portfolio-card:hover .link-label {
            gap: 12px;
        }

        .link-label::after {
            content: '→';
            transition: transform 0.3s ease;
        }

        .portfolio-card:hover .link-label::after {
            transform: translateX(4px);
        }

        .link-collection {
            display: grid;
            gap: 12px;
        }

        .resource-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.04);
            text-decoration: none;
            color: inherit;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .resource-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(92, 108, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .resource-link:hover::before {
            left: 100%;
        }

        .resource-link:hover,
        .resource-link:focus {
            transform: translateY(-2px);
            border-color: rgba(92, 108, 255, 0.35);
            background: rgba(92, 108, 255, 0.12);
            box-shadow: 0 4px 16px rgba(92, 108, 255, 0.2);
        }

        @media (max-width: 1024px) {
            .portfolio-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 780px) {
            body {
                padding: 40px 12px 60px;
            }

            header {
                padding: 32px 28px;
            }

            .section {
                padding: 28px 24px;
            }

            .portfolio-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 32px 12px 48px;
            }

            header, .section {
                padding: 24px 20px;
                border-radius: 20px;
            }

            .wrapper {
                gap: 20px;
            }

            .portfolio-card {
                padding: 20px;
            }
        }

        @media (max-width: 380px) {
            header, .section {
                padding: 20px 16px;
            }

            .portfolio-card {
                padding: 18px;
            }
        }

        /* Reduced motion for accessibility */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <header>
        <nav>
            <a href="/">Beranda</a>
            <span>/</span>
            <a href="/resume">Resume</a>
            <span>/</span>
            <span>Portfolio</span>
        </nav>
        <h1><?= esc($biodata['portfolio_heading'] ?? 'Portofolio Pilihan') ?></h1>
        <?php if (!empty($biodata['portfolio_subheading'])) : ?>
            <p><?= esc($biodata['portfolio_subheading']) ?></p>
        <?php endif; ?>
    </header>

    <?php if (!empty($projectWorks)) : ?>
        <section class="section">
            <div class="section-title">Proyek Unggulan</div>
            <div class="portfolio-grid">
                <?php foreach ($projectWorks as $project) : ?>
                    <?php
                        $projectUrl = $project['url'] ?? '#';
                        if (!empty($projectUrl) && $projectUrl !== '#' && is_string($projectUrl)) {
                            // Jika URL tidak memiliki protokol dan bukan relative path, tambahkan https://
                            if (!preg_match('/^https?:\/\//', $projectUrl) && !preg_match('/^\//', $projectUrl)) {
                                $projectUrl = 'https://' . ltrim($projectUrl, '/');
                            }
                        }
                        $isExternal = is_string($projectUrl) && preg_match('/^https?:\/\//', $projectUrl);
                        $linkAttrs = $isExternal ? ' target="_blank" rel="noopener"' : '';
                    ?>
                    <a class="portfolio-card" href="<?= esc($projectUrl) ?>"<?= $linkAttrs ?>>
                        <?php if (!empty($project['ikon'])) : ?>
                            <span class="entry-icon"><?= esc($project['ikon'], 'raw') ?></span>
                        <?php endif; ?>
                        <h3><?= esc($project['judul'] ?? 'Proyek') ?></h3>
                        <?php if (!empty($project['ringkasan'])) : ?>
                            <p><?= esc($project['ringkasan']) ?></p>
                        <?php endif; ?>
                        <?php if (!$isExternal) : ?>
                            <span class="link-label">Lihat Detail</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($externalLinks)) : ?>
        <section class="section">
            <div class="section-title">Sumber & Publikasi</div>
            <div class="link-collection">
                <?php foreach ($externalLinks as $item) : ?>
                    <?php
                        $linkUrl = $item['url'] ?? '#';
                        $finalUrl = $linkUrl === '#' ? '/' : $linkUrl;
                    ?>
                    <a class="resource-link" href="<?= esc($finalUrl) ?>" target="_blank" rel="noopener">
                        <?php if (!empty($item['ikon'])) : ?>
                            <span class="entry-icon" style="width: 40px; height: 40px;"><?= esc($item['ikon'], 'raw') ?></span>
                        <?php endif; ?>
                        <div>
                            <div style="font-weight:600;"><?= esc($item['judul'] ?? 'Sumber') ?></div>
                            <?php if (!empty($item['ringkasan'])) : ?>
                                <div style="color: var(--text-secondary);"><?= esc($item['ringkasan']) ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="section">
        <div class="section-title">Jelajahi Lagi</div>
        <div class="link-collection">
            <a class="resource-link" href="/resume">
                <span class="entry-icon" style="width: 40px; height: 40px;">🏠</span>
                <div>
                    <div style="font-weight:600;">Kembali ke Resume</div>
                    <div style="color: var(--text-secondary);">Lihat ringkasan lengkap</div>
                </div>
            </a>
            <a class="resource-link" href="/resume/experience">
                <span class="entry-icon" style="width: 40px; height: 40px;">💼</span>
                <div>
                    <div style="font-weight:600;">Lihat Pengalaman</div>
                    <div style="color: var(--text-secondary);">Timeline karier terbaru</div>
                </div>
            </a>
            <a class="resource-link" href="/resume/education">
                <span class="entry-icon" style="width: 40px; height: 40px;">🎓</span>
                <div>
                    <div style="font-weight:600;">Lihat Pendidikan</div>
                    <div style="color: var(--text-secondary);">Riwayat akademik lengkap</div>
                </div>
            </a>
        </div>
    </section>
</div>
<script {csp-script-nonce}>
    document.addEventListener('DOMContentLoaded', function() {
        // Set animation delay for each section
        const sections = document.querySelectorAll('.section');
        sections.forEach((section, index) => {
            section.style.setProperty('--delay', index);
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });

        // Stagger animation for portfolio cards
        const portfolioCards = document.querySelectorAll('.portfolio-card');
        const cardObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    cardObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        portfolioCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            cardObserver.observe(card);
        });

        // Stagger animation for resource links
        const resourceLinks = document.querySelectorAll('.resource-link');
        const linkObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 80);
                    linkObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        resourceLinks.forEach(link => {
            link.style.opacity = '0';
            link.style.transform = 'translateY(10px)';
            link.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            linkObserver.observe(link);
        });
    });
</script>
</body>
</html>


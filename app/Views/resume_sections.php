<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV Fauzan Yaafi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style {csp-style-nonce}>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --bg: #0c0c0c;
            --panel: #131313;
            --card: #191919;
            --accent: #5c6cff;
            --accent-soft: rgba(92, 108, 255, 0.15);
            --text-primary: #f5f6f8;
            --text-secondary: rgba(245, 246, 248, 0.68);
            --border: rgba(255, 255, 255, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: 
                radial-gradient(ellipse 100% 60% at 50% 0%, rgba(92, 108, 255, 0.18) 0%, transparent 60%),
                radial-gradient(ellipse 70% 50% at 0% 100%, rgba(92, 108, 255, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse 70% 50% at 100% 100%, rgba(139, 92, 246, 0.08) 0%, transparent 50%),
                linear-gradient(180deg, #0f0f14 0%, #0a0a0f 30%, #08080b 60%, #050506 100%);
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            padding: 48px 16px 72px;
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
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.02) 1px, transparent 0);
            background-size: 24px 24px;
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

        .layout {
            max-width: 1140px;
            width: 100%;
            display: grid;
            gap: 28px;
            position: relative;
            z-index: 1;
        }

        header {
            background: linear-gradient(135deg, rgba(92,108,255,0.16), rgba(92,108,255,0.05));
            border-radius: 28px;
            padding: 40px 48px;
            border: 1px solid var(--border);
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

        header h1 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 3vw, 2.6rem);
            background: linear-gradient(135deg, #ffffff 0%, rgba(255, 255, 255, 0.85) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        header p {
            margin: 0;
            color: var(--text-secondary);
            max-width: 680px;
            line-height: 1.7;
            font-size: clamp(0.95rem, 1.5vw, 1.05rem);
        }

        .section {
            background: var(--card);
            border-radius: 26px;
            border: 1px solid var(--border);
            padding: 32px 36px;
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
            letter-spacing: 0.14em;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 24px;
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

        .timeline {
            display: grid;
            gap: 22px;
        }

        .timeline-item {
            display: grid;
            gap: 10px;
            padding: 22px 24px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--accent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(92, 108, 255, 0.2);
            box-shadow: 0 4px 20px rgba(92, 108, 255, 0.1);
        }

        .timeline-item:hover::before {
            opacity: 1;
        }

        .timeline-item strong {
            font-size: clamp(1.1rem, 1.5vw, 1.2rem);
            font-weight: 600;
        }

        .timeline-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 16px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .tag {
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: clamp(0.75rem, 1vw, 0.85rem);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .timeline-item:hover .tag {
            background: rgba(92, 108, 255, 0.25);
            transform: scale(1.05);
        }

        .description {
            color: var(--text-secondary);
            line-height: 1.65;
            margin: 0;
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .skill-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px 22px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .skill-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(92, 108, 255, 0.3);
            box-shadow: 0 8px 24px rgba(92, 108, 255, 0.15);
        }

        .skill-card h3 {
            margin: 0 0 12px;
            font-size: clamp(1rem, 1.2vw, 1.05rem);
            font-weight: 600;
        }

        .skill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skill-chip {
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-primary);
            font-weight: 500;
            letter-spacing: 0.03em;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            font-size: clamp(0.85rem, 1vw, 0.9rem);
        }

        .skill-chip:hover {
            transform: translateY(-2px) scale(1.05);
            background: rgba(92, 108, 255, 0.2);
            box-shadow: 0 4px 12px rgba(92, 108, 255, 0.2);
        }

        .skill-chip .skill-icon-img {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .skill-chip:hover .skill-icon-img {
            transform: scale(1.1) rotate(5deg);
        }

        .education-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .education-grid a {
            text-decoration: none;
            color: inherit;
        }

        .education-entry {
            display: block;
            padding: 22px 24px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .education-entry::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(92, 108, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .education-entry:hover::before {
            left: 100%;
        }

        .education-entry:hover,
        .education-entry:focus {
            transform: translateY(-4px);
            border-color: rgba(92, 108, 255, 0.4);
            background: rgba(92, 108, 255, 0.12);
            box-shadow: 0 8px 24px rgba(92, 108, 255, 0.2);
        }

        .education-entry h3 {
            margin: 0;
            font-size: clamp(1.1rem, 1.5vw, 1.2rem);
            font-weight: 600;
        }

        .education-entry p {
            margin: 6px 0;
            color: var(--text-secondary);
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .education-entry .period {
            margin-top: 12px;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .portfolio-grid a {
            text-decoration: none;
            color: inherit;
        }

        .portfolio-item {
            display: grid;
            gap: 12px;
            padding: 22px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            background: rgba(38, 40, 60, 0.35);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .portfolio-item::after {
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

        .portfolio-item:hover::after {
            opacity: 1;
        }

        .portfolio-item:hover,
        .portfolio-item:focus {
            transform: translateY(-5px);
            border-color: rgba(92, 108, 255, 0.4);
            background: rgba(38, 40, 60, 0.55);
            box-shadow: 0 12px 32px rgba(92, 108, 255, 0.25);
        }

        .portfolio-item h3 {
            margin: 0;
            font-size: clamp(1rem, 1.3vw, 1.1rem);
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .portfolio-item p {
            margin: 0;
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: clamp(0.9rem, 1.2vw, 1rem);
            position: relative;
            z-index: 1;
        }

        .portfolio-item span.link-label {
            color: var(--accent);
            font-weight: 600;
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s ease;
        }

        .portfolio-item:hover span.link-label {
            gap: 12px;
        }

        .portfolio-item span.link-label::after {
            content: '→';
            transition: transform 0.3s ease;
        }

        .portfolio-item:hover span.link-label::after {
            transform: translateX(4px);
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        nav.breadcrumb {
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: clamp(0.85rem, 1.2vw, 0.95rem);
            color: var(--text-secondary);
            margin: 0;
        }

        nav.breadcrumb a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.3s ease;
            position: relative;
        }

        nav.breadcrumb a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        nav.breadcrumb a:hover {
            color: var(--accent);
        }

        nav.breadcrumb a:hover::after {
            width: 100%;
        }

        a.github-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 16px;
            background: rgba(92, 108, 255, 0.12);
            color: var(--accent);
            border: 1px solid rgba(92, 108, 255, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        a.github-link::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(92, 108, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.3s ease, height 0.3s ease;
        }

        a.github-link:hover::before {
            width: 100%;
            height: 100%;
        }

        a.github-link:hover,
        a.github-link:focus {
            transform: translateY(-2px) scale(1.05);
            background: rgba(92, 108, 255, 0.2);
            border-color: rgba(92, 108, 255, 0.45);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(92, 108, 255, 0.3);
        }

        a.github-link svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        a.github-link:hover svg {
            transform: rotate(360deg);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .layout {
                gap: 24px;
            }

            .skills-grid,
            .education-grid,
            .portfolio-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 32px 12px 48px;
            }

            .layout {
                gap: 20px;
            }

            header {
                padding: 32px 28px;
            }

            .section {
                padding: 28px 24px;
            }

            .skills-grid,
            .education-grid,
            .portfolio-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .timeline-item {
                padding: 20px;
            }
        }

        @media (max-width: 540px) {
            body {
                padding: 24px 12px 40px;
            }

            header, .section {
                padding: 24px 20px;
                border-radius: 20px;
            }

            .header-top {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .timeline-item {
                padding: 18px;
            }

            .timeline-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .skill-card {
                padding: 18px;
            }

            .portfolio-item,
            .education-entry {
                padding: 18px;
            }
        }

        @media (max-width: 380px) {
            header, .section {
                padding: 20px 16px;
            }

            .timeline-item,
            .skill-card,
            .portfolio-item,
            .education-entry {
                padding: 16px;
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
<div class="layout">
    <header>
        <div class="header-top">
            <nav class="breadcrumb">
                <a href="/">Beranda</a>
                <span>/</span>
                <span>Detail Resume</span>
            </nav>
            <a class="github-link" href="https://github.com/Flexx1678" target="_blank" rel="noopener" aria-label="GitHub">
                <svg viewBox="0 0 24 24" role="img" aria-hidden="true">
                    <path d="M12 .5a11.42 11.42 0 0 0-3.61 22.27c.57.11.78-.24.78-.55 0-.27-.01-.97-.01-1.9-2.9.63-3.51-1.4-3.51-1.4-.52-1.32-1.27-1.68-1.27-1.68-1.04-.72.08-.7.08-.7 1.15.08 1.75 1.18 1.75 1.18 1.02 1.74 2.68 1.24 3.33.95.1-.75.4-1.24.72-1.52-2.32-.27-4.77-1.16-4.77-5.17 0-1.14.4-2.08 1.06-2.82-.11-.27-.46-1.37.1-2.85 0 0 .87-.28 2.85 1.08a9.82 9.82 0 0 1 5.18 0c1.97-1.36 2.84-1.08 2.84-1.08.57 1.48.22 2.58.11 2.85.66.74 1.06 1.68 1.06 2.82 0 4.02-2.46 4.89-4.8 5.16.41.35.77 1.05.77 2.12 0 1.53-.01 2.76-.01 3.14 0 .3.2.66.79.55A11.42 11.42 0 0 0 12 .5Z"></path>
                </svg>
            </a>
        </div>
        <h1><?= esc($biodata['resume_heading'] ?? 'Ringkasan Profesional') ?></h1>
        <?php if (!empty($biodata['resume_subheading'])) : ?>
            <p><?= esc($biodata['resume_subheading']) ?></p>
        <?php endif; ?>
    </header>

    <?php if (!empty($educationTimeline)) : ?>
        <section class="section">
            <div class="section-title">Riwayat Pendidikan</div>
            <div class="timeline">
                <?php foreach ($educationTimeline as $education) : ?>
                    <?php
                        $titleParts = array_filter([$education['jenjang'] ?? '', $education['jurusan'] ?? '']);
                        $primary = $titleParts ? implode(' – ', $titleParts) : ($education['jenjang'] ?? '');
                        $secondary = $education['institusi'] ?? $education['lokasi'] ?? '';
                    ?>
                    <div class="timeline-item">
                        <div class="timeline-meta">
                            <strong><?= esc($primary) ?></strong>
                            <?php if (!empty($secondary)) : ?>
                                <span><?= esc($secondary) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($education['period'])) : ?>
                                <span class="tag"><?= esc($education['period']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($education['deskripsi'])) : ?>
                            <p class="description"><?= esc($education['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($experiences)) : ?>
        <section class="section">
            <div class="section-title">Riwayat Pengalaman</div>
            <div class="timeline">
                <?php foreach ($experiences as $experience) : ?>
                    <?php
                        $titleParts = array_filter([$experience['judul'] ?? '', $experience['peran'] ?? '']);
                        $primary = $titleParts ? implode(' – ', $titleParts) : ($experience['judul'] ?? '');
                        $secondary = $experience['perusahaan'] ?? $experience['lokasi'] ?? '';
                    ?>
                    <div class="timeline-item">
                        <div class="timeline-meta">
                            <strong><?= esc($primary) ?></strong>
                            <?php if (!empty($secondary)) : ?>
                                <span><?= esc($secondary) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($experience['period'])) : ?>
                                <span class="tag"><?= esc($experience['period']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($experience['deskripsi'])) : ?>
                            <p class="description"><?= esc($experience['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($skillGroups)) : ?>
        <section class="section">
            <div class="section-title">Keahlian</div>
            <div class="skills-grid">
                <?php foreach ($skillGroups as $group) : ?>
                    <div class="skill-card">
                        <h3><?= esc($group['name'] ?? '') ?></h3>
                        <?php if (!empty($group['skills'])) : ?>
                            <div class="skill-list">
                                <?php foreach ($group['skills'] as $skill) : ?>
                                    <span class="skill-chip">
                                        <?php if (!empty($skill['ikon'])) : ?>
                                            <?php if (preg_match('#^https?://#i', $skill['ikon'])) : ?>
                                                <img class="skill-icon-img" src="<?= esc($skill['ikon']) ?>" alt="<?= esc($skill['nama'] ?? 'Skill icon') ?>">
                                            <?php else : ?>
                                                <span><?= esc($skill['ikon'], 'raw') ?></span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?= esc($skill['nama'] ?? $skill['name'] ?? '') ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($portfolioProjects)) : ?>
        <section class="section">
            <div class="section-title">Portofolio Pilihan</div>
            <div class="portfolio-grid">
                <?php foreach ($portfolioProjects as $project) : ?>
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
                    <a class="portfolio-item" href="<?= esc($projectUrl) ?>"<?= $linkAttrs ?>>
                        <h3><?= esc($project['judul'] ?? '') ?></h3>
                        <?php if (!empty($project['ringkasan'])) : ?>
                            <p><?= esc($project['ringkasan']) ?></p>
                        <?php endif; ?>
                        <span class="link-label">Lihat Detail</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<script {csp-script-nonce}>
    // Set animation delay for each section
    document.addEventListener('DOMContentLoaded', function() {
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

        // Add parallax effect to header on scroll
        let lastScroll = 0;
        const header = document.querySelector('header');
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                header.style.transform = 'translateY(0)';
            } else {
                header.style.transform = `translateY(${Math.min(currentScroll * 0.1, 20)}px)`;
            }
            
            lastScroll = currentScroll;
        }, { passive: true });

        // Add smooth reveal animation for timeline items
        const timelineItems = document.querySelectorAll('.timeline-item');
        const timelineObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateX(0)';
                    }, index * 100);
                    timelineObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        timelineItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            timelineObserver.observe(item);
        });

        // Add stagger animation for skill cards
        const skillCards = document.querySelectorAll('.skill-card');
        const skillObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 80);
                    skillObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        skillCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            skillObserver.observe(card);
        });

        // Add stagger animation for portfolio items
        const portfolioItems = document.querySelectorAll('.portfolio-item, .education-entry');
        const portfolioObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    portfolioObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        portfolioItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            portfolioObserver.observe(item);
        });
    });
</script>
</body>
</html>


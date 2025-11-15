<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Education Journey – Sunil Kumar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style {csp-style-nonce}>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --bg: #08080a;
            --card: #141418;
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
                radial-gradient(ellipse 85% 50% at 50% 0%, rgba(92, 108, 255, 0.16) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 15% 100%, rgba(92, 108, 255, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 85% 100%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
                linear-gradient(180deg, #0f0f16 0%, #0b0b10 30%, #08080a 65%, #050506 100%);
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
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.016) 1px, transparent 0);
            background-size: 20px 20px;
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
            max-width: 1100px;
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
            font-size: clamp(0.85rem, 1.2vw, 0.95rem);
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
            background: var(--card);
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

        .education-timeline {
            position: relative;
            display: grid;
            gap: 26px;
        }

        .education-timeline::before {
            content: '';
            position: absolute;
            left: 12px;
            top: 6px;
            bottom: 12px;
            width: 2px;
            background: rgba(255, 255, 255, 0.12);
        }

        .education-item {
            display: grid;
            gap: 12px;
            padding-left: 44px;
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .education-item::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 6px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 0 6px rgba(92, 108, 255, 0.2);
            transition: all 0.3s ease;
        }

        .education-item:hover {
            transform: translateX(4px);
        }

        .education-item:hover::before {
            box-shadow: 0 0 0 8px rgba(92, 108, 255, 0.3);
            transform: scale(1.2);
        }

        .education-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 18px;
            align-items: center;
        }

        .education-meta h2 {
            margin: 0;
            font-size: clamp(1.2rem, 1.5vw, 1.35rem);
            font-weight: 600;
        }

        .education-meta span {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .badge {
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: clamp(0.75rem, 1vw, 0.85rem);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .education-item:hover .badge {
            background: rgba(92, 108, 255, 0.25);
            transform: scale(1.05);
        }

        .education-item p {
            margin: 0;
            color: var(--text-secondary);
            line-height: 1.65;
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .highlight-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.02);
            border-radius: 22px;
            padding: 24px 28px;
            display: grid;
            gap: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .highlight-card:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(92, 108, 255, 0.2);
            box-shadow: 0 8px 24px rgba(92, 108, 255, 0.15);
        }

        .highlight-card h3 {
            margin: 0;
            font-size: clamp(1rem, 1.3vw, 1.1rem);
            font-weight: 600;
        }

        .highlight-list {
            display: grid;
            gap: 10px;
        }

        .highlight-list li {
            list-style: none;
            padding-left: 0;
            color: var(--text-secondary);
        }

        .cta-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .cta-bar a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: clamp(0.9rem, 1.2vw, 1rem);
        }

        .cta-primary {
            background: var(--accent);
            color: #0a0a12;
        }

        .cta-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(92, 108, 255, 0.4);
        }

        .cta-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
        }

        .cta-secondary:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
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

            .education-timeline::before {
                left: 10px;
            }

            .education-item {
                padding-left: 36px;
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

            .education-item {
                padding-left: 32px;
            }

            .education-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .cta-bar {
                flex-direction: column;
            }

            .cta-bar a {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            header, .section {
                padding: 20px 16px;
            }

            .education-item {
                padding-left: 28px;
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
            <span>Education</span>
        </nav>
        <h1><?= esc($biodata['education_heading'] ?? 'Evolusi Pendidikan') ?></h1>
        <?php if (!empty($biodata['education_subheading'])) : ?>
            <p><?= esc($biodata['education_subheading']) ?></p>
        <?php endif; ?>
    </header>

    <?php if (!empty($educationTimeline)) : ?>
        <section class="section">
            <div class="section-title">Timeline Pendidikan</div>
            <div class="education-timeline">
                <?php foreach ($educationTimeline as $education) : ?>
                    <?php
                        $titleParts = array_filter([$education['jenjang'] ?? '', $education['jurusan'] ?? '']);
                        $primary = $titleParts ? implode(' – ', $titleParts) : ($education['jenjang'] ?? '');
                        $secondary = $education['institusi'] ?? $education['lokasi'] ?? '';
                    ?>
                    <div class="education-item">
                        <div class="education-meta">
                            <h2><?= esc($primary) ?></h2>
                            <?php if (!empty($secondary)) : ?>
                                <span><?= esc($secondary) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($education['period'])) : ?>
                                <span class="badge"><?= esc($education['period']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($education['deskripsi'])) : ?>
                            <p><?= esc($education['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($highlightGroups)) : ?>
        <section class="section">
            <div class="section-title">Sorotan Kompetensi</div>
            <?php foreach ($highlightGroups as $group) : ?>
                <div class="highlight-card">
                    <h3><?= esc($group['title'] ?? '') ?></h3>
                    <?php if (!empty($group['items'])) : ?>
                        <ul class="highlight-list">
                            <?php foreach ($group['items'] as $item) : ?>
                                <li><?= esc(is_array($item) ? ($item['content'] ?? '') : $item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="section cta-bar">
        <a class="cta-primary" href="/resume">Kembali ke Resume</a>
        <a class="cta-secondary" href="/resume#portfolio">Lihat Portofolio</a>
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

        // Stagger animation for education items
        const educationItems = document.querySelectorAll('.education-item');
        const itemObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateX(0)';
                    }, index * 100);
                    itemObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        educationItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            itemObserver.observe(item);
        });

        // Stagger animation for highlight cards
        const highlightCards = document.querySelectorAll('.highlight-card');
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

        highlightCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            cardObserver.observe(card);
        });
    });
</script>
</body>
</html>


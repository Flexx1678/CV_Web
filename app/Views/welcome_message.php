<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV Fauzan Yaafi</title>
    <meta name="description" content="Sunil Kumar resume layout">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <style {csp-style-nonce}>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --bg: #0f0f0f;
            --bg-alt: #131313;
            --card: #1a1a1a;
            --card-muted: #151515;
            --text-primary: #f5f5f5;
            --text-secondary: #a2a2a2;
            --chip-bg: #232323;
            --chip-border: rgba(255, 255, 255, 0.08);
            --divider: rgba(255, 255, 255, 0.05);
            --accent: #5c6cff;
            --accent-2: #f97316;
            font-size: 16px;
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
                radial-gradient(ellipse 80% 50% at 50% 0%, rgba(92, 108, 255, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 20% 100%, rgba(92, 108, 255, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 100%, rgba(249, 115, 22, 0.06) 0%, transparent 50%),
                linear-gradient(180deg, #0a0a0f 0%, #0d0d14 25%, #0f0f15 50%, #0a0a0f 75%, #050505 100%);
            background-attachment: fixed;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            padding: 48px 16px;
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
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.015) 1px, transparent 0);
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

        .resume {
            max-width: 1080px;
            width: 100%;
            display: grid;
            gap: 24px;
            position: relative;
            z-index: 1;
        }

        .card {
            background: var(--card);
            border-radius: 24px;
            padding: 28px 32px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            opacity: 0;
            animation: slideUp 0.6s ease-out forwards;
            animation-delay: calc(var(--delay, 0) * 0.1s);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.4);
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

        .card-muted {
            background: var(--card-muted);
        }

        .top-grid {
            display: grid;
            grid-template-columns: minmax(0, 320px) minmax(0, 1fr);
            gap: 24px;
        }

        .photo-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px 36px;
        }

        .avatar {
            width: 180px;
            height: 180px;
            border-radius: 40px;
            background: linear-gradient(140deg, #272727 0%, #1a1a1a 60%, #101010 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 72px;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(92, 108, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: transform 0.6s ease;
        }

        .photo-card:hover .avatar {
            transform: scale(1.05);
            box-shadow: 0 12px 40px rgba(92, 108, 255, 0.3);
        }

        .photo-card:hover .avatar::before {
            transform: rotate(45deg) translate(100%, 100%);
        }

        .role-tag {
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(92, 108, 255, 0.12);
            border: 1px solid rgba(92, 108, 255, 0.25);
            color: var(--accent);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .intro-card h1 {
            font-size: clamp(1.9rem, 2.8vw, 2.6rem);
            font-weight: 600;
            margin: 0 0 18px;
            background: linear-gradient(135deg, #ffffff 0%, rgba(255, 255, 255, 0.85) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .intro-card p {
            margin: 0;
            color: var(--text-secondary);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .social-links {
            margin-top: 24px;
            display: inline-flex;
            gap: 12px;
            align-items: center;
        }

        .social-link {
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

        .social-link::before {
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

        .social-link:hover::before {
            width: 100%;
            height: 100%;
        }

        .social-link:hover,
        .social-link:focus {
            transform: translateY(-2px) scale(1.05);
            background: rgba(92, 108, 255, 0.2);
            border-color: rgba(92, 108, 255, 0.45);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(92, 108, 255, 0.3);
        }

        .social-link svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .social-link:hover svg {
            transform: rotate(360deg);
        }

        .section-title {
            font-size: clamp(0.95rem, 1.2vw, 1.1rem);
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.76);
            margin-bottom: 18px;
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

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            border-radius: 40px;
            background: var(--chip-bg);
            border: 1px solid var(--chip-border);
            color: var(--text-primary);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: clamp(0.85rem, 1vw, 0.95rem);
        }

        .chip:hover,
        .chip:focus {
            transform: translateY(-2px) scale(1.05);
            border-color: rgba(92, 108, 255, 0.4);
            background: rgba(92, 108, 255, 0.12);
            box-shadow: 0 4px 12px rgba(92, 108, 255, 0.2);
        }

        .chip span {
            font-size: 1.15rem;
        }

        .skills-grid,
        .education-grid,
        .experience-card-grid,
        .portfolio-card-grid,
        .details-bar {
            display: grid;
            gap: 16px;
        }

        .skills-grid {
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }

        .skill-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skill-badge {
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.05);
            font-weight: 500;
            letter-spacing: 0.03em;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            font-size: clamp(0.85rem, 1vw, 0.9rem);
        }

        .skill-badge:hover {
            transform: translateY(-2px) scale(1.05);
            background: rgba(92, 108, 255, 0.2);
            box-shadow: 0 4px 12px rgba(92, 108, 255, 0.2);
        }

        .skill-icon-img {
            transition: transform 0.3s ease;
        }

        .skill-badge:hover .skill-icon-img {
            transform: scale(1.1) rotate(5deg);
        }

        .skill-icon-img {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .education-grid,
        .experience-card-grid,
        .portfolio-card-grid {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .education-entry,
        .experience-entry,
        .portfolio-entry {
            text-decoration: none;
            color: inherit;
            display: block;
            padding: 18px 20px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .education-entry::before,
        .experience-entry::before,
        .portfolio-entry::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(92, 108, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .education-entry:hover::before,
        .experience-entry:hover::before,
        .portfolio-entry:hover::before {
            left: 100%;
        }

        .education-entry:hover,
        .education-entry:focus,
        .experience-entry:hover,
        .experience-entry:focus,
        .portfolio-entry:hover,
        .portfolio-entry:focus {
            transform: translateY(-4px);
            border-color: rgba(92, 108, 255, 0.35);
            background: rgba(92, 108, 255, 0.12);
            box-shadow: 0 8px 24px rgba(92, 108, 255, 0.2);
        }

        .education-card h3 {
            margin: 0;
            font-size: 1.2rem;
        }

        .education-card p {
            margin: 6px 0;
            color: var(--text-secondary);
        }

        .period {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.06);
            padding: 6px 14px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            margin-top: 12px;
        }

        .entry-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 1.3rem;
            margin-bottom: 12px;
        }

        .link-label {
            display: inline-block;
            margin-top: 12px;
            font-weight: 600;
            color: var(--accent);
            letter-spacing: 0.04em;
        }

        .details-bar {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            padding: 22px 26px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .detail {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: var(--text-secondary);
            min-width: 0;
        }

        .detail > div {
            min-width: 0;
            flex: 1;
        }

        .detail strong {
            color: var(--text-primary);
            font-weight: 600;
            word-break: break-word;
            overflow-wrap: break-word;
            display: block;
        }

        .detail strong a {
            word-break: break-all;
            overflow-wrap: anywhere;
        }

        .detail span.icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: rgba(92, 108, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        @media (max-width: 1024px) {
            .resume {
                gap: 20px;
            }

            .skills-grid,
            .education-grid,
            .experience-card-grid,
            .portfolio-card-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 960px) {
            body {
                padding: 32px 12px;
            }

            .top-grid,
            .experience-grid {
                grid-template-columns: 1fr;
            }

            .photo-card {
                flex-direction: row;
                justify-content: flex-start;
                gap: 24px;
            }

            .avatar {
                width: 140px;
                height: 140px;
                font-size: 56px;
            }

            .details-bar {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 24px 12px;
            }

            .card {
                padding: 24px 20px;
                border-radius: 20px;
            }

            .details-bar {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .photo-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 32px 20px;
            }

            .avatar {
                width: 120px;
                height: 120px;
                border-radius: 32px;
                font-size: 48px;
            }

            .skills-grid,
            .education-grid,
            .experience-card-grid,
            .portfolio-card-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        @media (max-width: 380px) {
            .card {
                padding: 20px 16px;
            }

            .avatar {
                width: 100px;
                height: 100px;
                font-size: 40px;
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
<div class="resume">
    <header class="top-grid">
        <div class="card photo-card">
            <div class="avatar"><?= esc($biodata['avatar_initials'] ?? 'SK') ?></div>
            <?php if (!empty($biodata['role_tag'])) : ?>
                <div class="role-tag"><?= esc($biodata['role_tag']) ?></div>
            <?php endif; ?>
        </div>
        <div class="card intro-card">
            <h1><?= esc($biodata['intro_title'] ?? ($biodata['nama'] ?? '')) ?></h1>
            <?php if (!empty($biodata['intro_description'])) : ?>
                <p><?= esc($biodata['intro_description']) ?></p>
            <?php endif; ?>
            <div class="social-links">
                <a class="social-link" href="https://github.com/Flexx1678" target="_blank" rel="noopener" aria-label="GitHub">
                    <svg viewBox="0 0 24 24" role="img" aria-hidden="true">
                        <path d="M12 .5a11.42 11.42 0 0 0-3.61 22.27c.57.11.78-.24.78-.55 0-.27-.01-.97-.01-1.9-2.9.63-3.51-1.4-3.51-1.4-.52-1.32-1.27-1.68-1.27-1.68-1.04-.72.08-.7.08-.7 1.15.08 1.75 1.18 1.75 1.18 1.02 1.74 2.68 1.24 3.33.95.1-.75.4-1.24.72-1.52-2.32-.27-4.77-1.16-4.77-5.17 0-1.14.4-2.08 1.06-2.82-.11-.27-.46-1.37.1-2.85 0 0 .87-.28 2.85 1.08a9.82 9.82 0 0 1 5.18 0c1.97-1.36 2.84-1.08 2.84-1.08.57 1.48.22 2.58.11 2.85.66.74 1.06 1.68 1.06 2.82 0 4.02-2.46 4.89-4.8 5.16.41.35.77 1.05.77 2.12 0 1.53-.01 2.76-.01 3.14 0 .3.2.66.79.55A11.42 11.42 0 0 0 12 .5Z"></path>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <section class="card card-muted">
        <div class="section-title">Interests</div>
        <?php if (!empty($interests)) : ?>
            <div class="chips">
                <?php foreach ($interests as $interest) : ?>
                    <?php
                        $interestUrl = $interest['url'] ?? null;
                        if (!empty($interestUrl) && is_string($interestUrl)) {
                            // Jika URL tidak memiliki protokol, tambahkan https://
                            if (!preg_match('/^https?:\/\//', $interestUrl)) {
                                $interestUrl = 'https://' . ltrim($interestUrl, '/');
                            }
                            $isExternal = preg_match('/^https?:\/\//', $interestUrl);
                            $linkAttrs = $isExternal ? ' target="_blank" rel="noopener"' : '';
                            $tagName = 'a';
                            $tagAttrs = ' href="' . esc($interestUrl) . '"' . $linkAttrs;
                        } else {
                            $tagName = 'span';
                            $tagAttrs = '';
                        }
                    ?>
                    <<?= $tagName ?> class="chip"<?= $tagAttrs ?>>
                        <?php if (!empty($interest['icon'])) : ?>
                            <span><?= esc($interest['icon'], 'raw') ?></span>
                        <?php endif; ?>
                        <?= esc($interest['name'] ?? '') ?>
                    </<?= $tagName ?>>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if (!empty($featuredExperiences)) : ?>
        <section class="card experience-overview-card">
            <div class="section-title">Experience</div>
            <div class="experience-card-grid">
                <?php foreach ($featuredExperiences as $experience) : ?>
                    <a class="experience-entry" href="/resume/experience">
                        <h3><?= esc($experience['judul'] ?? '') ?></h3>
                        <?php if (!empty($experience['peran']) || !empty($experience['perusahaan'])) : ?>
                            <p><?= esc(trim(($experience['peran'] ?? '') . (!empty($experience['peran']) && !empty($experience['perusahaan']) ? ' · ' : '') . ($experience['perusahaan'] ?? ''))) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($experience['period'])) : ?>
                            <div class="period"><?= esc($experience['period']) ?></div>
                        <?php endif; ?>
                        <?php
                            $highlightPreview = $experience['highlights'][0] ?? $experience['deskripsi'] ?? '';
                        ?>
                        <?php if (!empty($highlightPreview)) : ?>
                            <p class="description"><?= esc($highlightPreview) ?></p>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($skillGroups)) : ?>
        <section class="card card-muted">
            <div class="skills-grid">
                <?php foreach ($skillGroups as $group) : ?>
                    <div>
                        <div class="section-title"><?= esc($group['name'] ?? '') ?></div>
                        <?php if (!empty($group['skills'])) : ?>
                            <div class="skill-items">
                                <?php foreach ($group['skills'] as $skill) : ?>
                                    <span class="skill-badge">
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

    <?php if (!empty($educations)) : ?>
        <section class="card education-card">
            <div class="section-title">Education</div>
            <div class="education-grid">
                <?php foreach ($educations as $education) : ?>
                    <a class="education-entry" href="/resume/education">
                        <h3><?= esc($education['jenjang'] ?? '') ?></h3>
                        <?php if (!empty($education['jurusan'])) : ?>
                            <p><?= esc($education['jurusan']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($education['institusi'])) : ?>
                            <p><?= esc($education['institusi']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($education['period'])) : ?>
                            <div class="period"><?= esc($education['period']) ?></div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($portfolioCards)) : ?>
        <section id="portfolio" class="card portfolio-card">
            <div class="section-title">Portfolio</div>
            <div class="portfolio-card-grid">
                <?php foreach ($portfolioCards as $item) : ?>
                    <?php
                        $portfolioUrl = $item['url'] ?? '/resume/portfolio';
                        if ($portfolioUrl === '#' || empty($portfolioUrl)) {
                            $portfolioUrl = '/resume/portfolio';
                        } elseif (is_string($portfolioUrl) && !preg_match('/^https?:\/\//', $portfolioUrl) && !preg_match('/^\//', $portfolioUrl)) {
                            // Jika URL tidak memiliki protokol dan bukan relative path, tambahkan https://
                            $portfolioUrl = 'https://' . ltrim($portfolioUrl, '/');
                        }
                        $isExternal = is_string($portfolioUrl) && preg_match('/^https?:\/\//', $portfolioUrl);
                        $linkAttrs = $isExternal ? ' target="_blank" rel="noopener"' : '';
                    ?>
                    <a class="portfolio-entry" href="<?= esc($portfolioUrl) ?>"<?= $linkAttrs ?>>
                        <?php if (!empty($item['ikon'])) : ?>
                            <span class="entry-icon"><?= esc($item['ikon'], 'raw') ?></span>
                        <?php endif; ?>
                        <h3><?= esc($item['judul'] ?? '') ?></h3>
                        <?php if (!empty($item['ringkasan'])) : ?>
                            <p class="description"><?= esc($item['ringkasan']) ?></p>
                        <?php endif; ?>
                        <?php if (!$isExternal && ($item['jenis'] ?? '') === 'project') : ?>
                            <span class="link-label">Lihat Detail</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($profileDetails)) : ?>
        <section class="details-bar">
            <?php foreach ($profileDetails as $detail) : ?>
                <?php
                    $detailUrl = $detail['url'] ?? null;
                    $isExternal = is_string($detailUrl) && preg_match('/^https?:\/\//', $detailUrl);
                    $detailAttrs = $isExternal ? ' target="_blank" rel="noopener"' : '';
                ?>
                <div class="detail">
                    <?php if (!empty($detail['icon'])) : ?>
                        <span class="icon"><?= esc($detail['icon'], 'raw') ?></span>
                    <?php endif; ?>
                    <div>
                        <strong>
                            <?php if (!empty($detailUrl)) : ?>
                                <a href="<?= esc($detailUrl) ?>"<?= $detailAttrs ?>><?= esc($detail['value'] ?? '') ?></a>
                            <?php else : ?>
                                <?= esc($detail['value'] ?? '') ?>
                            <?php endif; ?>
                        </strong><br>
                        <?php if (!empty($detail['sub_label'])) : ?>
                            <span><?= esc($detail['sub_label']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</div>
<script {csp-script-nonce}>
    document.addEventListener('DOMContentLoaded', function() {
        // Set animation delay for each card
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.setProperty('--delay', index);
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

        cards.forEach(card => {
            observer.observe(card);
        });

        // Stagger animation for chips
        const chips = document.querySelectorAll('.chip');
        const chipObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 50);
                    chipObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        chips.forEach(chip => {
            chip.style.opacity = '0';
            chip.style.transform = 'translateY(10px)';
            chip.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            chipObserver.observe(chip);
        });

        // Stagger animation for skill badges
        const skillBadges = document.querySelectorAll('.skill-badge');
        const skillObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 60);
                    skillObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        skillBadges.forEach(badge => {
            badge.style.opacity = '0';
            badge.style.transform = 'translateY(10px)';
            badge.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            skillObserver.observe(badge);
        });

        // Stagger animation for entries
        const entries = document.querySelectorAll('.education-entry, .experience-entry, .portfolio-entry');
        const entryObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    entryObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        entries.forEach(entry => {
            entry.style.opacity = '0';
            entry.style.transform = 'translateY(20px)';
            entry.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            entryObserver.observe(entry);
        });
    });
</script>
</body>
</html>

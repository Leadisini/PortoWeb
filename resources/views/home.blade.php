<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portfolio — Princess Miracle Cleary</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet" />
  <style>
    /* ============================================================
       CSS VARIABLES — GANTI WARNA DI SINI KALAU MAU
    ============================================================ */
    :root {
      --hot:      #E21C70;
      --deep:     #AE0849;
      --soft:     #F966AB;
      --blush:    #E9CFE8;
      --navy:     #191B37;
      --navy-2:   #11122a;
      --navy-3:   #0b0c1e;
      --card-bg:  rgba(25,27,55,0.7);
      --glass:    rgba(233,207,232,0.06);
      --glass-border: rgba(233,207,232,0.12);
    }

    /* ============================================================
       RESET & BASE
    ============================================================ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--navy-3);
      color: var(--blush);
      overflow-x: hidden;
      cursor: none;
    }
    h1,h2,h3,h4,h5 { font-family: 'Syne', sans-serif; }
    a { text-decoration: none; color: inherit; }
    img { display: block; max-width: 100%; }

    /* ============================================================
       CUSTOM CURSOR
    ============================================================ */
    .cursor-dot {
      width: 8px; height: 8px;
      background: var(--hot);
      border-radius: 50%;
      position: fixed; top: 0; left: 0;
      pointer-events: none; z-index: 9999;
      transform: translate(-50%,-50%);
      transition: transform 0.1s;
    }
    .cursor-ring {
      width: 36px; height: 36px;
      border: 1.5px solid var(--soft);
      border-radius: 50%;
      position: fixed; top: 0; left: 0;
      pointer-events: none; z-index: 9998;
      transform: translate(-50%,-50%);
      transition: transform 0.15s ease, width 0.2s, height 0.2s, opacity 0.2s;
    }
    body:has(a:hover) .cursor-ring,
    body:has(button:hover) .cursor-ring {
      width: 56px; height: 56px;
      opacity: 0.5;
    }

    /* ============================================================
       NOISE OVERLAY
    ============================================================ */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      background-size: 200px 200px;
      opacity: 0.4;
    }

    /* ============================================================
       AMBIENT BLOBS
    ============================================================ */
    .blob {
      position: fixed; border-radius: 50%;
      filter: blur(100px); opacity: 0.18;
      pointer-events: none; z-index: 0;
      animation: blobFloat 14s ease-in-out infinite alternate;
    }
    .blob-1 { width: 500px; height: 500px; background: var(--hot); top: -100px; left: -100px; animation-duration: 16s; }
    .blob-2 { width: 400px; height: 400px; background: var(--soft); bottom: 20%; right: -80px; animation-duration: 12s; animation-delay: -5s; }
    .blob-3 { width: 300px; height: 300px; background: var(--deep); top: 50%; left: 40%; animation-duration: 18s; animation-delay: -10s; }
    @keyframes blobFloat {
      from { transform: translate(0,0) scale(1); }
      to   { transform: translate(30px,50px) scale(1.08); }
    }

    /* ============================================================
       SCROLLBAR
    ============================================================ */
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: var(--navy-3); }
    ::-webkit-scrollbar-thumb { background: var(--hot); border-radius: 2px; }

    /* ============================================================
       UTILITY
    ============================================================ */
    .container { max-width: 1100px; margin: 0 auto; padding: 0 24px; }
    .glass {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(14px);
    }
    .tag {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 99px;
      font-size: 0.72rem;
      font-weight: 500;
      background: rgba(226,28,112,0.18);
      border: 1px solid rgba(226,28,112,0.3);
      color: var(--soft);
    }
    .section-label {
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--soft);
      margin-bottom: 8px;
    }
    .section-title {
      font-size: clamp(2rem, 5vw, 3.2rem);
      font-weight: 800;
      color: #fff;
      line-height: 1.1;
    }
    .section-title span { color: var(--hot); }
    .divider {
      width: 48px; height: 3px;
      background: linear-gradient(90deg, var(--hot), var(--soft));
      border-radius: 2px;
      margin-top: 12px;
    }

    /* ============================================================
       REVEAL ANIMATION
    ============================================================ */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* ============================================================
       NAVBAR
    ============================================================ */
    nav {
      position: fixed; top: 0; left: 0; right: 0;
      z-index: 100;
      padding: 20px 0;
      transition: padding 0.3s;
    }
    nav.scrolled { padding: 10px 0; }
    .nav-inner {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 28px;
      border-radius: 16px;
    }
    .nav-logo {
      font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: 1.2rem;
      color: #fff;
    }
    .nav-logo span { color: var(--hot); }
    .nav-links { display: flex; gap: 32px; }
    .nav-links a {
      font-size: 0.88rem; font-weight: 500;
      color: rgba(233,207,232,0.7);
      transition: color 0.2s;
      position: relative;
    }
    .nav-links a::after {
      content: '';
      position: absolute; bottom: -3px; left: 0;
      width: 0; height: 1.5px;
      background: var(--hot);
      transition: width 0.25s;
    }
    .nav-links a:hover { color: #fff; }
    .nav-links a:hover::after { width: 100%; }
    .nav-cta {
      padding: 9px 22px;
      border-radius: 99px;
      background: var(--hot);
      color: #fff;
      font-weight: 600; font-size: 0.85rem;
      transition: background 0.2s, transform 0.2s;
    }
    .nav-cta:hover { background: var(--deep); transform: scale(1.04); }
    .hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; }
    .hamburger span { width: 24px; height: 2px; background: var(--blush); border-radius: 2px; transition: 0.3s; }
    .mobile-nav {
      display: none; flex-direction: column; gap: 4px;
      padding: 12px 20px;
      margin-top: 8px;
      border-radius: 16px;
    }
    .mobile-nav a {
      padding: 10px 12px;
      border-radius: 10px;
      font-weight: 500;
      color: var(--blush);
      transition: background 0.2s;
    }
    .mobile-nav a:hover { background: var(--glass); }
    .mobile-nav.open { display: flex; }

    /* ============================================================
       HERO
    ============================================================ */
    #home {
      min-height: 100vh;
      display: flex; align-items: center;
      padding-top: 100px;
      position: relative; z-index: 1;
    }
    .hero-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 6px 16px;
      border-radius: 99px;
      border: 1px solid rgba(249,102,171,0.3);
      background: rgba(249,102,171,0.08);
      font-size: 0.8rem; font-weight: 500;
      color: var(--soft);
      margin-bottom: 24px;
    }
    .hero-badge::before {
      content: '';
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--soft);
      animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
      0%,100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.4; transform: scale(0.7); }
    }
    .hero-name {
      font-size: clamp(2.8rem, 7vw, 5rem);
      font-weight: 800; line-height: 1.05;
      color: #fff;
      margin-bottom: 8px;
    }
    .hero-name .highlight { color: var(--hot); }
    .hero-role {
      font-size: clamp(1rem, 2.5vw, 1.4rem);
      font-weight: 300;
      color: rgba(233,207,232,0.7);
      margin-bottom: 20px;
      letter-spacing: 0.04em;
    }
    #typed-text { color: var(--soft); font-style: italic; }
    .cursor-blink {
      display: inline-block;
      width: 2px; height: 1.2em;
      background: var(--hot);
      vertical-align: middle;
      animation: blink 0.9s step-end infinite;
    }
    @keyframes blink { 50% { opacity: 0; } }
    .hero-desc {
      color: rgba(233,207,232,0.6);
      font-size: 0.97rem;
      line-height: 1.75;
      max-width: 460px;
      margin-bottom: 36px;
    }
    .hero-btns { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 40px; }
    .btn-primary {
      padding: 13px 30px;
      border-radius: 99px;
      background: linear-gradient(135deg, var(--hot), var(--deep));
      color: #fff; font-weight: 600; font-size: 0.92rem;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 6px 24px rgba(226,28,112,0.35);
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 32px rgba(226,28,112,0.5); }
    .btn-outline {
      padding: 13px 30px;
      border-radius: 99px;
      border: 1.5px solid var(--glass-border);
      color: var(--blush); font-weight: 500; font-size: 0.92rem;
      transition: border-color 0.2s, background 0.2s;
    }
    .btn-outline:hover { border-color: var(--soft); background: var(--glass); }
    .hero-socials { display: flex; gap: 14px; }
    .social-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      background: var(--glass);
      border: 1px solid var(--glass-border);
      transition: background 0.2s, transform 0.2s, border-color 0.2s;
      font-size: 1.1rem;
    }
    .social-icon:hover {
      background: rgba(226,28,112,0.2);
      border-color: var(--hot);
      transform: translateY(-3px);
    }
    /* HERO RIGHT — avatar card */
    .hero-visual { display: flex; justify-content: center; align-items: center; }
    .avatar-frame {
      position: relative;
      width: 340px; height: 380px;
    }
    .avatar-glow {
      position: absolute; inset: -20px;
      background: radial-gradient(circle, rgba(226,28,112,0.4) 0%, transparent 70%);
      border-radius: 50%;
      animation: glowPulse 4s ease-in-out infinite;
    }
    @keyframes glowPulse {
      0%,100% { opacity: 0.6; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.08); }
    }
    .avatar-card {
      position: relative; z-index: 2;
      width: 100%; height: 100%;
      border-radius: 28px;
      overflow: hidden;
      border: 1.5px solid rgba(226,28,112,0.3);
      background: var(--card-bg);
    }
    .avatar-card img {
      width: 100%; height: 100%;
      object-fit: cover; object-position: top;
    }
    .avatar-card-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(to top, var(--navy-3) 0%, transparent 60%);
    }
    .floating-chip {
      position: absolute; z-index: 3;
      display: flex; align-items: center; gap: 8px;
      padding: 8px 14px;
      border-radius: 12px;
      font-size: 0.8rem; font-weight: 600;
      backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      background: rgba(17,18,42,0.85);
      color: #fff;
    }
    .chip-dot { width: 8px; height: 8px; border-radius: 50%; }
    .chip-1 { top: 20px; right: -24px; animation: chipFloat 5s ease-in-out infinite; }
    .chip-2 { bottom: 60px; left: -28px; animation: chipFloat 5s ease-in-out infinite 1.5s; }
    @keyframes chipFloat {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    .hero-stats {
      display: flex; gap: 20px; margin-top: 24px;
      justify-content: center;
    }
    .stat-box {
      text-align: center;
      padding: 12px 18px;
      border-radius: 14px;
      background: var(--glass);
      border: 1px solid var(--glass-border);
    }
    .stat-num { font-family: 'Syne', sans-serif; font-size: 1.5rem; font-weight: 800; color: var(--hot); }
    .stat-label { font-size: 0.7rem; color: rgba(233,207,232,0.5); margin-top: 2px; }

    /* ============================================================
       ABOUT
    ============================================================ */
    #about { padding: 120px 0; position: relative; z-index: 1; }
    .about-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 64px; align-items: start;
    }
    .about-text p {
      font-size: 0.97rem; line-height: 1.85;
      color: rgba(233,207,232,0.65);
      margin-bottom: 18px;
    }
    .about-skills-chips {
      display: flex; flex-wrap: wrap; gap: 10px;
      margin-top: 28px;
    }
    .skill-chip {
      padding: 7px 16px;
      border-radius: 10px;
      font-size: 0.82rem; font-weight: 500;
      border: 1px solid var(--glass-border);
      background: var(--glass);
      color: var(--blush);
      transition: border-color 0.2s, background 0.2s;
    }
    .skill-chip:hover { border-color: var(--soft); background: rgba(249,102,171,0.1); }
    .experience-timeline { margin-top: 0; }
    .timeline-item {
      display: flex; gap: 20px;
      margin-bottom: 28px;
    }
    .timeline-dot-col { display: flex; flex-direction: column; align-items: center; }
    .t-badge {
      width: 52px; height: 28px;
      border-radius: 8px;
      background: linear-gradient(135deg, var(--hot), var(--deep));
      display: flex; align-items: center; justify-content: center;
      font-size: 0.7rem; font-weight: 700; color: #fff;
      flex-shrink: 0;
    }
    .t-line {
      width: 1.5px; flex: 1;
      background: linear-gradient(to bottom, var(--hot), transparent);
      margin-top: 6px;
    }
    .t-card {
      flex: 1;
      padding: 16px 20px;
      border-radius: 14px;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
    }
    .t-role { font-family: 'Syne', sans-serif; font-size: 0.98rem; font-weight: 700; color: #fff; }
    .t-company { font-size: 0.8rem; color: var(--soft); margin: 3px 0 8px; }
    .t-desc { font-size: 0.83rem; color: rgba(233,207,232,0.55); line-height: 1.6; }

    /* ============================================================
       SKILLS
    ============================================================ */
    #skills { padding: 100px 0; position: relative; z-index: 1; }
    .skills-grid {
      display: grid; grid-template-columns: repeat(3,1fr);
      gap: 16px; margin-top: 48px;
    }
    .skill-card {
      padding: 24px;
      border-radius: 18px;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
      transition: border-color 0.3s, transform 0.3s;
    }
    .skill-card:hover { border-color: rgba(226,28,112,0.4); transform: translateY(-4px); }
    .skill-card-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      background: rgba(226,28,112,0.15);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 14px;
    }
    .skill-card h4 { font-size: 0.95rem; font-weight: 700; color: #fff; margin-bottom: 6px; }
    .skill-card p { font-size: 0.8rem; color: rgba(233,207,232,0.5); line-height: 1.55; }
    .skill-bar-wrap { margin-top: 12px; }
    .skill-bar-track { height: 4px; background: rgba(255,255,255,0.07); border-radius: 2px; }
    .skill-bar-fill {
      height: 100%; border-radius: 2px;
      background: linear-gradient(90deg, var(--deep), var(--hot), var(--soft));
      width: 0;
      transition: width 1.4s cubic-bezier(0.4,0,0.2,1);
    }
    .skill-pct { font-size: 0.72rem; color: var(--soft); margin-top: 4px; text-align: right; }

    /* ============================================================
       PROJECTS
    ============================================================ */
    #portfolio { padding: 100px 0; position: relative; z-index: 1; }
    .filter-row { display: flex; gap: 10px; flex-wrap: wrap; margin: 36px 0 36px; }
    .filter-btn {
      padding: 8px 20px;
      border-radius: 99px;
      font-size: 0.82rem; font-weight: 600;
      border: 1.5px solid var(--glass-border);
      color: rgba(233,207,232,0.7);
      background: transparent;
      cursor: pointer;
      transition: all 0.22s;
    }
    .filter-btn.active, .filter-btn:hover {
      background: var(--hot);
      border-color: var(--hot);
      color: #fff;
    }
    .projects-grid {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .project-card {
      border-radius: 18px;
      overflow: hidden;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
      transition: transform 0.3s, border-color 0.3s;
    }
    .project-card:hover { transform: translateY(-6px); border-color: rgba(226,28,112,0.4); }
    .project-img {
      position: relative; height: 180px; overflow: hidden;
    }
    .project-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .project-card:hover .project-img img { transform: scale(1.07); }
    .project-img-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(to bottom, transparent 50%, var(--card-bg));
    }
    .project-body { padding: 16px 18px 18px; }
    .project-body h3 { font-size: 0.97rem; font-weight: 700; color: #fff; margin-bottom: 6px; }
    .project-body p { font-size: 0.8rem; color: rgba(233,207,232,0.5); line-height: 1.55; margin-bottom: 14px; }
    .project-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
    .project-actions { display: flex; gap: 10px; }
    .project-btn {
      flex: 1; padding: 8px;
      border-radius: 10px;
      font-size: 0.78rem; font-weight: 600;
      text-align: center;
      border: 1px solid var(--glass-border);
      background: transparent;
      color: var(--blush);
      cursor: pointer;
      transition: all 0.2s;
    }
    .project-btn.primary {
      background: linear-gradient(135deg, var(--hot), var(--deep));
      border-color: transparent; color: #fff;
    }
    .project-btn:hover { border-color: var(--soft); color: var(--soft); }
    .project-btn.primary:hover { opacity: 0.88; }
    /* GitHub Repos Section */
    #github-repos { padding: 0 0 80px; position: relative; z-index: 1; }
    .repo-grid {
      display: grid; grid-template-columns: repeat(3,1fr);
      gap: 16px; margin-top: 32px;
    }
    .repo-card {
      padding: 20px;
      border-radius: 16px;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
      transition: border-color 0.25s, transform 0.25s;
      display: flex; flex-direction: column;
    }
    .repo-card:hover { border-color: rgba(226,28,112,0.4); transform: translateY(-3px); }
    .repo-name { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 0.95rem; color: #fff; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
    .repo-name svg { color: var(--soft); flex-shrink: 0; }
    .repo-desc { font-size: 0.8rem; color: rgba(233,207,232,0.5); line-height: 1.55; flex: 1; margin-bottom: 14px; }
    .repo-meta { display: flex; gap: 14px; font-size: 0.75rem; color: rgba(233,207,232,0.45); }
    .repo-meta span { display: flex; align-items: center; gap: 4px; }
    .lang-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--hot); }
    .repo-link {
      margin-top: 14px;
      padding: 8px;
      border-radius: 8px;
      border: 1px solid var(--glass-border);
      background: transparent;
      color: var(--soft);
      font-size: 0.78rem; font-weight: 600;
      text-align: center;
      display: block;
      transition: all 0.2s;
    }
    .repo-link:hover { background: rgba(249,102,171,0.1); border-color: var(--soft); }
    #github-loading { text-align: center; padding: 32px; color: rgba(233,207,232,0.5); font-size: 0.9rem; }
    #github-error { text-align: center; padding: 20px; color: rgba(249,102,171,0.7); font-size: 0.85rem; }

    /* ============================================================
       CONTACT
    ============================================================ */
    #contact { padding: 100px 0; position: relative; z-index: 1; }
    .contact-grid {
      display: grid; grid-template-columns: 1fr 1.2fr;
      gap: 48px; margin-top: 48px;
    }
    .contact-info-card {
      padding: 36px;
      border-radius: 22px;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
    }
    .contact-info-card h3 { font-size: 1.3rem; font-weight: 700; color: #fff; margin-bottom: 24px; }
    .contact-row {
      display: flex; align-items: flex-start; gap: 16px;
      margin-bottom: 22px;
    }
    .contact-icon {
      width: 44px; height: 44px; flex-shrink: 0;
      border-radius: 12px;
      background: rgba(226,28,112,0.15);
      border: 1px solid rgba(226,28,112,0.25);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
    }
    .contact-label { font-size: 0.75rem; color: rgba(233,207,232,0.45); margin-bottom: 3px; }
    .contact-value { font-size: 0.92rem; font-weight: 500; color: #fff; }
    .contact-value a { color: inherit; transition: color 0.2s; }
    .contact-value a:hover { color: var(--soft); }
    .social-links-row { display: flex; gap: 12px; margin-top: 28px; }
    .social-big {
      display: flex; align-items: center; gap: 8px;
      padding: 10px 18px;
      border-radius: 12px;
      border: 1px solid var(--glass-border);
      background: var(--glass);
      font-size: 0.82rem; font-weight: 600;
      color: var(--blush);
      transition: all 0.22s;
    }
    .social-big:hover {
      border-color: var(--hot);
      background: rgba(226,28,112,0.12);
      color: #fff;
    }
    /* FORM */
    .contact-form-card {
      padding: 36px;
      border-radius: 22px;
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
    }
    .contact-form-card h3 { font-size: 1.3rem; font-weight: 700; color: #fff; margin-bottom: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-group label {
      display: block; font-size: 0.8rem; font-weight: 500;
      color: rgba(233,207,232,0.6); margin-bottom: 8px;
    }
    .form-group input, .form-group textarea {
      width: 100%;
      padding: 12px 16px;
      border-radius: 12px;
      border: 1.5px solid var(--glass-border);
      background: rgba(17,18,42,0.5);
      color: var(--blush);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      transition: border-color 0.2s;
      outline: none;
      resize: none;
    }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--hot); }
    .form-group input::placeholder, .form-group textarea::placeholder { color: rgba(233,207,232,0.2); }
    .form-submit {
      width: 100%;
      padding: 14px;
      border-radius: 12px;
      border: none;
      background: linear-gradient(135deg, var(--hot), var(--deep));
      color: #fff;
      font-family: 'Syne', sans-serif;
      font-weight: 700; font-size: 0.95rem;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.2s;
      box-shadow: 0 6px 24px rgba(226,28,112,0.3);
    }
    .form-submit:hover { opacity: 0.9; transform: translateY(-2px); }
    .form-success {
      display: none;
      text-align: center; padding: 20px;
      color: var(--soft); font-size: 0.9rem;
    }

    /* ============================================================
       FOOTER
    ============================================================ */
    footer {
      padding: 32px 0;
      border-top: 1px solid var(--glass-border);
      position: relative; z-index: 1;
    }
    .footer-inner {
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px;
    }
    .footer-inner p { font-size: 0.82rem; color: rgba(233,207,232,0.4); }
    .footer-inner a { color: var(--soft); transition: color 0.2s; }
    .footer-inner a:hover { color: var(--hot); }

    /* ============================================================
       BACK TO TOP
    ============================================================ */
    #btt {
      position: fixed; bottom: 28px; right: 28px; z-index: 200;
      width: 44px; height: 44px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--hot), var(--deep));
      border: none;
      color: #fff; font-size: 1.2rem;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      opacity: 0; pointer-events: none;
      transition: opacity 0.3s, transform 0.3s;
      box-shadow: 0 4px 20px rgba(226,28,112,0.4);
    }
    #btt.show { opacity: 1; pointer-events: auto; }
    #btt:hover { transform: translateY(-3px); }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 900px) {
      .hero-grid, .about-grid, .contact-grid { grid-template-columns: 1fr; }
      .hero-visual { order: -1; }
      .avatar-frame { width: 260px; height: 300px; }
      .chip-1 { right: -8px; }
      .chip-2 { left: -8px; }
      .skills-grid, .projects-grid, .repo-grid { grid-template-columns: repeat(2,1fr); }
      .nav-links, .nav-cta { display: none; }
      .hamburger { display: flex; }
    }
    @media (max-width: 580px) {
      .skills-grid, .projects-grid, .repo-grid { grid-template-columns: 1fr; }
      .hero-stats { flex-wrap: wrap; }
      .social-links-row { flex-wrap: wrap; }
    }
  </style>
</head>
<body>

<!-- CURSOR -->
<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- AMBIENT -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<!-- ===== NAVBAR ===== -->
<nav id="navbar">
  <div class="container">
    <div class="nav-inner glass">
      <a href="#home" class="nav-logo">
        <!-- ✏️ GANTI: nama/logo kamu -->
        Lea<span>disini</span>.
      </a>
      <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#portfolio">Projects</a>
        <a href="#contact">Contact</a>
      </div>
      <a href="#contact" class="nav-cta">Let's Talk</a>
      <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
    <div class="mobile-nav glass" id="mobileNav">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#skills">Skills</a>
      <a href="#portfolio">Projects</a>
      <a href="#contact">Contact</a>
    </div>
  </div>
</nav>

<!-- ===== HERO ===== -->
<section id="home">
  <div class="container">
    <div class="hero-grid">
      <div class="reveal">
        <div class="hero-badge">Available for new projects</div>
        <h1 class="hero-name">
          <!-- ✏️ GANTI: nama kamu -->
          Hello, I'm<br><span class="highlight">Princess Miracle Cleary</span>
        </h1>
        <p class="hero-role">
          <span id="typed-text"></span><span class="cursor-blink"></span>
        </p>
        <p class="hero-desc">
          <!-- ✏️ GANTI: deskripsi singkat kamu -->
          I have a strong interest in design, specializing in modern web and user-centered design.
        </p>
        <div class="hero-btns">
          <a href="#portfolio" class="btn-primary">View My Work</a>
          <a href="#contact" class="btn-outline">Get in Touch</a>
        </div>
        <div class="hero-socials">
          <!-- ✏️ GANTI href dengan link kamu -->
          <a href="https://wa.me/6282193633433" target="_blank" class="social-icon" title="WhatsApp">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.096.543 4.066 1.49 5.783L.057 23.49a.5.5 0 00.614.61l5.902-1.542A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.015-1.374l-.36-.213-3.72.972.999-3.619-.234-.373A9.818 9.818 0 0112 2.182c5.425 0 9.818 4.393 9.818 9.818S17.425 21.818 12 21.818z"/></svg>
          </a>
          <a href="https://www.instagram.com/prnz.ryuu?igsh=MTZzY2JpcDd0MXdxbQ==" target="_blank" class="social-icon" title="Instagram">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="https://github.com/Leadisini" target="_blank" class="social-icon" title="GitHub">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
          </a>
          <a href="https://www.linkedin.com/in/princess-miracle-cleary/" target="_blank" class="social-icon" title="LinkedIn">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
        </div>
      </div>

      <div class="hero-visual reveal" style="transition-delay:0.15s">
        <div>
          <div class="avatar-frame">
            <div class="avatar-glow"></div>
            <div class="avatar-card">
              <!-- ✏️ GANTI src dengan foto kamu -->
              <img src="{{ asset('img/foto.jpeg') }}"> alt="Profile Photo" />
              <div class="avatar-card-overlay"></div>
            </div>
            <div class="floating-chip chip-1">
              <div class="chip-dot" style="background:var(--soft)"></div>
              Open to work
            </div>
            <div class="floating-chip chip-2">
              💻 Full-Stack Dev
            </div>
          </div>
          <div class="hero-stats">
            <div class="stat-box">
              <!-- ✏️ GANTI angka -->
              <div class="stat-num">1+</div>
              <div class="stat-label">Years Exp.</div>
            </div>
            <div class="stat-box">
              <div class="stat-num">1</div>
              <div class="stat-label">Projects</div>
            </div>
            <div class="stat-box">
              <div class="stat-num">1</div>
              <div class="stat-label">Clients</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== ABOUT ===== -->
<section id="about">
  <div class="container">
    <div class="reveal">
      <p class="section-label">Who I Am</p>
      <h2 class="section-title">About <span>Me</span></h2>
      <div class="divider"></div>
    </div>
    <div class="about-grid" style="margin-top:48px">
      <div class="reveal">
        <!-- ✏️ GANTI: deskripsi tentang kamu -->
        <p style="color:rgba(233,207,232,0.65);font-size:0.97rem;line-height:1.85;margin-bottom:16px">
          Saya sangat suka desain dan pengembangan, dan sudah sekitar 2 tahun belajar di bidang computer science.
        </p>
        <p style="color:rgba(233,207,232,0.65);font-size:0.97rem;line-height:1.85;margin-bottom:16px">
          Saya percaya kalau desain yang baik dan kode yang rapi bisa membuat sesuatu jadi lebih bagus. Saat tidak membuat coding, biasanya saya mencari referensi desain baru atau mencoba hal baru untuk meningkatkan skillku.
        </p>
        <p style="color:rgba(233,207,232,0.65);font-size:0.97rem;line-height:1.85">
          Saya senang jika bisa membantu anda dalam membuat proyek yang bisa membuat saya terus berkembang dan belajar hal baru.
        </p>
        <div class="about-skills-chips">
          <!-- ✏️ GANTI/tambah skill kamu -->
          <div class="skill-chip">HTML/CSS</div>
          <div class="skill-chip">Python</div>
          <div class="skill-chip">Figma</div>
          <div class="skill-chip">Tailwind</div>
          <div class="skill-chip">MySQL</div>
          <div class="skill-chip">Git</div>
        </div>
      </div>

      <div class="experience-timeline reveal" style="transition-delay:0.12s">
        <p class="section-label" style="margin-bottom:24px">Experience</p>
        <!-- ✏️ GANTI: pengalaman kerja kamu -->
        <div class="timeline-item">
          <div class="timeline-dot-col">
            <div class="t-badge">2026</div>
            <div class="t-line"></div>
          </div>
          <div class="t-card">
            <div class="t-role">UI/UX Designer & Developer</div>
            <div class="t-desc">Mendesain dan mengembangkan website antarmuka untuk klien.</div>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-dot-col">
            <div class="t-badge">2025</div>
          </div>
          <div class="t-card">
            <div class="t-role">Junior Web Developer</div>
            <div class="t-desc">Membangun fitur-fitur baru untuk platform e-commerce.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SKILLS ===== -->
<section id="skills">
  <div class="container">
    <div class="reveal">
      <p class="section-label">What I Do</p>
      <h2 class="section-title">My <span>Skills</span></h2>
      <div class="divider"></div>
    </div>
    <div class="skills-grid">
      <!-- ✏️ GANTI/tambah skill card kamu -->
      <div class="skill-card reveal">
        <div class="skill-card-icon">🌐</div>
        <h4>HTML / CSS</h4>
        <p>Semantic markup & modern CSS layouts</p>
        <div class="skill-bar-wrap">
          <div class="skill-bar-track"><div class="skill-bar-fill" data-w="95"></div></div>
          <div class="skill-pct">60%</div>
        </div>
      </div>
      <div class="skill-card reveal" style="transition-delay:.2s">
        <div class="skill-card-icon">🎨</div>
        <h4>UI/UX Design</h4>
        <p>Figma, wireframing, prototyping</p>
        <div class="skill-bar-wrap">
          <div class="skill-bar-track"><div class="skill-bar-fill" data-w="88"></div></div>
          <div class="skill-pct">88%</div>
        </div>
      </div>
      <div class="skill-card reveal" style="transition-delay:.25s">
        <div class="skill-card-icon">🐍</div>
        <h4>Python</h4>
        <p>Scripting, automation, data processing</p>
        <div class="skill-bar-wrap">
          <div class="skill-bar-track"><div class="skill-bar-fill" data-w="75"></div></div>
          <div class="skill-pct">75%</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== PROJECTS ===== -->
<section id="portfolio">
  <div class="container">
    <div class="reveal">
      <p class="section-label">My Work</p>
      <h2 class="section-title">My <span>Projects</span></h2>
      <div class="divider"></div>
    </div>
    <div class="filter-row reveal">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="web">Web</button>
      <button class="filter-btn" data-filter="mobile">Mobile</button>
      <button class="filter-btn" data-filter="design">Design</button>
    </div>
    <div class="projects-grid" id="projectsGrid">
      <!-- ✏️ GANTI: project kamu. Duplikat card ini untuk tambah project. -->
      <div class="project-card reveal" data-cat="web">
        <div class="project-img">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=360&fit=crop" alt="E-Commerce" />
          <div class="project-img-overlay"></div>
        </div>
        <div class="project-body">
          <h3>E-Commerce Platform</h3>
          <p>Website e-commerce modern dengan fitur lengkap, keranjang belanja & payment gateway.</p>
          <div class="project-tags">
            <span class="tag">React</span>
            <span class="tag">Node.js</span>
            <span class="tag">MySQL</span>
          </div>
          <div class="project-actions">
            <!-- ✏️ GANTI href dengan link demo/github project kamu -->
            <a href="#" class="project-btn primary">Live Demo</a>
            <a href="https://github.com/Leadisini/TuruSweetShop.git" target="_blank" class="project-btn">GitHub</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== GITHUB REPOS ===== -->
<section id="github-repos">
  <div class="container">
    <div class="reveal" style="display:flex;align-items:center;gap:20px;margin-bottom:0;flex-wrap:wrap">
      <div>
        <p class="section-label">Open Source</p>
        <h2 class="section-title" style="font-size:clamp(1.6rem,3.5vw,2.4rem)">GitHub <span>Repos</span></h2>
      </div>
      <!-- ✏️ GANTI href dan teks username -->
      <a href="https://github.com/Leadisini" target="_blank" class="btn-outline" style="margin-left:auto">
        View All on GitHub →
      </a>
    </div>
    <div id="github-loading">Loading repositories…</div>
    <div id="github-error" style="display:none"></div>
    <div class="repo-grid" id="repoGrid" style="display:none"></div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section id="contact">
  <div class="container">
    <div class="reveal">
      <p class="section-label">Get in Touch</p>
      <h2 class="section-title">Let's <span>Work Together</span></h2>
      <div class="divider"></div>
    </div>
    <div class="contact-grid">
      <div class="contact-info-card reveal">
        <h3>Contact Info</h3>

        <div class="contact-row">
          <div class="contact-icon">📧</div>
          <div>
            <div class="contact-label">Email</div>
            <!-- ✏️ GANTI: email kamu -->
            <div class="contact-value"><a href="sahabatlea2@gmail.com">sahabatlea2@gmail.com</a></div>
          </div>
        </div>

        <div class="contact-row">
          <!-- WhatsApp: klik langsung buka WA -->
          <div class="contact-icon">💬</div>
          <div>
            <div class="contact-label">WhatsApp</div>
            <!-- ✏️ GANTI: nomor WA kamu (format: 628xxxxxxxxx tanpa +) -->
            <div class="contact-value"><a href="https://wa.me/6282193633433" target="_blank">+62 821-9363-3433 →</a></div>
          </div>
        </div>

        <div class="contact-row">
          <div class="contact-icon">📍</div>
          <div>
            <div class="contact-label">Location</div>
            <!-- ✏️ GANTI: lokasi kamu -->
            <div class="contact-value">Malang, Indonesia</div>
          </div>
        </div>

        <div class="contact-row">
          <div class="contact-icon">🕐</div>
          <div>
            <div class="contact-label">Response Time</div>
            <div class="contact-value">Within 24 hours</div>
          </div>
        </div>

        <div class="social-links-row">
          <!-- ✏️ GANTI href semua social media kamu -->
          <a href="https://wa.me/6282193633433" target="_blank" class="social-big">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.096.543 4.066 1.49 5.783L.057 23.49a.5.5 0 00.614.61l5.902-1.542A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.015-1.374l-.36-.213-3.72.972.999-3.619-.234-.373A9.818 9.818 0 0112 2.182c5.425 0 9.818 4.393 9.818 9.818S17.425 21.818 12 21.818z"/></svg>
            WhatsApp
          </a>
          <a href="https://www.instagram.com/prnz.ryuu?igsh=MTZzY2JpcDd0MXdxbQ==" target="_blank" class="social-big">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            Instagram
          </a>
          <a href="https://github.com/projects?query=is%3Aopen+creator%3A%40me" target="_blank" class="social-big">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            GitHub
          </a>
        </div>
      </div>

      <div class="contact-form-card reveal" style="transition-delay:.1s">
        <h3>Send a Message</h3>
        <form id="contactForm">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" placeholder="Your name" required />
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="your@email.com" required />
          </div>
          <div class="form-group">
            <label>Subject</label>
            <input type="text" placeholder="What's this about?" required />
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea rows="4" placeholder="Tell me about your project…" required></textarea>
          </div>
          <button type="submit" class="form-submit" id="submitBtn">Send Message ✉️</button>
        </form>
        <div class="form-success" id="formSuccess">
          ✅ Pesan terkirim! Saya akan membalas dalam 24 jam.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="footer-inner">
      <p>© 2026 <a href="#home">Princess Miracle Cleary</a>
      <p>Built with love using HTML, CSS & JavaScript</p>
    </div>
  </div>
</footer>

<!-- BACK TO TOP -->
<button id="btt" title="Back to top">↑</button>

<!-- ===================================================================
     JAVASCRIPT
=================================================================== -->
<script>
/* ──────────────────────────────
   CUSTOM CURSOR
────────────────────────────── */
const dot  = document.getElementById('cursorDot');
const ring = document.getElementById('cursorRing');
let mx = 0, my = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
(function animCursor(){
  rx += (mx - rx) * 0.18;
  ry += (my - ry) * 0.18;
  dot.style.left  = mx + 'px'; dot.style.top  = my + 'px';
  ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
  requestAnimationFrame(animCursor);
})();

/* ──────────────────────────────
   TYPING EFFECT
────────────────────────────── */
const roles = ['Full-Stack Developer', 'UI/UX Designer', 'Creative Thinker', 'Problem Solver'];
let ri = 0, ci = 0, del = false;
const typed = document.getElementById('typed-text');
function typeLoop(){
  const cur = roles[ri];
  typed.textContent = del ? cur.slice(0, ci-1) : cur.slice(0, ci+1);
  del ? ci-- : ci++;
  if(!del && ci === cur.length){ del=true; setTimeout(typeLoop,2000); return; }
  if(del && ci === 0){ del=false; ri=(ri+1)%roles.length; setTimeout(typeLoop,400); return; }
  setTimeout(typeLoop, del ? 45 : 90);
}
typeLoop();

/* ──────────────────────────────
   NAVBAR SCROLL
────────────────────────────── */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', ()=>{
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

/* ──────────────────────────────
   HAMBURGER MENU
────────────────────────────── */
document.getElementById('hamburger').addEventListener('click', ()=>{
  document.getElementById('mobileNav').classList.toggle('open');
});
document.querySelectorAll('.mobile-nav a').forEach(a=>{
  a.addEventListener('click', ()=> document.getElementById('mobileNav').classList.remove('open'));
});

/* ──────────────────────────────
   REVEAL ON SCROLL
────────────────────────────── */
const revealEls = document.querySelectorAll('.reveal');
const revObs = new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      e.target.classList.add('visible');
      // animate skill bars
      e.target.querySelectorAll('.skill-bar-fill').forEach(b=>{
        b.style.width = b.dataset.w + '%';
      });
    }
  });
},{threshold:0.08});
revealEls.forEach(el=>revObs.observe(el));

/* ──────────────────────────────
   PROJECT FILTER
────────────────────────────── */
document.querySelectorAll('.filter-btn').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const f = btn.dataset.filter;
    document.querySelectorAll('.project-card').forEach(c=>{
      const match = f==='all' || c.dataset.cat===f;
      c.style.transition = 'opacity 0.3s, transform 0.3s';
      c.style.opacity = match ? '1' : '0';
      c.style.transform = match ? 'scale(1)' : 'scale(0.95)';
      c.style.pointerEvents = match ? 'auto' : 'none';
    });
  });
});

/* ──────────────────────────────
   GITHUB REPOS
   ✏️ GANTI: 'username_kamu' dengan username GitHub kamu
────────────────────────────── */
const GITHUB_USERNAME = 'Leadisini';  // ← GANTI INI

const langColors = {
  JavaScript:'#f1e05a', TypeScript:'#3178c6', Python:'#3572A5',
  HTML:'#e34c26', CSS:'#563d7c', Vue:'#41b883', React:'#61dafb',
  Dart:'#00B4AB', 'C++':'#f34b7d', Go:'#00ADD8', Rust:'#dea584',
  PHP:'#4F5D95', Ruby:'#701516', Swift:'#F05138', Kotlin:'#A97BFF',
};

async function loadGithubRepos(){
  const loading = document.getElementById('github-loading');
  const grid    = document.getElementById('repoGrid');
  const errEl   = document.getElementById('github-error');
  try {
    const res  = await fetch(`https://api.github.com/users/${GITHUB_USERNAME}/repos?sort=updated&per_page=6&type=public`);
    if(!res.ok) throw new Error('GitHub API error: ' + res.status);
    const repos = await res.json();
    loading.style.display = 'none';
    if(!repos.length){ errEl.textContent='No public repos found.'; errEl.style.display='block'; return; }
    grid.style.display = 'grid';
    repos.slice(0,6).forEach((repo, i)=>{
      const lc = langColors[repo.language] || '#E21C70';
      const card = document.createElement('a');
      card.href   = repo.html_url;
      card.target = '_blank';
      card.className = 'repo-card reveal';
      card.style.transitionDelay = (i*0.06)+'s';
      card.innerHTML = `
        <div class="repo-name">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/><path d="M8 7V5m8 2V5"/></svg>
          ${repo.name}
        </div>
        <div class="repo-desc">${repo.description || 'No description provided.'}</div>
        <div class="repo-meta">
          ${repo.language ? `<span><span class="lang-dot" style="background:${lc}"></span>${repo.language}</span>` : ''}
          <span>⭐ ${repo.stargazers_count}</span>
          <span>🍴 ${repo.forks_count}</span>
        </div>
        <div class="repo-link">View on GitHub →</div>
      `;
      grid.appendChild(card);
      revObs.observe(card);
    });
  } catch(err){
    loading.style.display = 'none';
    errEl.style.display = 'block';
    errEl.textContent = `Couldn't load GitHub repos (${err.message}). Pastikan username sudah benar.`;
  }
}
loadGithubRepos();

/* ──────────────────────────────
   CONTACT FORM
────────────────────────────── */
document.getElementById('contactForm').addEventListener('submit', e=>{
  e.preventDefault();
  const btn = document.getElementById('submitBtn');
  btn.textContent = 'Sending…';
  btn.disabled = true;
  // Simulate send (ganti dengan backend/emailjs jika perlu)
  setTimeout(()=>{
    e.target.style.display = 'none';
    document.getElementById('formSuccess').style.display = 'block';
  }, 1200);
});

/* ──────────────────────────────
   BACK TO TOP
────────────────────────────── */
const btt = document.getElementById('btt');
window.addEventListener('scroll', ()=> btt.classList.toggle('show', window.scrollY > 400));
btt.addEventListener('click', ()=> window.scrollTo({top:0, behavior:'smooth'}));

/* ──────────────────────────────
   SMOOTH SCROLL FOR ALL ANCHORS
────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click', e=>{
    const t = document.querySelector(a.getAttribute('href'));
    if(t){ e.preventDefault(); t.scrollIntoView({behavior:'smooth', block:'start'}); }
  });
});
</script>
</body>
</html>

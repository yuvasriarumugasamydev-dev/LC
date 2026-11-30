<?php
require_once __DIR__ . '/admin-config.php';
require_admin_login();

$items = read_submissions();
$labels = [
    'contact'    => 'Contact Enquiry',
    'job'        => 'Job Application',
    'internship' => 'Internship Application'
];
$counts = array_count_values(array_column($items, 'type'));
$totalCount = count($items);
?>
<!doctype html>
<html lang="en">
<head>
  <script>if(/\.(html|php)$/i.test(location.pathname)){history.replaceState(null,'',(location.pathname.replace(/\.(html|php)$/i,'').replace(/\/index$/i,'')||'/')+location.search+location.hash);}</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Life Changers Ind</title>
  <link rel="icon" href="assets/logo/image-mark-transparent.png?v=logo-favicon-2" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    @font-face {
      font-family: 'Valorant';
      src: url('assets/fonts/Valorant%20Font.ttf') format('truetype'),
           url('assets/fonts/Valorant Font.ttf') format('truetype');
      font-weight: normal;
      font-style: normal;
      font-display: swap;
    }

    :root {
      --primary: #1767e8;
      --primary-dark: #0d4ab5;
      --accent: #ff4d4f;
      --bg-page: #f4f7fc;
      --card-bg: #ffffff;
      --text-main: #141b2d;
      --text-muted: #64748b;
      --border-color: #e2e8f0;
      --font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 0;
      padding-top: 76px;
      background: var(--bg-page);
      color: var(--text-main);
      font-family: var(--font-family);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* TOP NAVBAR */
    .admin-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      width: 100%;
      box-sizing: border-box;
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px clamp(20px, 5vw, 60px);
      background: rgba(13, 20, 48, 0.96);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 4px 20px rgba(10, 15, 36, 0.25);
    }

    .brand-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
    }

    .brand-logo {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      object-fit: contain;
      background: #ffffff;
      padding: 3px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .brand-info {
      display: flex;
      flex-direction: column;
    }

    .brand-name {
      font-family: 'Valorant', sans-serif;
      font-weight: 400;
      color: #ffffff;
      font-size: 1.18rem;
      letter-spacing: 1.2px;
      line-height: 1.2;
    }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.72rem;
      font-weight: 700;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .status-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #10b981;
      box-shadow: 0 0 10px #10b981;
      display: inline-block;
      animation: pulseDot 2s infinite ease-in-out;
    }

    @keyframes pulseDot {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.3); opacity: 0.7; }
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .btn-preview-site {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 9px 16px;
      border-radius: 10px;
      color: #cbd5e1;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.12);
      font-size: 0.86rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-preview-site:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.2);
      transform: translateY(-1px);
    }

    .logout-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 9px 18px;
      border-radius: 10px;
      background: rgba(255, 77, 79, 0.12);
      border: 1px solid rgba(255, 77, 79, 0.3);
      color: #ff7875;
      font-size: 0.86rem;
      font-weight: 700;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.2s ease;
    }

    .logout-btn:hover {
      background: #ff4d4f;
      color: #ffffff;
      border-color: #ff4d4f;
      box-shadow: 0 4px 14px rgba(255, 77, 79, 0.35);
      transform: translateY(-1px);
    }

    /* MAIN CONTAINER */
    .main-wrap {
      width: min(1280px, 94%);
      margin: 32px auto 60px;
    }

    /* HERO BANNER - EXECUTIVE DASHBOARD */
    .hero-banner {
      position: relative;
      overflow: hidden;
      border-radius: 24px;
      padding: 42px clamp(24px, 4.5vw, 48px);
      background:
        radial-gradient(circle at 100% 0%, rgba(255, 80, 98, 0.18) 0%, transparent 45%),
        radial-gradient(circle at 10% 100%, rgba(0, 196, 255, 0.16) 0%, transparent 45%),
        radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.12) 0%, transparent 60%),
        linear-gradient(135deg, #090e24 0%, #111a42 45%, #182256 75%, #14112e 100%);
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 24px 60px -12px rgba(8, 14, 38, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.15);
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 28px;
    }

    /* Subtle Cyber Dot-Grid Texture */
    .hero-banner::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.09) 1px, transparent 1px);
      background-size: 24px 24px;
      mask-image: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.75) 30%, transparent 85%);
      -webkit-mask-image: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.75) 30%, transparent 85%);
      pointer-events: none;
      z-index: 1;
    }

    /* Ambient Glowing Orbs */
    .hero-decor-orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(55px);
      pointer-events: none;
      z-index: 0;
      opacity: 0.7;
      animation: floatOrb 8s ease-in-out infinite alternate;
    }

    .hero-orb-1 {
      top: -20%;
      right: 25%;
      width: 320px;
      height: 320px;
      background: radial-gradient(circle, rgba(255, 80, 98, 0.35) 0%, transparent 70%);
    }

    .hero-orb-2 {
      bottom: -30%;
      left: 15%;
      width: 360px;
      height: 360px;
      background: radial-gradient(circle, rgba(0, 196, 255, 0.3) 0%, transparent 70%);
      animation-delay: -4s;
    }

    @keyframes floatOrb {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(15px, -15px) scale(1.08); }
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 720px;
    }

    .hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 6px 16px;
      border-radius: 50px;
      background: rgba(16, 185, 129, 0.12);
      border: 1px solid rgba(16, 185, 129, 0.35);
      color: #34d399;
      font-size: 0.76rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 14px;
      box-shadow: 0 4px 16px rgba(16, 185, 129, 0.15);
      backdrop-filter: blur(8px);
    }

    .hero-tag-pulse {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #34d399;
      box-shadow: 0 0 10px #34d399;
      animation: pulseDot 2s infinite ease-in-out;
    }

    .hero-title {
      margin: 0 0 12px;
      font-size: clamp(2.1rem, 3.8vw, 2.9rem);
      font-weight: 900;
      line-height: 1.12;
      letter-spacing: -0.035em;
      background: linear-gradient(135deg, #ffffff 30%, #e0e7ff 70%, #93c5fd 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }

    .hero-subtitle {
      margin: 0 0 20px;
      color: #94a3b8;
      font-size: 1.02rem;
      line-height: 1.65;
      max-width: 620px;
    }

    /* Quick overview interactive chips */
    .hero-quick-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .hero-chip {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 7px 14px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(8px);
      color: #e2e8f0;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .hero-chip:hover {
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.25);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
      color: #ffffff;
    }

    .hero-chip-icon {
      width: 22px;
      height: 22px;
      border-radius: 6px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.72rem;
    }

    .hero-chip-icon.enquiry { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    .hero-chip-icon.job { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    .hero-chip-icon.intern { background: rgba(168, 85, 247, 0.2); color: #c084fc; }

    .hero-chip-badge {
      display: inline-block;
      padding: 1px 7px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.14);
      font-size: 0.74rem;
      font-weight: 700;
      color: #ffffff;
    }

    /* EXECUTIVE METRIC CAPSULE */
    .hero-side-card {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      gap: 16px;
      padding: 24px 28px;
      border-radius: 20px;
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.03) 100%);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.25);
      min-width: 260px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hero-side-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 48px rgba(0, 0, 0, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.35);
      border-color: rgba(255, 255, 255, 0.28);
    }

    .hero-card-head {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .hero-card-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, #1767e8, #00c4ff);
      color: #ffffff;
      font-size: 0.95rem;
      box-shadow: 0 6px 16px rgba(23, 103, 232, 0.4);
    }

    .hero-side-label {
      color: #cbd5e1;
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .hero-card-body {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 16px;
    }

    .hero-side-val {
      font-size: 2.75rem;
      font-weight: 900;
      line-height: 1;
      letter-spacing: -0.04em;
      color: #ffffff;
      text-shadow: 0 4px 18px rgba(255, 255, 255, 0.25);
    }

    .hero-side-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 50px;
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.35);
      color: #34d399;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      white-space: nowrap;
    }

    .badge-pulse-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: #34d399;
      box-shadow: 0 0 8px #34d399;
      animation: pulseDot 2s infinite ease-in-out;
    }

    /* STATS KPI GRID */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      align-items: stretch;
      gap: 22px;
      margin-bottom: 34px;
    }

    .stat-card {
      position: relative;
      overflow: hidden;
      padding: 28px;
      border-radius: 20px;
      background: #ffffff;
      border: 1px solid #e4e9f2;
      box-shadow: 0 10px 30px rgba(15, 22, 56, 0.06);
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 276px;
      min-height: 276px;
      cursor: pointer;
      transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .stat-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
    }

    .stat-card.contact-card::before {
      background: linear-gradient(90deg, #1767e8, #38bdf8);
    }
    .stat-card.job-card::before {
      background: linear-gradient(90deg, #8b5cf6, #c084fc);
    }
    .stat-card.intern-card::before {
      background: linear-gradient(90deg, #0ea5e9, #34d399);
    }

    .stat-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 42px rgba(15, 22, 56, 0.12);
      border-color: rgba(23, 103, 232, 0.3);
    }

    .stat-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 18px;
    }

    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      font-size: 1.35rem;
      color: #ffffff;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
    }

    .contact-card .stat-icon {
      background: linear-gradient(135deg, #1767e8 0%, #0b3fa3 100%);
    }
    .job-card .stat-icon {
      background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
    }
    .intern-card .stat-icon {
      background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
    }

    .stat-pill {
      position: absolute;
      top: 28px;
      right: 28px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 50px;
      font-size: 0.76rem;
      font-weight: 700;
      color: #64748b;
      background: #f1f5f9;
      transition: all 0.2s ease;
    }

    .stat-card:hover .stat-pill {
      background: #e2e8f0;
      color: #1e293b;
    }

    .stat-num {
      font-size: 2.75rem;
      font-weight: 900;
      line-height: 1;
      color: #0f172a;
      letter-spacing: -0.04em;
      margin-bottom: 6px;
    }

    .stat-label {
      color: #475569;
      font-size: 1.02rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .stat-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.85rem;
      font-weight: 700;
      color: var(--primary);
      margin-top: 14px;
      transition: transform 0.2s ease;
    }

    .stat-card:hover .stat-action i {
      transform: translateX(4px);
    }

    /* SECTION BAR */
    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 36px 0 20px;
      flex-wrap: wrap;
      gap: 16px;
    }

    .section-title {
      font-size: 1.45rem;
      font-weight: 850;
      color: #0f172a;
      letter-spacing: -0.025em;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-count-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 3px 10px;
      border-radius: 99px;
      background: #e0e7ff;
      color: #3730a3;
      font-size: 0.82rem;
      font-weight: 800;
    }

    /* FILTER TABS & SEARCH */
    .controls-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .filter-tabs {
      display: flex;
      align-items: center;
      background: #e2e8f0;
      padding: 4px;
      border-radius: 12px;
      gap: 4px;
    }

    .filter-tab {
      border: 0;
      background: transparent;
      padding: 7px 14px;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 700;
      color: #64748b;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.2s ease;
    }

    .filter-tab.active {
      background: #ffffff;
      color: #0f172a;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .search-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .search-input-wrap i {
      position: absolute;
      left: 14px;
      color: #94a3b8;
      font-size: 0.9rem;
    }

    .search-input {
      padding: 9px 14px 9px 38px;
      border-radius: 12px;
      border: 1px solid #cbd5e1;
      background: #ffffff;
      color: #0f172a;
      font-size: 0.88rem;
      font-family: inherit;
      outline: none;
      width: 220px;
      transition: all 0.2s ease;
    }

    .search-input:focus {
      border-color: var(--primary);
      width: 270px;
      box-shadow: 0 0 0 3px rgba(23, 103, 232, 0.12);
    }

    /* SUBMISSION CARDS LIST */
    .submissions-list {
      display: grid;
      gap: 18px;
    }

    .submission-card {
      position: relative;
      padding: 24px 26px;
      border-radius: 18px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      box-shadow: 0 6px 20px rgba(15, 22, 56, 0.04);
      transition: all 0.22s ease;
    }

    .submission-card:hover {
      border-color: #cbd5e1;
      box-shadow: 0 10px 28px rgba(15, 22, 56, 0.08);
    }

    .sub-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }

    .sub-identity {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sub-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      font-size: 1.15rem;
      color: #ffffff;
    }

    .type-contact .sub-icon {
      background: linear-gradient(135deg, #1767e8, #0b3fa3);
    }
    .type-job .sub-icon {
      background: linear-gradient(135deg, #8b5cf6, #6d28d9);
    }
    .type-internship .sub-icon {
      background: linear-gradient(135deg, #0ea5e9, #0284c7);
    }

    .sub-title-group h3 {
      margin: 0 0 4px;
      font-size: 1.12rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.02em;
    }

    .sub-time {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #64748b;
      font-size: 0.82rem;
      font-weight: 600;
    }

    .sub-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 50px;
      font-size: 0.78rem;
      font-weight: 800;
      letter-spacing: 0.03em;
    }

    .type-contact .sub-badge {
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
    }
    .type-job .sub-badge {
      background: #faf5ff;
      color: #7e22ce;
      border: 1px solid #e9d5ff;
    }
    .type-internship .sub-badge {
      background: #f0fdf4;
      color: #15803d;
      border: 1px solid #bbf7d0;
    }

    /* FIELDS GRID */
    .fields-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 12px;
      margin-top: 14px;
    }

    .field-box {
      padding: 12px 14px;
      border-radius: 12px;
      background: #f8fafc;
      border: 1px solid #edf2f7;
    }

    .field-box.highlight {
      background: #f1f5f9;
      border-color: #e2e8f0;
    }

    .field-label {
      display: block;
      font-size: 0.72rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #64748b;
      margin-bottom: 5px;
    }

    .field-value {
      font-size: 0.92rem;
      color: #1e293b;
      font-weight: 600;
      word-break: break-word;
      line-height: 1.45;
    }

    .field-value a {
      color: var(--primary);
      text-decoration: none;
    }
    .field-value a:hover {
      text-decoration: underline;
    }

    /* EMPTY STATE */
    .empty-state {
      padding: 60px 20px;
      text-align: center;
      background: #ffffff;
      border-radius: 20px;
      border: 1px dashed #cbd5e1;
      color: #64748b;
    }

    .empty-icon {
      width: 72px;
      height: 72px;
      margin: 0 auto 16px;
      border-radius: 50%;
      background: #f1f5f9;
      display: grid;
      place-items: center;
      font-size: 1.8rem;
      color: #94a3b8;
    }

    .empty-state h4 {
      margin: 0 0 6px;
      font-size: 1.2rem;
      color: #1e293b;
      font-weight: 800;
    }

    .empty-state p {
      margin: 0;
      font-size: 0.92rem;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }
      .hero-banner {
        flex-direction: column;
        align-items: flex-start;
      }
      .hero-side-card {
        width: 100%;
      }
    }

    @media (max-width: 600px) {
      body {
        padding-top: 68px;
      }
      .admin-bar {
        padding: 12px 18px;
      }
      .brand-badge {
        display: none;
      }
      .btn-preview-site span {
        display: none;
      }
      .section-head {
        flex-direction: column;
        align-items: flex-start;
      }
      .controls-row {
        width: 100%;
      }
      .search-input {
        width: 100%;
      }
      .search-input:focus {
        width: 100%;
      }
      .filter-tabs {
        width: 100%;
        overflow-x: auto;
      }
      .fields-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- TOP HEADER -->
  <header class="admin-bar">
    <a href="admin.php" class="brand-wrap">
      <img src="assets/logo/image.png" alt="Life Changers Ind Logo" class="brand-logo">
      <div class="brand-info">
        <span class="brand-name">Life Changers Ind</span>
        <span class="brand-badge"><span class="status-dot"></span> Admin Control Center</span>
      </div>
    </a>
    <div class="nav-actions">
      <a href="index.html" target="_blank" class="btn-preview-site" title="Open Main Website">
        <i class="fas fa-arrow-up-right-from-square"></i> <span>Live Website</span>
      </a>
      <form action="logout.php" method="post" style="margin: 0;">
        <button class="logout-btn" type="submit">
          <i class="fas fa-right-from-bracket"></i> <span>Logout</span>
        </button>
      </form>
    </div>
  </header>

  <!-- MAIN WRAPPER -->
  <main class="main-wrap">

    <!-- HERO EXECUTIVE BANNER -->
    <section class="hero-banner">
      <div class="hero-decor-orb hero-orb-1"></div>
      <div class="hero-decor-orb hero-orb-2"></div>
      <div class="hero-content">
        <div class="hero-tag">
          <span class="hero-tag-pulse"></span>
          <i class="fas fa-shield-halved"></i>
          <span>Real-time Command Center</span>
        </div>
        <h1 class="hero-title">Form Submissions</h1>
        <p class="hero-subtitle">
          Manage and review customer enquiries, career job applicants, and student internship registrations in one unified workspace.
        </p>
        <div class="hero-quick-chips">
          <a href="admin-list.php?type=contact" class="hero-chip" data-filter="contact">
            <span class="hero-chip-icon enquiry"><i class="fas fa-envelope"></i></span>
            <span class="hero-chip-text">Enquiries</span>
            <span class="hero-chip-badge"><?= (int)($counts['contact'] ?? 0) ?></span>
          </a>
          <a href="admin-list.php?type=job" class="hero-chip" data-filter="job">
            <span class="hero-chip-icon job"><i class="fas fa-briefcase"></i></span>
            <span class="hero-chip-text">Careers</span>
            <span class="hero-chip-badge"><?= (int)($counts['job'] ?? 0) ?></span>
          </a>
          <a href="admin-list.php?type=internship" class="hero-chip" data-filter="internship">
            <span class="hero-chip-icon intern"><i class="fas fa-graduation-cap"></i></span>
            <span class="hero-chip-text">Internships</span>
            <span class="hero-chip-badge"><?= (int)($counts['internship'] ?? 0) ?></span>
          </a>
        </div>
      </div>
      <div class="hero-side-card">
        <div class="hero-card-head">
          <div class="hero-card-icon">
            <i class="fas fa-layer-group"></i>
          </div>
          <span class="hero-side-label">Total Submissions</span>
        </div>
        <div class="hero-card-body">
          <span class="hero-side-val"><?= (int)$totalCount ?></span>
          <div class="hero-side-badge">
            <span class="badge-pulse-dot"></span>
            <span>Live Sync Active</span>
          </div>
        </div>
      </div>
    </section>

    <!-- KPI STATS CARDS -->
    <section class="stats-grid">
      <!-- Contact Card -->
      <a href="admin-list.php?type=contact" class="stat-card contact-card">
        <div>
          <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            <span class="stat-pill">Enquiries</span>
          </div>
          <div class="stat-num"><?= (int)($counts['contact'] ?? 0) ?></div>
          <div class="stat-label">Contact Enquiries</div>
        </div>
        <div class="stat-action">
          <span>View all enquiries</span> <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <!-- Job Card -->
      <a href="admin-list.php?type=job" class="stat-card job-card">
        <div>
          <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
            <span class="stat-pill">Careers</span>
          </div>
          <div class="stat-num"><?= (int)($counts['job'] ?? 0) ?></div>
          <div class="stat-label">Job Applications</div>
        </div>
        <div class="stat-action">
          <span>View all applicants</span> <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <!-- Internship Card -->
      <a href="admin-list.php?type=internship" class="stat-card intern-card">
        <div>
          <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
            <span class="stat-pill">Students</span>
          </div>
          <div class="stat-num"><?= (int)($counts['internship'] ?? 0) ?></div>
          <div class="stat-label">Internship Registrations</div>
        </div>
        <div class="stat-action">
          <span>View all interns</span> <i class="fas fa-arrow-right"></i>
        </div>
      </a>
    </section>

    <!-- SUBMISSIONS OVERVIEW -->
    <div class="section-head">
      <h2 class="section-title">
        Recent Activity <span class="section-count-badge" id="visible-count"><?= (int)$totalCount ?></span>
      </h2>
      <div class="controls-row">
        <div class="filter-tabs">
          <button class="filter-tab active" data-filter="all">All</button>
          <button class="filter-tab" data-filter="contact">Enquiries</button>
          <button class="filter-tab" data-filter="job">Jobs</button>
          <button class="filter-tab" data-filter="internship">Internships</button>
        </div>
        <div class="search-input-wrap">
          <i class="fas fa-magnifying-glass"></i>
          <input type="text" id="searchInput" class="search-input" placeholder="Search by name, email...">
        </div>
      </div>
    </div>

    <!-- SUBMISSION CARDS LIST -->
    <section class="submissions-list" id="submissionsList">
      <?php if (empty($items)): ?>
        <div class="empty-state">
          <div class="empty-icon"><i class="fas fa-inbox"></i></div>
          <h4>No form submissions yet</h4>
          <p>When visitors submit contact, career, or internship forms, they will appear here automatically.</p>
        </div>
      <?php else: ?>
        <?php foreach ($items as $item): 
          $itemType = $item['type'] ?? 'contact';
          $itemDate = !empty($item['submitted_at']) ? date('d M Y, h:i A', strtotime($item['submitted_at'])) : 'Recent';
          $itemLabel = $labels[$itemType] ?? 'Submission';
          $applicantName = $item['fields']['name'] ?? $item['fields']['full_name'] ?? $itemLabel;
        ?>
          <article class="submission-card type-<?= htmlspecialchars($itemType) ?>" data-type="<?= htmlspecialchars($itemType) ?>">
            <div class="sub-head">
              <div class="sub-identity">
                <div class="sub-icon">
                  <?php if ($itemType === 'job'): ?>
                    <i class="fas fa-briefcase"></i>
                  <?php elseif ($itemType === 'internship'): ?>
                    <i class="fas fa-graduation-cap"></i>
                  <?php else: ?>
                    <i class="fas fa-envelope"></i>
                  <?php endif; ?>
                </div>
                <div class="sub-title-group">
                  <h3><?= htmlspecialchars($applicantName) ?></h3>
                  <span class="sub-time"><i class="far fa-clock"></i> <?= htmlspecialchars($itemDate) ?></span>
                </div>
              </div>
              <span class="sub-badge"><?= htmlspecialchars($itemLabel) ?></span>
            </div>

            <div class="fields-grid">
              <?php foreach ($item['fields'] as $fname => $fval): 
                if (trim((string)$fval) === '') continue;
                $displayLabel = ($fname === 'dob') ? 'Date of Birth (DOB)' : ucwords(str_replace(['_', '-'], ' ', $fname));
                $valStr = (string)$fval;
                $isEmail = filter_var($valStr, FILTER_VALIDATE_EMAIL);
                $isPhone = preg_match('/^\+?\d{10,14}$/', trim($valStr));
                $isFile = (bool) preg_match('/\.(pdf|jpg|jpeg|png|webp|doc|docx)$/i', $valStr);
              ?>
                <div class="field-box <?= ($fname === 'name' || $fname === 'domain' || $fname === 'position') ? 'highlight' : '' ?>">
                  <span class="field-label"><?= htmlspecialchars($displayLabel) ?></span>
                  <span class="field-value">
                    <?php if ($fname === 'dob'): 
                      $dobTime = strtotime($valStr);
                      $formattedDob = ($dobTime !== false && (int)date('Y', $dobTime) > 1900) ? date('d M Y', $dobTime) : $valStr;
                    ?>
                      <i class="far fa-calendar-alt text-primary me-1"></i> <?= htmlspecialchars($formattedDob) ?>
                    <?php elseif ($isEmail): ?>
                      <a href="mailto:<?= htmlspecialchars($valStr) ?>"><i class="far fa-envelope"></i> <?= htmlspecialchars($valStr) ?></a>
                    <?php elseif ($isPhone): ?>
                      <a href="tel:<?= htmlspecialchars($valStr) ?>"><i class="fas fa-phone-volume"></i> <?= htmlspecialchars($valStr) ?></a>
                    <?php elseif ($isFile): ?>
                      <a href="<?= htmlspecialchars($valStr) ?>" target="_blank" rel="noopener"><i class="fas fa-paperclip"></i> View Document</a>
                    <?php else: ?>
                      <?= nl2br(htmlspecialchars($valStr)) ?>
                    <?php endif; ?>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

  </main>

  <!-- QUICK INTERACTIVITY SCRIPT -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const tabs = document.querySelectorAll('.filter-tab');
      const searchInput = document.getElementById('searchInput');
      const cards = document.querySelectorAll('.submission-card');
      const countBadge = document.getElementById('visible-count');

      let currentFilter = 'all';

      function applyFilter() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        let visible = 0;

        cards.forEach(card => {
          const type = card.getAttribute('data-type');
          const text = card.textContent.toLowerCase();

          const matchesType = (currentFilter === 'all' || type === currentFilter);
          const matchesQuery = (!query || text.includes(query));

          if (matchesType && matchesQuery) {
            card.style.display = '';
            visible++;
          } else {
            card.style.display = 'none';
          }
        });

        if (countBadge) {
          countBadge.textContent = visible;
        }
      }

      tabs.forEach(tab => {
        tab.addEventListener('click', function () {
          tabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
          currentFilter = this.getAttribute('data-filter');
          applyFilter();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
      }
      // Handle hero chips click to smoothly filter in-page
      document.querySelectorAll('.hero-chip').forEach(chip => {
        chip.addEventListener('click', function(e) {
          const filter = this.getAttribute('data-filter');
          if (filter) {
            e.preventDefault();
            const targetTab = document.querySelector(`.filter-tab[data-filter="${filter}"]`);
            if (targetTab) {
              targetTab.click();
              const subList = document.getElementById('submissionsList');
              if (subList) subList.scrollIntoView({ behavior: 'smooth' });
            }
          }
        });
      });

      // Handle hash in URL (e.g. #section-job, #job)
      function checkHashFilter() {
        const hash = window.location.hash.toLowerCase();
        if (hash.includes('job')) {
          const tab = document.querySelector('.filter-tab[data-filter="job"]');
          if (tab) tab.click();
        } else if (hash.includes('contact') || hash.includes('enquir')) {
          const tab = document.querySelector('.filter-tab[data-filter="contact"]');
          if (tab) tab.click();
        } else if (hash.includes('intern')) {
          const tab = document.querySelector('.filter-tab[data-filter="internship"]');
          if (tab) tab.click();
        }
      }
      checkHashFilter();
      window.addEventListener('hashchange', checkHashFilter);
    });
  </script>

</body>
</html>

<?php
require_once __DIR__ . '/admin-config.php';
require_admin_login();

$type = $_GET['type'] ?? 'contact';
$config = [
  'contact'    => ['title' => 'Submitted Enquiries', 'icon' => 'fa-envelope', 'color' => '#1767e8'],
  'job'        => ['title' => 'Job Applicants',      'icon' => 'fa-briefcase', 'color' => '#8b5cf6'],
  'internship' => ['title' => 'Internship Applicants', 'icon' => 'fa-graduation-cap', 'color' => '#0ea5e9'],
];

if (!isset($config[$type])) {
    header('Location: admin.php');
    exit;
}

$records = array_values(array_filter(read_submissions(), function($item) use ($type) { return ($item['type'] ?? '') === $type; }));

$columns = $type === 'contact'
  ? ['name', 'email', 'phone', 'service', 'subject', 'message']
  : ($type === 'job'
    ? ['name', 'dob', 'email', 'phone', 'address', 'position', 'skills', 'qualification', 'availability', 'applied_as', 'resume_file', 'photo_file']
    : ['name', 'email', 'phone', 'address', 'education', 'college', 'domain', 'about', 'photo_file', 'resume_file']);

function resolve_file_url(string $rawPath, string $subfolder = 'resumes'): string {
    $rawPath = trim($rawPath);
    if ($rawPath === '' || $rawPath === '-') return '';
    if (str_starts_with($rawPath, 'uploads/')) {
        return $rawPath;
    }
    $candidate = 'uploads/' . $subfolder . '/' . basename($rawPath);
    if (file_exists(__DIR__ . '/' . $candidate)) {
        return $candidate;
    }
    if (file_exists(__DIR__ . '/uploads/' . basename($rawPath))) {
        return 'uploads/' . basename($rawPath);
    }
    return 'uploads/' . $subfolder . '/' . basename($rawPath);
}
?>
<!doctype html>
<html lang="en">
<head>
  <script>if(/\.(html|php)$/i.test(location.pathname)){history.replaceState(null,'',(location.pathname.replace(/\.(html|php)$/i,'').replace(/\/index$/i,'')||'/')+location.search+location.hash);}</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($config[$type]['title']) ?> - Life Changers Ind</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #1767e8;
      --primary-dark: #0f4cb5;
      --accent: #ff4d4f;
      --bg-page: #f4f7fb;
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
      background: var(--bg-page);
      color: var(--text-main);
      font-family: var(--font-family);
      line-height: 1.5;
    }

    .page {
      width: min(1340px, 95%);
      margin: 36px auto 60px;
    }

    .top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 22px;
      flex-wrap: wrap;
      gap: 14px;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 20px;
      border-radius: 12px;
      color: #fff;
      background: linear-gradient(135deg, #1767e8 0%, #0b3fa3 100%);
      font-weight: 700;
      font-size: 0.92rem;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(23, 103, 232, 0.28);
      transition: all 0.2s ease;
    }
    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(23, 103, 232, 0.4);
      color: #fff;
    }

    /* SEARCH TOOLBAR */
    .search-toolbar {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .search-category {
      padding: 10px 14px;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      background: #ffffff;
      color: #334155;
      font-size: 0.88rem;
      font-weight: 600;
      font-family: inherit;
      outline: none;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
      transition: all 0.2s ease;
    }
    .search-category:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(23, 103, 232, 0.12);
    }

    .search-box {
      position: relative;
      display: flex;
      align-items: center;
    }
    .search-box i.search-icon {
      position: absolute;
      left: 14px;
      color: #94a3b8;
      font-size: 0.9rem;
      pointer-events: none;
    }
    .search-box input {
      padding: 10px 38px 10px 38px;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      outline: none;
      background: #ffffff;
      font-size: 0.9rem;
      font-family: inherit;
      min-width: 260px;
      color: #0f172a;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-box input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(23, 103, 232, 0.12);
    }
    .search-clear-btn {
      position: absolute;
      right: 10px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #e2e8f0;
      color: #64748b;
      border: none;
      font-size: 15px;
      line-height: 1;
      display: none;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      padding: 0;
      transition: all 0.15s;
    }
    .search-clear-btn:hover {
      background: #cbd5e1;
      color: #0f172a;
    }

    .card {
      padding: 30px;
      border-radius: 20px;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 2px solid #f1f5f9;
      padding-bottom: 20px;
      margin-bottom: 24px;
      flex-wrap: wrap;
      gap: 12px;
    }

    .card-title {
      margin: 0;
      color: #0f172a;
      font-size: 1.6rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .card-title i {
      color: <?= $config[$type]['color'] ?>;
    }

    .badge-count {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #e0f2fe;
      color: #0369a1;
      font-size: 0.85rem;
      font-weight: 700;
      padding: 7px 16px;
      border-radius: 999px;
      transition: all 0.2s;
    }

    .table-wrap {
      overflow-x: auto;
      border-radius: 14px;
      border: 1px solid var(--border-color);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 980px;
      font-size: 0.88rem;
      text-align: left;
    }

    thead th {
      padding: 14px 16px;
      background: #1e293b;
      color: #f8fafc;
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.76rem;
      letter-spacing: 0.05em;
      white-space: nowrap;
      border-right: 1px solid #334155;
    }
    thead th:last-child {
      border-right: none;
    }

    tbody td {
      padding: 14px 16px;
      border-bottom: 1px solid var(--border-color);
      border-right: 1px solid #f1f5f9;
      vertical-align: middle;
      color: #334155;
      font-weight: 500;
      line-height: 1.45;
    }
    tbody td:last-child {
      border-right: none;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr.data-row:nth-child(even) {
      background: #fafbfc;
    }

    tbody tr.data-row:hover {
      background: #f1f6ff;
    }

    .sno-col {
      font-weight: 700;
      color: #64748b;
      text-align: center;
      width: 50px;
    }

    .name-col {
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
    }

    .date-col {
      font-size: 0.82rem;
      color: #64748b;
      white-space: nowrap;
    }

    /* Links & Contacts */
    .link-email, .link-phone {
      color: #1767e8;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 600;
      transition: color 0.15s;
    }
    .link-email:hover, .link-phone:hover {
      color: #0b3fa3;
      text-decoration: underline;
    }

    .phone-cell {
      display: flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }
    .btn-wa {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      background: #25d366;
      color: #ffffff;
      border-radius: 50%;
      text-decoration: none;
      font-size: 0.95rem;
      box-shadow: 0 2px 7px rgba(37, 211, 102, 0.35);
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      margin-left: 4px;
    }
    .btn-wa:hover {
      background: #1eb956;
      color: #ffffff;
      transform: translateY(-2px) scale(1.12);
      box-shadow: 0 4px 12px rgba(37, 211, 102, 0.5);
    }

    .domain-tag {
      display: inline-block;
      padding: 4px 10px;
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 700;
      white-space: nowrap;
    }

    /* RESUME PDF VIEW STYLES */
    .resume-cell {
      display: flex;
      flex-direction: column;
      gap: 6px;
      min-width: 170px;
    }

    .resume-actions {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-view-pdf {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 7px 14px;
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.84rem;
      cursor: pointer;
      box-shadow: 0 3px 8px rgba(220, 38, 38, 0.28);
      transition: all 0.2s ease;
      text-decoration: none;
    }
    .btn-view-pdf:hover {
      background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
      transform: translateY(-1px);
      box-shadow: 0 5px 12px rgba(220, 38, 38, 0.38);
      color: #fff;
    }
    .btn-view-pdf i {
      font-size: 0.95rem;
    }

    .btn-icon-ext {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      background: #f1f5f9;
      color: #475569;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.82rem;
      transition: all 0.15s;
    }
    .btn-icon-ext:hover {
      background: #e2e8f0;
      color: #0f172a;
      transform: scale(1.05);
    }

    .resume-filename {
      font-size: 0.77rem;
      color: #64748b;
      display: flex;
      align-items: center;
      gap: 5px;
      max-width: 190px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .no-file {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      color: #94a3b8;
      font-size: 0.82rem;
      font-style: italic;
    }

    .link-portfolio {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #1767e8;
      font-weight: 600;
      text-decoration: none;
      background: #eef2ff;
      padding: 5px 10px;
      border-radius: 6px;
      font-size: 0.82rem;
      transition: background 0.15s;
    }
    .link-portfolio:hover {
      background: #e0e7ff;
      text-decoration: underline;
    }

    .empty-state {
      padding: 54px 20px;
      text-align: center;
      color: #64748b;
    }
    .empty-state i {
      font-size: 3rem;
      color: #cbd5e1;
      margin-bottom: 12px;
      display: block;
    }
    .empty-state p {
      margin: 0;
      font-size: 1rem;
      font-weight: 600;
    }

    .empty-search-state {
      padding: 48px 20px;
      text-align: center;
      color: #64748b;
      background: #f8fafc;
    }
    .empty-search-state i {
      font-size: 2.2rem;
      color: #94a3b8;
      margin-bottom: 10px;
      display: block;
    }
    .empty-search-state p {
      margin: 0 0 14px;
      font-size: 0.95rem;
      color: #475569;
    }
    .btn-clear-filter {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 16px;
      border-radius: 8px;
      background: #1767e8;
      color: #fff;
      border: none;
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: background 0.15s;
    }
    .btn-clear-filter:hover {
      background: #0f4cb5;
    }

    /* MODAL FOR DIRECT PDF PREVIEW */
    .pdf-modal-backdrop {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(15, 23, 42, 0.72);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      padding: 20px;
    }

    .pdf-modal-backdrop.open {
      display: flex;
    }

    .pdf-modal-container {
      background: #ffffff;
      width: min(1000px, 96vw);
      height: 90vh;
      border-radius: 18px;
      display: flex;
      flex-direction: column;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
      overflow: hidden;
      animation: modalSlide 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes modalSlide {
      from { transform: translateY(20px) scale(0.97); opacity: 0; }
      to { transform: translateY(0) scale(1); opacity: 1; }
    }

    .pdf-modal-header {
      padding: 14px 22px;
      background: #1e293b;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-shrink: 0;
    }

    .pdf-modal-title {
      font-weight: 700;
      font-size: 1.05rem;
      display: flex;
      align-items: center;
      gap: 10px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .pdf-modal-title i {
      color: #ef4444;
    }

    .pdf-modal-tools {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .pdf-modal-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      background: rgba(255, 255, 255, 0.12);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s;
    }
    .pdf-modal-btn:hover {
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
    }

    .pdf-modal-close {
      background: transparent;
      border: none;
      color: #cbd5e1;
      font-size: 1.3rem;
      cursor: pointer;
      padding: 4px 8px;
      line-height: 1;
      border-radius: 6px;
      transition: color 0.15s, background 0.15s;
    }
    .pdf-modal-close:hover {
      color: #fff;
      background: rgba(255, 255, 255, 0.15);
    }

    .pdf-modal-body {
      flex: 1;
      width: 100%;
      height: 100%;
      background: #f8fafc;
      position: relative;
    }

    .pdf-modal-body iframe {
      width: 100%;
      height: 100%;
      border: none;
      display: block;
    }

    @media (max-width: 768px) {
      .page { margin: 18px auto; }
      .card { padding: 18px; }
      .card-title { font-size: 1.25rem; }
      .pdf-modal-container { height: 96vh; }
      .search-box input { min-width: 180px; }
    }
  </style>
</head>
<body>

<main class="page">
  <div class="top-bar">
    <a class="back-btn" href="admin.php">
      <i class="fas fa-arrow-left"></i>
      <span>Back to Dashboard</span>
    </a>
    <?php if ($records): ?>
    <div class="search-toolbar">
      <select id="searchCategory" class="search-category" onchange="filterTable()">
        <option value="all">🔍 All Fields</option>
        <option value="name">👤 Name Only</option>
        <option value="phone">📞 Phone</option>
        <option value="email">✉️ Email</option>
        <?php if ($type === 'internship'): ?>
          <option value="domain">🎓 Domain</option>
          <option value="college">🏫 College / Edu</option>
        <?php elseif ($type === 'job'): ?>
          <option value="position">💼 Position</option>
        <?php else: ?>
          <option value="service">🛠️ Service</option>
        <?php endif; ?>
      </select>
      <div class="search-box">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="searchInput" placeholder="Search applicant, domain, phone..." autocomplete="off">
        <button type="button" id="searchClearBtn" class="search-clear-btn" onclick="clearSearch()" title="Clear search">&times;</button>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <section class="card">
    <div class="card-header">
      <h1 class="card-title">
        <i class="fas <?= htmlspecialchars($config[$type]['icon']) ?>"></i>
        <span><?= htmlspecialchars($config[$type]['title']) ?></span>
      </h1>
      <span class="badge-count">
        <i class="fas fa-users"></i>
        <span id="countText"><?= count($records) ?> Total <?= $type === 'contact' ? 'Enquiries' : 'Applicants' ?></span>
      </span>
    </div>

    <?php if (!$records): ?>
      <div class="empty-state">
        <i class="fas fa-folder-open"></i>
        <p>No submissions found for <?= htmlspecialchars($config[$type]['title']) ?> yet.</p>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table id="dataTable">
          <thead>
            <tr>
              <th class="sno-col">S.No</th>
              <?php foreach ($columns as $column): ?>
                <th>
                  <?php
                    if ($column === 'resume_file') echo 'Resume (PDF)';
                    elseif ($column === 'photo_file') echo 'Photo';
                    elseif ($column === 'dob') echo 'Date of Birth (DOB)';
                    else echo htmlspecialchars(ucwords(str_replace('_', ' ', $column)));
                  ?>
                </th>
              <?php endforeach; ?>
              <th class="date-col">Submitted Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($records as $index => $record): ?>
              <?php
                $nameVal    = strtolower((string)($record['fields']['name'] ?? ''));
                $emailVal   = strtolower((string)($record['fields']['email'] ?? ''));
                $phoneVal   = strtolower(preg_replace('/\D/', '', (string)($record['fields']['phone'] ?? '')));
                $domainVal  = strtolower((string)($record['fields']['domain'] ?? ($record['fields']['position'] ?? ($record['fields']['service'] ?? ''))));
                $collegeVal = strtolower((string)($record['fields']['college'] ?? '') . ' ' . (string)($record['fields']['education'] ?? ''));
                $allValues  = strtolower(implode(' ', array_filter(array_map('strval', $record['fields']))));
              ?>
              <tr class="data-row"
                  data-name="<?= htmlspecialchars($nameVal) ?>"
                  data-email="<?= htmlspecialchars($emailVal) ?>"
                  data-phone="<?= htmlspecialchars($phoneVal) ?>"
                  data-domain="<?= htmlspecialchars($domainVal) ?>"
                  data-college="<?= htmlspecialchars($collegeVal) ?>"
                  data-search="<?= htmlspecialchars($allValues) ?>">
                <td class="sno-col"><?= $index + 1 ?></td>
                <?php foreach ($columns as $column): ?>
                  <td>
                    <?php
                      $rawVal = trim((string)($record['fields'][$column] ?? ''));

                      if ($column === 'resume_file'):
                        if ($rawVal === '' || $rawVal === '-'):
                    ?>
                          <span class="no-file"><i class="fas fa-times-circle"></i> Not attached</span>
                    <?php
                        else:
                          $fileUrl = resolve_file_url($rawVal, 'resumes');
                          $originalName = $record['fields']['resume_file_name'] ?? basename($rawVal);
                          $ext = strtolower(pathinfo($fileUrl, PATHINFO_EXTENSION));
                          $isPdf = in_array($ext, ['pdf']);
                    ?>
                          <div class="resume-cell">
                            <div class="resume-actions">
                              <button type="button" class="btn-view-pdf" onclick="openPdfModal('<?= htmlspecialchars($fileUrl) ?>', '<?= htmlspecialchars($originalName) ?>')">
                                <i class="fas <?= $isPdf ? 'fa-file-pdf' : 'fa-file-lines' ?>"></i>
                                <span>View PDF</span>
                              </button>
                              <a href="<?= htmlspecialchars($fileUrl) ?>" target="_blank" rel="noopener" class="btn-icon-ext" title="Open PDF in new tab">
                                <i class="fas fa-arrow-up-right-from-square"></i>
                              </a>
                              <a href="<?= htmlspecialchars($fileUrl) ?>" download="<?= htmlspecialchars($originalName) ?>" class="btn-icon-ext" title="Download">
                                <i class="fas fa-download"></i>
                              </a>
                            </div>
                            <span class="resume-filename" title="<?= htmlspecialchars($originalName) ?>">
                              <i class="fas fa-paperclip"></i> <?= htmlspecialchars($originalName) ?>
                            </span>
                          </div>
                    <?php
                        endif;
                      elseif ($column === 'photo_file'):
                        if ($rawVal === '' || $rawVal === '-'):
                    ?>
                          <span class="no-file"><i class="fas fa-times-circle"></i> None</span>
                    <?php
                        else:
                          $photoUrl = resolve_file_url($rawVal, 'photos');
                    ?>
                          <a href="<?= htmlspecialchars($photoUrl) ?>" target="_blank" class="btn-icon-ext" title="View Photo">
                            <i class="fas fa-image"></i>
                          </a>
                    <?php
                        endif;
                      elseif ($column === 'email'):
                    ?>
                          <a href="mailto:<?= htmlspecialchars($rawVal) ?>" class="link-email">
                            <i class="fas fa-envelope"></i>
                            <span><?= htmlspecialchars($rawVal) ?></span>
                          </a>
                    <?php
                      elseif ($column === 'phone'):
                        $digits = preg_replace('/\D/', '', $rawVal);
                        $candName = trim((string)($record['fields']['name'] ?? 'Candidate'));
                        if ($candName === '') $candName = 'Candidate';

                        if ($type === 'internship') {
                            $domain = trim((string)($record['fields']['domain'] ?? ''));
                            $track = $domain !== '' ? " ($domain)" : '';
                            $waMsg = "Hello {$candName},\n\nThank you for applying for the Internship{$track} at Life Changers Ind! 🌟\n\nWe have received your application and resume. Our team is currently reviewing your profile and will connect with you shortly regarding the next steps.\n\nBest regards,\nLife Changers Ind\n📞 +91 94860 42369 | +91 99430 42369\n🌐 www.lifechangersind.com";
                        } elseif ($type === 'job') {
                            $position = trim((string)($record['fields']['position'] ?? ''));
                            $role = $position !== '' ? " for the position of {$position}" : '';
                            $waMsg = "Hello {$candName},\n\nThank you for applying{$role} at Life Changers Ind! 🌟\n\nWe have received your resume and application details. Our HR team is reviewing your profile and will get in touch with you shortly.\n\nBest regards,\nLife Changers Ind\n📞 +91 94860 42369 | +91 99430 42369\n🌐 www.lifechangersind.com";
                        } else {
                            $service = trim((string)($record['fields']['service'] ?? ($record['fields']['subject'] ?? '')));
                            $topic = $service !== '' ? " regarding {$service}" : '';
                            $waMsg = "Hello {$candName},\n\nThank you for reaching out to Life Changers Ind{$topic}! 🌟\n\nWe have received your enquiry and our team will get in touch with you shortly to assist you.\n\nBest regards,\nLife Changers Ind\n📞 +91 94860 42369 | +91 99430 42369\n🌐 www.lifechangersind.com";
                        }
                        $waUrl = 'https://wa.me/91' . substr($digits, -10) . '?text=' . rawurlencode($waMsg);
                    ?>
                          <div class="phone-cell">
                            <a href="tel:<?= htmlspecialchars($rawVal) ?>" class="link-phone">
                              <i class="fas fa-phone"></i>
                              <span><?= htmlspecialchars($rawVal) ?></span>
                            </a>
                            <?php if (strlen($digits) >= 10): ?>
                              <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn-wa" title="Send automatic Thank You message to <?= htmlspecialchars($candName) ?> on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                              </a>
                            <?php endif; ?>
                          </div>
                    <?php
                      elseif ($column === 'domain'):
                    ?>
                          <span class="domain-tag"><?= htmlspecialchars($rawVal) ?></span>
                    <?php
                      elseif ($column === 'portfolio'):
                        if (filter_var($rawVal, FILTER_VALIDATE_URL)):
                    ?>
                          <a href="<?= htmlspecialchars($rawVal) ?>" target="_blank" rel="noopener" class="link-portfolio">
                            <i class="fas fa-external-link-alt"></i> Portfolio
                          </a>
                    <?php
                        else:
                          echo htmlspecialchars($rawVal ?: '-');
                        endif;
                      elseif ($column === 'dob'):
                        $dobDisplay = '-';
                        if ($rawVal !== '' && $rawVal !== '-') {
                            $dobTime = strtotime($rawVal);
                            $dobDisplay = ($dobTime !== false && (int)date('Y', $dobTime) > 1900) ? date('d M Y', $dobTime) : $rawVal;
                        }
                    ?>
                          <span style="white-space:nowrap;font-weight:600;color:#334155;"><i class="far fa-calendar-alt text-primary me-1"></i> <?= htmlspecialchars($dobDisplay) ?></span>
                    <?php
                      elseif ($column === 'name'):
                    ?>
                          <span class="name-col"><?= htmlspecialchars($rawVal ?: '-') ?></span>
                    <?php
                      else:
                        echo nl2br(htmlspecialchars($rawVal ?: '-'));
                      endif;
                    ?>
                  </td>
                <?php endforeach; ?>
                <td class="date-col"><?= htmlspecialchars(date('d/m/Y h:i A', strtotime($record['submitted_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
            <tr id="noMatchRow" style="display: none;">
              <td colspan="<?= count($columns) + 2 ?>" class="empty-search-state">
                <i class="fas fa-magnifying-glass"></i>
                <p>No results found for "<strong id="searchQueryText"></strong>"</p>
                <button type="button" class="btn-clear-filter" onclick="clearSearch()">
                  <i class="fas fa-rotate-left"></i> Clear Filter
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<!-- MODAL TO VIEW PDF IN-PAGE -->
<div id="pdfModal" class="pdf-modal-backdrop" onclick="closeOnBackdrop(event)">
  <div class="pdf-modal-container">
    <div class="pdf-modal-header">
      <div class="pdf-modal-title">
        <i class="fas fa-file-pdf"></i>
        <span id="pdfModalTitle">Resume Preview</span>
      </div>
      <div class="pdf-modal-tools">
        <a id="pdfNewTabBtn" href="#" target="_blank" rel="noopener" class="pdf-modal-btn">
          <i class="fas fa-arrow-up-right-from-square"></i> Open in New Tab
        </a>
        <a id="pdfDownloadBtn" href="#" download class="pdf-modal-btn">
          <i class="fas fa-download"></i> Download
        </a>
        <button type="button" class="pdf-modal-close" onclick="closePdfModal()" title="Close">&times;</button>
      </div>
    </div>
    <div class="pdf-modal-body">
      <iframe id="pdfFrame" src="" title="PDF Viewer"></iframe>
    </div>
  </div>
</div>

<script>
function openPdfModal(url, title) {
  var modal = document.getElementById('pdfModal');
  var frame = document.getElementById('pdfFrame');
  var modalTitle = document.getElementById('pdfModalTitle');
  var newTabBtn = document.getElementById('pdfNewTabBtn');
  var downloadBtn = document.getElementById('pdfDownloadBtn');

  modalTitle.textContent = title || 'Resume Preview';
  frame.src = url;
  newTabBtn.href = url;
  downloadBtn.href = url;
  if (title) downloadBtn.download = title;

  modal.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closePdfModal() {
  var modal = document.getElementById('pdfModal');
  var frame = document.getElementById('pdfFrame');
  modal.classList.remove('open');
  frame.src = '';
  document.body.style.overflow = '';
}

function closeOnBackdrop(e) {
  if (e.target.id === 'pdfModal') {
    closePdfModal();
  }
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closePdfModal();
  }
});

/* SEARCH & REALTIME FILTER SYSTEM */
var searchInput = document.getElementById('searchInput');
var searchCategory = document.getElementById('searchCategory');
var searchClearBtn = document.getElementById('searchClearBtn');
var totalRecords = <?= count($records) ?>;
var recordTypeTitle = '<?= $type === 'contact' ? 'Enquiries' : 'Applicants' ?>';

function filterTable() {
  if (!searchInput) return;
  var query = searchInput.value.trim().toLowerCase();
  var category = searchCategory ? searchCategory.value : 'all';
  var rows = document.querySelectorAll('#dataTable tbody tr.data-row');
  var noMatchRow = document.getElementById('noMatchRow');
  var searchQueryText = document.getElementById('searchQueryText');
  var countBadge = document.getElementById('countText');

  if (searchClearBtn) {
    searchClearBtn.style.display = query.length > 0 ? 'flex' : 'none';
  }

  var visibleCount = 0;

  rows.forEach(function(row) {
    var match = false;

    if (query === '') {
      match = true;
    } else if (category === 'name') {
      match = (row.getAttribute('data-name') || '').indexOf(query) > -1;
    } else if (category === 'email') {
      match = (row.getAttribute('data-email') || '').indexOf(query) > -1;
    } else if (category === 'phone') {
      var phoneDigits = query.replace(/\D/g, '');
      match = (row.getAttribute('data-phone') || '').indexOf(phoneDigits || query) > -1;
    } else if (category === 'domain' || category === 'position' || category === 'service') {
      match = (row.getAttribute('data-domain') || '').indexOf(query) > -1;
    } else if (category === 'college') {
      match = (row.getAttribute('data-college') || '').indexOf(query) > -1;
    } else {
      // 'all' category - search across all candidate fields
      match = (row.getAttribute('data-search') || '').indexOf(query) > -1;
    }

    if (match) {
      row.style.display = '';
      visibleCount++;
      var snoCell = row.querySelector('.sno-col');
      if (snoCell) {
        snoCell.textContent = visibleCount;
      }
    } else {
      row.style.display = 'none';
    }
  });

  if (noMatchRow) {
    if (visibleCount === 0 && query !== '') {
      noMatchRow.style.display = '';
      if (searchQueryText) searchQueryText.textContent = searchInput.value;
    } else {
      noMatchRow.style.display = 'none';
    }
  }

  if (countBadge) {
    if (query === '' && category === 'all') {
      countBadge.textContent = totalRecords + ' Total ' + recordTypeTitle;
    } else {
      countBadge.textContent = visibleCount + ' of ' + totalRecords + ' ' + recordTypeTitle;
    }
  }
}

function clearSearch() {
  if (searchInput) {
    searchInput.value = '';
    searchInput.focus();
  }
  if (searchCategory) {
    searchCategory.value = 'all';
  }
  filterTable();
}

if (searchInput) {
  searchInput.addEventListener('input', filterTable);
  searchInput.addEventListener('keyup', filterTable);
  searchInput.addEventListener('search', filterTable);
}
</script>

</body>
</html>

<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
}
session_start();
$env = file_exists(__DIR__ . '/env.php') ? require __DIR__ . '/env.php' : [];
$ADMIN_PW = $env['ADMIN_PW'] ?? '7456';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $ADMIN_PW) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $login_error = "비밀번호가 올바르지 않습니다.";
    }
}

$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if ($is_logged_in) {
    require_once 'config.php';
    require_once 'seed.php';

    // Fetch all responses
    $stmt = $pdo->query("SELECT * FROM survey_responses ORDER BY created_at DESC");
    $responses = $stmt->fetchAll();

    // CSV Export Logic
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="survey_responses_' . date('Ymd_His') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputs($output, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
        
        fputcsv($output, ['ID', '유입 경로 (Q1)', '유입 경로 (기타)', '방문 목적 (Q2)', '첫인상 (Q3)', '정보 탐색 (Q4)', '유용한 콘텐츠 (Q5)', '추가 희망 기능 (Q6)', '추가 희망 기능 (기타)', '추천 의향 (Q7)', '제출일']);
        
        foreach ($responses as $row) {
            fputcsv($output, [
                $row['id'],
                $row['q1_path'],
                $row['q1_other'],
                $row['q2_info'],
                $row['q3_impression'],
                $row['q4_find'],
                $row['q5_content'],
                $row['q6_feature'],
                $row['q6_other'],
                $row['q7_score'] !== null ? $row['q7_score'] : '',
                $row['created_at']
            ]);
        }
        fclose($output);
        exit;
    }

    $total_responses = count($responses);

    // Calculate average NPS (Q7)
    $nps_sum = 0;
    $nps_count = 0;
    
    // Detailed stats
    $path_stats = [];
    $q2_stats = [];
    $q3_stats = [];
    $q6_stats = [];
    $nps_dist = array_fill(0, 11, 0);

    foreach ($responses as $row) {
        if ($row['q7_score'] !== null) {
            $nps_sum += $row['q7_score'];
            $nps_count++;
            $nps_dist[$row['q7_score']]++;
        }

        // Q1
        $p = $row['q1_path'];
        if ($p === '기타' && $row['q1_other']) $p = '기타 (' . $row['q1_other'] . ')';
        if ($p) $path_stats[$p] = ($path_stats[$p] ?? 0) + 1;

        // Q2
        if ($row['q2_info']) {
            foreach (explode(', ', $row['q2_info']) as $i) {
                if (trim($i)) $q2_stats[trim($i)] = ($q2_stats[trim($i)] ?? 0) + 1;
            }
        }
        
        // Q3
        if ($row['q3_impression']) {
            $q3 = $row['q3_impression'];
            $q3_stats[$q3] = ($q3_stats[$q3] ?? 0) + 1;
        }

        // Q6
        if ($row['q6_feature']) {
            foreach (explode(', ', $row['q6_feature']) as $f) {
                $f = trim($f);
                if ($f) {
                    if ($f === '기타' && $row['q6_other']) $f = '기타: ' . $row['q6_other'];
                    $q6_stats[$f] = ($q6_stats[$f] ?? 0) + 1;
                }
            }
        }
    }
    $avg_nps = $nps_count > 0 ? round($nps_sum / $nps_count, 1) : 0;
    arsort($path_stats);
    arsort($q2_stats);
    arsort($q3_stats);
    arsort($q6_stats);
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>설문조사 관리도구</title>
    <link href="https://fonts.googleapis.com/css2?family=Pretendard:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
        }
        .stat-value {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 20px var(--accent-glow);
        }
        .stat-label {
            color: var(--text-muted);
            font-size: 1.1rem;
        }
        
        /* Admin Table */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            backdrop-filter: blur(24px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }
        th, td {
            padding: 1.2rem;
            border-bottom: 1px solid var(--panel-border);
        }
        th {
            background: var(--input-bg);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
        }
        td {
            font-size: 0.95rem;
            color: var(--text-main);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(128,128,128,0.1); }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            background: rgba(59, 130, 246, 0.15);
            color: var(--accent);
            border: 1px solid rgba(59, 130, 246, 0.3);
            display: inline-block;
        }
        .badge.success {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body>
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle Theme">
        <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
        <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
    </button>

    <div class="background-elements">
        <div class="blob blob-1"></div>
        <div class="blob blob-2" style="background: #ec4899; right: -100px; left: auto; bottom: auto; top: 40%;"></div>
    </div>

    <div class="admin-container">
        <?php if (!$is_logged_in): ?>
            <div class="container" style="max-width: 500px; padding: 5rem 1.5rem; text-align: center;">
                <div class="question-card glass" style="padding: 4rem 2rem;">
                    <div style="margin-bottom: 2rem; display: flex; justify-content: center;">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <h1 style="margin-bottom: 1rem; color: var(--text-main);">관리자 로그인</h1>
                    <p style="color: var(--text-muted); margin-bottom: 2.5rem;">대시보드에 접근하려면 비밀번호를 입력해주세요.</p>
                    
                    <form method="POST" action="admin.php">
                        <input type="password" name="password" class="text-input" placeholder="비밀번호 4자리" style="text-align: center; font-size: 1.25rem; letter-spacing: 0.5em; margin-bottom: 1.5rem;" required autofocus>
                        <?php if (isset($login_error)): ?>
                            <p style="color: #ef4444; margin-top: -0.5rem; margin-bottom: 1.5rem; font-size: 0.95rem; font-weight: 500;"><?= $login_error ?></p>
                        <?php endif; ?>
                        <button type="submit" class="submit-btn" style="width: 100%; justify-content: center;">접속하기</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <header class="form-header glass" style="padding: 2rem; display: flex; justify-content: space-between; align-items: center; text-align: left;">
                <h1 style="margin-bottom: 0;">방문자 피드백 대시보드</h1>
                <a href="?logout=1" class="submit-btn" style="padding: 0.6rem 1.2rem; font-size: 0.95rem; background: rgba(239, 68, 68, 0.1); box-shadow: none; border: 1px solid rgba(239, 68, 68, 0.4); color: #ef4444;">로그아웃</a>
            </header>

        <div class="stats-grid">
            <div class="stat-card glass">
                <div class="stat-value"><?= $total_responses ?></div>
                <div class="stat-label">총 응답 수</div>
            </div>
            <div class="stat-card glass">
                <div class="stat-value"><?= $avg_nps ?> / 10</div>
                <div class="stat-label">평균 추천 의향 (NPS)</div>
            </div>
            <div class="stat-card glass" style="text-align: left;">
                <div class="stat-label" style="margin-bottom: 1rem; text-align: center;">주요 유입 경로 TOP 3</div>
                <?php 
                $count = 0;
                foreach ($path_stats as $path => $pct) {
                    if ($count >= 3) break;
                    echo "<div style='display:flex; justify-content:space-between; margin-bottom:0.5rem;'>
                            <span style='color:var(--text-main);'>$path</span>
                            <span style='color:var(--accent); font-weight:bold;'>{$pct}명</span>
                          </div>";
                    $count++;
                }
                if (empty($path_stats)) echo "<div style='text-align:center; color:var(--text-muted);'>데이터 없음</div>";
                ?>
            </div>
        </div>

        <!-- Charts Section -->
        <h2 style="margin-bottom: 1.5rem; color: var(--text-main); font-size: 1.5rem;">상세 통계 (Charts)</h2>
        <div class="charts-layout" style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 3rem;">
            
            <!-- Row 1 -->
            <div class="stat-card glass" style="padding: 1.5rem; height: 350px; display: flex; flex-direction: column;">
                <h3 style="margin-bottom: 1rem; color: var(--text-muted); font-size: 1.05rem; text-align: left;">유입 경로 분포 (Q1)</h3>
                <div style="position: relative; flex: 1;"><canvas id="chartQ1"></canvas></div>
            </div>
            <div class="stat-card glass" style="padding: 1.5rem; height: 350px; display: flex; flex-direction: column;">
                <h3 style="margin-bottom: 1rem; color: var(--text-muted); font-size: 1.05rem; text-align: left;">주요 방문 목적 (Q2)</h3>
                <div style="position: relative; flex: 1;"><canvas id="chartQ2"></canvas></div>
            </div>

            <!-- Row 2 -->
            <div class="stat-card glass" style="padding: 1.5rem; height: 350px; display: flex; flex-direction: column;">
                <h3 style="margin-bottom: 1rem; color: var(--text-muted); font-size: 1.05rem; text-align: left;">첫인상 평가 (Q3)</h3>
                <div style="position: relative; flex: 1;"><canvas id="chartQ3"></canvas></div>
            </div>
            <div class="stat-card glass" style="padding: 1.5rem; height: 350px; display: flex; flex-direction: column;">
                <h3 style="margin-bottom: 1rem; color: var(--text-muted); font-size: 1.05rem; text-align: left;">추천 의향 점수 (NPS) 분포</h3>
                <div style="position: relative; flex: 1;"><canvas id="chartNPS"></canvas></div>
            </div>

        </div>

        <style>
            @media (max-width: 900px) {
                .charts-layout {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="color: var(--text-main); font-size: 1.5rem; margin: 0;">응답 데이터 (Raw Data)</h2>
            <a href="?export=csv" class="submit-btn" style="padding: 0.6rem 1.2rem; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                CSV 다운로드
            </a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>유입 경로 (Q1)</th>
                        <th>방문 목적 (Q2)</th>
                        <th>첫인상 (Q3)</th>
                        <th>정보 탐색 (Q4)</th>
                        <th>유용한 콘텐츠 (Q5)</th>
                        <th>추가 희망 기능 (Q6)</th>
                        <th>추천 의향 (Q7)</th>
                        <th>제출일</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($responses as $row): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td>
                                <?= htmlspecialchars($row['q1_path']) ?>
                                <?php if($row['q1_path'] == '기타' && $row['q1_other']) echo '('.htmlspecialchars($row['q1_other']).')'; ?>
                            </td>
                            <td>
                                <?php 
                                $infos = explode(', ', $row['q2_info']);
                                foreach($infos as $i) {
                                    if(trim($i)) echo "<span class='badge' style='margin-right:4px;'>".htmlspecialchars($i)."</span>";
                                }
                                ?>
                            </td>
                            <td><?= htmlspecialchars($row['q3_impression']) ?></td>
                            <td><?= htmlspecialchars($row['q4_find']) ?></td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($row['q5_content']) ?>">
                                <?= htmlspecialchars($row['q5_content'] ?: '-') ?>
                            </td>
                            <td>
                                <?php 
                                $feats = explode(', ', $row['q6_feature']);
                                foreach($feats as $f) {
                                    if(trim($f)) {
                                        if ($f === '기타' && $row['q6_other']) {
                                            $f = '기타: ' . $row['q6_other'];
                                        }
                                        echo "<span class='badge success' style='margin-right:4px;'>".htmlspecialchars($f)."</span>";
                                    }
                                }
                                ?>
                            </td>
                            <td style="text-align: center; font-weight: bold; color: var(--accent);"><?= $row['q7_score'] !== null ? $row['q7_score'] : '-' ?></td>
                            <td style="color: var(--text-muted);"><?= date('Y-m-d H:i', strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($responses)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 3rem; color: var(--text-muted);">제출된 응답이 없습니다.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // --- Theme Toggle Logic ---
        const themeToggle = document.getElementById('themeToggle');
        const currentTheme = localStorage.getItem('theme');

        if (currentTheme === 'light') {
            document.documentElement.classList.add('light-mode');
        }

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('light-mode');
            const theme = document.documentElement.classList.contains('light-mode') ? 'light' : 'dark';
            localStorage.setItem('theme', theme);
            
            // Update charts if they exist
            if (typeof updateChartThemes === 'function') {
                updateChartThemes();
            }
        });
    </script>
    
    <?php if ($is_logged_in): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const q1Data = <?= json_encode(['labels' => array_keys($path_stats), 'data' => array_values($path_stats)]) ?>;
        const q2Data = <?= json_encode(['labels' => array_keys($q2_stats), 'data' => array_values($q2_stats)]) ?>;
        const q3Data = <?= json_encode(['labels' => array_keys($q3_stats), 'data' => array_values($q3_stats)]) ?>;
        const npsData = <?= json_encode(['labels' => array_keys($nps_dist), 'data' => array_values($nps_dist)]) ?>;

        Chart.defaults.font.family = "'Pretendard', sans-serif";
        
        function getGridColor() { return document.documentElement.classList.contains('light-mode') ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)'; }
        function getTextColor() { return document.documentElement.classList.contains('light-mode') ? '#64748b' : '#94a3b8'; }

        // Gradient generation function
        const ctx = document.getElementById('chartQ2').getContext('2d');
        function createGradient(colorStart, colorEnd) {
            const grad = ctx.createLinearGradient(0, 0, 0, 400);
            grad.addColorStop(0, colorStart);
            grad.addColorStop(1, colorEnd);
            return grad;
        }

        const bgColors = [
            'rgba(59, 130, 246, 0.8)', 'rgba(16, 185, 129, 0.8)', 'rgba(245, 158, 11, 0.8)', 
            'rgba(239, 68, 68, 0.8)', 'rgba(139, 92, 246, 0.8)', 'rgba(236, 72, 153, 0.8)',
            'rgba(14, 165, 233, 0.8)', 'rgba(168, 85, 247, 0.8)'
        ];
        
        const gradientBlue = createGradient('rgba(59, 130, 246, 0.9)', 'rgba(59, 130, 246, 0.2)');
        const gradientPurple = createGradient('rgba(139, 92, 246, 0.9)', 'rgba(139, 92, 246, 0.2)');

        const chartConfig = { 
            plugins: { 
                legend: { position: 'right', labels: { color: getTextColor(), padding: 15, font: { size: 11, family: "'Pretendard', sans-serif" } } },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.85)',
                    titleColor: '#fff',
                    bodyColor: '#e2e8f0',
                    padding: 12,
                    cornerRadius: 8,
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    displayColors: false
                }
            }, 
            maintainAspectRatio: false 
        };

        const c1 = new Chart(document.getElementById('chartQ1'), {
            type: 'doughnut',
            data: { labels: q1Data.labels, datasets: [{ data: q1Data.data, backgroundColor: bgColors, borderWidth: 0, hoverOffset: 4 }] },
            options: { ...chartConfig, cutout: '65%' }
        });

        const c2 = new Chart(document.getElementById('chartQ2'), {
            type: 'bar',
            data: { labels: q2Data.labels, datasets: [{ label: '방문 횟수', data: q2Data.data, backgroundColor: gradientBlue, borderRadius: 6, borderSkipped: false }] },
            options: { 
                maintainAspectRatio: false,
                plugins: { ...chartConfig.plugins, legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: getGridColor(), borderDash: [5, 5] }, ticks: { stepSize: 1, color: getTextColor(), padding: 10 } },
                    x: { grid: { display: false }, ticks: { color: getTextColor(), maxRotation: 45, minRotation: 45, font: {size: 10} } }
                }
            }
        });

        const c3 = new Chart(document.getElementById('chartQ3'), {
            type: 'pie',
            data: { labels: q3Data.labels, datasets: [{ data: q3Data.data, backgroundColor: bgColors, borderWidth: 0, hoverOffset: 4 }] },
            options: chartConfig
        });

        const c4 = new Chart(document.getElementById('chartNPS'), {
            type: 'bar',
            data: { labels: npsData.labels, datasets: [{ label: '응답 수', data: npsData.data, backgroundColor: gradientPurple, borderRadius: 6, borderSkipped: false }] },
            options: { 
                maintainAspectRatio: false,
                plugins: { ...chartConfig.plugins, legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: getGridColor(), borderDash: [5, 5] }, ticks: { stepSize: 1, color: getTextColor(), padding: 10 } },
                    x: { grid: { display: false }, ticks: { color: getTextColor() } }
                }
            }
        });

        window.updateChartThemes = function() {
            const gridColor = getGridColor();
            const textColor = getTextColor();
            [c1, c2, c3, c4].forEach(c => {
                if (c.options.scales && c.options.scales.y) {
                    c.options.scales.y.grid.color = gridColor;
                    c.options.scales.y.ticks.color = textColor;
                    c.options.scales.x.ticks.color = textColor;
                }
                if (c.options.plugins.legend) {
                    c.options.plugins.legend.labels.color = textColor;
                }
                c.update();
            });
        };
    </script>
    <?php endif; ?>
</body>
</html>

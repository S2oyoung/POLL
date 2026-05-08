<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1_path = $_POST['q1_path'] ?? '';
    $q1_other = $_POST['q1_other'] ?? '';
    
    $q2_info_arr = $_POST['q2_info'] ?? [];
    $q2_info = is_array($q2_info_arr) ? implode(', ', $q2_info_arr) : '';
    
    $q3_impression = $_POST['q3_impression'] ?? '';
    $q4_find = $_POST['q4_find'] ?? '';
    $q5_content = $_POST['q5_content'] ?? '';
    
    $q6_feature_arr = $_POST['q6_feature'] ?? [];
    $q6_feature = is_array($q6_feature_arr) ? implode(', ', $q6_feature_arr) : '';
    $q6_other = $_POST['q6_other'] ?? '';
    
    $q7_score = isset($_POST['q7_score']) ? (int)$_POST['q7_score'] : null;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO survey_responses 
            (q1_path, q1_other, q2_info, q3_impression, q4_find, q5_content, q6_feature, q6_other, q7_score) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $q1_path, $q1_other, $q2_info, $q3_impression, $q4_find, $q5_content, $q6_feature, $q6_other, $q7_score
        ]);
        
        $success = true;
    } catch (PDOException $e) {
        $success = false;
        $error = $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료</title>
    <link href="https://fonts.googleapis.com/css2?family=Pretendard:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
</head>
<body>
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle Theme">
        <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
        <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
    </button>

    <div class="background-elements">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <div class="container" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
        <div class="question-card glass" style="text-align: center; padding: 4rem 2rem;">
            <?php if (isset($success) && $success): ?>
                <div class="success-icon" style="margin: 0 auto 1.5rem; width: 80px; height: 80px; background: rgba(16, 185, 129, 0.1); color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                <h1 style="margin-bottom: 1rem; color: var(--text-main);">감사합니다!</h1>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">소중한 피드백이 성공적으로 제출되었습니다.<br>더 나은 서비스로 보답하겠습니다.</p>
                <a href="index.php" class="submit-btn" style="display: inline-flex; text-decoration: none;">메인으로 돌아가기</a>
            <?php else: ?>
                <div class="error-icon" style="margin: 0 auto 1.5rem; width: 80px; height: 80px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                </div>
                <h1 style="margin-bottom: 1rem; color: var(--text-main);">오류 발생</h1>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">제출 중 문제가 발생했습니다.<br><?= htmlspecialchars($error ?? '알 수 없는 오류') ?></p>
                <button onclick="history.back()" class="submit-btn" style="display: inline-flex; background: rgba(255,255,255,0.1);">다시 시도</button>
            <?php endif; ?>
        </div>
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
        });
    </script>
</body>
</html>

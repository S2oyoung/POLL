<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>웹사이트 방문자 피드백 설문조사</title>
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

    <div class="container">
        <header class="form-header glass">
            <h1>홈페이지 방문 피드백 부탁드립니다</h1>
            <p>소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST" class="survey-form">
            
            <!-- Q1 -->
            <div class="question-card glass">
                <h2 class="question-title">1. 어떤 경로로 이 사이트를 방문하셨나요? <span class="required">*</span></h2>
                <div class="options-group">
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="검색 엔진" required>
                        <span class="custom-radio"></span>
                        검색 엔진 (Google, Naver 등)
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="SNS">
                        <span class="custom-radio"></span>
                        SNS (Instagram, Facebook, Threads 등)
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="지인 추천">
                        <span class="custom-radio"></span>
                        지인 추천
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="포트폴리오/작품 링크">
                        <span class="custom-radio"></span>
                        포트폴리오/작품 링크
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="우연히 발견">
                        <span class="custom-radio"></span>
                        우연히 발견
                    </label>
                    <label class="radio-label has-text-input">
                        <input type="radio" name="q1_path" value="기타" id="q1_other_radio">
                        <span class="custom-radio"></span>
                        기타:
                        <input type="text" name="q1_other" class="inline-text-input" placeholder="직접 입력" onfocus="document.getElementById('q1_other_radio').checked = true;">
                    </label>
                </div>
            </div>

            <!-- Q2 -->
            <div class="question-card glass">
                <h2 class="question-title">2. 어떤 정보를 찾으러 오셨나요? <span class="subtitle">(중복 선택 가능)</span></h2>
                <div class="options-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="바이브 코딩 학습 자료">
                        <span class="custom-checkbox"></span>
                        바이브 코딩 학습 자료
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="디자인/일러스트 작품">
                        <span class="custom-checkbox"></span>
                        디자인/일러스트 작품
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="강의/워크샵 정보">
                        <span class="custom-checkbox"></span>
                        강의/워크샵 정보
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="교수/전문가 프로필">
                        <span class="custom-checkbox"></span>
                        교수/전문가 프로필
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="프로젝트 협업 문의">
                        <span class="custom-checkbox"></span>
                        프로젝트 협업 문의
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q2_info[]" value="그냥 둘러보기">
                        <span class="custom-checkbox"></span>
                        그냥 둘러보기
                    </label>
                </div>
            </div>

            <!-- Q3 -->
            <div class="question-card glass">
                <h2 class="question-title">3. 사이트의 첫인상은 어떠셨나요? <span class="required">*</span></h2>
                <div class="options-group">
                    <label class="radio-label"><input type="radio" name="q3_impression" value="매우 인상적이고 독창적" required><span class="custom-radio"></span>매우 인상적이고 독창적</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="깔끔하고 전문적"><span class="custom-radio"></span>깔끔하고 전문적</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="평범하지만 무난함"><span class="custom-radio"></span>평범하지만 무난함</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="약간 혼란스러움"><span class="custom-radio"></span>약간 혼란스러움</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="개선이 많이 필요함"><span class="custom-radio"></span>개선이 많이 필요함</label>
                </div>
            </div>

            <!-- Q4 -->
            <div class="question-card glass">
                <h2 class="question-title">4. 원하는 정보를 찾기 쉬웠나요? <span class="required">*</span></h2>
                <div class="options-group">
                    <label class="radio-label"><input type="radio" name="q4_find" value="매우 쉬웠다 (직관적)" required><span class="custom-radio"></span>매우 쉬웠다 (직관적)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="쉬웠다 (조금 탐색 필요)"><span class="custom-radio"></span>쉬웠다 (조금 탐색 필요)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="보통이다"><span class="custom-radio"></span>보통이다</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="어려웠다 (구조 파악 힘듦)"><span class="custom-radio"></span>어려웠다 (구조 파악 힘듦)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="찾지 못했다"><span class="custom-radio"></span>찾지 못했다</label>
                </div>
            </div>

            <!-- Q5 -->
            <div class="question-card glass">
                <h2 class="question-title">5. 가장 인상 깊었거나 유용했던 콘텐츠는?</h2>
                <p class="question-desc">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 등 구체적으로 적어주세요.</p>
                <textarea name="q5_content" rows="4" class="text-input" placeholder="여기에 답변을 작성해주세요..."></textarea>
            </div>

            <!-- Q6 -->
            <div class="question-card glass">
                <h2 class="question-title">6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</h2>
                <div class="options-group">
                    <label class="checkbox-label"><input type="checkbox" name="q6_feature[]" value="온라인 코딩 에디터/플레이그라운드"><span class="custom-checkbox"></span>온라인 코딩 에디터/플레이그라운드</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_feature[]" value="강의 일정/신청 시스템"><span class="custom-checkbox"></span>강의 일정/신청 시스템</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_feature[]" value="커뮤니티/댓글 기능"><span class="custom-checkbox"></span>커뮤니티/댓글 기능</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_feature[]" value="작품 다운로드/공유 기능"><span class="custom-checkbox"></span>작품 다운로드/공유 기능</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_feature[]" value="뉴스레터 구독"><span class="custom-checkbox"></span>뉴스레터 구독</label>
                    
                    <label class="checkbox-label has-text-input">
                        <input type="checkbox" name="q6_feature[]" value="기타" id="q6_other_check">
                        <span class="custom-checkbox"></span>
                        기타:
                        <input type="text" name="q6_other" class="inline-text-input" placeholder="직접 입력" onfocus="document.getElementById('q6_other_check').checked = true;">
                    </label>
                </div>
            </div>

            <!-- Q7 -->
            <div class="question-card glass">
                <h2 class="question-title">7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요? <span class="required">*</span></h2>
                <div class="nps-container">
                    <div class="nps-labels">
                        <span>0 (절대 아니다)</span>
                        <span>10 (적극 추천)</span>
                    </div>
                    <div class="nps-options">
                        <?php for($i=0; $i<=10; $i++): ?>
                            <label class="nps-label">
                                <input type="radio" name="q7_score" value="<?= $i ?>" required>
                                <div class="nps-circle"><?= $i ?></div>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="submit-wrapper">
                <button type="submit" class="submit-btn">제출하기 <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></button>
                <p class="submit-note">소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
            </div>
        </form>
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

        // --- Radio Button Uncheck Logic ---
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('click', function(e) {
                if (this.dataset.waschecked === 'true') {
                    this.checked = false;
                    this.dataset.waschecked = 'false';
                } else {
                    // Uncheck others in the same group
                    document.querySelectorAll(`input[name="${this.name}"]`).forEach(r => {
                        r.dataset.waschecked = 'false';
                    });
                    this.dataset.waschecked = 'true';
                }
            });
        });
    </script>
</body>
</html>

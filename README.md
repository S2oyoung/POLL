# 📊 방문자 피드백 설문조사 시스템 (Feedback Survey System)

현대적인 **글래스모피즘(Glassmorphism)** 디자인과 **다크/라이트 모드**를 지원하는 방문자 피드백 설문조사 및 관리자 대시보드 시스템입니다. PHP와 MySQL을 기반으로 구축되었으며, Chart.js를 이용한 다이나믹한 통계 시각화 및 CSV 다운로드 기능을 제공합니다.

## ✨ 주요 기능

*   **동적 설문 폼 (Dynamic Survey Form)**
    *   글래스모피즘 기반의 미려한 UI 요소 (Radio/Checkbox)
    *   시스템 환경을 감지하고 사용자가 직접 제어할 수 있는 완벽한 다크/라이트 모드 토글 (FOUC 깜빡임 현상 원천 방지)
    *   NPS(순수 고객 추천 지수) 점수 측정 기능
*   **관리자 대시보드 (Admin Dashboard)**
    *   비밀번호 기반의 세션 보안 로그인 메커니즘
    *   **Chart.js**를 활용한 다이나믹 통계 그래프 (테마 토글 시 그리드/글씨 색상 실시간 연동 및 부드러운 그라데이션 적용)
        *   유입 경로 분포 (Doughnut Chart)
        *   주요 방문 목적 (Bar Chart)
        *   첫인상 평가 (Pie Chart)
        *   추천 의향 점수 분포 (Bar Chart)
    *   수집된 원본 데이터(Raw Data) 조회 및 관리
*   **데이터 내보내기 (CSV Export)**
    *   클릭 한 번으로 전체 응답 데이터를 엑셀 호환 CSV 형식으로 즉시 다운로드 (UTF-8 BOM 적용으로 한글 깨짐 방지)
*   **보안 및 편의 기능**
    *   `env.php`를 활용한 데이터베이스 자격 증명 및 관리자 비밀번호 분리
    *   샘플 데이터 자동 주입기(`seed.php`) 연동으로 초기 세팅 후 로그인 시 즉각적인 대시보드 데이터 테스트 가능

## 🛠 기술 스택

*   **Backend:** PHP 8.x
*   **Database:** MySQL (PDO 기반 안전한 연결 처리)
*   **Frontend:** HTML5, Vanilla CSS3, Vanilla JavaScript, Chart.js (v4)

## 🚀 설치 및 실행 방법

### 1. 프로젝트 복제 (Clone)
```bash
git clone https://github.com/your-username/your-repository.git
cd your-repository
```

### 2. 환경 변수 설정
보안을 위해 데이터베이스 접속 정보와 관리자 비밀번호를 설정해야 합니다.
프로젝트 폴더 내에 있는 템플릿 파일을 복사하여 `env.php`를 생성합니다.
```bash
cp env.example.php env.php
```
`env.php` 파일을 열고 본인의 로컬/서버 환경에 맞게 값을 수정합니다.
```php
<?php
return [
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_USER' => 'root',
    'DB_PASS' => '본인의_DB_비밀번호', // MAMP의 경우 보통 'root'
    'DB_NAME' => 'POLL_',
    'ADMIN_PW' => '7456' // 관리자 페이지 접속용 비밀번호
];
```

### 3. 데이터베이스 자동 세팅
본 프로젝트는 **오토 마이그레이션**을 지원합니다.
수동으로 SQL 명령어를 입력할 필요 없이, 서버를 켜고 브라우저에서 메인 파일(`index.php`)에 최초 1회 접속하기만 하면 자동으로 데이터베이스(`POLL_`)와 필수 테이블(`survey_responses`)이 생성됩니다.

### 4. 로컬 서버 실행
MAMP, XAMPP 등의 로컬 APM 서버를 이용하거나, 내장 PHP 서버를 이용해 실행할 수 있습니다.
```bash
# PHP 내장 서버 사용 시 예시
php -S localhost:8000
```
*   **설문조사 메인:** `http://localhost:8000/index.php`
*   **관리자 페이지:** `http://localhost:8000/admin.php`

### 5. 샘플 데이터 자동 생성 가이드
설치 후 아무 데이터가 없는 상태에서 `admin.php`에 최초 로그인하면, 대시보드의 화려한 차트를 바로 확인해볼 수 있도록 **50개의 사실적인 샘플 응답 데이터가 데이터베이스에 자동으로 삽입**됩니다.

## 📁 디렉토리 구조

```text
📂 POLL/
 ┣ 📜 config.php       # DB 연결 설정 및 자동 테이블 생성 로직
 ┣ 📜 env.example.php  # 환경 변수 설정 가이드 템플릿
 ┣ 📜 index.php        # 사용자 대상 피드백 설문 폼 메인
 ┣ 📜 submit.php       # 설문 제출 데이터 처리 컨트롤러
 ┣ 📜 admin.php        # 관리자 대시보드 (비밀번호 보호, 차트, CSV)
 ┣ 📜 seed.php         # 샘플 데이터 생성 및 글래스모피즘 결과 화면
 ┣ 📜 style.css        # 전체 시스템 공용 스타일시트 (테마, 글래스모피즘)
 ┗ 📜 README.md        # 프로젝트 기술서 및 설명서
```

## 🔒 보안 권고사항
*   실제 프로덕션 환경에 배포 시 실제 비밀번호가 담긴 `env.php` 파일이 외부에 절대 노출되지 않도록 주의하세요. (현재 `.gitignore`에 이미 등록되어 있어 Git을 통해 업로드되지 않습니다.)
*   본 프로젝트는 `git filter-branch`를 통해 기존 과거 Git 커밋 내역에서도 하드코딩되었던 비밀번호 흔적을 완벽히 소각 완료한 안전한 저장소입니다.

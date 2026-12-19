# WooCommerce 플러그인 개발 - VS Code IDE 완전 설정 패키지

> **작성일**: 2025-11-11
> **목적**: WooCommerce 플러그인 개발을 위한 완전한 VS Code 환경 구축
> **난이도**: 초보자도 가능 (5~10분 소요)

---

## 📦 포함된 파일

### 📄 문서 파일
- **docs/PHASE1_TASK_C_IDE_SETUP.md** - 완전 설정 가이드 (모든 세부사항 포함)
- **docs/QUICK_START_IDE_SETUP.md** - 빠른 시작 가이드 (5분 완성)

### ⚙️ 설정 파일
- **.vscode/settings.json** - 워크스페이스 설정 (PHP, WordPress, WooCommerce 최적화)
- **.vscode/launch.json** - XDebug 디버깅 설정
- **.vscode/extensions.json** - 권장 확장 목록
- **.vscode/tasks.json** - 빌드 및 테스트 태스크
- **.vscode/php-snippets.code-snippets** - 커스텀 PHP 스니펫 (10개)
- **.editorconfig** - 에디터 설정 표준
- **xdebug.ini** - XDebug 설정

### 🔧 자동화 스크립트
- **install-vscode-extensions.sh** - 확장 일괄 설치 (26개)
- **vscode-setup-check.sh** - 설정 검증 및 점수 측정

---

## 🚀 빠른 시작 (3단계)

### 1단계: 확장 설치

```bash
cd /home/ubuntu/WooCommerce
./install-vscode-extensions.sh
```

**설치되는 확장 (26개)**:
- PHP Intelephense (자동완성, 타입 추론)
- WordPress Hooks IntelliSense
- WooCommerce Snippets
- PHP Debug (XDebug)
- GitLens
- Thunder Client (API 테스트)
- Prettier, ESLint, PHPCS
- Todo Tree, Better Comments
- Docker 지원
- 기타 유틸리티 (20개)

### 2단계: VS Code 재시작

```bash
code . --reuse-window
```

### 3단계: 검증

```bash
./vscode-setup-check.sh
```

**예상 점수**: 90~100점 (우수)

---

## 📚 주요 기능

### ✅ PHP 개발 기능
- **자동완성**: WordPress/WooCommerce 함수 실시간 제안
- **정의 이동 (F12)**: 함수/클래스 정의로 즉시 이동
- **타입 추론**: Intelephense가 변수 타입 자동 분석
- **코딩 표준 검사**: WordPress Coding Standards (PHPCS)
- **자동 포맷팅**: Prettier/PHPCBF로 코드 정리

### 🐞 디버깅 기능
- **XDebug 통합**: 브레이크포인트, 변수 검사, 스택 추적
- **Docker 지원**: 컨테이너 내부 디버깅
- **WP-CLI 디버깅**: 명령줄 도구 디버깅
- **실시간 로그**: Debug Console에서 로그 확인

### 🎨 코드 스니펫 (단축키)
- `wcaction` → WooCommerce 액션 훅 템플릿
- `wcfilter` → WooCommerce 필터 훅 템플릿
- `wcmetabox` → 제품 메타박스 전체 코드
- `wpajax` → AJAX 핸들러 템플릿
- `wcapi` → REST API 엔드포인트
- `wpcpt` → 커스텀 포스트 타입
- `wpshortcode` → 숏코드 템플릿
- `wcemail` → WooCommerce 이메일 클래스
- `wpnonce` → Nonce 검증 코드
- `wpsanitize` → 입력값 sanitize

### 🧪 테스트 및 빌드
- **PHPCS 검사**: `Ctrl+Shift+B` → "PHPCS Check"
- **PHPCBF 자동 수정**: 태스크에서 "Auto Fix" 실행
- **PHPUnit 테스트**: 태스크에서 "Run PHPUnit Tests"
- **플러그인 ZIP 빌드**: 태스크에서 "Build Plugin ZIP"

### 🌐 API 테스트
- **Thunder Client**: GUI 기반 REST API 테스트
- **REST Client**: .http 파일로 API 테스트
- **저장 위치**: `.vscode/thunder-tests/` (자동 생성)

### 📊 Git 통합
- **GitLens**: 코드 라인별 Git 히스토리
- **Git Graph**: 브랜치 시각화
- **Git History**: 커밋 로그 검색

---

## 🎯 설정 항목 상세

### settings.json 주요 설정

```json
{
  // PHP Intelephense
  "intelephense.stubs": ["wordpress", "woocommerce"],
  "php.suggest.basic": false,

  // WordPress 설정
  "wordpress-toolbox.textDomain": "your-plugin-textdomain",
  "wordpress-toolbox.prefix": "your_prefix",

  // PHPCS (WordPress Coding Standards)
  "phpcs.standard": "WordPress",
  "phpcs.enable": true,

  // 에디터 설정 (WordPress는 탭 사용)
  "[php]": {
    "editor.tabSize": 4,
    "editor.insertSpaces": false
  },

  // 저장 시 자동 포맷팅
  "editor.formatOnSave": true,

  // Git 자동 fetch
  "git.autofetch": true
}
```

### launch.json 디버그 설정

```json
{
  "configurations": [
    {
      "name": "Listen for XDebug (Docker)",
      "type": "php",
      "port": 9003,
      "pathMappings": {
        "/var/www/html/wp-content/plugins/your-plugin": "${workspaceFolder}/src"
      }
    }
  ]
}
```

---

## 🔍 검증 체크리스트

### 자동 검증 (`./vscode-setup-check.sh`)

- [x] VS Code 설치 확인 (20점)
- [x] 필수 확장 8개 설치 (40점)
- [x] 설정 파일 6개 생성 (20점)
- [x] PHP 환경 확인 (10점)
- [x] PHPCS 설치 (5점)
- [x] Docker 설치 (5점)

**총점 90점 이상**: 완벽한 개발 환경
**총점 70~89점**: 기본 개발 가능, 일부 추가 설정 권장
**총점 50~69점**: 필수 구성 요소 부족, 추가 설치 필요
**총점 50점 미만**: 설정 미흡, 가이드 참조 필수

### 수동 검증

1. **PHP 자동완성 테스트**
   ```php
   <?php
   add_action( // 자동완성 메뉴 표시
   ```

2. **정의 이동 테스트**
   ```php
   <?php
   wp_get_current_user(); // F12 누르면 정의로 이동
   ```

3. **스니펫 테스트**
   ```
   wcaction [Tab] → 액션 훅 템플릿 생성
   ```

4. **디버깅 테스트**
   - F5 키 → "Listen for XDebug" 시작
   - 브레이크포인트 설정 → 페이지 로드 → 정지 확인

---

## 📖 사용 가이드

### 첫 플러그인 개발 시작

1. **플러그인 폴더 생성**
   ```bash
   mkdir -p src/my-plugin
   cd src/my-plugin
   ```

2. **메인 플러그인 파일 생성**
   ```php
   <?php
   /**
    * Plugin Name: My WooCommerce Plugin
    * Description: Custom WooCommerce functionality
    * Version: 1.0.0
    * Author: Your Name
    * Text Domain: my-plugin
    */

   // 여기서 wcaction [Tab] 입력
   ```

3. **자동완성 활용**
   - `add_action(` 타이핑 → 자동완성 메뉴
   - `wc_get_product(` → WooCommerce 함수 제안
   - `$product->` → 제품 메소드 자동완성

4. **디버깅 시작**
   - 브레이크포인트 설정 (라인 번호 클릭)
   - F5 → "Listen for XDebug" 실행
   - 브라우저에서 페이지 로드

### Thunder Client로 API 테스트

1. **사이드바에서 Thunder Client 아이콘 클릭**

2. **New Request 생성**
   ```
   Method: GET
   URL: http://localhost/wp-json/wc/v3/products
   Auth: Basic Auth (WooCommerce API Key)
   ```

3. **Send 클릭** → 응답 확인

4. **컬렉션 저장**
   - `.vscode/thunder-tests/` 폴더에 자동 저장
   - Git에 커밋 가능 (팀 공유)

### 빌드 태스크 실행

1. **`Ctrl+Shift+B` (빌드 태스크)**
   - PHPCS - Check WordPress Standards
   - PHPCBF - Auto Fix Coding Standards
   - Run PHPUnit Tests
   - Build Plugin ZIP

2. **또는 명령 팔레트 (Ctrl+Shift+P)**
   - "Tasks: Run Task" → 태스크 선택

---

## 🛠️ 커스터마이징

### 텍스트 도메인 변경

`.vscode/settings.json`:
```json
{
  "wordpress-toolbox.textDomain": "my-plugin",
  "wordpress-toolbox.prefix": "mp"
}
```

### 추가 스니펫 작성

`.vscode/php-snippets.code-snippets`:
```json
{
  "My Custom Snippet": {
    "prefix": "mysnippet",
    "body": [
      "// 여기에 템플릿 작성"
    ],
    "description": "설명"
  }
}
```

### PHPCS 표준 변경

`.vscode/settings.json`:
```json
{
  "phpcs.standard": "PSR12" // 또는 WordPress-Extra, WordPress-Core
}
```

---

## 🔧 트러블슈팅

### 문제: Intelephense가 WordPress 함수를 인식 못함

**해결**:
```bash
composer require --dev php-stubs/wordpress-stubs
composer require --dev php-stubs/woocommerce-stubs
```

`.vscode/settings.json`:
```json
{
  "intelephense.environment.includePaths": [
    "${workspaceFolder}/vendor/php-stubs"
  ]
}
```

### 문제: XDebug 연결 실패

**확인 사항**:
1. Docker 컨테이너에서 XDebug 활성화
   ```bash
   docker exec -it wordpress php -m | grep xdebug
   ```

2. 포트 충돌 확인
   ```bash
   lsof -i :9003
   ```

3. `xdebug.ini` 설정 확인
   ```ini
   xdebug.client_host=host.docker.internal
   xdebug.client_port=9003
   ```

### 문제: PHPCS 작동 안 함

**해결**:
```bash
composer global require squizlabs/php_codesniffer
git clone https://github.com/WordPress/WordPress-Coding-Standards.git wpcs
phpcs --config-set installed_paths /path/to/wpcs
phpcs -i # 확인
```

### 문제: 확장이 비활성화됨

**해결**:
```bash
rm -rf ~/.vscode/extensions
./install-vscode-extensions.sh
code . --reuse-window
```

---

## 📊 성능 최적화 (대형 프로젝트)

`.vscode/settings.json`:
```json
{
  "files.watcherExclude": {
    "**/vendor/**": true,
    "**/wordpress/**": true,
    "**/node_modules/**": true
  },
  "search.followSymlinks": false,
  "intelephense.files.exclude": [
    "**/vendor/**",
    "**/wordpress/**"
  ]
}
```

---

## 🎓 추가 리소스

### 공식 문서
- [VS Code PHP 설정](https://code.visualstudio.com/docs/languages/php)
- [Intelephense 문서](https://intelephense.com/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WooCommerce Developer Docs](https://woocommerce.com/document/create-a-plugin/)

### 커뮤니티
- [WordPress StackExchange](https://wordpress.stackexchange.com/)
- [WooCommerce GitHub](https://github.com/woocommerce/woocommerce)
- [VS Code 마켓플레이스](https://marketplace.visualstudio.com/)

### 유용한 명령어
```bash
# 확장 백업
code --list-extensions > extensions-backup.txt

# 확장 복원
cat extensions-backup.txt | xargs -L 1 code --install-extension

# 워크스페이스 설정 백업
cp .vscode/settings.json settings-backup.json
```

---

## 🏆 베스트 프랙티스

1. **매일 확장 업데이트**: VS Code에서 확장 업데이트 알림 확인
2. **Git에 `.vscode/` 커밋**: 팀원과 설정 공유
3. **스니펫 활용**: 반복 코드는 스니펫으로 등록
4. **디버깅 습관화**: `var_dump()` 대신 XDebug 사용
5. **PHPCS 자동 수정**: 저장 시 자동 포맷팅 활성화
6. **Thunder Client 컬렉션 저장**: API 테스트 재사용
7. **Todo Tree 활용**: TODO 주석으로 작업 추적
8. **GitLens로 히스토리 확인**: 코드 변경 이유 파악

---

## 📝 마무리

이 패키지를 사용하면:

- ✅ **5분 안에** WooCommerce 개발 환경 구축
- ✅ **26개 확장** 자동 설치
- ✅ **완전한 디버깅** 환경 (XDebug)
- ✅ **자동완성 + 스니펫** 으로 생산성 향상
- ✅ **WordPress Coding Standards** 자동 검사
- ✅ **API 테스트** 도구 (Thunder Client)
- ✅ **Git 통합** (GitLens, Git Graph)

**다음 단계**:
1. `docs/QUICK_START_IDE_SETUP.md` - 5분 빠른 시작
2. `docs/PHASE1_TASK_C_IDE_SETUP.md` - 상세 가이드
3. 첫 플러그인 개발 시작!

---

**작성**: Claude Code AI Assistant
**버전**: 1.0.0
**최종 업데이트**: 2025-11-11
**라이선스**: MIT

**문의**: 설정 중 문제가 발생하면 `vscode-setup-check.sh`로 검증 후 가이드 참조

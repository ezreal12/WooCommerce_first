# Task B: WooCommerce 플러그인 기본 구조 생성 가이드

> **작성일**: 2025-11-11
> **대상**: /home/ubuntu/WooCommerce/my-woocommerce-plugin/
> **Boilerplate**: Option A (공식 @woocommerce/create-woo-extension) 기반
> **목표**: 완전한 플러그인 디렉토리 구조 및 초기 파일 생성

---

## 📋 목차

1. [설치 방법 (3가지)](#1-설치-방법-3가지)
2. [완전한 디렉토리 구조](#2-완전한-디렉토리-구조)
3. [각 디렉토리 상세 설명](#3-각-디렉토리-상세-설명)
4. [자동 생성 스크립트](#4-자동-생성-스크립트)
5. [WordPress 플러그인 인식 조건](#5-wordpress-플러그인-인식-조건)
6. [검증 체크리스트](#6-검증-체크리스트)

---

## 1. 설치 방법 (3가지)

### 1.1 방법 A: 공식 npx 명령어로 설치 (권장)

**장점**: 최신 버전, 공식 지원, 자동 설정

```bash
# Step 1: 플러그인 생성
cd /home/ubuntu/WooCommerce
npx @woocommerce/create-woo-extension my-woocommerce-plugin

# Step 2: 대화형 프롬프트 응답
# - Plugin name: My WooCommerce Plugin
# - Plugin description: A modern WooCommerce plugin
# - Author: Your Name
# - Include TypeScript: Yes
# - Include React: Yes
# - Include wp-env: Yes

# Step 3: 의존성 설치
cd my-woocommerce-plugin
pnpm install  # 또는 npm install
composer install

# Step 4: 빌드 테스트
pnpm run build

# Step 5: 검증
ls -la
```

**예상 소요 시간**: 5-10분

---

### 1.2 방법 B: GitHub 클론 후 수동 설정

**장점**: 완전한 컨트롤, 커스터마이징 용이

```bash
# Step 1: 공식 템플릿 클론
cd /home/ubuntu/WooCommerce
git clone https://github.com/woocommerce/woocommerce-extension-template.git my-woocommerce-plugin
cd my-woocommerce-plugin

# Step 2: Git 히스토리 초기화
rm -rf .git
git init
git add .
git commit -m "Initial commit from WooCommerce template"

# Step 3: 패키지 정보 수정
# package.json, composer.json 수정 필요 (아래 섹션 참조)

# Step 4: 의존성 설치
pnpm install
composer install

# Step 5: 빌드
pnpm run build
```

**예상 소요 시간**: 10-15분

---

### 1.3 방법 C: WP-CLI + 수동 디렉토리 확장

**장점**: 순수 WordPress 플러그인 스켈레톤, 가벼움

```bash
# Step 1: WP-CLI로 기본 플러그인 생성
cd /home/ubuntu/WooCommerce
wp scaffold plugin my-woocommerce-plugin \
  --plugin_name="My WooCommerce Plugin" \
  --plugin_description="A modern WooCommerce plugin" \
  --plugin_author="Your Name" \
  --plugin_author_uri="https://example.com" \
  --plugin_uri="https://example.com/my-plugin" \
  --skip-tests

cd my-woocommerce-plugin

# Step 2: 추가 디렉토리 생성 (아래 스크립트 사용)
# 이후 composer.json, package.json 수동 작성 필요
```

**예상 소요 시간**: 15-20분 (수동 설정 시간 포함)

---

## 2. 완전한 디렉토리 구조

```
my-woocommerce-plugin/
├── .github/                           # GitHub Actions CI/CD
│   └── workflows/
│       ├── ci.yml                     # 코드 품질 검증 (phpcs, eslint)
│       ├── test.yml                   # PHPUnit + Jest 자동 테스트
│       └── deploy.yml                 # WordPress.org 배포
│
├── .husky/                            # Git hooks (pre-commit)
│   └── pre-commit                     # 커밋 전 린트 실행
│
├── ai_working/                        # Serena MCP 작업 디렉토리
│   ├── sessions/                      # 에이전트 세션
│   ├── contracts/                     # Contract 문서
│   └── specs/                         # Spec 문서
│
├── amplifier/                         # Microsoft Amplifier 도구
│   └── my-plugin/                     # 모듈별 계획/코드
│
├── assets/                            # 빌드된 정적 파일
│   ├── css/                           # 최종 CSS
│   │   ├── admin.css                  # 관리자 스타일
│   │   └── public.css                 # 프론트엔드 스타일
│   ├── images/                        # 이미지 리소스
│   │   ├── icon-128x128.png           # WordPress.org 아이콘 (소)
│   │   ├── icon-256x256.png           # WordPress.org 아이콘 (대)
│   │   ├── banner-772x250.png         # WordPress.org 배너 (소)
│   │   └── banner-1544x500.png        # WordPress.org 배너 (대)
│   └── js/                            # 최종 JavaScript
│       ├── admin.js                   # 관리자 스크립트
│       ├── admin.asset.php            # 의존성 정보 (wp-scripts)
│       ├── blocks.js                  # Gutenberg 블록 번들
│       └── blocks.asset.php
│
├── build/                             # webpack 빌드 출력 (assets와 유사)
│   └── (생략 - wp-scripts가 자동 생성)
│
├── docs/                              # 프로젝트 문서
│   ├── reports/                       # 에이전트 보고서
│   │   ├── analysis/                  # 분석 보고서
│   │   ├── design/                    # 설계 보고서
│   │   └── testing/                   # 테스트 보고서
│   ├── api-reference.md               # API 문서
│   ├── user-guide.md                  # 사용자 가이드
│   └── developer-guide.md             # 개발자 가이드
│
├── includes/                          # PHP 핵심 로직 (PSR-4)
│   ├── Admin/                         # 관리자 기능
│   │   ├── class-admin.php            # 관리자 메인 클래스
│   │   ├── class-settings.php         # 설정 페이지
│   │   ├── class-menu.php             # 관리자 메뉴
│   │   └── views/                     # PHP 뷰 파일
│   │       ├── settings-page.php
│   │       └── dashboard.php
│   ├── API/                           # REST API 엔드포인트
│   │   ├── class-api-base.php         # API 베이스 클래스
│   │   ├── class-products-api.php     # 상품 API
│   │   └── class-orders-api.php       # 주문 API
│   ├── Blocks/                        # Gutenberg 블록 PHP 부분
│   │   ├── class-blocks-manager.php   # 블록 등록 관리자
│   │   └── class-product-card-block.php
│   ├── Models/                        # 데이터 모델
│   │   ├── class-product.php          # 상품 모델
│   │   ├── class-order.php            # 주문 모델
│   │   └── class-customer.php         # 고객 모델
│   ├── Services/                      # 비즈니스 로직
│   │   ├── class-payment-service.php  # 결제 처리
│   │   ├── class-notification-service.php  # 알림 서비스
│   │   └── class-cache-service.php    # 캐시 관리
│   ├── Traits/                        # 공통 Trait
│   │   ├── trait-singleton.php        # Singleton 패턴
│   │   └── trait-logger.php           # 로깅 기능
│   ├── class-activator.php            # 플러그인 활성화 처리
│   ├── class-deactivator.php          # 플러그인 비활성화 처리
│   ├── class-core.php                 # 메인 초기화 클래스
│   └── class-loader.php               # Hook 로더
│
├── languages/                         # 다국어 지원
│   ├── my-woocommerce-plugin.pot      # POT 템플릿
│   ├── my-woocommerce-plugin-ko_KR.po # 한국어 번역
│   └── my-woocommerce-plugin-ko_KR.mo # 컴파일된 한국어
│
├── node_modules/                      # npm 의존성 (git ignore)
│
├── src/                               # TypeScript/React 소스
│   ├── admin/                         # 관리자 UI
│   │   ├── components/                # React 컴포넌트
│   │   │   ├── Dashboard.tsx
│   │   │   ├── SettingsForm.tsx
│   │   │   └── ProductList.tsx
│   │   ├── hooks/                     # Custom Hooks
│   │   │   ├── useProducts.ts
│   │   │   └── useSettings.ts
│   │   ├── styles/                    # SCSS 파일
│   │   │   └── admin.scss
│   │   └── index.tsx                  # 진입점
│   ├── blocks/                        # Gutenberg 블록
│   │   └── product-card/
│   │       ├── block.json             # 블록 메타데이터
│   │       ├── edit.tsx               # 편집기 UI
│   │       ├── save.tsx               # 저장 UI
│   │       ├── style.scss             # 블록 스타일
│   │       └── index.ts               # 블록 등록
│   └── types/                         # TypeScript 타입 정의
│       └── index.d.ts
│
├── templates/                         # PHP 템플릿 (테마 오버라이드 가능)
│   ├── admin/                         # 관리자 템플릿
│   │   ├── settings-page.php
│   │   └── help-page.php
│   └── public/                        # 프론트엔드 템플릿
│       ├── product-card.php
│       └── checkout-extension.php
│
├── tests/                             # 테스트 코드
│   ├── php/                           # PHPUnit 테스트
│   │   ├── bootstrap.php              # 테스트 부트스트랩
│   │   ├── unit/                      # 단위 테스트
│   │   │   └── test-product-model.php
│   │   ├── integration/               # 통합 테스트
│   │   │   └── test-api-products.php
│   │   └── acceptance/                # E2E 테스트
│   │       └── test-checkout.php
│   └── js/                            # Jest 테스트
│       ├── __tests__/
│       │   └── Dashboard.test.tsx
│       └── setup.ts
│
├── vendor/                            # Composer 의존성 (git ignore)
│
├── .editorconfig                      # 에디터 설정
├── .env.example                       # 환경변수 예시
├── .eslintignore                      # ESLint 제외 파일
├── .eslintrc.js                       # ESLint 설정
├── .gitattributes                     # Git 속성
├── .gitignore                         # Git 무시 파일
├── .phpcs.xml.dist                    # PHP CodeSniffer 설정
├── .prettierrc                        # Prettier 설정
├── CHANGELOG.md                       # 변경 이력
├── CODE_OF_CONDUCT.md                 # 행동 강령
├── composer.json                      # PHP 의존성 정의
├── composer.lock                      # PHP 의존성 잠금
├── CONTRIBUTING.md                    # 기여 가이드
├── jest.config.js                     # Jest 설정
├── LICENSE                            # 라이선스 파일
├── my-woocommerce-plugin.php          # **메인 플러그인 파일**
├── package.json                       # npm 의존성 정의
├── package-lock.json                  # npm 의존성 잠금 (또는 pnpm-lock.yaml)
├── phpunit.xml.dist                   # PHPUnit 설정
├── README.md                          # 프로젝트 README
├── readme.txt                         # WordPress.org README
├── tsconfig.json                      # TypeScript 설정
├── uninstall.php                      # 플러그인 삭제 시 실행
└── webpack.config.js                  # webpack 설정 (필요 시)
```

**총 디렉토리 수**: 30개
**총 예상 파일 수**: 60-80개

---

## 3. 각 디렉토리 상세 설명

### 3.1 `includes/` - PHP 핵심 로직

**목적**: PSR-4 오토로딩 기반 PHP 클래스 구조

**중요 파일**:
- `class-core.php`: 플러그인 메인 클래스 (Singleton 패턴)
- `class-loader.php`: WordPress 훅 관리
- `class-activator.php`: 플러그인 활성화 시 실행 (DB 테이블 생성 등)
- `class-deactivator.php`: 플러그인 비활성화 시 실행

**초기 생성 파일**:
```bash
includes/
├── .gitkeep                # 빈 디렉토리 유지
├── Admin/
│   └── .gitkeep
├── API/
│   └── .gitkeep
├── Models/
│   └── .gitkeep
├── Services/
│   └── .gitkeep
└── Traits/
    └── .gitkeep
```

**Composer Autoload 설정** (composer.json):
```json
{
  "autoload": {
    "psr-4": {
      "MyPlugin\\": "includes/"
    }
  }
}
```

---

### 3.2 `src/` - TypeScript/React 소스

**목적**: 최신 JavaScript 개발 (번들링 전 소스)

**중요 파일**:
- `admin/index.tsx`: 관리자 UI 진입점
- `blocks/*/block.json`: 블록 메타데이터 (Gutenberg)
- `types/index.d.ts`: 타입 정의

**빌드 프로세스**:
```
src/ (TypeScript) → webpack/wp-scripts → assets/ (JavaScript)
```

**초기 생성 파일**:
```bash
src/
├── admin/
│   ├── index.tsx           # 진입점
│   ├── components/
│   │   └── .gitkeep
│   └── styles/
│       └── admin.scss
└── blocks/
    └── .gitkeep
```

---

### 3.3 `assets/` - 빌드된 정적 파일

**목적**: 최종 배포 파일 (WordPress가 enqueue할 파일)

**중요 파일**:
- `js/admin.js`: 관리자 스크립트 (src/admin에서 빌드)
- `js/admin.asset.php`: 의존성 정보 (wp-scripts가 자동 생성)
- `css/admin.css`: 관리자 스타일

**초기 생성 파일**:
```bash
assets/
├── css/
│   └── .gitkeep
├── images/
│   └── .gitkeep
└── js/
    └── .gitkeep
```

**Git 관리**:
- **개발 중**: `.gitignore`에 추가 (빌드 파일 제외)
- **배포 시**: 포함 (WordPress.org는 빌드 파일 필요)

---

### 3.4 `templates/` - PHP 템플릿

**목적**: 오버라이드 가능한 프론트엔드 템플릿

**초기 생성 파일**:
```bash
templates/
├── admin/
│   └── .gitkeep
└── public/
    └── .gitkeep
```

**사용 예시**:
```php
// 플러그인에서 템플릿 로드
wc_get_template(
    'product-card.php',
    array('product' => $product),
    '',
    MY_PLUGIN_PATH . 'templates/'
);
```

**오버라이드 경로**:
```
테마/my-woocommerce-plugin/product-card.php
```

---

### 3.5 `tests/` - 테스트 코드

**목적**: PHPUnit + Jest 테스트

**초기 생성 파일**:
```bash
tests/
├── php/
│   ├── bootstrap.php       # PHPUnit 부트스트랩
│   ├── unit/
│   │   └── .gitkeep
│   └── integration/
│       └── .gitkeep
└── js/
    ├── setup.ts            # Jest 설정
    └── __tests__/
        └── .gitkeep
```

**실행 명령어**:
```bash
# PHP 테스트
composer test           # PHPUnit

# JavaScript 테스트
pnpm run test          # Jest
```

---

### 3.6 `docs/` - 문서

**목적**: 프로젝트 문서 및 에이전트 보고서

**초기 생성 파일**:
```bash
docs/
├── reports/
│   ├── analysis/
│   │   └── .gitkeep
│   ├── design/
│   │   └── .gitkeep
│   └── testing/
│       └── .gitkeep
├── api-reference.md
├── user-guide.md
└── developer-guide.md
```

---

### 3.7 `languages/` - 번역 파일

**목적**: 다국어 지원

**초기 생성 파일**:
```bash
languages/
└── .gitkeep
```

**번역 파일 생성** (WP-CLI):
```bash
wp i18n make-pot . languages/my-woocommerce-plugin.pot
```

---

### 3.8 `.github/workflows/` - CI/CD

**목적**: GitHub Actions 자동화

**초기 생성 파일**:
```bash
.github/
└── workflows/
    ├── ci.yml          # 코드 품질 검증
    ├── test.yml        # 자동 테스트
    └── deploy.yml      # WordPress.org 배포
```

---

### 3.9 `ai_working/`, `amplifier/` - AI 도구

**목적**: Serena MCP + Microsoft Amplifier 작업 디렉토리

**초기 생성 파일**:
```bash
ai_working/
├── sessions/
│   └── .gitkeep
├── contracts/
│   └── .gitkeep
└── specs/
    └── .gitkeep

amplifier/
└── my-plugin/
    └── .gitkeep
```

---

## 4. 자동 생성 스크립트

### 4.1 Bash 스크립트: `create-plugin-structure.sh`

**위치**: `/home/ubuntu/WooCommerce/create-plugin-structure.sh`

**사용법**:
```bash
chmod +x create-plugin-structure.sh
./create-plugin-structure.sh
```

**스크립트 내용**: (별도 파일로 제공됨)

---

### 4.2 수동 생성 명령어 (단계별)

#### Step 1: 메인 디렉토리 생성
```bash
cd /home/ubuntu/WooCommerce
mkdir -p my-woocommerce-plugin
cd my-woocommerce-plugin
```

#### Step 2: PHP 디렉토리
```bash
mkdir -p includes/{Admin/views,API,Blocks,Models,Services,Traits}
touch includes/{Admin/,API/,Blocks/,Models/,Services/,Traits/}.gitkeep
```

#### Step 3: TypeScript/React 디렉토리
```bash
mkdir -p src/{admin/{components,hooks,styles},blocks,types}
touch src/{admin/components/,admin/hooks/,blocks/,types/}.gitkeep
```

#### Step 4: 정적 파일 디렉토리
```bash
mkdir -p assets/{css,images,js}
touch assets/{css/,images/,js/}.gitkeep
```

#### Step 5: 템플릿 디렉토리
```bash
mkdir -p templates/{admin,public}
touch templates/{admin/,public/}.gitkeep
```

#### Step 6: 테스트 디렉토리
```bash
mkdir -p tests/{php/{unit,integration,acceptance},js/__tests__}
touch tests/{php/unit/,php/integration/,js/__tests__/}.gitkeep
```

#### Step 7: 문서 디렉토리
```bash
mkdir -p docs/reports/{analysis,design,testing}
touch docs/reports/{analysis/,design/,testing/}.gitkeep
```

#### Step 8: AI 작업 디렉토리
```bash
mkdir -p ai_working/{sessions,contracts,specs}
mkdir -p amplifier/my-plugin
touch ai_working/{sessions/,contracts/,specs/}.gitkeep
touch amplifier/my-plugin/.gitkeep
```

#### Step 9: 번역 디렉토리
```bash
mkdir -p languages
touch languages/.gitkeep
```

#### Step 10: CI/CD 디렉토리
```bash
mkdir -p .github/workflows
touch .github/workflows/.gitkeep
```

#### Step 11: Husky 디렉토리
```bash
mkdir -p .husky
touch .husky/.gitkeep
```

#### Step 12: 권한 설정
```bash
# 디렉토리: 755 (rwxr-xr-x)
find . -type d -exec chmod 755 {} \;

# 파일: 644 (rw-r--r--)
find . -type f -exec chmod 644 {} \;
```

---

## 5. WordPress 플러그인 인식 조건

### 5.1 필수 조건

1. **위치**: `wp-content/plugins/` 아래에 플러그인 디렉토리 존재
   ```
   wp-content/plugins/my-woocommerce-plugin/
   ```

2. **메인 플러그인 파일**: 플러그인 헤더 포함
   ```php
   <?php
   /**
    * Plugin Name: My WooCommerce Plugin
    * Plugin URI: https://example.com/my-plugin
    * Description: A modern WooCommerce plugin
    * Version: 1.0.0
    * Author: Your Name
    * Author URI: https://example.com
    * License: GPL-2.0+
    * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
    * Text Domain: my-woocommerce-plugin
    * Domain Path: /languages
    * Requires at least: 6.0
    * Requires PHP: 7.4
    * WC requires at least: 7.0
    * WC tested up to: 9.0
    */
   ```

3. **파일명**: 디렉토리 이름과 동일한 PHP 파일
   ```
   my-woocommerce-plugin/my-woocommerce-plugin.php
   ```

---

### 5.2 WordPress에서 인식 확인

#### 방법 1: WordPress 관리자
```
WordPress 관리자 → 플러그인 → 설치된 플러그인
→ "My WooCommerce Plugin" 표시 확인
```

#### 방법 2: WP-CLI
```bash
wp plugin list
# 출력에서 my-woocommerce-plugin 확인
```

#### 방법 3: PHP 스크립트
```php
<?php
// wp-content/plugins/check-plugin.php
require_once(__DIR__ . '/../../wp-load.php');

$plugins = get_plugins();
if (isset($plugins['my-woocommerce-plugin/my-woocommerce-plugin.php'])) {
    echo "플러그인 인식됨!\n";
    print_r($plugins['my-woocommerce-plugin/my-woocommerce-plugin.php']);
} else {
    echo "플러그인 인식 안 됨\n";
}
```

---

### 5.3 인식 안 될 때 체크리스트

- [ ] 메인 플러그인 파일 존재 확인
- [ ] 플러그인 헤더 형식 확인 (/** */ 주석 사용)
- [ ] 파일명과 디렉토리명 일치 확인
- [ ] 파일 권한 확인 (644)
- [ ] PHP 문법 에러 확인 (`php -l my-woocommerce-plugin.php`)
- [ ] wp-content/plugins/ 경로 확인

---

## 6. 검증 체크리스트

### 6.1 디렉토리 구조 검증

```bash
# 모든 디렉토리 확인
cd /home/ubuntu/WooCommerce/my-woocommerce-plugin
tree -L 2 -d

# 또는
find . -type d -not -path '*/\.*' | sort
```

**예상 출력**:
```
.
./ai_working
./ai_working/contracts
./ai_working/sessions
./ai_working/specs
./amplifier
./amplifier/my-plugin
./assets
./assets/css
./assets/images
./assets/js
./docs
./docs/reports
./includes
./includes/Admin
./includes/API
...
```

---

### 6.2 필수 파일 검증

```bash
# 메인 플러그인 파일 존재 확인
test -f my-woocommerce-plugin.php && echo "✓ Main plugin file exists" || echo "✗ Missing"

# readme.txt 존재 확인
test -f readme.txt && echo "✓ readme.txt exists" || echo "✗ Missing"

# composer.json 존재 확인
test -f composer.json && echo "✓ composer.json exists" || echo "✗ Missing"

# package.json 존재 확인
test -f package.json && echo "✓ package.json exists" || echo "✗ Missing"
```

---

### 6.3 권한 검증

```bash
# 디렉토리 권한 확인 (755)
find . -type d ! -perm 755 -ls

# 파일 권한 확인 (644)
find . -type f ! -perm 644 -ls

# 정상이면 출력 없음
```

---

### 6.4 Git 설정 검증

```bash
# .gitignore 존재 확인
test -f .gitignore && echo "✓ .gitignore exists" || echo "✗ Missing"

# vendor/, node_modules/ 무시 확인
git check-ignore vendor/ && echo "✓ vendor/ ignored" || echo "✗ Not ignored"
git check-ignore node_modules/ && echo "✓ node_modules/ ignored" || echo "✗ Not ignored"
```

---

### 6.5 WordPress 플러그인 인식 검증

```bash
# WordPress 설치된 환경에서
wp plugin list --field=name | grep my-woocommerce-plugin

# 또는
curl -s http://localhost/wp-admin/plugins.php | grep "My WooCommerce Plugin"
```

---

### 6.6 빌드 시스템 검증

```bash
# Composer 오토로딩 확인
composer dump-autoload
test -f vendor/autoload.php && echo "✓ Composer autoload OK" || echo "✗ Failed"

# npm 빌드 확인
pnpm run build
test -f assets/js/admin.js && echo "✓ Build successful" || echo "✗ Build failed"
```

---

## 7. 자동 검증 스크립트

### 7.1 `verify-plugin-structure.sh`

**위치**: `/home/ubuntu/WooCommerce/verify-plugin-structure.sh`

**사용법**:
```bash
chmod +x verify-plugin-structure.sh
./verify-plugin-structure.sh
```

**기능**:
- 디렉토리 존재 확인
- 필수 파일 확인
- 권한 확인
- WordPress 인식 확인
- 종합 보고서 출력

---

## 8. 다음 단계

### 8.1 즉시 실행 가능

1. **스크립트 실행**:
   ```bash
   cd /home/ubuntu/WooCommerce
   ./create-plugin-structure.sh
   ```

2. **검증**:
   ```bash
   ./verify-plugin-structure.sh
   ```

3. **Git 초기화**:
   ```bash
   cd my-woocommerce-plugin
   git init
   git add .
   git commit -m "Initial plugin structure"
   ```

---

### 8.2 다음 Task 연계

- **Task C**: `composer.json`, `package.json` 작성 및 의존성 설치
- **Task D**: `my-woocommerce-plugin.php` 메인 파일 작성

---

## 9. 참고 자료

### 9.1 공식 문서

- [WooCommerce Extension Development](https://woocommerce.com/document/create-a-plugin/)
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [@wordpress/scripts](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-scripts/)

---

### 9.2 Boilerplate 비교

| 옵션 | 장점 | 단점 | 추천 대상 |
|------|------|------|-----------|
| Option A (npx) | 최신, 공식 지원 | 무거움 (React 등) | 모던 개발자 |
| Option B (GitHub) | 완전한 컨트롤 | 수동 설정 필요 | 고급 개발자 |
| Option C (WP-CLI) | 가벼움, 순수 WP | 추가 설정 많음 | 전통 개발자 |

**최종 추천**: Option A (npx @woocommerce/create-woo-extension)

---

## 10. 트러블슈팅

### 10.1 플러그인 인식 안 됨

**원인**:
- 메인 플러그인 파일 위치 잘못됨
- 플러그인 헤더 형식 오류
- PHP 문법 에러

**해결**:
```bash
# 문법 에러 확인
php -l my-woocommerce-plugin.php

# 헤더 확인
head -20 my-woocommerce-plugin.php

# 위치 확인
realpath my-woocommerce-plugin.php
# 출력: /var/www/html/wp-content/plugins/my-woocommerce-plugin/my-woocommerce-plugin.php
```

---

### 10.2 빌드 실패

**원인**:
- Node.js 버전 불일치
- 의존성 설치 안 됨

**해결**:
```bash
# Node.js 버전 확인 (>= 18 필요)
node -v

# 의존성 재설치
rm -rf node_modules package-lock.json
pnpm install
pnpm run build
```

---

### 10.3 권한 문제

**원인**:
- 파일/디렉토리 권한 잘못됨

**해결**:
```bash
# 모든 권한 재설정
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
```

---

## 11. 체크리스트 요약

### 11.1 필수 생성 항목

- [ ] 30개 디렉토리 생성 완료
- [ ] `.gitkeep` 파일 배치 완료
- [ ] 권한 설정 완료 (755/644)
- [ ] `.gitignore` 설정 완료

---

### 11.2 WordPress 인식 확인

- [ ] 메인 플러그인 파일 존재
- [ ] 플러그인 헤더 포함
- [ ] WordPress 관리자에서 표시됨
- [ ] 활성화 시 에러 없음

---

### 11.3 빌드 시스템 확인

- [ ] `composer install` 성공
- [ ] `pnpm install` 성공
- [ ] `pnpm run build` 성공
- [ ] `assets/js/admin.js` 생성됨

---

**작성 완료일**: 2025-11-11
**다음 리뷰 예정**: Task C, D 완료 후

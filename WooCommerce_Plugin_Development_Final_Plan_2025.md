# WooCommerce 플러그인 개발 플랜 (2025-2026)

> **대상**: 초보 인디 해커 (WooCommerce 미경험)
> **목표**: 플러그인 개발/테스트/배포 환경 완전 구축 및 첫 플러그인 출시
> **작성일**: 2025-11-11
> **예상 완료**: 2026년 Q2 (6개월)

---

## 📋 목차

1. [프로젝트 구조](#1-프로젝트-구조)
2. [기술 스택 최종 확정](#2-기술-스택-최종-확정)
3. [개발 로드맵 (6단계)](#3-개발-로드맵-6단계)
4. [테스트 전략](#4-테스트-전략)
5. [배포 전략](#5-배포-전략)
6. [비용 추정](#6-비용-추정)
7. [성공 체크리스트](#7-성공-체크리스트)
8. [다음 실행 단계](#8-다음-실행-단계)

---

## 1. 프로젝트 구조

### 1.1 디렉토리 트리

```
my-woocommerce-plugin/
├── .github/
│   └── workflows/
│       ├── ci.yml                    # CI/CD 자동화
│       └── deploy.yml                # WordPress.org 자동 배포
├── .husky/                           # Git hooks (pre-commit)
│   └── pre-commit
├── ai_working/                       # Serena MCP 작업 디렉토리
│   ├── sessions/
│   ├── contracts/
│   └── specs/
├── amplifier/                        # Microsoft Amplifier 도구
│   └── my-plugin/
├── assets/
│   ├── css/                          # 빌드된 CSS
│   ├── images/                       # 플러그인 아이콘, 배너
│   │   ├── icon-128x128.png         # WordPress.org 아이콘
│   │   ├── icon-256x256.png
│   │   ├── banner-772x250.png       # WordPress.org 배너
│   │   └── banner-1544x500.png
│   └── js/                           # 빌드된 JavaScript
├── docs/                             # 문서화
│   ├── reports/                      # 에이전트 보고서
│   │   ├── analysis/
│   │   ├── design/
│   │   └── testing/
│   ├── api-reference.md
│   ├── user-guide.md
│   └── developer-guide.md
├── includes/                         # PHP 핵심 클래스
│   ├── Admin/                        # 관리자 기능
│   │   ├── class-admin.php
│   │   ├── class-settings.php
│   │   └── views/
│   ├── API/                          # REST API 엔드포인트
│   │   ├── class-api-base.php
│   │   └── class-products-api.php
│   ├── Models/                       # 데이터 모델
│   │   ├── class-product.php
│   │   └── class-order.php
│   ├── Services/                     # 비즈니스 로직
│   │   ├── class-payment-service.php
│   │   └── class-notification-service.php
│   └── class-core.php                # 메인 클래스
├── languages/                        # 번역 파일
│   ├── my-plugin.pot
│   └── my-plugin-ko_KR.po
├── node_modules/                     # npm 의존성
├── src/                              # TypeScript/React 소스
│   ├── admin/                        # 관리자 인터페이스
│   │   ├── components/
│   │   ├── hooks/
│   │   └── index.tsx
│   └── blocks/                       # Gutenberg 블록
│       └── product-card/
│           ├── block.json
│           ├── edit.tsx
│           ├── save.tsx
│           └── style.scss
├── templates/                        # PHP 템플릿
│   ├── admin/
│   └── public/
├── tests/                            # 테스트
│   ├── php/                          # PHPUnit 테스트
│   │   ├── bootstrap.php
│   │   ├── unit/
│   │   └── integration/
│   └── js/                           # Jest 테스트
│       └── __tests__/
├── vendor/                           # Composer 의존성
├── .editorconfig                     # 코드 스타일
├── .eslintrc.js                      # ESLint 설정
├── .gitignore
├── .nvmrc                            # Node 버전 (20.11.0)
├── CLAUDE.md                         # 프로젝트 규칙 (Serena MCP)
├── changelog.txt                     # 상세 변경 이력
├── composer.json                     # PHP 의존성
├── composer.lock
├── my-woocommerce-plugin.php         # 메인 플러그인 파일
├── package.json                      # Node.js 의존성
├── phpcs.xml                         # PHP CodeSniffer 설정
├── phpstan.neon                      # PHPStan 설정
├── phpunit.xml                       # PHPUnit 설정
├── pnpm-lock.yaml
├── readme.txt                        # WordPress.org 표준 readme
├── tsconfig.json                     # TypeScript 설정
├── uninstall.php                     # 플러그인 제거 스크립트
└── webpack.config.js                 # Webpack 설정 (필요 시)
```

### 1.2 파일 명명 규칙

**PHP 파일**
- 클래스: `class-{name}.php` (예: `class-payment-service.php`)
- WordPress 표준: 소문자 + 하이픈

**JavaScript/TypeScript**
- 컴포넌트: `PascalCase.tsx` (예: `ProductCard.tsx`)
- 유틸리티: `camelCase.ts` (예: `apiHelper.ts`)

**CSS/SCSS**
- 소문자 + 하이픈 (예: `product-card.scss`)

### 1.3 코딩 표준

- **PHP**: WordPress Coding Standards (WPCS)
- **JavaScript/TypeScript**: @wordpress/eslint-plugin
- **Git Commit**: Conventional Commits (feat, fix, docs, style, refactor, test, chore)

### 1.4 Git 워크플로우

**브랜치 전략**
- `main`: 프로덕션 릴리스 (WordPress.org)
- `develop`: 개발 브랜치
- `feature/*`: 기능 개발
- `bugfix/*`: 버그 수정
- `release/*`: 릴리스 준비

**커밋 메시지**
```
<type>(<scope>): <subject>

<body>

<footer>
```

예시:
```
feat(api): add product search endpoint

Add REST API endpoint for searching products with filters.

Closes #123
```

---

## 2. 기술 스택 최종 확정

### 2.1 계층별 기술 선택

| 계층 | 기술 | 버전 | 선택 사유 |
|------|------|------|-----------|
| **백엔드 - 핵심** | PHP | **8.2** | 최신 기능, 성능, 보안 (권장) |
| | | 최소 7.4 | 레거시 호환성 (필요 시) |
| **백엔드 - 프레임워크** | WordPress | **6.4+** | 최신 안정 버전 |
| | WooCommerce | **9.0+** | 최신 WooCommerce |
| **백엔드 - 의존성 관리** | Composer | 2.x | PHP 패키지 관리 표준 |
| **데이터베이스** | MySQL | **8.0** | WordPress 표준 (권장) |
| | MariaDB | **10.6** | 대안 (성능 우수) |
| **프론트엔드 - 런타임** | Node.js | **20.11.0 LTS** | WooCommerce 권장 |
| **프론트엔드 - 패키지 관리** | pnpm | 최신 | WooCommerce 권장, npm보다 빠름 |
| **프론트엔드 - 프레임워크** | React | 18.x | WordPress Gutenberg 표준 |
| | TypeScript | 5.x | 타입 안정성, 개발 경험 향상 |
| **빌드 도구** | @wordpress/scripts | 최신 | WordPress 공식, Webpack 기반 |
| **테스트 - PHP** | PHPUnit | 9.x | PHP 테스트 표준 |
| | PHPStan | 1.x | 정적 분석 (Level 8) |
| **테스트 - JavaScript** | Jest | 최신 | React 테스트 표준 |
| | Testing Library | 최신 | 컴포넌트 테스트 |
| **코드 품질** | PHP_CodeSniffer | 3.x | WordPress 코딩 표준 |
| | ESLint | 최신 | JavaScript 린팅 |
| **CI/CD** | GitHub Actions | - | 무료, WordPress.org 통합 |
| **라이선싱** | Freemius | - | 무료, 라이선스 + 자동 업데이트 |
| **개발 환경** | Docker | 최신 | 일관된 개발 환경 (권장) |
| | Local by Flywheel | - | 대안 (GUI, 초보자 친화적) |

### 2.2 선택적 고급 도구

| 도구 | 무료/유료 | 필요성 | 설명 |
|------|----------|--------|------|
| **PHPStorm** | 유료 ($89/년) | 선택 | 강력한 IDE, XDebug 통합 |
| **VS Code** | 무료 | 권장 | 가벼운 에디터, 충분한 기능 |
| **Query Monitor** | 무료 | 필수 | WordPress 디버깅 플러그인 |
| **XDebug** | 무료 | 권장 | PHP 디버깅 |
| **WP-CLI** | 무료 | 필수 | WordPress 커맨드라인 도구 |

### 2.3 추천 라이브러리

**PHP 라이브러리**
- `illuminate/support`: Laravel Collections (선택)
- `symfony/http-foundation`: HTTP 요청/응답 (선택)

**JavaScript 라이브러리**
- `@wordpress/api-fetch`: WordPress REST API 클라이언트
- `@wordpress/components`: WordPress UI 컴포넌트
- `@wordpress/i18n`: 국제화

**개발 도구**
- `husky`: Git hooks
- `lint-staged`: 커밋 전 린팅
- `prettier`: 코드 포매팅

---

## 3. 개발 로드맵 (6단계)

### Phase 1: 로컬 개발 환경 구축 (1-2주)

**목표**: 안정적인 로컬 WordPress + WooCommerce 개발 환경 구축

#### 작업 내용

**1.1 필수 도구 설치** (1일)
```bash
# PHP (macOS - Homebrew 예시)
brew install php@8.2

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js (NVM 사용)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
nvm install 20
nvm use 20

# pnpm
npm install -g pnpm

# WP-CLI
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp
```

**1.2 Docker 개발 환경 설정** (2-3일)

**Option A: Docker Compose (권장)**

`docker-compose.yml`:
```yaml
version: '3.8'

services:
  wordpress:
    image: wordpress:latest
    ports:
      - "8000:80"
    environment:
      WORDPRESS_DB_HOST: db:3306
      WORDPRESS_DB_USER: wordpress
      WORDPRESS_DB_PASSWORD: ${WORDPRESS_DB_PASSWORD}
      WORDPRESS_DB_NAME: wordpress
      WORDPRESS_DEBUG: 1
    volumes:
      - ./wp-content:/var/www/html/wp-content
      - ./my-woocommerce-plugin:/var/www/html/wp-content/plugins/my-woocommerce-plugin

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: wordpress
      MYSQL_USER: wordpress
      MYSQL_PASSWORD: ${MYSQL_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

실행:
```bash
docker-compose up -d
```

**Option B: Local by Flywheel (초보자 권장)** (30분)
1. https://localwp.com/ 다운로드 및 설치
2. "Create a new site" 클릭
3. 사이트 이름, WordPress 버전, PHP 8.2 선택
4. 관리자 계정 생성
5. WooCommerce 플러그인 설치 및 활성화

**1.3 IDE 설정** (1일)

**VS Code 추천 확장**
- PHP Intelephense
- Hooks IntelliSense for WordPress
- PHP Debug (XDebug)
- WordPress Snippets
- ESLint
- Prettier
- GitLens

**1.4 WooCommerce 샘플 데이터 설치** (1일)
```bash
# WP-CLI로 WooCommerce 설치
wp plugin install woocommerce --activate

# 샘플 제품 생성 (WC Smooth Generator)
wp plugin install https://github.com/woocommerce/wc-smooth-generator/archive/master.zip --activate
wp wc generate products 50
wp wc generate orders 20
```

#### 산출물
- ✅ 작동하는 WordPress + WooCommerce 환경
- ✅ IDE 설정 완료
- ✅ 샘플 데이터 로드

#### 완료 기준
- [ ] http://localhost:8000 접속 가능
- [ ] WooCommerce 설치 및 활성화
- [ ] 샘플 제품 20개 이상 생성
- [ ] 플러그인 개발 디렉토리 연결
- [ ] XDebug 브레이크포인트 동작 확인

---

### Phase 2: 기본 플러그인 스캐폴딩 및 구조 (1주)

**목표**: WordPress.org 가이드라인 준수하는 기본 플러그인 구조 생성

#### 작업 내용

**2.1 플러그인 스캐폴딩** (1일)

**Option A: WordPress Plugin Boilerplate for WooCommerce (권장)**

```bash
# 공식 WooCommerce Extension (최신, 권장)
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-woocommerce-plugin

# 또는 GitHub에서 직접 클론
git clone https://github.com/woocommerce/woocommerce-blocks-plugin.git my-woocommerce-plugin
cd my-woocommerce-plugin
pnpm install
```

**Option B: 커뮤니티 WPBP (전문가용)**

```bash
# WPBP 보일러플레이트 (모듈화, CLI 생성기)
git clone https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered.git my-woocommerce-plugin
cd my-woocommerce-plugin
composer install
pnpm install
```

**Option C: WooCommerce 포크 (WooCommerce 통합 중심)**

```bash
# paulmiller3000의 WooCommerce 포크
git clone https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce.git my-woocommerce-plugin
cd my-woocommerce-plugin
composer install
pnpm install
```

**Option D: 모던 프론트엔드 워크플로우 (Webpack 5, BrowserSync)**

```bash
# brandonkramer의 모던 프론트엔드 보일러플레이트
git clone https://github.com/brandonkramer/wordpress-plugin-boilerplate.git my-woocommerce-plugin
cd my-woocommerce-plugin
npm install
npm run dev  # BrowserSync 자동 새로고침
```

**Option E: WP-CLI 표준 (가장 기본)**

```bash
# WP-CLI로 플러그인 생성 (기본 구조)
wp scaffold plugin my-woocommerce-plugin \
    --plugin_name="My WooCommerce Plugin" \
    --plugin_description="A modern WooCommerce plugin" \
    --plugin_author="Your Name" \
    --plugin_uri="https://example.com" \
    --skip-tests

# 프로젝트 디렉토리로 이동
cd wp-content/plugins/my-woocommerce-plugin
```

**권장 선택 기준**:
- **초보자**: Option A (공식 WooCommerce Extension) ← **가장 추천**
- **중급**: Option B (WPBP) 또는 Option C (WooCommerce 포크)
- **고급**: Option D (모던 프론트엔드)
- **최소한**: Option E (WP-CLI)

**WordPress Plugin Boilerplate for WooCommerce의 이점**:
✅ WooCommerce 커스텀 필드 미리 설정
✅ WooCommerce 훅 예제 포함
✅ 관리자 설정 탭 자동 생성
✅ React + TypeScript 통합
✅ Webpack 빌드 파이프라인
✅ PHPUnit + Jest 테스트 설정
✅ GitHub Actions CI/CD 워크플로우
✅ WordPress.org 자동 배포 스크립트

**2.2 Composer 초기화** (1일)

```bash
composer init

# 개발 의존성 설치
composer require --dev phpunit/phpunit:^9.0
composer require --dev phpstan/phpstan
composer require --dev szepeviktor/phpstan-wordpress
composer require --dev wp-coding-standards/wpcs
composer require --dev yoast/phpunit-polyfills
composer require --dev squizlabs/php_codesniffer
composer require --dev dealerdirect/phpcodesniffer-composer-installer
```

**composer.json**:
```json
{
    "name": "vendor/my-woocommerce-plugin",
    "description": "A modern WooCommerce plugin",
    "type": "wordpress-plugin",
    "require": {
        "php": ">=7.4"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0",
        "phpstan/phpstan": "^1.0",
        "szepeviktor/phpstan-wordpress": "^1.0",
        "wp-coding-standards/wpcs": "^3.0",
        "yoast/phpunit-polyfills": "^1.0"
    },
    "autoload": {
        "psr-4": {
            "MyPlugin\\": "includes/"
        }
    },
    "scripts": {
        "test": "phpunit",
        "phpstan": "phpstan analyse --memory-limit=2G",
        "phpcs": "phpcs",
        "phpcbf": "phpcbf"
    }
}
```

**2.3 Node.js 초기화** (1일)

```bash
# pnpm 초기화
pnpm init

# WordPress Scripts 설치
pnpm add -D @wordpress/scripts

# TypeScript 설치
pnpm add -D typescript @types/wordpress__blocks @types/react @types/react-dom

# .nvmrc 생성
echo "20.11.0" > .nvmrc
```

**package.json**:
```json
{
    "name": "my-woocommerce-plugin",
    "version": "1.0.0",
    "scripts": {
        "start": "wp-scripts start",
        "build": "wp-scripts build",
        "lint:js": "wp-scripts lint-js",
        "format": "wp-scripts format",
        "test:js": "wp-scripts test-unit-js",
        "prepare": "husky install"
    },
    "devDependencies": {
        "@types/react": "^18.0.0",
        "@types/react-dom": "^18.0.0",
        "@types/wordpress__blocks": "^12.0.0",
        "@wordpress/scripts": "^27.0.0",
        "typescript": "^5.0.0",
        "husky": "^8.0.0",
        "lint-staged": "^13.0.0"
    }
}
```

**2.4 디렉토리 구조 생성** (1일)

```bash
mkdir -p includes/{Admin,API,Models,Services}
mkdir -p src/{admin,blocks}
mkdir -p assets/{css,images,js}
mkdir -p tests/{php,js}
mkdir -p templates/{admin,public}
mkdir -p languages
mkdir -p docs/reports/{analysis,design,testing}
```

**2.5 메인 플러그인 파일 작성** (1일)

`my-woocommerce-plugin.php`:
```php
<?php
/**
 * Plugin Name: My WooCommerce Plugin
 * Plugin URI: https://example.com/my-woocommerce-plugin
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

// 직접 접근 방지
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// WooCommerce 활성화 체크
if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    return;
}

// Composer Autoloader
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// 플러그인 메인 클래스
class My_WooCommerce_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->init_hooks();
    }

    private function define_constants() {
        define( 'MY_PLUGIN_VERSION', '1.0.0' );
        define( 'MY_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
        define( 'MY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
    }

    private function init_hooks() {
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
        add_action( 'init', array( $this, 'init' ) );
    }

    public function load_textdomain() {
        load_plugin_textdomain(
            'my-woocommerce-plugin',
            false,
            dirname( plugin_basename( __FILE__ ) ) . '/languages'
        );
    }

    public function init() {
        // 초기화 코드
    }
}

// 플러그인 초기화
function my_woocommerce_plugin() {
    return My_WooCommerce_Plugin::instance();
}

// 플러그인 로드
my_woocommerce_plugin();
```

**2.6 readme.txt 작성** (1일)

**2.7 설정 파일 작성** (1일)
- `phpcs.xml`
- `phpstan.neon`
- `tsconfig.json`
- `.gitignore`
- `.eslintrc.js`

#### 산출물
- ✅ 완전한 플러그인 구조
- ✅ Composer 및 npm 설정 완료
- ✅ 메인 플러그인 파일 작성
- ✅ readme.txt 작성

#### 완료 기준
- [ ] WordPress 관리자에서 플러그인 인식
- [ ] 활성화 시 에러 없음
- [ ] `composer install` 성공
- [ ] `pnpm install` 성공
- [ ] `composer phpcs` 실행 가능
- [ ] `pnpm run lint:js` 실행 가능

---

### Phase 3: 핵심 기능 개발 (변수 - 4-8주)

**목표**: 실제 플러그인의 핵심 기능 구현

#### 작업 내용

**이 단계는 실제 플러그인 아이디어에 따라 다릅니다.**

#### 예시: "WooCommerce 제품 비교 플러그인"

**3.1 요구사항 정의** (zen-architect 에이전트 활용)
- 사용자 스토리 작성
- 기술 스택 확정
- API 설계

**3.2 백엔드 개발** (modular-builder 에이전트 활용)

**핵심 클래스 구조**:
```
includes/
├── Admin/
│   ├── class-admin.php              # 관리자 페이지
│   └── class-settings.php           # 설정 페이지
├── API/
│   └── class-compare-api.php        # REST API
├── Models/
│   └── class-comparison.php         # 데이터 모델
└── Services/
    └── class-compare-service.php    # 비즈니스 로직
```

**3.3 프론트엔드 개발**

**Gutenberg 블록**:
```
src/blocks/product-compare/
├── block.json
├── edit.tsx
├── save.tsx
└── style.scss
```

**3.4 데이터베이스 스키마** (필요 시)

**활성화 훅**:
```php
register_activation_hook( __FILE__, 'my_plugin_activate' );

function my_plugin_activate() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'my_plugin_comparisons';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        product_ids text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}
```

**3.5 WooCommerce 훅 통합**

```php
// 제품 페이지에 "비교 추가" 버튼
add_action( 'woocommerce_after_add_to_cart_button', 'add_compare_button' );

function add_compare_button() {
    echo '<button class="compare-button">Add to Compare</button>';
}

// 장바구니 가격 필터 예시
add_filter( 'woocommerce_product_get_price', 'my_custom_price', 10, 2 );

function my_custom_price( $price, $product ) {
    // 커스텀 가격 로직
    return $price;
}
```

**3.6 REST API 구현**

```php
add_action( 'rest_api_init', 'register_compare_api' );

function register_compare_api() {
    register_rest_route( 'my-plugin/v1', '/compare', array(
        'methods' => 'POST',
        'callback' => 'add_to_compare',
        'permission_callback' => '__return_true',
    ) );
}

function add_to_compare( $request ) {
    $product_id = $request->get_param( 'product_id' );
    // 로직 구현
    return new WP_REST_Response( array( 'success' => true ), 200 );
}
```

**3.7 프론트엔드 React 컴포넌트**

```typescript
// src/admin/components/ComparisonTable.tsx
import { useState, useEffect } from 'react';
import apiFetch from '@wordpress/api-fetch';

interface Product {
    id: number;
    name: string;
    price: string;
}

const ComparisonTable: React.FC = () => {
    const [products, setProducts] = useState<Product[]>([]);

    useEffect(() => {
        apiFetch({ path: '/my-plugin/v1/compare' })
            .then((data) => setProducts(data as Product[]));
    }, []);

    return (
        <div className="comparison-table">
            {products.map((product) => (
                <div key={product.id}>
                    <h3>{product.name}</h3>
                    <p>{product.price}</p>
                </div>
            ))}
        </div>
    );
};

export default ComparisonTable;
```

#### 개발 원칙
- **단순성 우선**: 복잡한 기능보다 단순하고 작동하는 기능
- **모듈화**: 각 기능은 독립적인 모듈로 개발
- **테스트 주도**: 기능 개발 시 동시에 테스트 작성
- **보안 우선**: 모든 입력 검증, 출력 이스케이프

#### 산출물
- ✅ 핵심 기능 구현
- ✅ WooCommerce 통합
- ✅ REST API 구현
- ✅ 프론트엔드 컴포넌트

#### 완료 기준
- [ ] 모든 핵심 기능 작동
- [ ] WooCommerce 훅 정상 동작
- [ ] REST API 테스트 성공
- [ ] 프론트엔드 렌더링 확인
- [ ] 코드 품질 검사 통과 (phpcs, eslint)

---

### Phase 4: 테스트 환경 자동화 (1-2주)

**목표**: 자동화된 테스트 스위트 구축

#### 작업 내용

**4.1 PHPUnit 설정** (2일)

```bash
# 테스트 스캐폴딩
wp scaffold plugin-tests my-woocommerce-plugin

# 테스트 데이터베이스 설정
bash bin/install-wp-tests.sh wordpress_test root "$WP_DB_PASSWORD" localhost latest
```

**4.2 단위 테스트 작성** (3-5일)

**예시: 제품 비교 서비스 테스트**

```php
<?php
// tests/php/unit/test-compare-service.php

class Test_Compare_Service extends WP_UnitTestCase {

    public function test_add_product_to_comparison() {
        $product = WC_Helper_Product::create_simple_product();
        $service = new \MyPlugin\Services\Compare_Service();

        $result = $service->add_product( $product->get_id() );

        $this->assertTrue( $result );
        $this->assertContains( $product->get_id(), $service->get_products() );
    }

    public function test_remove_product_from_comparison() {
        $product = WC_Helper_Product::create_simple_product();
        $service = new \MyPlugin\Services\Compare_Service();

        $service->add_product( $product->get_id() );
        $service->remove_product( $product->get_id() );

        $this->assertNotContains( $product->get_id(), $service->get_products() );
    }

    public function test_maximum_comparison_limit() {
        $service = new \MyPlugin\Services\Compare_Service();

        for ( $i = 0; $i < 10; $i++ ) {
            $product = WC_Helper_Product::create_simple_product();
            $service->add_product( $product->get_id() );
        }

        $this->assertCount( 5, $service->get_products() ); // 최대 5개 제한
    }
}
```

**4.3 통합 테스트 작성** (2-3일)

```php
<?php
// tests/php/integration/test-api.php

class Test_Compare_API extends WP_UnitTestCase {

    public function test_add_to_compare_api() {
        $product = WC_Helper_Product::create_simple_product();

        $request = new WP_REST_Request( 'POST', '/my-plugin/v1/compare' );
        $request->set_param( 'product_id', $product->get_id() );

        $response = rest_do_request( $request );

        $this->assertEquals( 200, $response->get_status() );
        $this->assertTrue( $response->get_data()['success'] );
    }
}
```

**4.4 Jest 설정** (1일)

**jest.config.js**:
```javascript
module.exports = {
    testEnvironment: 'jsdom',
    setupFilesAfterEnv: ['<rootDir>/tests/js/setup.js'],
    moduleNameMapper: {
        '\\.(css|less|scss|sass)$': 'identity-obj-proxy',
    },
    transform: {
        '^.+\\.(js|jsx|ts|tsx)$': 'babel-jest',
    },
    testMatch: ['**/__tests__/**/*.test.[jt]s?(x)'],
};
```

**4.5 React 컴포넌트 테스트** (2-3일)

```typescript
// src/admin/__tests__/ComparisonTable.test.tsx
import { render, screen, waitFor } from '@testing-library/react';
import ComparisonTable from '../components/ComparisonTable';

jest.mock('@wordpress/api-fetch', () => ({
    __esModule: true,
    default: jest.fn(() => Promise.resolve([
        { id: 1, name: 'Product 1', price: '$10.00' },
        { id: 2, name: 'Product 2', price: '$20.00' },
    ])),
}));

describe('ComparisonTable', () => {
    it('renders products from API', async () => {
        render(<ComparisonTable />);

        await waitFor(() => {
            expect(screen.getByText('Product 1')).toBeInTheDocument();
            expect(screen.getByText('$10.00')).toBeInTheDocument();
        });
    });
});
```

**4.6 커버리지 목표 설정** (1일)

**phpunit.xml**:
```xml
<phpunit>
    <filter>
        <whitelist processUncoveredFilesFromWhitelist="true">
            <directory suffix=".php">./includes/</directory>
        </whitelist>
    </filter>
</phpunit>
```

**목표**:
- 단위 테스트: **80%** 커버리지
- 통합 테스트: **60%** 주요 플로우 커버
- E2E 테스트: **주요 시나리오 3-5개**

#### 산출물
- ✅ PHPUnit 테스트 스위트
- ✅ Jest 테스트 스위트
- ✅ 테스트 자동화 스크립트

#### 완료 기준
- [ ] `composer test` 실행 성공
- [ ] `pnpm run test:js` 실행 성공
- [ ] 코드 커버리지 ≥ 60%
- [ ] 모든 테스트 통과

---

### Phase 5: 배포 자동화 (1주)

**목표**: CI/CD 파이프라인 구축 및 WordPress.org 배포 준비

#### 작업 내용

**5.1 GitHub Actions 설정** (2일)

**.github/workflows/ci.yml**:
```yaml
name: CI

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest

    strategy:
      matrix:
        php: ['7.4', '8.0', '8.2']
        wordpress: ['6.0', '6.4']

    steps:
    - uses: actions/checkout@v4

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ matrix.php }}
        extensions: mysqli
        coverage: xdebug

    - name: Install Composer dependencies
      run: composer install --prefer-dist --no-progress

    - name: Setup WordPress test environment
      run: bash bin/install-wp-tests.sh wordpress_test root '' localhost ${{ matrix.wordpress }}

    - name: Run PHPUnit tests
      run: vendor/bin/phpunit

    - name: Run PHPStan
      run: vendor/bin/phpstan analyse

    - name: Check coding standards
      run: vendor/bin/phpcs

  lint:
    runs-on: ubuntu-latest

    steps:
    - uses: actions/checkout@v4

    - name: Setup Node
      uses: actions/setup-node@v4
      with:
        node-version: '20'

    - name: Install pnpm
      run: npm install -g pnpm

    - name: Install dependencies
      run: pnpm install

    - name: Run ESLint
      run: pnpm run lint:js

    - name: Build assets
      run: pnpm run build
```

**5.2 WordPress.org 배포 준비** (2일)

**.github/workflows/deploy.yml**:
```yaml
name: Deploy to WordPress.org

on:
  release:
    types: [published]

jobs:
  deploy:
    runs-on: ubuntu-latest

    steps:
    - name: Checkout
      uses: actions/checkout@v4

    - name: Build
      run: |
        composer install --no-dev --optimize-autoloader
        pnpm install
        pnpm run build

    - name: WordPress Plugin Deploy
      uses: 10up/action-wordpress-plugin-deploy@stable
      with:
        generate-zip: true
      env:
        SVN_USERNAME: ${{ secrets.SVN_USERNAME }}
        SVN_PASSWORD: ${{ secrets.SVN_PASSWORD }}
        SLUG: my-woocommerce-plugin
```

**5.3 버전 관리 자동화** (1일)

**bump-version.sh**:
```bash
#!/bin/bash

VERSION=$1

if [ -z "$VERSION" ]; then
    echo "Usage: ./bump-version.sh <version>"
    exit 1
fi

# Update plugin header
sed -i '' "s/Version: .*/Version: $VERSION/" my-woocommerce-plugin.php

# Update readme.txt
sed -i '' "s/Stable tag: .*/Stable tag: $VERSION/" readme.txt

# Update package.json
npm version $VERSION --no-git-tag-version

# Commit changes
git add .
git commit -m "Bump version to $VERSION"
git tag "v$VERSION"
git push origin main --tags
```

**5.4 릴리스 체크리스트 작성** (1일)

**RELEASE_CHECKLIST.md**:
```markdown
# Release Checklist

## Pre-release
- [ ] All tests passing
- [ ] Code coverage ≥ 80%
- [ ] PHPCS and ESLint clean
- [ ] Changelog updated
- [ ] readme.txt updated
- [ ] Version numbers updated

## Testing
- [ ] Local testing
- [ ] Staging testing
- [ ] Different WordPress versions (6.0, 6.4)
- [ ] Different WooCommerce versions (7.0, 9.0)
- [ ] Different PHP versions (7.4, 8.0, 8.2)

## Release
- [ ] Create GitHub release
- [ ] Automatic deployment to WordPress.org
- [ ] Verify plugin page updated
- [ ] Test installation from WordPress.org

## Post-release
- [ ] Monitor support forum
- [ ] Monitor error logs
- [ ] Check download stats
- [ ] Announce on social media
```

**5.5 Plugin Check Plugin 검증** (1일)

```bash
# Plugin Check Plugin 설치
wp plugin install plugin-check --activate

# 플러그인 검사
wp plugin check my-woocommerce-plugin
```

#### 산출물
- ✅ CI/CD 파이프라인
- ✅ 자동 배포 스크립트
- ✅ 릴리스 체크리스트

#### 완료 기준
- [ ] GitHub Actions 워크플로우 실행 성공
- [ ] Plugin Check 통과
- [ ] 버전 관리 스크립트 동작 확인
- [ ] SVN 저장소 설정 완료

---

### Phase 6: 마케팅/판매 준비 (2-3주)

**목표**: WordPress.org 등록 및 프리미엄 버전 판매 준비

#### 작업 내용

**6.1 WordPress.org 제출** (1주)

**6.1.1 제출 전 최종 검증** (1일)
- [ ] Plugin Check 통과
- [ ] 모든 가이드라인 준수 확인
- [ ] readme.txt 완성
- [ ] 스크린샷 준비 (3-5개)
- [ ] 아이콘 및 배너 제작

**6.1.2 제출** (1일)
1. https://wordpress.org/plugins/developers/add/ 방문
2. 플러그인 정보 입력
3. ZIP 파일 업로드
4. 제출

**6.1.3 검토 대응** (3-5일)
- 검토 피드백 모니터링
- 요청된 수정 사항 빠르게 대응
- 승인 대기 (평균 1주일)

**6.2 자체 웹사이트 구축** (1주)

**6.2.1 도메인 및 호스팅** (1일)
- 도메인 등록: `my-woocommerce-plugin.com`
- 호스팅 선택:
  - **Cloudways**: $11/월 (권장, 성능 우수)
  - **SiteGround**: $3.99/월 (저렴)

**6.2.2 WordPress + WooCommerce 설치** (1일)
```bash
# WP-CLI로 설치
wp core download
wp config create --dbname=mydb --dbuser=myuser --dbpass="$WP_DB_PASSWORD"
wp core install --url=https://my-woocommerce-plugin.com --title="My Plugin" --admin_user=admin --admin_email=admin@example.com

# WooCommerce 설치
wp plugin install woocommerce --activate
```

**6.2.3 프리미엄 제품 등록** (1일)
- 제품 생성: "Premium License"
- 가격 설정: $49/년 (단일 사이트)
- 변형 제품:
  - Single Site: $49/년
  - 5 Sites: $99/년
  - Unlimited: $199/년

**6.2.4 Freemius 통합** (1일)
```php
// Freemius SDK 통합
if ( ! function_exists( 'my_plugin_fs' ) ) {
    function my_plugin_fs() {
        global $my_plugin_fs;

        if ( ! isset( $my_plugin_fs ) ) {
            require_once __DIR__ . '/freemius/start.php';

            $my_plugin_fs = fs_dynamic_init( array(
                'id'                  => '12345',
                'slug'                => 'my-plugin',
                'type'                => 'plugin',
                'public_key'          => 'pk_xxxx',
                'is_premium'          => true,
                'has_paid_plans'      => true,
            ) );
        }

        return $my_plugin_fs;
    }
    my_plugin_fs();
}
```

**6.3 문서화 작성** (3-5일)

**6.3.1 사용자 가이드**
- 설치 방법
- 기본 설정
- 주요 기능 사용법
- FAQ

**6.3.2 개발자 문서**
- API 레퍼런스
- 훅 및 필터
- 코드 예제
- 커스터마이징 가이드

**6.3.3 비디오 튜토리얼** (선택)
- 5-10분 설치 및 설정 영상
- YouTube에 업로드

**6.4 마케팅 자료 준비** (2-3일)

**6.4.1 블로그 콘텐츠**
- 출시 공지 포스트
- 튜토리얼 3-5개
- 케이스 스터디 (가상 또는 실제)

**6.4.2 소셜 미디어**
- Twitter/X, LinkedIn, Facebook 계정 생성
- 출시 공지 준비
- 정기 포스팅 계획

**6.4.3 이메일 마케팅**
- ConvertKit 또는 Mailchimp 설정
- 환영 이메일 시퀀스 작성
- 월간 뉴스레터 계획

**6.5 커뮤니티 참여** (지속적)

- WordPress.org 포럼 모니터링
- WooCommerce Slack 참여
- Facebook 그룹 생성 (사용자 커뮤니티)
- Reddit r/WordPress, r/WooCommerce 참여

#### 산출물
- ✅ WordPress.org 등록 완료
- ✅ 자체 웹사이트 구축
- ✅ 프리미엄 버전 판매 준비
- ✅ 문서화 완료
- ✅ 마케팅 자료 준비

#### 완료 기준
- [ ] WordPress.org 승인 완료
- [ ] 자체 웹사이트 라이브
- [ ] Freemius 통합 완료
- [ ] 문서화 3개 이상
- [ ] 블로그 포스트 3개 이상

---

## 3.8 디버깅 환경 설정 (1-2일)

**목표**: 로컬 개발 중 빠르고 효율적인 디버깅 워크플로우 구축

### 3.8.1 XDebug 설정 (PHP 디버깅)

**Docker 환경에서 XDebug 설정**:

```yaml
# docker-compose.yml에 추가
version: '3.8'

services:
  wordpress:
    image: wordpress:latest
    environment:
      # XDebug 설정
      PHP_IDE_CONFIG: "serverName=localhost"
      XDEBUG_MODE: "debug,develop"
      XDEBUG_CONFIG: "client_host=host.docker.internal client_port=9003"
    ports:
      - "8000:80"
    volumes:
      - ./:/var/www/html/wp-content/plugins/my-woocommerce-plugin

  # XDebug용 추가 설정
  php:
    image: php:8.2-fpm
    environment:
      XDEBUG_MODE: debug
      XDEBUG_CONFIG: client_host=host.docker.internal client_port=9003
```

**VS Code에서 XDebug 설정**:

```json
// .vscode/launch.json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for XDebug",
            "type": "php",
            "port": 9003,
            "pathMapping": {
                "/var/www/html/wp-content/plugins/my-woocommerce-plugin": "${workspaceFolder}"
            }
        }
    ]
}
```

**VS Code 확장 설치**:
- PHP Debug (by Felix Becker)

**디버깅 사용법**:
```php
// 플러그인 코드에서
xdebug_break(); // 여기서 브레이크포인트 설정

// 또는 VS Code에서 라인 번호 클릭하여 브레이크포인트 설정
```

### 3.8.2 WordPress 디버그 모드

**wp-config.php에 추가**:

```php
// WordPress 디버그 활성화
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );  // 화면에 표시하지 않음
define( 'SCRIPT_DEBUG', true );       // 축소된 파일 사용 안 함
define( 'SAVEQUERIES', true );        // 데이터베이스 쿼리 로깅

// 로그 파일 경로
define( 'WP_CONTENT_DIR', dirname( __FILE__ ) . '/wp-content' );
```

**로그 파일 위치**: `/wp-content/debug.log`

```bash
# 실시간 로그 감시
tail -f /wp-content/debug.log

# 또는
wp log tail
```

### 3.8.3 Query Monitor (성능 및 쿼리 분석)

**설치**:
```bash
wp plugin install query-monitor --activate
```

**기능**:
- ✅ 모든 데이터베이스 쿼리 추적
- ✅ 느린 쿼리 감지
- ✅ PHP 에러 및 경고 로깅
- ✅ Hooks (Actions/Filters) 추적
- ✅ HTTP API 요청 모니터링
- ✅ 캐시 동작 분석

**접근**:
1. WordPress 관리자 로그인
2. 상단 관리 바 → Query Monitor 클릭
3. 필요한 탭 선택 (Queries, Hooks, Errors 등)

### 3.8.4 Debug Bar (가벼운 대안)

**설치**:
```bash
wp plugin install debug-bar --activate
wp plugin install debug-bar-cacher --activate  # 캐시 모니터링
wp plugin install debug-bar-elasticpress --activate  # ElasticPress 통합
```

### 3.8.5 로깅 클래스 구현

**WooCommerce 로거 사용**:

```php
// includes/class-logger.php

<?php
namespace MyPlugin;

class Logger {

    private static $logger;

    public static function get_logger() {
        if ( null === self::$logger ) {
            self::$logger = \wc_get_logger();
        }
        return self::$logger;
    }

    public static function debug( $message, $data = array() ) {
        self::get_logger()->debug( $message, array_merge( [ 'source' => 'my-plugin' ], $data ) );
    }

    public static function info( $message, $data = array() ) {
        self::get_logger()->info( $message, array_merge( [ 'source' => 'my-plugin' ], $data ) );
    }

    public static function warning( $message, $data = array() ) {
        self::get_logger()->warning( $message, array_merge( [ 'source' => 'my-plugin' ], $data ) );
    }

    public static function error( $message, $data = array() ) {
        self::get_logger()->error( $message, array_merge( [ 'source' => 'my-plugin' ], $data ) );
    }
}
```

**사용 예시**:

```php
// 플러그인 코드에서
use MyPlugin\Logger;

Logger::debug( 'Product comparison started', [
    'user_id' => get_current_user_id(),
    'product_ids' => [ 123, 456, 789 ]
] );

Logger::error( 'Failed to save comparison', [
    'error' => $e->getMessage(),
    'trace' => $e->getTraceAsString()
] );
```

**로그 파일 위치**: `/wp-content/logs/my-plugin-YYYY-MM-DD.log`

### 3.8.6 JavaScript 디버깅

**VS Code Chrome DevTools**:

```json
// .vscode/launch.json에 추가
{
    "type": "chrome",
    "request": "launch",
    "name": "Launch Chrome",
    "url": "http://localhost:8000",
    "webRoot": "${workspaceFolder}",
    "runtimeArgs": ["--remote-debugging-port=9222"]
}
```

**React DevTools 브라우저 확장**:
1. Chrome 웹스토어에서 "React Developer Tools" 설치
2. 개발자 도구 (F12) → React 탭

**Redux DevTools** (상태 관리 디버깅):
```bash
pnpm add -D redux-devtools-extension
```

### 3.8.7 Postman으로 API 디버깅

**REST API 테스트**:

```bash
# Postman 설치 (또는 Online)
# https://www.postman.com/downloads/

# cURL로도 테스트 가능
curl -X POST http://localhost:8000/wp-json/my-plugin/v1/compare \
  -H "Content-Type: application/json" \
  -d '{"product_id": 123}' \
  -v  # 상세 정보 출력
```

**API 응답 확인**:
```json
{
    "success": true,
    "message": "Product added to comparison",
    "data": {
        "comparison_id": 1,
        "products_count": 3
    }
}
```

### 3.8.8 성능 프로파일링 (고급)

**XDebug 프로파일러**:

```php
// 프로파일링 활성화
xdebug_start_trace( '/tmp/trace' );

// 코드 실행

xdebug_stop_trace();
```

**Blackfire.io** (클라우드 기반, 권장):
```bash
# Blackfire CLI 설치
brew install blackfire

# 프로파일링 시작
blackfire run curl http://localhost:8000/my-page

# 결과 분석
# https://blackfire.io/dashboard
```

### 3.8.9 디버깅 체크리스트

**Phase 1 & 2에서 설정할 것**:
- [ ] XDebug 설정 (Docker 또는 Local)
- [ ] WordPress 디버그 모드 활성화
- [ ] Query Monitor 플러그인 설치
- [ ] 로거 클래스 구현
- [ ] VS Code 디버그 설정
- [ ] React DevTools 확장 설치
- [ ] Postman 또는 cURL로 API 테스트 준비

---

## 4. 테스트 전략

### 4.1 테스트 유형 및 커버리지

| 테스트 유형 | 도구 | 커버리지 목표 | 우선순위 |
|-------------|------|---------------|----------|
| **단위 테스트** | PHPUnit | 80% | 높음 |
| **통합 테스트** | PHPUnit | 60% | 중간 |
| **컴포넌트 테스트** | Jest + Testing Library | 70% | 중간 |
| **E2E 테스트** | 수동 (선택: Playwright) | 주요 플로우 | 낮음 |

### 4.2 PHPUnit 테스트

**설정**:
```bash
# 테스트 환경 설정
bash bin/install-wp-tests.sh wordpress_test root "$WP_DB_PASSWORD" localhost latest

# 테스트 실행
composer test

# 커버리지 리포트
composer test -- --coverage-html coverage/
```

**테스트 구조**:
```
tests/php/
├── bootstrap.php
├── unit/                    # 단위 테스트
│   ├── test-compare-service.php
│   └── test-product-model.php
└── integration/             # 통합 테스트
    ├── test-api.php
    └── test-hooks.php
```

**예시: 단위 테스트**
```php
<?php
class Test_Compare_Service extends WP_UnitTestCase {

    public function setUp(): void {
        parent::setUp();
        $this->service = new \MyPlugin\Services\Compare_Service();
    }

    public function test_add_product() {
        $product = WC_Helper_Product::create_simple_product();
        $result = $this->service->add_product( $product->get_id() );

        $this->assertTrue( $result );
    }
}
```

### 4.3 Jest 테스트

**설정**:
```bash
pnpm run test:js
```

**테스트 구조**:
```
src/
├── admin/
│   ├── components/
│   │   └── ComparisonTable.tsx
│   └── __tests__/
│       └── ComparisonTable.test.tsx
└── blocks/
    └── product-compare/
        ├── edit.tsx
        └── __tests__/
            └── edit.test.tsx
```

**예시: 컴포넌트 테스트**
```typescript
import { render, screen } from '@testing-library/react';
import ComparisonTable from '../components/ComparisonTable';

describe('ComparisonTable', () => {
    it('renders without crashing', () => {
        render(<ComparisonTable />);
        expect(screen.getByRole('table')).toBeInTheDocument();
    });
});
```

### 4.4 호환성 테스트

**테스트 매트릭스**:

| WordPress | WooCommerce | PHP | 테스트 결과 |
|-----------|-------------|-----|-------------|
| 6.0 | 7.0 | 7.4 | ✅ |
| 6.4 | 9.0 | 8.0 | ✅ |
| 6.4 | 9.0 | 8.2 | ✅ |

**자동화**:
```yaml
# GitHub Actions에서 매트릭스 테스트
strategy:
  matrix:
    php: ['7.4', '8.0', '8.2']
    wordpress: ['6.0', '6.4']
    woocommerce: ['7.0', '9.0']
```

### 4.5 성능 테스트

**도구**:
- Query Monitor (WordPress 플러그인)
- XDebug Profiler

**측정 항목**:
- 데이터베이스 쿼리 수
- 페이지 로드 시간
- 메모리 사용량

**목표**:
- 쿼리 수 < 10 per page
- 페이지 로드 시간 < 2초
- 메모리 사용량 < 50MB

### 4.6 보안 테스트

**체크리스트**:
- [ ] SQL Injection 방어 (Prepared Statements)
- [ ] XSS 방어 (Input Sanitization, Output Escaping)
- [ ] CSRF 방어 (Nonce 검증)
- [ ] 직접 파일 접근 방지 (`ABSPATH` 체크)
- [ ] 권한 검증 (`current_user_can()`)

**도구**:
- Plugin Check Plugin (자동 보안 검사)
- PHPStan (정적 분석)

---

## 5. 배포 전략

### 5.1 배포 채널 선택

| 채널 | 타이밍 | 목적 | 비용 |
|------|--------|------|------|
| **WordPress.org** | Phase 6 (Week 1) | 무료 버전, 브랜드 구축 | 무료 |
| **자체 웹사이트** | Phase 6 (Week 2) | 프리미엄 버전 판매 | $15-50/월 |
| **CodeCanyon** (선택) | Phase 6+ | 추가 수익 채널 | 45% 수수료 |

### 5.2 WordPress.org 등록 프로세스

**1단계: 제출 준비** (1일)
```bash
# Plugin Check 실행
wp plugin check my-woocommerce-plugin

# readme.txt 검증
# https://wordpress.org/plugins/developers/readme-validator/
```

**2단계: 제출** (1일)
1. https://wordpress.org/plugins/developers/add/
2. 플러그인 정보 입력
3. ZIP 파일 업로드
4. 제출

**3단계: 검토 대응** (3-7일)
- 이메일 모니터링
- 요청된 수정 즉시 대응
- 평균 승인 시간: **1주일** (2025년 기준)

**4단계: SVN 커밋** (1일)
```bash
# SVN 체크아웃
svn co https://plugins.svn.wordpress.org/my-woocommerce-plugin

# 파일 추가
cd my-woocommerce-plugin
cp -r /path/to/plugin/* trunk/

# 커밋
svn add trunk/*
svn ci -m "Initial commit"

# 태그 생성
svn cp trunk tags/1.0.0
svn ci -m "Tagging version 1.0.0"
```

### 5.3 자체 웹사이트 배포

**인프라 구성**:
```
WordPress + WooCommerce
  ↓
Stripe/PayPal (결제)
  ↓
Freemius (라이선싱 + 자동 업데이트)
  ↓
고객 다운로드 + 라이선스 키 발급
```

**설정 단계**:
1. 도메인 등록 및 호스팅 설정
2. WordPress + WooCommerce 설치
3. Stripe/PayPal 연동
4. Freemius SDK 통합
5. 제품 등록 (Single, 5 Sites, Unlimited)
6. 자동 이메일 설정 (주문 확인, 라이선스 키)

### 5.4 버전 관리 및 업데이트

**시맨틱 버전 관리**:
```
MAJOR.MINOR.PATCH (예: 2.3.1)
```

- **MAJOR**: 호환성 깨지는 변경 (v1 → v2)
- **MINOR**: 기능 추가 (하위 호환) (v1.0 → v1.1)
- **PATCH**: 버그 수정 (v1.0.0 → v1.0.1)

**변경 로그 예시**:
```markdown
## 1.1.0 - 2025-02-15
### Added
- New product filter feature
- Support for PHP 8.3

### Fixed
- XSS vulnerability in form submission
- CSS conflict with Storefront theme

### Changed
- Improved database query performance
```

**자동 업데이트 배포**:

**WordPress.org**:
1. SVN에 새 버전 커밋
2. 태그 생성
3. 자동으로 사용자에게 업데이트 알림

**프리미엄 버전 (Freemius)**:
1. Freemius 대시보드에 새 버전 업로드
2. 릴리스 노트 작성
3. 자동으로 라이선스 사용자에게 업데이트 제공

### 5.5 CI/CD 파이프라인

**GitHub Actions 워크플로우**:

```
Push to main → CI Tests → Build → Deploy to WordPress.org
                                 → Deploy to Freemius
```

**자동화 스크립트**:
```bash
# release.sh
#!/bin/bash

VERSION=$1

# Version 업데이트
./bump-version.sh $VERSION

# 테스트
composer test
pnpm run test:js

# 빌드
pnpm run build

# GitHub Release
gh release create "v$VERSION" --notes "Release notes here"

# WordPress.org 자동 배포 (GitHub Actions 트리거)
# Freemius 업로드 (수동 또는 API)
```

---

## 6. 비용 추정

### 6.1 무료 도구 (0원)

| 도구 | 용도 |
|------|------|
| PHP 8.2 | 백엔드 개발 |
| Composer | PHP 의존성 관리 |
| Node.js 20 | 프론트엔드 빌드 |
| pnpm | 패키지 관리 |
| VS Code | 코드 에디터 |
| Docker | 로컬 개발 환경 |
| Git/GitHub | 버전 관리 |
| GitHub Actions | CI/CD (2000분/월 무료) |
| WordPress.org | 무료 버전 호스팅 |
| Freemius | 라이선싱 (무료 티어) |

**총 무료 도구 비용**: **$0**

### 6.2 선택적 유료 도구

| 도구 | 비용 | 필요성 | 설명 |
|------|------|--------|------|
| **도메인** | $10-15/년 | 필수 | 자체 웹사이트 |
| **호스팅** | $60-600/년 | 필수 | WordPress 호스팅 |
| | - SiteGround | $48/년 | 저렴, 초보자 친화적 |
| | - Cloudways | $132/년 | 성능 우수 (권장) |
| **SSL 인증서** | 무료-$50/년 | 필수 | Let's Encrypt (무료) |
| **PHPStorm** | $89/년 | 선택 | 강력한 IDE |
| **Adobe CC** | $55/월 | 선택 | 디자인 (아이콘, 배너) |
| **Canva Pro** | $120/년 | 선택 | 간편한 디자인 도구 |

### 6.3 총 예상 비용

**최소 구성** (무료 도구 + 저렴한 호스팅):
```
도메인: $15/년
호스팅 (SiteGround): $48/년
SSL: 무료

총: $63/년 (약 $5/월)
```

**권장 구성** (성능 우선):
```
도메인: $15/년
호스팅 (Cloudways): $132/년
SSL: 무료
Canva Pro: $120/년 (디자인)

총: $267/년 (약 $22/월)
```

**프리미엄 구성** (최고 생산성):
```
도메인: $15/년
호스팅 (Cloudways): $132/년
SSL: 무료
PHPStorm: $89/년
Canva Pro: $120/년

총: $356/년 (약 $30/월)
```

### 6.4 수익 예상 (Freemium 모델)

**가정**:
- WordPress.org 무료 다운로드: 1,000/월 (6개월 후)
- 전환율: 2% (무료 → 유료)
- 평균 가격: $99/년 (5 Sites 라이선스)

**6개월 후 예상 수익**:
```
1,000 다운로드 × 2% 전환율 × $99 = $1,980/월
연간: $23,760
```

**1년 후 예상 수익** (다운로드 3배 증가):
```
3,000 다운로드 × 2% 전환율 × $99 = $5,940/월
연간: $71,280
```

**비용 대비 ROI**:
- 초기 투자: $267/년 (권장 구성)
- 6개월 후 수익: $11,880 (첫 6개월)
- **ROI**: 4,344% (1년 기준)

---

## 7. 성공 체크리스트

### 7.1 Phase 1: 개발 환경 (1-2주)

#### 완료 기준
- [ ] Docker 또는 Local by Flywheel 실행 중
- [ ] http://localhost:8000 접속 가능
- [ ] WordPress + WooCommerce 설치 완료
- [ ] 샘플 제품 20개 이상
- [ ] VS Code 확장 설치 완료
- [ ] XDebug 브레이크포인트 동작 확인
- [ ] WP-CLI 명령어 실행 가능

#### 성공 메트릭
- 환경 설정 소요 시간: < 3시간
- 첫 "Hello World" 플러그인 실행: < 1시간

---

### 7.2 Phase 2: 플러그인 구조 (1주)

#### 완료 기준
- [ ] WordPress 관리자에서 플러그인 인식
- [ ] 플러그인 활성화 시 에러 없음
- [ ] `composer install` 성공
- [ ] `pnpm install` 성공
- [ ] `composer phpcs` 실행 가능
- [ ] `pnpm run lint:js` 실행 가능
- [ ] readme.txt 작성 완료
- [ ] 메인 플러그인 파일 헤더 완성

#### 성공 메트릭
- 코드 품질 검사: 0 에러
- 디렉토리 구조 완성도: 100%

---

### 7.3 Phase 3: 핵심 기능 (4-8주)

#### 완료 기준
- [ ] 모든 핵심 기능 작동 확인
- [ ] WooCommerce 훅 정상 동작
- [ ] REST API 엔드포인트 테스트 성공
- [ ] 프론트엔드 컴포넌트 렌더링 확인
- [ ] `composer phpcs` 통과
- [ ] `pnpm run lint:js` 통과
- [ ] 데이터베이스 스키마 적용 (필요 시)
- [ ] 관리자 설정 페이지 작동

#### 성공 메트릭
- 기능 완성도: 100% (MVP 기준)
- 코드 커버리지: ≥ 60%
- 사용자 테스트: 3명 이상 피드백

---

### 7.4 Phase 4: 테스트 자동화 (1-2주)

#### 완료 기준
- [ ] PHPUnit 테스트 스위트 구축
- [ ] Jest 테스트 스위트 구축
- [ ] `composer test` 실행 성공
- [ ] `pnpm run test:js` 실행 성공
- [ ] 코드 커버리지 ≥ 60%
- [ ] 모든 테스트 통과
- [ ] 호환성 테스트 (PHP 7.4, 8.0, 8.2)
- [ ] 호환성 테스트 (WordPress 6.0, 6.4)

#### 성공 메트릭
- 테스트 커버리지:
  - 단위 테스트: ≥ 80%
  - 통합 테스트: ≥ 60%
  - 컴포넌트 테스트: ≥ 70%
- 테스트 실행 시간: < 5분

---

### 7.5 Phase 5: 배포 자동화 (1주)

#### 완료 기준
- [ ] GitHub Actions 워크플로우 실행 성공
- [ ] CI 테스트 모두 통과
- [ ] Plugin Check Plugin 통과 (0 에러)
- [ ] 자동 배포 스크립트 동작 확인
- [ ] SVN 저장소 설정 완료
- [ ] 버전 관리 스크립트 동작
- [ ] 릴리스 체크리스트 작성 완료

#### 성공 메트릭
- CI/CD 파이프라인 성공률: 100%
- Plugin Check 점수: ≥ 90/100
- 배포 자동화 소요 시간: < 10분

---

### 7.6 Phase 6: 마케팅/판매 (2-3주)

#### 완료 기준
- [ ] WordPress.org 승인 완료
- [ ] 자체 웹사이트 라이브
- [ ] Freemius 통합 완료
- [ ] 프리미엄 제품 등록 완료
- [ ] 문서화 3개 이상 (사용자 가이드, FAQ, API 레퍼런스)
- [ ] 블로그 포스트 3개 이상
- [ ] 비디오 튜토리얼 1개 이상 (선택)
- [ ] 소셜 미디어 계정 생성

#### 성공 메트릭
- **WordPress.org**:
  - 승인 시간: < 2주
  - 초기 다운로드: ≥ 50 (첫 주)
  - 평점: ≥ 4.5/5.0 (첫 달)
  - 활성 설치: ≥ 100 (첫 달)

- **자체 웹사이트**:
  - 페이지 로드 속도: < 2초
  - 결제 테스트: 100% 성공
  - 라이선스 발급: 자동

- **문서화**:
  - 사용자 가이드 완성도: 100%
  - FAQ 항목: ≥ 10개
  - API 레퍼런스: 모든 공개 함수 문서화

---

### 7.7 전체 프로젝트 성공 기준 (6개월 기점)

#### 기술적 성공
- [ ] WordPress.org 승인 및 게시
- [ ] 활성 설치: ≥ 500
- [ ] 평점: ≥ 4.5/5.0
- [ ] 코드 커버리지: ≥ 80%
- [ ] 보안 취약점: 0
- [ ] 성능: 페이지 로드 < 2초

#### 비즈니스 성공
- [ ] 프리미엄 판매: ≥ 10건 (첫 3개월)
- [ ] 월 수익: ≥ $500 (6개월 기점)
- [ ] 고객 만족도: ≥ 90% (지원 티켓 해결)
- [ ] 구독 갱신율: ≥ 70%

#### 커뮤니티 성공
- [ ] 지원 포럼 응답 시간: < 48시간
- [ ] 긍정적 리뷰: ≥ 20개
- [ ] 블로그 방문자: ≥ 500/월
- [ ] 소셜 미디어 팔로워: ≥ 100

---

## 8. 다음 실행 단계

### 🚀 즉시 시작 가능한 5가지 작업

#### 1️⃣ 개발 환경 구축 (오늘 - 1시간)

**로컬 환경 선택**:

**Option A: Local by Flywheel (초보자 권장)**
```bash
# 1. https://localwp.com/ 다운로드
# 2. 설치 및 새 사이트 생성
# 3. WooCommerce 플러그인 설치
```

**Option B: Docker (개발자 권장)**
```bash
# docker-compose.yml 생성 (위 Phase 1 참조)
docker-compose up -d

# WordPress 설치
docker exec -it wordpress-container bash
wp core install --url=http://localhost:8000 --title="Dev Site" --admin_user=admin --admin_password="$WP_ADMIN_PASSWORD" --admin_email=admin@example.com

# WooCommerce 설치
wp plugin install woocommerce --activate
```

**완료 확인**:
- [ ] http://localhost:8000 접속
- [ ] WordPress 관리자 로그인
- [ ] WooCommerce 설정 마법사 완료

---

#### 2️⃣ 필수 도구 설치 (오늘 - 1시간)

**macOS (Homebrew 사용)**:
```bash
# PHP 8.2
brew install php@8.2

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js (NVM)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
source ~/.bashrc  # 또는 ~/.zshrc
nvm install 20
nvm use 20

# pnpm
npm install -g pnpm

# WP-CLI
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# 버전 확인
php -v
composer -V
node -v
pnpm -v
wp --version
```

**Windows (WSL 권장)**:
```bash
# WSL 2 설치 (PowerShell 관리자 권한)
wsl --install

# Ubuntu 재시작 후 위 macOS 명령어 동일하게 실행
```

**완료 확인**:
- [ ] `php -v` 실행 성공 (8.2+)
- [ ] `composer -V` 실행 성공
- [ ] `node -v` 실행 성공 (20.x)
- [ ] `wp --version` 실행 성공

---

#### 3️⃣ 플러그인 아이디어 구체화 (오늘 - 2시간)

**시장 조사**:
1. WordPress.org 플러그인 디렉토리 탐색
2. 경쟁사 분석 (인기 플러그인 Top 10)
3. 사용자 리뷰 읽기 (불만 사항 = 기회)

**아이디어 검증 체크리스트**:
- [ ] 문제가 실제로 존재하는가?
- [ ] 기존 솔루션이 부족한가?
- [ ] 1,000명 이상의 잠재 고객이 있는가?
- [ ] 내가 이 문제를 해결할 수 있는가?
- [ ] 고객이 돈을 지불할 만한가?

**아이디어 템플릿**:
```markdown
# 플러그인 아이디어: [이름]

## 문제
- [사용자가 겪는 구체적인 문제]

## 해결책
- [플러그인이 제공할 핵심 기능]

## 타겟 고객
- [누가 이 플러그인을 사용할 것인가?]

## 경쟁사
- [기존 유사 플러그인 3개]

## 차별화 포인트
- [왜 이 플러그인이 더 나은가?]

## MVP 기능
1. [가장 핵심적인 기능]
2. [두 번째 기능]
3. [세 번째 기능]
```

**추천 아이디어 영역**:
- **제품 관리**: 변형 관리, 재고 자동화, 벌크 편집
- **결제/배송**: 커스텀 게이트웨이, 배송비 계산기
- **마케팅**: 쿠폰 자동화, 리뷰 관리, 이메일 마케팅
- **고객 경험**: 위시리스트, 제품 비교, 퀵뷰
- **비즈니스 도구**: 분석, 보고서, 인보이스

**완료 확인**:
- [ ] 아이디어 템플릿 작성 완료
- [ ] 경쟁사 3개 이상 조사
- [ ] MVP 기능 3개 정의

---

#### 4️⃣ GitHub 저장소 생성 및 초기 설정 (오늘 - 30분)

```bash
# 1. GitHub에서 새 저장소 생성
# https://github.com/new
# 저장소 이름: my-woocommerce-plugin

# 2. 로컬에서 플러그인 디렉토리 생성
mkdir my-woocommerce-plugin
cd my-woocommerce-plugin

# 3. Git 초기화
git init
git branch -M main

# 4. .gitignore 생성
cat > .gitignore <<EOL
# WordPress
wp-config.php
wp-content/uploads/
wp-content/cache/

# Composer
vendor/
composer.lock

# Node
node_modules/
package-lock.json
pnpm-lock.yaml

# Build
assets/js/*.js
assets/css/*.css
*.asset.php

# IDE
.vscode/
.idea/
*.sublime-*

# OS
.DS_Store
Thumbs.db

# Tests
coverage/
.phpunit.result.cache
EOL

# 5. 초기 커밋
git add .gitignore
git commit -m "Initial commit"

# 6. GitHub 저장소 연결
git remote add origin https://github.com/yourusername/my-woocommerce-plugin.git
git push -u origin main
```

**완료 확인**:
- [ ] GitHub 저장소 생성 완료
- [ ] 로컬 Git 초기화 완료
- [ ] `.gitignore` 작성 완료
- [ ] 첫 커밋 및 푸시 완료

---

#### 5️⃣ WP-CLI로 플러그인 스캐폴딩 (내일 - 1시간)

```bash
# 플러그인 스캐폴딩
wp scaffold plugin my-woocommerce-plugin \
    --plugin_name="My WooCommerce Plugin" \
    --plugin_description="[Your Description]" \
    --plugin_author="Your Name" \
    --plugin_uri="https://example.com" \
    --skip-tests

# 디렉토리로 이동
cd wp-content/plugins/my-woocommerce-plugin

# 추가 디렉토리 생성
mkdir -p includes/{Admin,API,Models,Services}
mkdir -p src/{admin,blocks}
mkdir -p assets/{css,images,js}
mkdir -p tests/{php,js}
mkdir -p templates/{admin,public}
mkdir -p languages
mkdir -p docs/reports

# Composer 초기화
composer init

# package.json 생성
pnpm init

# Git 커밋
git add .
git commit -m "feat: scaffold plugin structure"
git push
```

**완료 확인**:
- [ ] 플러그인 기본 구조 생성
- [ ] 추가 디렉토리 생성 완료
- [ ] Composer 및 pnpm 초기화
- [ ] Git 커밋 및 푸시

---

### 📅 첫 주 스케줄 (5일 계획)

**Day 1 (월요일)** - 환경 구축
- [ ] 작업 1: 로컬 개발 환경 구축 (1시간)
- [ ] 작업 2: 필수 도구 설치 (1시간)
- [ ] 작업 3: VS Code 확장 설치 및 설정 (30분)

**Day 2 (화요일)** - 아이디어 구체화
- [ ] 작업 3: 플러그인 아이디어 구체화 (2시간)
- [ ] 작업 4: 경쟁사 분석 (1시간)
- [ ] 작업 5: MVP 기능 정의 (1시간)

**Day 3 (수요일)** - 초기 설정
- [ ] 작업 4: GitHub 저장소 생성 (30분)
- [ ] 작업 5: 플러그인 스캐폴딩 (1시간)
- [ ] 작업 6: Composer 설정 (1시간)

**Day 4 (목요일)** - 구조 완성
- [ ] 작업 7: package.json 설정 (1시간)
- [ ] 작업 8: 설정 파일 작성 (phpcs.xml, tsconfig.json) (2시간)
- [ ] 작업 9: 메인 플러그인 파일 작성 (1시간)

**Day 5 (금요일)** - 테스트 및 검증
- [ ] 작업 10: 플러그인 활성화 테스트 (30분)
- [ ] 작업 11: 코드 품질 검사 (phpcs, eslint) (1시간)
- [ ] 작업 12: Phase 1 & 2 완료 확인 (1시간)
- [ ] 작업 13: 다음 주 계획 수립 (30분)

---

### 📝 체크리스트 요약

**즉시 시작 (오늘)**:
- [ ] 1️⃣ 로컬 개발 환경 구축 (Local or Docker)
- [ ] 2️⃣ 필수 도구 설치 (PHP, Composer, Node, WP-CLI)
- [ ] 3️⃣ 플러그인 아이디어 구체화
- [ ] 4️⃣ GitHub 저장소 생성

**내일 시작**:
- [ ] 5️⃣ WP-CLI 플러그인 스캐폴딩
- [ ] Phase 2 시작: 기본 구조 완성

**첫 주 목표**:
- [ ] Phase 1 완료: 개발 환경 100%
- [ ] Phase 2 완료: 플러그인 구조 100%
- [ ] 첫 "Hello World" 기능 작동

---

## 🎓 학습 리소스

### 필수 문서
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WooCommerce Developer Docs](https://developer.woocommerce.com/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

### 추천 블로그
- [WPBeginner](https://www.wpbeginner.com/)
- [WooCommerce Developer Blog](https://developer.woocommerce.com/blog/)
- [Freemius Blog](https://freemius.com/blog/)

### 커뮤니티
- [WordPress.org Forums](https://wordpress.org/support/)
- [WooCommerce Slack](https://woocommerce.com/community-slack/)
- [r/WordPress](https://www.reddit.com/r/Wordpress/)
- [r/WooCommerce](https://www.reddit.com/r/woocommerce/)

---

## 🎯 최종 요약

### 프로젝트 개요
- **예상 기간**: 6개월 (Phase 1-6)
- **총 예상 비용**: $63-356/년
- **예상 수익**: $11,880/6개월, $71,280/년 (Freemium 모델)
- **ROI**: 4,344% (1년 기준)

### 핵심 성공 요소
1. **품질**: 고품질 코드 및 사용자 경험
2. **지원**: 뛰어난 고객 지원 = 최고의 마케팅
3. **커뮤니티**: WordPress 커뮤니티 적극 참여
4. **지속성**: 정기적인 업데이트 및 개선
5. **단순성**: 복잡한 기능보다 단순하고 명확한 설계

### 다음 단계
✅ **오늘**: 개발 환경 구축 + 도구 설치
✅ **내일**: 플러그인 스캐폴딩 + GitHub 설정
✅ **첫 주**: Phase 1 & 2 완료
✅ **첫 달**: Phase 3 시작 (핵심 기능 개발)
✅ **6개월**: WordPress.org 등록 + 첫 판매

---

**작성**: Claude (Zen Architect Agent)
**날짜**: 2025-11-11
**버전**: 1.0.0
**다음 업데이트**: 사용자 피드백 후

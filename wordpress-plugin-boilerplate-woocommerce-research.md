# WordPress Plugin Boilerplate for WooCommerce - 상세 분석 보고서

## 📋 목차
1. [프로젝트 개요](#1-프로젝트-개요)
2. [구조 및 특징](#2-구조-및-특징)
3. [설치 및 사용 방법](#3-설치-및-사용-방법)
4. [개발 환경 포함 사항](#4-개발-환경-포함-사항)
5. [디버깅 및 로깅](#5-디버깅-및-로깅)
6. [테스트 환경](#6-테스트-환경)
7. [배포 및 CI/CD](#7-배포-및-cicd)
8. [커뮤니티 및 지원](#8-커뮤니티-및-지원)
9. [추천 사유 및 대안](#9-추천-사유-및-대안)
10. [결론 및 권장사항](#10-결론-및-권장사항)

---

## 1. 프로젝트 개요

### 1.1 주요 WooCommerce 보일러플레이트 프로젝트

#### 🥇 공식 WooCommerce Extension Boilerplate (권장)
- **GitHub**: https://www.npmjs.com/package/@woocommerce/create-woo-extension
- **설치 명령어**: `npx @wordpress/create-block -t @woocommerce/create-woo-extension my-extension-name`
- **최신 버전**: 2024-2025 지속 업데이트 중
- **특징**:
  - WooCommerce 공식 도구
  - 현대적 React/Block Editor 지원
  - wp-env 내장 (로컬 개발 환경)
  - 최소 설정으로 즉시 개발 시작 가능

#### 🔧 paulmiller3000/wordpress-plugin-boilerplate-woocommerce
- **GitHub**: https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce
- **스타 수**: 14 stars
- **최근 업데이트**: 2023년 9월 26일
- **포크/컨트리뷰터**: 소규모 프로젝트
- **설명**: WordPress Plugin Boilerplate의 WooCommerce 전용 포크
- **특징**: WooCommerce Settings 페이지에 새로운 탭과 섹션 추가 기능 포함

#### 🪶 BoilWP/WooCommerce-Extension-Boilerplate-Light
- **GitHub**: https://github.com/BoilWP/WooCommerce-Extension-Boilerplate-Light
- **상태**: ⚠️ 더 이상 유지보수되지 않음 (Archived)
- **특징**:
  - 간단한 WooCommerce 확장 플러그인용 경량 보일러플레이트
  - GitHub Updater 통합 지원
  - 훅과 필터 사전 구성

#### 🛠️ varunsridharan/wordpress-woocommerce-plugin-boiler-plate
- **GitHub**: https://github.com/varunsridharan/WordPress-WooCommerce-Plugin-Boiler-Plate
- **상태**: ⚠️ 아카이브됨
- **최소 요구사항**: WordPress 3.8+, PHP 5.2.4+, MySQL 5.0+
- **설치**: 자동/수동 설치 지원

#### 🚀 brandonkramer/wordpress-plugin-boilerplate (모던 풀스택)
- **GitHub**: https://github.com/brandonkramer/wordpress-plugin-boilerplate
- **특징**:
  - Webpack 5 + BabelJS v7 + BrowserSync v2
  - PostCSS v8, PurgeCSS v3, Autoprefixer
  - Eslint, Stylelint, SCSS
  - Codeception (unit/acceptance testing)
  - PHPCodeSniffer with WordPress Coding Standards
  - TravisCI 설정 포함

#### 💪 WPBP (WordPress Plugin Boilerplate Powered)
- **GitHub**: https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered
- **웹사이트**: https://wpbp.github.io/
- **특징**:
  - 강력한 CLI 생성기 포함
  - 예제 코드 풍부
  - wpbp.json 설정 파일 기반
  - Composer 자동 설정
  - 2024-2025년 활발히 업데이트 중

#### 🔄 rossjcoop/BrianHenryIE WordPress Plugin Boilerplate
- **GitHub**: https://github.com/rossjcoop/WordPress-Plugin-Boilerplate
- **특징**:
  - Composer + 네임스페이스 + 오토로딩
  - Codeception 테스트
  - GitHub Actions CI/CD → WordPress.org 자동 배포
  - SVN_USERNAME, SVN_PASSWORD Secrets 설정

---

## 2. 구조 및 특징

### 2.1 표준 WordPress Plugin Boilerplate 구조

```
my-plugin/
├── admin/                          # 관리자 페이지 전용 코드
│   ├── css/                        # 관리자용 CSS
│   ├── js/                         # 관리자용 JavaScript
│   ├── partials/                   # 관리자 HTML 템플릿
│   └── class-my-plugin-admin.php   # 관리자 클래스
├── includes/                       # 공통 코드 (admin + public)
│   ├── class-my-plugin.php         # 메인 플러그인 클래스
│   ├── class-my-plugin-loader.php  # Hooks 로더 클래스
│   ├── class-my-plugin-i18n.php    # 국제화 클래스
│   └── class-my-plugin-activator.php # 활성화 핸들러
├── languages/                      # 번역 파일 (.po, .mo)
├── public/                         # 프론트엔드 전용 코드
│   ├── css/                        # 프론트엔드 CSS
│   ├── js/                         # 프론트엔드 JavaScript
│   ├── partials/                   # 프론트엔드 HTML 템플릿
│   └── class-my-plugin-public.php  # 프론트엔드 클래스
├── vendor/                         # Composer 의존성
├── node_modules/                   # npm 의존성
├── tests/                          # 테스트 파일
│   ├── bootstrap.php               # PHPUnit 부트스트랩
│   └── test-sample.php             # 예제 테스트
├── .github/                        # GitHub Actions 워크플로우
│   └── workflows/
│       └── main.yml                # CI/CD 설정
├── composer.json                   # PHP 의존성 관리
├── package.json                    # JavaScript 의존성 관리
├── phpunit.xml.dist                # PHPUnit 설정
├── .travis.yml                     # Travis CI 설정
├── webpack.config.js               # Webpack 빌드 설정
├── README.txt                      # WordPress.org용 README
├── readme.md                       # 개발자용 README
└── my-plugin.php                   # 메인 플러그인 파일
```

### 2.2 WooCommerce 전용 확장 기능

#### paulmiller3000 포크의 WooCommerce 통합
- **WooCommerce Settings Tab 추가**: 새로운 탭과 섹션을 WooCommerce 설정 페이지에 추가
- **WooCommerce Hooks 활용**:
  - `woocommerce_settings_tabs_array`
  - `woocommerce_settings_{tab_id}`
  - `woocommerce_update_options_{tab_id}`
- **클래스 구조**:
  ```php
  includes/admin/wc-settings/
  ├── woocommerce-settings-simple.php
  └── class-wc-settings-{plugin-name}.php
  ```

#### 공식 WooCommerce Extension (@woocommerce/create-woo-extension)
- **React 페이지 자동 생성**: WooCommerce Admin과 통합된 React 페이지
- **Block Editor 지원**: Gutenberg 블록 자동 지원
- **WooCommerce Admin API**: 고급 관리 UI 구성 요소 포함
- **자동 테스트 환경**: PHP + JavaScript 유닛 테스트 사전 설정

### 2.3 표준 WPPB와의 차이점

| 특징 | 표준 WPPB | WooCommerce 보일러플레이트 |
|------|-----------|---------------------------|
| **WooCommerce Hooks** | 없음 | 사전 구성됨 |
| **Settings 페이지** | 수동 구현 필요 | WC Settings 탭 템플릿 포함 |
| **Product/Order 처리** | 없음 | 클래스 예제 포함 |
| **REST API 통합** | 기본 제공 없음 | WC REST API 연동 예제 |
| **Block Editor** | 별도 설정 필요 | 공식 도구는 자동 지원 |

### 2.4 객체지향 설계 패턴

#### Loader 패턴 (Hook 중앙 집중화)
```php
// includes/class-my-plugin-loader.php
class My_Plugin_Loader {
    protected $actions;
    protected $filters;

    public function add_action($hook, $component, $callback, $priority = 10, $accepted_args = 1) {
        $this->actions = $this->add($this->actions, $hook, $component, $callback, $priority, $accepted_args);
    }

    public function add_filter($hook, $component, $callback, $priority = 10, $accepted_args = 1) {
        $this->filters = $this->add($this->filters, $hook, $component, $callback, $priority, $accepted_args);
    }

    public function run() {
        foreach ($this->filters as $hook) {
            add_filter($hook['hook'], array($hook['component'], $hook['callback']),
                      $hook['priority'], $hook['accepted_args']);
        }
        foreach ($this->actions as $hook) {
            add_action($hook['hook'], array($hook['component'], $hook['callback']),
                      $hook['priority'], $hook['accepted_args']);
        }
    }
}
```

#### 메인 플러그인 클래스 (의존성 주입)
```php
// includes/class-my-plugin.php
class My_Plugin {
    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        $this->plugin_name = 'my-plugin';
        $this->version = '1.0.0';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function define_admin_hooks() {
        $plugin_admin = new My_Plugin_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
    }

    public function run() {
        $this->loader->run();
    }
}
```

---

## 3. 설치 및 사용 방법

### 3.1 공식 WooCommerce Extension (권장 방법)

#### 전제 조건
```bash
# Node.js + npm 설치 확인
node -v   # v14 이상
npm -v    # v6 이상

# Docker 설치 (wp-env용)
docker -v

# Composer 설치
composer -V
```

#### 설치 절차
```bash
# 1. 새 확장 프로그램 생성
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-extension-name

# 2. 프로젝트 디렉토리로 이동
cd my-extension-name

# 3. 의존성 설치 (자동으로 실행되지만 수동도 가능)
npm install

# 4. wp-env 시작 (WordPress + WooCommerce + 플러그인 자동 설치)
npm run env:start
# 또는
wp-env start

# 5. 접속
# WordPress Admin: http://localhost:8888/wp-admin
# (로컬 개발 기본 계정: admin / <local-dev-password>)

# 6. 개발 모드 시작 (Hot Reload)
npm run start

# 7. 프로덕션 빌드
npm run build
```

#### 주요 npm 스크립트
```json
{
  "scripts": {
    "start": "webpack --watch --mode=development",
    "build": "webpack --mode=production",
    "env:start": "wp-env start",
    "env:stop": "wp-env stop",
    "lint:php": "phpcs",
    "lint:js": "eslint src/",
    "test:php": "phpunit",
    "test:js": "jest"
  }
}
```

### 3.2 paulmiller3000 보일러플레이트

#### GitHub에서 클론
```bash
# 1. 저장소 클론
git clone https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce.git my-plugin

cd my-plugin

# 2. 플러그인 이름 변경 (검색 및 치환)
# - 파일명: plugin-name → my-plugin
# - 클래스명: Plugin_Name → My_Plugin
# - 텍스트 도메인: 'plugin-name' → 'my-plugin'
# - 플러그인 슬러그: plugin_name → my_plugin

# 3. WordPress plugins 디렉토리로 복사
cp -r my-plugin /path/to/wordpress/wp-content/plugins/

# 4. WordPress 관리자에서 플러그인 활성화
```

#### 수동 커스터마이징 단계
1. **메인 플러그인 파일 수정** (`plugin-name.php`)
   - Plugin Name, Description, Author 변경
   - Text Domain 설정

2. **클래스 파일 리네임**
   - `includes/class-plugin-name.php` → `class-my-plugin.php`
   - `admin/class-plugin-name-admin.php` → `class-my-plugin-admin.php`
   - `public/class-plugin-name-public.php` → `class-my-plugin-public.php`

3. **README.txt 작성**
   - WordPress.org 표준 형식
   - Changelog, Installation, FAQ 섹션 작성

### 3.3 WPBP Generator (자동화 도구)

#### 설치 및 사용
```bash
# 1. WPBP Generator 전역 설치
composer global require wpbp/generator

# 2. wpbp.json 생성 (대화형 CLI)
wpbp-generator --json

# 3. 플러그인 생성
wpbp-generator

# wpbp.json 예제:
{
  "plugin_name": "My WooCommerce Plugin",
  "plugin_description": "A custom WooCommerce extension",
  "plugin_uri": "https://example.com",
  "author": "Your Name",
  "author_uri": "https://example.com",
  "text_domain": "my-wc-plugin",
  "php_min": "7.4",
  "wp_min": "5.8",
  "features": [
    "composer",
    "settings-page",
    "admin-notices",
    "custom-post-type",
    "shortcode",
    "rest-api"
  ]
}

# 4. 의존성 설치
composer install
npm install

# 5. 플러그인 빌드
npm run build
```

### 3.4 brandonkramer 모던 보일러플레이트

#### Webpack 5 워크플로우
```bash
# 1. 저장소 클론
git clone https://github.com/brandonkramer/wordpress-plugin-boilerplate.git

# 2. 의존성 설치
composer install
npm install

# 3. 개발 서버 시작 (BrowserSync + Hot Reload)
npm run watch

# 4. 프로덕션 빌드
npm run build

# 5. 코드 품질 검사
npm run lint:js    # ESLint
npm run lint:css   # Stylelint
composer lint      # PHPCodeSniffer

# 6. 테스트 실행
composer test      # PHPUnit + Codeception
```

#### Webpack 설정 주요 기능
- **BabelJS v7**: ES6+ → ES5 트랜스파일
- **BrowserSync v2**: 실시간 브라우저 리로드
- **PostCSS v8**: CSS 처리 (Autoprefixer, PurgeCSS)
- **SCSS**: Sass 전처리
- **WPPot**: 자동 번역 파일 생성

---

## 4. 개발 환경 포함 사항

### 4.1 Composer 설정 (PHP Dependencies)

#### 표준 composer.json 예제
```json
{
  "name": "vendor/my-woocommerce-plugin",
  "description": "A WooCommerce extension plugin",
  "type": "wordpress-plugin",
  "require": {
    "php": ">=7.4",
    "composer/installers": "^1.12"
  },
  "require-dev": {
    "phpunit/phpunit": "^9.5",
    "squizlabs/php_codesniffer": "^3.6",
    "wp-coding-standards/wpcs": "^2.3",
    "phpstan/phpstan": "^1.5",
    "brain/monkey": "^2.6"
  },
  "autoload": {
    "psr-4": {
      "MyPlugin\\": "includes/"
    }
  },
  "scripts": {
    "lint": "phpcs --standard=WordPress",
    "lint-fix": "phpcbf --standard=WordPress",
    "test": "phpunit",
    "analyze": "phpstan analyse"
  }
}
```

#### 주요 Composer 패키지
- **phpunit/phpunit**: 유닛 테스트 프레임워크
- **wp-coding-standards/wpcs**: WordPress 코딩 표준
- **phpstan/phpstan**: 정적 분석 도구
- **brain/monkey**: WordPress 함수 모킹
- **composer/installers**: WordPress 플러그인 자동 설치

### 4.2 npm 설정 (JavaScript Dependencies)

#### package.json 예제
```json
{
  "name": "my-woocommerce-plugin",
  "version": "1.0.0",
  "scripts": {
    "start": "webpack --watch --mode=development",
    "build": "webpack --mode=production",
    "lint:js": "eslint src/**/*.js",
    "lint:css": "stylelint src/**/*.scss",
    "test": "jest",
    "format": "prettier --write 'src/**/*.{js,jsx,json,css,scss}'"
  },
  "dependencies": {
    "@wordpress/element": "^5.0.0",
    "@wordpress/components": "^23.0.0",
    "@wordpress/data": "^7.0.0",
    "react": "^18.2.0",
    "react-dom": "^18.2.0"
  },
  "devDependencies": {
    "@babel/core": "^7.20.0",
    "@babel/preset-env": "^7.20.0",
    "@babel/preset-react": "^7.18.0",
    "@wordpress/scripts": "^26.0.0",
    "webpack": "^5.75.0",
    "webpack-cli": "^5.0.0",
    "babel-loader": "^9.1.0",
    "css-loader": "^6.7.0",
    "sass-loader": "^13.2.0",
    "style-loader": "^3.3.0",
    "eslint": "^8.30.0",
    "stylelint": "^14.16.0",
    "jest": "^29.3.0",
    "prettier": "^2.8.0",
    "browser-sync": "^2.27.0",
    "browser-sync-webpack-plugin": "^2.3.0"
  }
}
```

### 4.3 빌드 도구 설정

#### Webpack 5 설정 예제
```javascript
// webpack.config.js
const path = require('path');
const BrowserSyncPlugin = require('browser-sync-webpack-plugin');

module.exports = {
  entry: {
    admin: './src/admin/index.js',
    public: './src/public/index.js'
  },
  output: {
    path: path.resolve(__dirname, 'dist'),
    filename: '[name].bundle.js'
  },
  module: {
    rules: [
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-env', '@babel/preset-react']
          }
        }
      },
      {
        test: /\.scss$/,
        use: ['style-loader', 'css-loader', 'sass-loader']
      }
    ]
  },
  plugins: [
    new BrowserSyncPlugin({
      proxy: 'http://localhost:8888',
      files: ['**/*.php', '**/*.js', '**/*.css'],
      notify: false
    })
  ]
};
```

### 4.4 테스트 환경 설정

#### PHPUnit 설정 (phpunit.xml.dist)
```xml
<?xml version="1.0"?>
<phpunit
    bootstrap="tests/bootstrap.php"
    colors="true"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true">
    <testsuites>
        <testsuite name="Plugin Test Suite">
            <directory>./tests/</directory>
        </testsuite>
    </testsuites>
    <filter>
        <whitelist processUncoveredFilesFromWhitelist="true">
            <directory suffix=".php">./includes</directory>
            <directory suffix=".php">./admin</directory>
            <directory suffix=".php">./public</directory>
        </whitelist>
    </filter>
</phpunit>
```

#### Jest 설정 (jest.config.js)
```javascript
module.exports = {
  preset: '@wordpress/jest-preset-default',
  testMatch: ['**/__tests__/**/*.js', '**/?(*.)test.js'],
  setupFilesAfterEnv: ['<rootDir>/tests/js/setup-tests.js'],
  moduleNameMapper: {
    '\\.(css|scss)$': 'identity-obj-proxy'
  },
  transform: {
    '^.+\\.[jt]sx?$': 'babel-jest'
  }
};
```

---

## 5. 디버깅 및 로깅

### 5.1 디버깅 도구 설정

#### wp-config.php 디버그 모드
```php
// 개발 환경 설정
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);           // /wp-content/debug.log
define('WP_DEBUG_DISPLAY', false);      // 화면 출력 비활성화
define('SCRIPT_DEBUG', true);           // 압축되지 않은 JS/CSS 로드
define('SAVEQUERIES', true);            // DB 쿼리 로깅
```

#### Xdebug 설정 (php.ini)
```ini
[xdebug]
zend_extension=xdebug.so
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_host=localhost
xdebug.client_port=9003
xdebug.log=/tmp/xdebug.log
xdebug.idekey=PHPSTORM
```

### 5.2 로거 클래스 구현

#### includes/class-my-plugin-logger.php
```php
<?php
class My_Plugin_Logger {

    private $plugin_name;

    public function __construct($plugin_name) {
        $this->plugin_name = $plugin_name;
    }

    /**
     * 일반 로그 기록
     */
    public function log($message, $level = 'info') {
        if (WP_DEBUG === true) {
            $timestamp = current_time('Y-m-d H:i:s');
            $log_entry = sprintf(
                "[%s] [%s] %s: %s\n",
                $timestamp,
                strtoupper($level),
                $this->plugin_name,
                $message
            );

            error_log($log_entry);
        }
    }

    /**
     * 디버그 로그
     */
    public function debug($message) {
        $this->log($message, 'debug');
    }

    /**
     * 에러 로그
     */
    public function error($message) {
        $this->log($message, 'error');
    }

    /**
     * WooCommerce 로거 사용 (WC 3.0+)
     */
    public function wc_log($message, $level = 'info') {
        if (function_exists('wc_get_logger')) {
            $logger = wc_get_logger();
            $context = array('source' => $this->plugin_name);

            switch ($level) {
                case 'error':
                    $logger->error($message, $context);
                    break;
                case 'warning':
                    $logger->warning($message, $context);
                    break;
                case 'debug':
                    $logger->debug($message, $context);
                    break;
                default:
                    $logger->info($message, $context);
            }
        }
    }

    /**
     * 배열/객체 로깅
     */
    public function log_data($data, $label = '') {
        if (WP_DEBUG === true) {
            $message = $label ? $label . ': ' : '';
            $message .= print_r($data, true);
            $this->log($message);
        }
    }
}
```

#### 사용 예제
```php
// includes/class-my-plugin.php
private function setup_logger() {
    $this->logger = new My_Plugin_Logger($this->plugin_name);
}

// 로깅 사용
$this->logger->debug('Plugin initialized');
$this->logger->error('Failed to process order: ' . $order_id);
$this->logger->log_data($order_data, 'Order Data');
$this->logger->wc_log('Payment gateway response', 'info');
```

### 5.3 개발 모드 설정

#### 플러그인 내부 디버그 상수
```php
// my-plugin.php
if (!defined('MY_PLUGIN_DEBUG')) {
    define('MY_PLUGIN_DEBUG', WP_DEBUG);
}

// 조건부 로깅
if (MY_PLUGIN_DEBUG) {
    error_log('Debug info: ' . $some_variable);
}
```

#### Query Monitor 플러그인 통합
```php
// 쿼리 및 성능 모니터링
do_action('qm/debug', 'Custom debug message');
do_action('qm/info', 'Info message');
do_action('qm/warning', 'Warning message');
```

---

## 6. 테스트 환경

### 6.1 PHPUnit 테스트 구조

#### tests/bootstrap.php
```php
<?php
/**
 * PHPUnit bootstrap file
 */

// WordPress 테스트 라이브러리 경로
$_tests_dir = getenv('WP_TESTS_DIR');

if (!$_tests_dir) {
    $_tests_dir = rtrim(sys_get_temp_dir(), '/\\') . '/wordpress-tests-lib';
}

// WordPress 함수 로드
require_once $_tests_dir . '/includes/functions.php';

// 플러그인 활성화
function _manually_load_plugin() {
    require dirname(dirname(__FILE__)) . '/my-plugin.php';
}
tests_add_filter('muplugins_loaded', '_manually_load_plugin');

// WordPress 테스트 환경 시작
require $_tests_dir . '/includes/bootstrap.php';
```

#### tests/test-sample.php
```php
<?php
class SampleTest extends WP_UnitTestCase {

    /**
     * 테스트 셋업
     */
    public function setUp(): void {
        parent::setUp();
    }

    /**
     * 플러그인 활성화 테스트
     */
    public function test_plugin_activated() {
        $this->assertTrue(is_plugin_active('my-plugin/my-plugin.php'));
    }

    /**
     * WooCommerce 설정 테스트
     */
    public function test_woocommerce_settings() {
        // 설정 저장
        update_option('my_plugin_setting', 'test_value');

        // 설정 검증
        $this->assertEquals('test_value', get_option('my_plugin_setting'));
    }

    /**
     * WooCommerce 제품 생성 테스트
     */
    public function test_create_product() {
        $product = WC_Helper_Product::create_simple_product();

        $this->assertInstanceOf('WC_Product', $product);
        $this->assertGreaterThan(0, $product->get_id());
    }

    /**
     * 주문 처리 테스트
     */
    public function test_order_processing() {
        $order = WC_Helper_Order::create_order();
        $order->set_status('processing');
        $order->save();

        $this->assertEquals('processing', $order->get_status());
    }

    /**
     * 테스트 정리
     */
    public function tearDown(): void {
        parent::tearDown();
    }
}
```

#### WooCommerce 테스트 헬퍼 설치
```bash
# WooCommerce 테스트 라이브러리 설치
composer require --dev woocommerce/woocommerce:dev-trunk#tests

# bin/install-wp-tests.sh 실행
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest
```

### 6.2 Jest/JavaScript 테스트

#### tests/js/setup-tests.js
```javascript
// Jest 글로벌 설정
import '@testing-library/jest-dom';

// WordPress 글로벌 객체 모킹
global.wp = {
  element: require('@wordpress/element'),
  components: require('@wordpress/components'),
  data: require('@wordpress/data')
};

global.wc = {
  wcSettings: {
    adminUrl: 'http://localhost/wp-admin/',
    storeUrl: 'http://localhost/'
  }
};
```

#### tests/js/components/Button.test.js
```javascript
import { render, screen, fireEvent } from '@testing-library/react';
import Button from '../../src/components/Button';

describe('Button Component', () => {
  test('renders button with correct text', () => {
    render(<Button>Click Me</Button>);
    expect(screen.getByText('Click Me')).toBeInTheDocument();
  });

  test('calls onClick handler when clicked', () => {
    const handleClick = jest.fn();
    render(<Button onClick={handleClick}>Click Me</Button>);

    fireEvent.click(screen.getByText('Click Me'));
    expect(handleClick).toHaveBeenCalledTimes(1);
  });

  test('is disabled when disabled prop is true', () => {
    render(<Button disabled>Click Me</Button>);
    expect(screen.getByText('Click Me')).toBeDisabled();
  });
});
```

### 6.3 테스트 데이터 설정

#### tests/fixtures/sample-products.json
```json
[
  {
    "name": "Test Product 1",
    "type": "simple",
    "regular_price": "19.99",
    "description": "A test product",
    "short_description": "Test",
    "stock_quantity": 100,
    "manage_stock": true
  },
  {
    "name": "Test Variable Product",
    "type": "variable",
    "regular_price": "29.99",
    "attributes": [
      {
        "name": "Color",
        "options": ["Red", "Blue", "Green"]
      },
      {
        "name": "Size",
        "options": ["S", "M", "L"]
      }
    ]
  }
]
```

#### 테스트 헬퍼 함수
```php
<?php
// tests/helpers/class-test-helper.php
class My_Plugin_Test_Helper {

    /**
     * 테스트 제품 생성
     */
    public static function create_test_product($args = array()) {
        $defaults = array(
            'name' => 'Test Product',
            'regular_price' => '10.00',
            'stock_status' => 'instock'
        );

        $args = wp_parse_args($args, $defaults);

        $product = new WC_Product_Simple();
        $product->set_name($args['name']);
        $product->set_regular_price($args['regular_price']);
        $product->set_stock_status($args['stock_status']);
        $product->save();

        return $product;
    }

    /**
     * 테스트 주문 생성
     */
    public static function create_test_order($product_id = null) {
        $order = wc_create_order();

        if ($product_id) {
            $order->add_product(wc_get_product($product_id), 1);
        }

        $order->set_billing_email('test@example.com');
        $order->calculate_totals();
        $order->save();

        return $order;
    }
}
```

---

## 7. 배포 및 CI/CD

### 7.1 GitHub Actions 워크플로우

#### .github/workflows/main.yml
```yaml
name: Deploy to WordPress.org

on:
  release:
    types: [published]

jobs:
  tag:
    name: New release
    runs-on: ubuntu-latest
    steps:
      - name: Checkout code
        uses: actions/checkout@v3

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '7.4'
          extensions: mbstring, intl, mysql
          coverage: xdebug

      - name: Setup Node.js
        uses: actions/setup-node@v3
        with:
          node-version: '18'

      - name: Install Composer dependencies
        run: composer install --no-dev --optimize-autoloader

      - name: Install npm dependencies
        run: npm ci

      - name: Build assets
        run: npm run build

      - name: Run tests
        run: |
          composer test
          npm run test

      - name: WordPress Plugin Deploy
        uses: 10up/action-wordpress-plugin-deploy@stable
        env:
          SVN_USERNAME: ${{ secrets.SVN_USERNAME }}
          SVN_PASSWORD: ${{ secrets.SVN_PASSWORD }}
          SLUG: my-plugin
```

#### .github/workflows/test.yml (CI 테스트)
```yaml
name: CI Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  phpunit:
    runs-on: ubuntu-latest
    strategy:
      matrix:
        php: ['7.4', '8.0', '8.1']
        wordpress: ['5.9', '6.0', 'latest']

    steps:
      - uses: actions/checkout@v3

      - name: Setup PHP ${{ matrix.php }}
        uses: shivammathur/setup-php@v2
        with:
          php-version: ${{ matrix.php }}
          extensions: mbstring, intl, mysql

      - name: Install WordPress test suite
        run: bash bin/install-wp-tests.sh wordpress_test root '' localhost ${{ matrix.wordpress }}

      - name: Install Composer dependencies
        run: composer install

      - name: Run PHPUnit
        run: composer test

      - name: Run PHPCodeSniffer
        run: composer lint

      - name: Run PHPStan
        run: composer analyze

  jest:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3

      - name: Setup Node.js
        uses: actions/setup-node@v3
        with:
          node-version: '18'

      - name: Install dependencies
        run: npm ci

      - name: Run ESLint
        run: npm run lint:js

      - name: Run Stylelint
        run: npm run lint:css

      - name: Run Jest
        run: npm run test

      - name: Upload coverage
        uses: codecov/codecov-action@v3
        with:
          files: ./coverage/lcov.info
```

### 7.2 WordPress.org 배포 스크립트

#### bin/deploy-to-wporg.sh
```bash
#!/bin/bash

# WordPress.org SVN 배포 스크립트
PLUGIN_SLUG="my-plugin"
SVN_URL="https://plugins.svn.wordpress.org/$PLUGIN_SLUG/"
SVN_DIR="/tmp/$PLUGIN_SLUG-svn"
VERSION=$(grep "Version:" $PLUGIN_SLUG.php | awk '{print $3}')

echo "Deploying version $VERSION to WordPress.org"

# SVN 체크아웃
svn co $SVN_URL $SVN_DIR
cd $SVN_DIR

# trunk 업데이트
rsync -av --exclude='.git' --exclude='node_modules' \
  --exclude='tests' --exclude='bin' \
  /path/to/plugin/ trunk/

# 변경사항 추가
svn add --force trunk/*
svn delete trunk/*.md trunk/.* 2>/dev/null

# 커밋
svn ci -m "Update to version $VERSION"

# 태그 생성
svn cp trunk tags/$VERSION
svn ci -m "Tagging version $VERSION"

echo "Deployment complete!"
```

### 7.3 버전 관리 및 릴리스 자동화

#### package.json 버전 관리
```json
{
  "scripts": {
    "version:patch": "npm version patch && npm run update-plugin-version",
    "version:minor": "npm version minor && npm run update-plugin-version",
    "version:major": "npm version major && npm run update-plugin-version",
    "update-plugin-version": "node scripts/update-version.js"
  }
}
```

#### scripts/update-version.js
```javascript
const fs = require('fs');
const package = require('../package.json');

// 메인 플러그인 파일 버전 업데이트
const pluginFile = 'my-plugin.php';
let content = fs.readFileSync(pluginFile, 'utf8');
content = content.replace(
  /Version:\s*[\d.]+/,
  `Version: ${package.version}`
);
content = content.replace(
  /define\(\s*'MY_PLUGIN_VERSION',\s*'[\d.]+'\s*\)/,
  `define( 'MY_PLUGIN_VERSION', '${package.version}' )`
);
fs.writeFileSync(pluginFile, content);

// README.txt 버전 업데이트
const readmeFile = 'readme.txt';
let readme = fs.readFileSync(readmeFile, 'utf8');
readme = readme.replace(
  /Stable tag:\s*[\d.]+/,
  `Stable tag: ${package.version}`
);
fs.writeFileSync(readmeFile, readme);

console.log(`Version updated to ${package.version}`);
```

### 7.4 Secrets 설정 (GitHub)

#### WordPress.org SVN 자격증명
1. GitHub 저장소 → Settings → Secrets → Actions
2. 새 시크릿 추가:
   - `SVN_USERNAME`: WordPress.org 사용자명
   - `SVN_PASSWORD`: WordPress.org 비밀번호

#### 자동 배포 트리거
```bash
# 1. 버전 업데이트 (자동으로 Git 태그 생성)
npm run version:patch

# 2. GitHub에 푸시
git push && git push --tags

# 3. GitHub Release 생성 (웹 UI 또는 CLI)
gh release create v1.0.1 --title "Release 1.0.1" --notes "Bug fixes"

# 4. GitHub Actions 자동 실행 → WordPress.org 배포
```

---

## 8. 커뮤니티 및 지원

### 8.1 문서화 완성도

| 프로젝트 | 문서 품질 | README | Wiki | 예제 코드 |
|----------|----------|--------|------|----------|
| **공식 @woocommerce/create-woo-extension** | ⭐⭐⭐⭐⭐ | 상세 | 공식 문서 | 풍부 |
| **WordPress Plugin Boilerplate (DevinVinson)** | ⭐⭐⭐⭐ | 상세 | 커뮤니티 | 기본 |
| **WPBP (WordPress Plugin Boilerplate Powered)** | ⭐⭐⭐⭐⭐ | 상세 | Wiki 포함 | 매우 풍부 |
| **paulmiller3000 WooCommerce fork** | ⭐⭐⭐ | 기본 | 없음 | Medium 글 |
| **brandonkramer 모던 보일러플레이트** | ⭐⭐⭐⭐ | 상세 | 없음 | 중간 |
| **BoilWP 시리즈** | ⭐⭐ | 기본 | 없음 | 기본 (미유지보수) |

### 8.2 이슈 해결 상황

#### 공식 WooCommerce Extension
- **GitHub Issues**: 활발히 관리됨
- **응답 시간**: 1-3일
- **해결율**: 높음
- **지원 채널**:
  - WooCommerce 개발자 문서
  - WordPress.org 포럼
  - GitHub Discussions

#### WordPress Plugin Boilerplate (DevinVinson)
- **GitHub Stars**: 7.6k+ ⭐
- **Forks**: 2.1k+
- **Issues**: 300+ (일부 오래됨)
- **최근 업데이트**: 2023년
- **커뮤니티**: 대규모, 활발

#### WPBP (WordPress Plugin Boilerplate Powered)
- **GitHub Stars**: 1.5k+ ⭐
- **Issues**: 활발히 관리
- **최근 업데이트**: 2024-2025년
- **Discord 커뮤니티**: 있음
- **지원 품질**: 우수

### 8.3 활발도 (최근 업데이트)

| 프로젝트 | 최근 커밋 | 릴리스 빈도 | 메인테이너 활동 |
|----------|----------|------------|----------------|
| **@woocommerce/create-woo-extension** | 2024-2025 | 정기적 | ⭐⭐⭐⭐⭐ 매우 활발 |
| **WPBP** | 2024-2025 | 월 1-2회 | ⭐⭐⭐⭐⭐ 매우 활발 |
| **DevinVinson WPPB** | 2023 | 드물게 | ⭐⭐⭐ 안정적 |
| **brandonkramer** | 2022-2023 | 드물게 | ⭐⭐ 유지보수 모드 |
| **paulmiller3000** | 2023 | 없음 | ⭐ 업데이트 중단 |
| **BoilWP** | 아카이브됨 | 없음 | ❌ 지원 중단 |

### 8.4 추가 학습 리소스

#### 공식 문서
- **WooCommerce 개발자 문서**: https://developer.woocommerce.com/
- **WordPress Plugin Handbook**: https://developer.wordpress.org/plugins/
- **WooCommerce REST API**: https://woocommerce.github.io/woocommerce-rest-api-docs/

#### 튜토리얼
- **Paul Miller Medium**: "How to Extend WooCommerce with the WordPress Plugin Boilerplate"
- **SitePoint**: "WordPress Plugin Boilerplate Part 1-3 Series"
- **Smashing Magazine**: "Automated Testing of WordPress Plugins With PHPUnit"

#### 커뮤니티
- **WooCommerce Slack**: https://woocommerce.com/community-slack/
- **WordPress.org 포럼**: https://wordpress.org/support/
- **Stack Overflow**: `wordpress-plugin`, `woocommerce` 태그

---

## 9. 추천 사유 및 대안

### 9.1 상황별 추천

#### 🥇 초보자 + 최신 기술 선호
**추천: 공식 @woocommerce/create-woo-extension**

**장점:**
- ✅ 최소 설정으로 즉시 시작 가능
- ✅ React, Block Editor 자동 지원
- ✅ wp-env으로 로컬 환경 자동 구성
- ✅ 공식 지원 및 활발한 업데이트
- ✅ 최신 WooCommerce API 완벽 호환

**단점:**
- ⚠️ React/JavaScript 필수 (PHP만으로는 제한적)
- ⚠️ Docker 필요 (wp-env)

**시작 명령어:**
```bash
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-extension
cd my-extension
npm run env:start
npm run start
```

#### 🥈 전문가 + 레거시 지원 필요
**추천: WPBP (WordPress Plugin Boilerplate Powered)**

**장점:**
- ✅ 강력한 CLI 생성기 (wpbp.json)
- ✅ 풍부한 예제 코드 및 문서
- ✅ 선택적 기능 모듈화 (composer 패키지)
- ✅ 활발한 커뮤니티 (2024-2025년 업데이트)
- ✅ 전통적 PHP 개발 방식 지원

**단점:**
- ⚠️ 학습 곡선 존재
- ⚠️ 초기 설정 복잡

**시작 명령어:**
```bash
composer global require wpbp/generator
wpbp-generator --json
wpbp-generator
composer install && npm install
```

#### 🥉 모던 프론트엔드 + Webpack 워크플로우
**추천: brandonkramer/wordpress-plugin-boilerplate**

**장점:**
- ✅ Webpack 5 + BabelJS + BrowserSync
- ✅ 최신 JavaScript 개발 환경
- ✅ 자동 테스트 및 코드 품질 도구
- ✅ 프론트엔드 중심 프로젝트에 최적

**단점:**
- ⚠️ 업데이트 빈도 낮음 (2022-2023)
- ⚠️ WooCommerce 특화 기능 부족

**시작 명령어:**
```bash
git clone https://github.com/brandonkramer/wordpress-plugin-boilerplate.git
composer install && npm install
npm run watch
```

#### 🏆 CI/CD + WordPress.org 자동 배포
**추천: rossjcoop 또는 BrianHenryIE WordPress-Plugin-Boilerplate**

**장점:**
- ✅ GitHub Actions CI/CD 사전 설정
- ✅ WordPress.org SVN 자동 배포
- ✅ Codeception 테스트 포함
- ✅ PSR-4 오토로딩 + 네임스페이스

**단점:**
- ⚠️ 초보자에게는 복잡
- ⚠️ WooCommerce 특화 기능 없음

**시작 명령어:**
```bash
git clone https://github.com/rossjcoop/WordPress-Plugin-Boilerplate.git
composer install
# GitHub Secrets 설정: SVN_USERNAME, SVN_PASSWORD
```

### 9.2 다른 WooCommerce 보일러플레이트와 비교

| 기준 | @woocommerce/create-woo-extension | WPBP | paulmiller3000 | BoilWP |
|------|-----------------------------------|------|----------------|--------|
| **WooCommerce 통합** | ⭐⭐⭐⭐⭐ 공식 | ⭐⭐⭐ 일반 플러그인 | ⭐⭐⭐⭐ Settings 탭 | ⭐⭐⭐⭐ 훅 예제 |
| **최신성** | ⭐⭐⭐⭐⭐ 2024-2025 | ⭐⭐⭐⭐⭐ 2024-2025 | ⭐⭐ 2023 | ❌ 아카이브 |
| **문서화** | ⭐⭐⭐⭐⭐ 공식 문서 | ⭐⭐⭐⭐⭐ Wiki | ⭐⭐⭐ Medium 글 | ⭐⭐ 기본 |
| **학습 곡선** | ⭐⭐⭐ 쉬움 | ⭐⭐⭐⭐ 중간 | ⭐⭐⭐ 쉬움 | ⭐⭐ 쉬움 |
| **확장성** | ⭐⭐⭐⭐ 높음 | ⭐⭐⭐⭐⭐ 매우 높음 | ⭐⭐⭐ 중간 | ⭐⭐ 낮음 |
| **테스트 환경** | ⭐⭐⭐⭐⭐ Jest+PHPUnit | ⭐⭐⭐⭐ PHPUnit | ⭐⭐ 기본 | ⭐⭐ 기본 |
| **빌드 도구** | ⭐⭐⭐⭐⭐ Webpack | ⭐⭐⭐⭐ 다양 | ⭐⭐ 없음 | ⭐⭐ 없음 |
| **CI/CD** | ⭐⭐⭐⭐ 가능 | ⭐⭐⭐⭐ 가능 | ⭐⭐ 없음 | ⭐⭐ 없음 |

### 9.3 초보자/전문가 적합성

#### 초보자에게 적합 (★★★★★)
1. **@woocommerce/create-woo-extension** - 공식 도구, 최소 설정
2. **paulmiller3000 fork** - 간단한 WooCommerce Settings 탭 예제
3. **BoilWP** (아카이브되었지만 간단함) - 학습용으로는 유용

**시작 가이드:**
```bash
# 1. Node.js, Docker, Composer 설치
# 2. 공식 도구 실행
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-first-plugin

# 3. 로컬 환경 시작
cd my-first-plugin
npm run env:start

# 4. http://localhost:8888 접속 (admin / <local-dev-password>)
# 5. 코드 수정하면 자동 리로드됨
```

#### 전문가에게 적합 (★★★★★)
1. **WPBP** - 모듈화된 아키텍처, 강력한 CLI 생성기
2. **brandonkramer boilerplate** - 최신 JavaScript 워크플로우
3. **rossjcoop/BrianHenryIE** - 엔터프라이즈급 CI/CD

**고급 활용:**
```bash
# 1. WPBP로 복잡한 플러그인 생성
wpbp-generator --json
# wpbp.json 세밀 설정 (CPT, REST API, Cron, etc.)

# 2. Composer 고급 패키지 추가
composer require monolog/monolog
composer require symfony/http-client

# 3. GitHub Actions로 자동 배포 설정
# .github/workflows/deploy.yml 작성
```

### 9.4 대안 비교 요약

#### 전통적 PHP 중심 프로젝트
→ **WPBP** 또는 **paulmiller3000**

#### 모던 JavaScript 중심 프로젝트
→ **@woocommerce/create-woo-extension** 또는 **brandonkramer**

#### 빠른 프로토타입 제작
→ **@woocommerce/create-woo-extension** (1개 명령어로 완료)

#### WordPress.org 배포 예정
→ **rossjcoop/BrianHenryIE** (GitHub Actions 자동 배포)

#### 학습 목적
→ **WordPress Plugin Boilerplate (DevinVinson)** (가장 단순한 기본 구조)

---

## 10. 결론 및 권장사항

### 10.1 종합 평가

#### 🏆 최고 추천: 공식 @woocommerce/create-woo-extension

**이유:**
1. **공식 지원**: WooCommerce팀이 직접 관리, 지속적 업데이트
2. **최신 기술**: React, Block Editor, wp-env, 최신 WooCommerce API
3. **생산성**: 1개 명령어로 완전한 개발 환경 구축
4. **호환성**: 미래 WooCommerce 버전과 완벽 호환 보장

**적합한 경우:**
- ✅ 새 프로젝트 시작
- ✅ 최신 WooCommerce 기능 활용 필요
- ✅ React/JavaScript 개발 경험 있음 또는 배우고 싶음
- ✅ 빠른 개발 및 배포 필요

**부적합한 경우:**
- ❌ 레거시 PHP 환경 (PHP 5.x)
- ❌ Docker 사용 불가능
- ❌ 순수 PHP만으로 개발하고 싶음

### 10.2 상황별 최종 권장사항

#### 신규 WooCommerce 확장 플러그인 개발
```bash
# 권장: 공식 도구
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-plugin
cd my-plugin && npm run env:start && npm run start
```

#### 기존 WordPress 플러그인에 WooCommerce 기능 추가
```bash
# 권장: WPBP (모듈 선택적 추가 가능)
wpbp-generator --json
# wpbp.json에서 woocommerce 모듈 활성화
wpbp-generator
```

#### 레거시 환경 (PHP 5.x, 오래된 WordPress)
```bash
# 권장: paulmiller3000 (단순 구조)
git clone https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce.git
# 수동 커스터마이징
```

#### WordPress.org 플러그인 디렉토리 배포 예정
```bash
# 권장: rossjcoop (GitHub Actions CI/CD 포함)
git clone https://github.com/rossjcoop/WordPress-Plugin-Boilerplate.git
# .github/workflows/main.yml 설정
# GitHub Actions secret names: SVN_USERNAME, SVN_PASSWORD
```

### 10.3 체크리스트

#### 프로젝트 시작 전 확인사항
- [ ] **환경**: PHP 버전, WordPress 버전, WooCommerce 버전 확인
- [ ] **목표**: 단순 확장 vs 복잡한 플러그인
- [ ] **기술 스택**: PHP 전용 vs PHP+JavaScript
- [ ] **배포 방식**: 수동 vs 자동 (CI/CD)
- [ ] **유지보수**: 1회성 vs 장기 프로젝트

#### 개발 환경 설정 체크리스트
- [ ] **로컬 환경**: wp-env, Local by Flywheel, XAMPP 등
- [ ] **버전 관리**: Git 설정, .gitignore 확인
- [ ] **의존성 관리**: Composer 설치, npm 설치
- [ ] **디버깅**: WP_DEBUG, Xdebug, Query Monitor
- [ ] **테스트**: PHPUnit, Jest 설정
- [ ] **빌드 도구**: Webpack, Babel, BrowserSync
- [ ] **코드 품질**: PHPCodeSniffer, ESLint, Stylelint

#### 배포 준비 체크리스트
- [ ] **README.txt**: WordPress.org 표준 형식
- [ ] **버전 관리**: plugin.php, package.json 버전 동기화
- [ ] **에셋**: 스크린샷 (screenshot-1.png), 배너, 아이콘
- [ ] **테스트**: 모든 유닛 테스트 통과
- [ ] **보안 검사**: SQL Injection, XSS, CSRF 검증
- [ ] **성능 최적화**: 쿼리 최적화, 에셋 압축
- [ ] **문서화**: 설치 가이드, FAQ, Changelog

### 10.4 학습 로드맵

#### 초급 (1-2주)
1. WordPress Plugin Handbook 읽기
2. 공식 @woocommerce/create-woo-extension으로 간단한 플러그인 만들기
3. WooCommerce Hooks 학습 (woocommerce_before_checkout_form 등)
4. Settings API 학습

#### 중급 (1-2개월)
1. WPBP로 복잡한 플러그인 구조 학습
2. REST API 커스텀 엔드포인트 추가
3. WooCommerce Admin API 활용
4. PHPUnit으로 유닛 테스트 작성

#### 고급 (3-6개월)
1. CI/CD 파이프라인 구축 (GitHub Actions)
2. WordPress.org 플러그인 배포
3. Webpack으로 복잡한 프론트엔드 빌드
4. 성능 최적화 및 보안 강화

### 10.5 추가 참고자료

#### 공식 문서
- **WooCommerce 개발자 문서**: https://developer.woocommerce.com/
- **WordPress Plugin Handbook**: https://developer.wordpress.org/plugins/
- **WooCommerce REST API**: https://woocommerce.github.io/woocommerce-rest-api-docs/

#### GitHub 저장소
- **공식 도구**: https://www.npmjs.com/package/@woocommerce/create-woo-extension
- **WPBP**: https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered
- **brandonkramer**: https://github.com/brandonkramer/wordpress-plugin-boilerplate
- **rossjcoop**: https://github.com/rossjcoop/WordPress-Plugin-Boilerplate

#### 커뮤니티
- **WooCommerce Slack**: https://woocommerce.com/community-slack/
- **WordPress.org 포럼**: https://wordpress.org/support/
- **Stack Overflow**: `wordpress-plugin`, `woocommerce` 태그

---

## 📌 빠른 시작 가이드

### 1분 안에 WooCommerce 플러그인 개발 시작하기

```bash
# 1. 공식 도구로 플러그인 생성
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-awesome-plugin

# 2. 디렉토리 이동
cd my-awesome-plugin

# 3. 로컬 환경 시작 (WordPress + WooCommerce + 플러그인 자동 설치)
npm run env:start

# 4. 개발 모드 시작 (코드 수정 시 자동 리로드)
npm run start

# 5. 브라우저에서 http://localhost:8888 접속
# 관리자: admin / <local-dev-password>
```

**끝!** 이제 `src/` 디렉토리에서 코드를 수정하면 자동으로 반영됩니다.

---

**작성일**: 2025-01-11
**조사 범위**: WordPress Plugin Boilerplate for WooCommerce 관련 모든 주요 프로젝트
**웹 검색 키워드**: WordPress Plugin Boilerplate, WooCommerce Extension, @woocommerce/create-woo-extension, WPBP, brandonkramer, paulmiller3000, BoilWP, Webpack, PHPUnit, CI/CD, GitHub Actions, WordPress.org deployment

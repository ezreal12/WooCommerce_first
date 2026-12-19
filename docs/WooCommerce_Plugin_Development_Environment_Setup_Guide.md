# WooCommerce 플러그인 개발 환경 구축 가이드

> **작성일**: 2025-11-11
> **대상**: WooCommerce 플러그인 개발자
> **참고**: 본 가이드는 2025년 기준 최신 정보를 기반으로 작성되었습니다.

---

## 목차
1. [로컬 개발 환경 구축](#1-로컬-개발-환경-구축)
2. [WooCommerce 플러그인 개발 기초](#2-woocommerce-플러그인-개발-기초)
3. [개발 도구 및 IDE](#3-개발-도구-및-ide)
4. [테스트 환경](#4-테스트-환경)
5. [개발 시 주의사항](#5-개발-시-주의사항)

---

## 1. 로컬 개발 환경 구축

### 1.1 필요한 소프트웨어

#### PHP 버전 요구사항
- **권장 버전**: PHP 8.3 이상
- **최소 지원 버전**: PHP 7.4+ (단, 보안 업데이트 종료로 권장되지 않음)
- **주의**: PHP 7.4 이하 버전은 공식 End of Life 상태로 보안 취약점에 노출될 수 있음

**참고 자료**:
- [WooCommerce Server Requirements](https://woocommerce.com/document/server-requirements/)
- [WooCommerce Update PHP and WordPress](https://woocommerce.com/document/update-php-wordpress/)

#### WordPress 버전 요구사항
- **권장**: 최신 안정 버전 (6.x 이상)
- **이유**: WooCommerce의 새로운 기능은 WordPress의 최신 기능에 의존하므로 최신 버전 사용 필수

#### 데이터베이스 요구사항
- **MySQL**: 버전 8.0 이상 (권장)
- **MariaDB**: 버전 10.6 이상 (권장)
- **최소 지원**: MySQL 5.6+ 또는 MariaDB 10.4+ (보안상 권장되지 않음)

#### 기타 필수 도구
- **Node.js**: 최신 LTS 버전
- **PNPM**: 패키지 관리자 (WooCommerce 개발 시)
- **Git**: 버전 관리
- **Composer**: PHP 의존성 관리

---

### 1.2 개발 환경 옵션

#### 1.2.1 Docker 기반 환경 (권장)

**장점**:
- 환경 일관성 보장 ("it works on my machine" 문제 해결)
- 다양한 개발 단계에서 일관된 환경
- 컨테이너 기반으로 격리된 개발 환경
- 빠른 설정 및 재현 가능

**Docker Compose 예시 구조**:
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
    volumes:
      - ./wp-content:/var/www/html/wp-content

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

**참고 자료**:
- [How to run Wordpress + Woocommerce Locally with Docker](https://dev.to/daniloab/how-to-run-wordpress-woocommerce-locally-with-docker-42cd)
- [Local WordPress Development with Docker: 3 Easy Steps](https://medium.com/@tatemz/local-wordpress-development-with-docker-3-easy-steps-a7c375366b9)

**추천 도구**:
- **DDEV**: Docker 기반 개발 환경 관리 도구, WordPress 및 Drupal 지원
- **Lando**: Docker 기반 로컬 웹 개발 도구

---

#### 1.2.2 전통적인 LAMP/LEMP 스택

**LAMP Stack** (Linux, Apache, MySQL, PHP):
- **Windows**: WAMP
- **Mac**: MAMP
- **Cross-platform**: XAMPP

**장점**:
- 설정이 간단하고 직관적
- GUI 제공으로 초보자 친화적

**단점**:
- 환경 일관성 보장 어려움
- 여러 프로젝트 간 충돌 가능

---

#### 1.2.3 원클릭 로컬 개발 도구

**Studio (WordPress.com)**:
- WordPress.com에서 제공하는 로컬 개발 환경
- 원클릭 설정
- 공식 권장 도구

**Local by Flywheel**:
- WordPress 전용 로컬 개발 환경
- SSL 인증서 자동 생성
- 이메일 테스트 기능 내장

**DevKinsta**:
- Kinsta에서 제공하는 무료 도구
- 원클릭 WordPress 설정
- SSL 및 이메일 테스트 지원

**참고 자료**:
- [Setting up your development environment | WooCommerce](https://developer.woocommerce.com/docs/getting-started/development-environment)

---

#### 1.2.4 Windows 사용자를 위한 WSL (Windows Subsystem for Linux)

- **Windows 10 이상**: WSL 2 사용 권장
- **장점**: Linux 환경을 Windows에서 네이티브로 실행
- **WooCommerce 공식 권장**: Windows에서 개발 시 WSL 사용

---

### 1.3 권장 설정

#### wp-config.php 디버그 설정
```php
// 디버그 모드 활성화
define( 'WP_DEBUG', true );

// 디버그 로그를 wp-content/debug.log에 기록
define( 'WP_DEBUG_LOG', true );

// 화면에 에러 표시 (개발 환경에서만)
define( 'WP_DEBUG_DISPLAY', true );
@ini_set( 'display_errors', 1 );

// 스크립트 및 스타일 디버그 (minified 파일 대신 원본 사용)
define( 'SCRIPT_DEBUG', true );

// 데이터베이스 쿼리 저장
define( 'SAVEQUERIES', true );
```

---

## 2. WooCommerce 플러그인 개발 기초

### 2.1 플러그인 구조 및 파일 구성

#### 기본 디렉토리 구조
```
my-woocommerce-plugin/
├── my-woocommerce-plugin.php  # 메인 플러그인 파일
├── readme.txt                  # WordPress.org 표준 readme
├── changelog.txt               # 상세 변경 이력 (선택사항)
├── uninstall.php               # 플러그인 제거 시 실행
├── admin/                      # 관리자 페이지 관련 파일
│   ├── class-admin.php
│   └── views/
├── includes/                   # 핵심 기능 클래스
│   ├── class-core.php
│   └── helpers/
├── public/                     # 프론트엔드 관련 파일
│   ├── class-public.php
│   └── assets/
├── assets/                     # 정적 자원
│   ├── css/
│   ├── js/
│   └── images/
├── languages/                  # 번역 파일
│   └── my-plugin-en_US.po
└── tests/                      # 테스트 파일
    └── test-sample.php
```

**참고 자료**:
- [How to structure a plugin - WordPress Stack Exchange](https://wordpress.stackexchange.com/questions/48329/how-to-structure-a-plugin)

---

### 2.2 필수 파일

#### 2.2.1 메인 플러그인 파일 (my-woocommerce-plugin.php)

**플러그인 헤더** (필수):
```php
<?php
/**
 * Plugin Name: My WooCommerce Plugin
 * Plugin URI: https://example.com/my-woocommerce-plugin
 * Description: A custom WooCommerce extension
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

// 플러그인 메인 클래스
class My_WooCommerce_Plugin {
    public function __construct() {
        // 초기화 코드
    }
}

// 플러그인 초기화
function my_woocommerce_plugin_init() {
    return new My_WooCommerce_Plugin();
}
add_action( 'plugins_loaded', 'my_woocommerce_plugin_init' );
```

**주요 헤더 필드 설명**:
- **Plugin Name**: 플러그인 이름 (필수)
- **Version**: 플러그인 버전 (필수)
- **Text Domain**: 번역 도메인 (플러그인 디렉토리 이름과 동일하게, 언더스코어 사용 금지)
- **WC requires at least**: 최소 WooCommerce 버전
- **WC tested up to**: 테스트된 최대 WooCommerce 버전

**참고 자료**:
- [WooCommerce extension development best practices](https://developer.woocommerce.com/docs/extensions/best-practices-extensions/extension-development-best-practices/)

---

#### 2.2.2 readme.txt

**WordPress.org 표준 형식**:
```
=== My WooCommerce Plugin ===
Contributors: yourusername
Donate link: https://example.com/donate
Tags: woocommerce, ecommerce, plugin
Requires at least: 6.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Short description (150자 이내)

== Description ==

상세 설명을 여기에 작성합니다.

= 주요 기능 =

* 기능 1
* 기능 2
* 기능 3

== Installation ==

1. 플러그인을 `/wp-content/plugins/` 디렉토리에 업로드
2. WordPress 관리자 페이지에서 플러그인 활성화
3. WooCommerce > Settings에서 설정

== Frequently Asked Questions ==

= 질문 1? =

답변 1

== Changelog ==

= 1.0.0 =
* 초기 릴리스
```

**주요 규칙**:
- **Short description**: 150자 이내 (초과 시 잘림)
- **Tags**: 관련 키워드 (SEO 최적화)
- **Changelog**: 최신 릴리스만 readme.txt에 포함, 나머지는 `changelog.txt`로 분리 권장

**참고 자료**:
- [Plugin Readmes - WordPress Developer Handbook](https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/)
- [How To Improve Your WordPress Plugin's Readme.txt](https://www.smashingmagazine.com/2011/11/improve-wordpress-plugins-readme-txt/)

---

### 2.3 플러그인 생명주기 (Lifecycle)

#### 2.3.1 활성화 (Activation)

**목적**: 플러그인이 활성화될 때 초기 설정 수행

**사용 예시**:
- 데이터베이스 테이블 생성
- 기본 옵션 설정
- 퍼머링크 갱신 (커스텀 포스트 타입 등록 시)

```php
register_activation_hook( __FILE__, 'my_plugin_activate' );

function my_plugin_activate() {
    // 데이터베이스 테이블 생성
    global $wpdb;
    $table_name = $wpdb->prefix . 'my_plugin_data';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );

    // 기본 옵션 설정
    add_option( 'my_plugin_version', '1.0.0' );

    // 퍼머링크 갱신 (커스텀 포스트 타입 등록 후)
    flush_rewrite_rules();
}
```

**참고 자료**:
- [Activation / Deactivation Hooks - WordPress Developer Handbook](https://developer.wordpress.org/plugins/plugin-basics/activation-deactivation-hooks/)

---

#### 2.3.2 비활성화 (Deactivation)

**목적**: 플러그인이 비활성화될 때 임시 데이터 정리

**주의**: 비활성화 시 영구 데이터는 삭제하지 않음 (uninstall과 구분)

**사용 예시**:
- Cron 작업 중지
- 임시 옵션 삭제
- 퍼머링크 갱신

```php
register_deactivation_hook( __FILE__, 'my_plugin_deactivate' );

function my_plugin_deactivate() {
    // Cron 작업 중지
    $timestamp = wp_next_scheduled( 'my_plugin_cron_hook' );
    wp_unschedule_event( $timestamp, 'my_plugin_cron_hook' );

    // 임시 데이터 삭제
    delete_transient( 'my_plugin_temp_data' );

    // 퍼머링크 갱신
    flush_rewrite_rules();
}
```

**중요**: 비활성화 훅은 플러그인이 **아직 활성 상태일 때** 실행되므로, 플러그인 코드를 사용할 수 있는 마지막 기회입니다.

---

#### 2.3.3 제거 (Uninstall)

**목적**: 플러그인 삭제 시 모든 데이터 완전 제거

**방법 1: uninstall.php 파일 사용 (권장)**

```php
// uninstall.php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

global $wpdb;

// 옵션 삭제
delete_option( 'my_plugin_version' );
delete_option( 'my_plugin_settings' );

// 데이터베이스 테이블 삭제
$table_name = $wpdb->prefix . 'my_plugin_data';
$wpdb->query( "DROP TABLE IF EXISTS $table_name" );

// 모든 포스트 메타 삭제
$wpdb->query( "DELETE FROM $wpdb->postmeta WHERE meta_key LIKE 'my_plugin_%'" );

// 사용자 메타 삭제
$wpdb->query( "DELETE FROM $wpdb->usermeta WHERE meta_key LIKE 'my_plugin_%'" );
```

**방법 2: register_uninstall_hook 사용**

```php
register_uninstall_hook( __FILE__, 'my_plugin_uninstall' );

function my_plugin_uninstall() {
    // 동일한 정리 작업
}
```

**주의**:
- `uninstall.php`와 `register_uninstall_hook`을 동시에 사용하지 마세요.
- `uninstall.php`가 더 권장됩니다 (정적 메서드와 클래스 사용 가능).

**참고 자료**:
- [Uninstall, Activate, Deactivate a plugin - WordPress Stack Exchange](https://wordpress.stackexchange.com/questions/25910/uninstall-activate-deactivate-a-plugin-typical-features-how-to)
- [Plugin installation techniques - Mike Jolley](https://mikejolley.com/2013/12/09/plugin-installation-techniques-activation-deactivation-uninstall/)

---

### 2.4 Hooks (Actions & Filters) 이해

WooCommerce는 **300개 이상**의 action 및 filter hook을 제공합니다.

#### 2.4.1 Action Hooks

**정의**: 특정 시점에 커스텀 코드를 실행할 수 있는 지점

**예시: 장바구니에 제품 추가 후 메시지 표시**
```php
add_action( 'woocommerce_add_to_cart', 'my_custom_add_to_cart_message', 10, 6 );

function my_custom_add_to_cart_message( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
    wc_add_notice( '제품이 장바구니에 추가되었습니다!', 'success' );
}
```

**주요 WooCommerce Action Hooks**:
- `woocommerce_before_single_product`: 단일 제품 페이지 시작 전
- `woocommerce_after_single_product`: 단일 제품 페이지 끝
- `woocommerce_before_cart`: 장바구니 페이지 시작 전
- `woocommerce_after_checkout_validation`: 체크아웃 유효성 검사 후
- `woocommerce_thankyou`: 주문 완료 페이지

---

#### 2.4.2 Filter Hooks

**정의**: 데이터를 수정하고 반환할 수 있는 지점

**예시: 제품 가격 수정**
```php
add_filter( 'woocommerce_product_get_price', 'my_custom_product_price', 10, 2 );

function my_custom_product_price( $price, $product ) {
    // 10% 할인 적용
    return $price * 0.9;
}
```

**주요 WooCommerce Filter Hooks**:
- `woocommerce_product_get_price`: 제품 가격 필터
- `woocommerce_cart_item_name`: 장바구니 제품 이름 필터
- `woocommerce_checkout_fields`: 체크아웃 필드 커스터마이징
- `woocommerce_add_to_cart_validation`: 장바구니 추가 유효성 검사
- `woocommerce_order_button_text`: 주문 버튼 텍스트 변경

---

#### 2.4.3 Hook 찾는 방법

**1. WooCommerce 템플릿 파일 검토**
- `wp-content/plugins/woocommerce/templates/`
- 예: `single-product.php`, `archive-product.php`, `cart/cart.php`

**2. WooCommerce Code Reference**
- [WooCommerce Hooks Reference](https://woocommerce.github.io/code-reference/hooks/hooks.html)

**3. Visual Guide 참조**
- [Visual guide to WooCommerce hooks](https://pluginrepublic.com/woocommerce-hooks-actions-filters/)

**참고 자료**:
- [WooCommerce Hooks: Actions and filters Documentation](https://woocommerce.com/document/introduction-to-hooks-actions-and-filters/)
- [How to add actions and filters | WooCommerce developer docs](https://developer.woocommerce.com/docs/extensions/core-concepts/adding-actions-and-filters/)
- [WooCommerce Hooks: A Comprehensive Guide](https://wpswings.com/blog/woocommerce-hooks/)

---

## 3. 개발 도구 및 IDE

### 3.1 권장 IDE/에디터

#### 3.1.1 PHPStorm (상용)

**장점**:
- WordPress 및 WooCommerce 전용 최적화
- 내장 WordPress 플러그인 (자동 활성화 제안)
- 실시간 에러 감지
- 강력한 디버깅 기능
- Hooks, Functions, WordPress 패턴 자동 인식

**주요 기능**:
- **Code Intelligence**: WordPress 함수 자동완성
- **XDebug 통합**: 원클릭 디버깅
- **Database Tools**: 데이터베이스 직접 관리
- **VCS Integration**: Git, SVN 내장 지원

**가격**: 연간 약 $89 (첫 해), 개인 라이선스

**참고 자료**:
- [How we use PhpStorm for WordPress Development](https://deliciousbrains.com/how-we-use-phpstorm-wordpress-development/)
- [How to use PhpStorm for WordPress development](https://www.tabnine.com/blog/how-to-use-phpstorm-for-wordpress-development/)
- [Setting up a WordPress project | PhpStorm Documentation](https://www.jetbrains.com/help/phpstorm/preparing-to-use-wordpress.html)

---

#### 3.1.2 Visual Studio Code (무료)

**장점**:
- 무료 오픈소스
- 크로스 플랫폼 지원
- 가벼운 편집기
- 방대한 확장 생태계
- GitHub Copilot 통합 (AI 코드 어시스턴트)

**필수 VS Code 확장**:

1. **PHP Intelephense**
   - PHP 자동완성, 심볼 탐색
   - 워크스페이스 참조 검색

2. **Hooks IntelliSense for WordPress**
   - WordPress hooks (actions/filters) 자동완성
   - 우선순위 파라미터 제안

3. **PHP Debug**
   - XDebug 통합 (브레이크포인트, 변수 감시)

4. **WordPress Snippets**
   - WordPress 및 WooCommerce 코드 스니펫

5. **PHP CodeSniffer**
   - WordPress 코딩 표준 검증

6. **ESLint / Prettier**
   - JavaScript 코드 스타일 검사 및 포맷팅

7. **GitLens**
   - Git 기능 확장 (blame, history)

**참고 자료**:
- [Turn Visual Studio Code into the Ultimate Editor for WordPress](https://deliciousbrains.com/vs-code-wordpress/)
- [The VSCode extensions I use to make it more like PhpStorm](https://jonathanbossenger.com/the-vscode-extensions-i-use-to-make-it-more-like-phpstorm/)

---

### 3.2 디버깅 도구

#### 3.2.1 XDebug

**정의**: PHP 디버깅 및 프로파일링 확장

**주요 기능**:
- 브레이크포인트 설정
- 변수 감시 (Watch)
- 표현식 평가
- 스택 트레이스

**설치 방법**:

1. **XDebug 설치**:
```bash
# Ubuntu/Debian
sudo apt-get install php-xdebug

# macOS (Homebrew)
pecl install xdebug
```

2. **php.ini 설정**:
```ini
[xdebug]
zend_extension=xdebug.so
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_host=127.0.0.1
xdebug.client_port=9003
xdebug.log=/tmp/xdebug.log
```

3. **IDE 설정**:
   - **PHPStorm**: 자동 인식 (포트 9003 기본)
   - **VS Code**: PHP Debug 확장 설치 후 `launch.json` 설정

**VS Code launch.json 예시**:
```json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for XDebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings": {
                "/var/www/html": "${workspaceFolder}"
            }
        }
    ]
}
```

**참고 자료**:
- [How to set up plugin project with XDebug remote debugging in PhpStorm](https://wordpress.stackexchange.com/questions/166951/how-to-set-up-plugin-project-with-xdebug-remote-debugging-in-phpstorm)
- [WordPress Handbook - Xdebug](https://infinum.com/handbook/wordpress/development-environment-setup/xdebug)

---

#### 3.2.2 Query Monitor (WordPress 플러그인)

**정의**: WordPress 및 WooCommerce용 개발자 도구 패널

**주요 기능**:
- 데이터베이스 쿼리 분석 (느린 쿼리 탐지)
- PHP 에러 추적
- Hooks 및 Actions 로그
- Block Editor 블록 분석
- Enqueued 스크립트 및 스타일시트 확인
- HTTP API 호출 추적

**설치**:
```bash
# WordPress 관리자 페이지
Plugins > Add New > "Query Monitor" 검색 > 설치 > 활성화
```

**사용법**:
- Admin Bar에 "Query Monitor" 메뉴 추가됨
- 기본적으로 Administrator에게만 표시
- Multisite에서는 Super Admin에게만 표시

**참고 자료**:
- [Query Monitor - WordPress plugin](https://wordpress.org/plugins/query-monitor/)
- [Debugging Tools - WooCommerce Developer Blog](https://developer.woocommerce.com/testing-extensions-and-maintaining-quality-code/debugging-tools/)

---

#### 3.2.3 Debug Bar (WordPress 플러그인)

**정의**: Admin Bar에 디버그 메뉴를 추가하는 플러그인

**특징**:
- Query Monitor보다 덜 포괄적이지만 가벼움
- 확장 가능 (추가 애드온 사용 가능)
- WordPress 네이티브 컴포넌트 정보 제공

**설치**:
```bash
# WordPress 관리자 페이지
Plugins > Add New > "Debug Bar" 검색 > 설치 > 활성화
```

**참고 자료**:
- [Debug Bar - WordPress plugin](https://wordpress.org/plugins/debug-bar/)

---

#### 3.2.4 WP Debugging Plugin

**정의**: wp-config.php 디버그 상수를 자동으로 설정/제거하는 플러그인

**기능**:
- 플러그인 활성화 시 디버그 상수 설정
- 비활성화 시 자동 제거
- debug.log 파일 읽기 지원
- Query Monitor 및 Debug Bar와 통합 가능

**설치**:
```bash
# WordPress 관리자 페이지
Plugins > Add New > "WP Debugging" 검색 > 설치 > 활성화
```

**참고 자료**:
- [WP Debugging - WordPress plugin](https://wordpress.org/plugins/wp-debugging/)

---

### 3.3 로깅 및 프로파일링

#### 3.3.1 WooCommerce 로그 시스템

**위치**: `WooCommerce > Status > Logs` (관리자 페이지)

**로그 작성 예시**:
```php
$logger = wc_get_logger();
$context = array( 'source' => 'my-plugin' );

$logger->debug( 'Debug message', $context );
$logger->info( 'Info message', $context );
$logger->notice( 'Notice message', $context );
$logger->warning( 'Warning message', $context );
$logger->error( 'Error message', $context );
$logger->critical( 'Critical message', $context );
$logger->alert( 'Alert message', $context );
$logger->emergency( 'Emergency message', $context );
```

**로그 파일 위치**: `wp-content/uploads/wc-logs/`

---

#### 3.3.2 WordPress Debug Log

**wp-config.php 설정**:
```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );
```

**로그 파일 위치**: `wp-content/debug.log`

**로그 작성 예시**:
```php
error_log( 'Custom log message' );
error_log( print_r( $variable, true ) );
```

---

## 4. 테스트 환경

### 4.1 자동 테스트 프레임워크 (PHPUnit)

#### 4.1.1 PHPUnit이란?

**정의**: PHP 단위 테스트 프레임워크

**장점**:
- 코드 품질 향상
- 리팩토링 시 안정성 보장
- 버그 조기 발견
- CI/CD 통합 가능

---

#### 4.1.2 설치 및 설정

**1. Composer로 PHPUnit 설치**:
```bash
composer require --dev phpunit/phpunit
composer require --dev yoast/phpunit-polyfills
```

**2. WP-CLI로 테스트 환경 스캐폴딩**:
```bash
cd /path/to/your/plugin
wp scaffold plugin-tests my-woocommerce-plugin
```

**생성되는 파일**:
- `tests/bootstrap.php`: 테스트 부트스트랩
- `tests/test-sample.php`: 샘플 테스트 케이스
- `phpunit.xml.dist`: PHPUnit 설정
- `.travis.yml`: Travis CI 설정 (선택)
- `bin/install-wp-tests.sh`: 테스트 데이터베이스 설치 스크립트

**3. 테스트 데이터베이스 설정**:
```bash
bash bin/install-wp-tests.sh wordpress_test root "$WP_DB_PASSWORD" localhost latest
```

**파라미터 설명**:
- `wordpress_test`: 테스트 DB 이름
- `root`: DB 사용자
- DB 비밀번호 인수 (로컬 개발용, 환경변수로 전달)
- `localhost`: DB 호스트
- `latest`: WordPress 버전 (또는 `5.8`, `6.0` 등)

---

#### 4.1.3 테스트 작성 예시

**tests/test-sample.php**:
```php
<?php
class SampleTest extends WP_UnitTestCase {

    public function test_sample() {
        // 테스트 제품 생성
        $product = WC_Helper_Product::create_simple_product();

        // 제품 가격 확인
        $this->assertEquals( 10, $product->get_price() );
    }

    public function test_custom_function() {
        // 커스텀 함수 테스트
        $result = my_custom_function( 5, 3 );
        $this->assertEquals( 8, $result );
    }
}
```

---

#### 4.1.4 테스트 실행

**전체 테스트 실행**:
```bash
vendor/bin/phpunit
```

**특정 테스트 파일 실행**:
```bash
vendor/bin/phpunit tests/test-sample.php
```

**특정 테스트 메서드 실행**:
```bash
vendor/bin/phpunit --filter test_sample
```

---

#### 4.1.5 phpunit.xml 설정 예시

```xml
<phpunit
    bootstrap="tests/bootstrap.php"
    backupGlobals="false"
    colors="true"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true"
>
    <testsuites>
        <testsuite name="My Plugin Test Suite">
            <directory suffix=".php">./tests/</directory>
        </testsuite>
    </testsuites>

    <filter>
        <whitelist>
            <directory suffix=".php">./includes/</directory>
        </whitelist>
    </filter>
</phpunit>
```

**참고 자료**:
- [An Introduction To Automated Testing Of WordPress Plugins With PHPUnit](https://www.smashingmagazine.com/2017/12/automated-testing-wordpress-plugins-phpunit/)
- [Unit Testing WordPress Plugins with PHPUnit](https://wpmudev.com/blog/unit-testing-wordpress-plugins-phpunit/)
- [WordPress Handbook - Unit testing](https://infinum.com/handbook/wordpress/automated-testing-in-wordpress/basic-tests-using-phpunit/unit-testing)

---

### 4.2 지속적 통합 (Continuous Integration)

#### 4.2.1 Travis CI

**WooCommerce Core에서 사용**:
- `.travis.yml` 파일로 빌드 설정
- 다양한 PHP/WordPress 버전에서 테스트

**.travis.yml 예시**:
```yaml
language: php

php:
  - 7.4
  - 8.0
  - 8.1

env:
  - WP_VERSION=latest WC_VERSION=latest
  - WP_VERSION=6.0 WC_VERSION=7.0

before_script:
  - bash bin/install-wp-tests.sh wordpress_test root '' localhost $WP_VERSION
  - composer install

script:
  - vendor/bin/phpunit
```

**참고 자료**:
- [A Look At How WooCommerce Tests using Continuous Integration](https://www.tychesoftwares.com/a-look-at-how-woocommerce-tests-using-continuous-integration/)

---

#### 4.2.2 QIT (Quality Insights Toolkit)

**정의**: WooCommerce에서 개발한 플러그인 및 테마 테스트 플랫폼

**기능**:
- 관리형 테스트 실행
- 신뢰성, 보안, 호환성 검증
- WooCommerce 공식 권장 도구

**사용 방법**: [QIT Documentation](https://developer.woocommerce.com/docs/quality-insights-toolkit/)

---

### 4.3 수동 테스트 환경 구성

#### 4.3.1 샘플 데이터 설치

**WooCommerce 샘플 제품 설치**:
1. WordPress 관리자 페이지 접속
2. `WooCommerce > Status > Tools`
3. "Create default WooCommerce pages" 클릭
4. `Tools > Import > WooCommerce`에서 샘플 데이터 가져오기

---

#### 4.3.2 멀티사이트 테스트

**WordPress Multisite 활성화**:
```php
// wp-config.php
define( 'WP_ALLOW_MULTISITE', true );
```

**네트워크 설정**: `Tools > Network Setup`

---

### 4.4 호환성 테스트 방법

#### 4.4.1 다양한 버전 테스트

**Docker Compose로 다중 환경 구성**:
```yaml
# docker-compose-wp5.8.yml
services:
  wordpress:
    image: wordpress:5.8-php7.4

# docker-compose-wp6.0.yml
services:
  wordpress:
    image: wordpress:6.0-php8.0
```

**실행**:
```bash
docker-compose -f docker-compose-wp5.8.yml up
docker-compose -f docker-compose-wp6.0.yml up
```

---

#### 4.4.2 WooCommerce 버전 호환성

**WooCommerce 버전별 설치**:
1. [WooCommerce Releases](https://github.com/woocommerce/woocommerce/releases)에서 원하는 버전 다운로드
2. `wp-content/plugins/woocommerce/` 교체
3. 플러그인 재활성화

**참고**: [WooCommerce Compatibility Table](https://brandoncc.dev/blog/woocommerce-compatibility-table/)

---

## 5. 개발 시 주의사항

### 5.1 플러그인 보안

#### 5.1.1 입력 검증 (Validation)

**모든 사용자 입력은 검증 필수**:
```php
// POST 데이터 검증
if ( isset( $_POST['user_email'] ) && is_email( $_POST['user_email'] ) ) {
    $email = sanitize_email( $_POST['user_email'] );
} else {
    wp_die( 'Invalid email address' );
}

// 숫자 검증
$quantity = absint( $_POST['quantity'] );

// 선택지 검증
$allowed_values = array( 'option1', 'option2', 'option3' );
if ( in_array( $_POST['option'], $allowed_values, true ) ) {
    $option = sanitize_text_field( $_POST['option'] );
}
```

---

#### 5.1.2 Sanitization (살균 처리)

**WordPress 제공 함수**:

| 함수 | 용도 |
|------|------|
| `sanitize_text_field()` | 일반 텍스트 필드 |
| `sanitize_email()` | 이메일 주소 |
| `sanitize_url()` | URL |
| `sanitize_key()` | 키/슬러그 (nonce 포함) |
| `sanitize_textarea_field()` | Textarea 필드 |
| `sanitize_html_class()` | CSS 클래스명 |
| `absint()` | 양의 정수 |
| `intval()` | 정수 변환 |
| `floatval()` | 실수 변환 |

**WooCommerce 제공 함수**:
- `wc_clean()`: 일반 텍스트 클리닝 (WooCommerce 코딩 표준 승인)
- `wc_format_decimal()`: 소수점 포맷팅

**예시**:
```php
$product_name = sanitize_text_field( $_POST['product_name'] );
$product_price = wc_format_decimal( $_POST['price'] );
$product_description = wp_kses_post( $_POST['description'] ); // HTML 허용
```

---

#### 5.1.3 Escaping (이스케이프)

**출력 시 반드시 이스케이프**:

| 함수 | 용도 |
|------|------|
| `esc_html()` | HTML 텍스트 |
| `esc_attr()` | HTML 속성 |
| `esc_url()` | URL |
| `esc_js()` | JavaScript |
| `wp_kses()` | 특정 HTML 태그만 허용 |
| `wp_kses_post()` | 포스트 콘텐츠 (에디터 허용 태그) |

**예시**:
```php
// HTML 텍스트
echo '<h1>' . esc_html( $product_name ) . '</h1>';

// HTML 속성
echo '<input type="text" value="' . esc_attr( $product_name ) . '" />';

// URL
echo '<a href="' . esc_url( $product_url ) . '">Product</a>';

// JavaScript
echo '<script>var productName = "' . esc_js( $product_name ) . '";</script>';
```

---

#### 5.1.4 Nonce (CSRF 방어)

**Nonce란?**: "Number used ONCE" - CSRF 공격 방지를 위한 일회용 토큰

**Form에 Nonce 추가**:
```php
<form method="post">
    <?php wp_nonce_field( 'my_action', 'my_nonce_field' ); ?>
    <input type="text" name="product_name" />
    <button type="submit">Submit</button>
</form>
```

**Nonce 검증**:
```php
if ( ! isset( $_POST['my_nonce_field'] ) || ! wp_verify_nonce( $_POST['my_nonce_field'], 'my_action' ) ) {
    wp_die( 'Security check failed' );
}

// Nonce 통과 시 데이터 처리
$product_name = sanitize_text_field( $_POST['product_name'] );
```

**URL에 Nonce 추가**:
```php
$url = wp_nonce_url( admin_url( 'admin.php?action=delete_product&id=123' ), 'delete_product_123' );
echo '<a href="' . esc_url( $url ) . '">Delete</a>';
```

**URL Nonce 검증**:
```php
if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( $_GET['_wpnonce'], 'delete_product_123' ) ) {
    wp_die( 'Security check failed' );
}
```

**Nonce Sanitization (코딩 표준 경고 회피)**:
```php
$nonce = isset( $_POST['my_nonce_field'] ) ? sanitize_key( $_POST['my_nonce_field'] ) : '';
if ( ! wp_verify_nonce( $nonce, 'my_action' ) ) {
    wp_die( 'Security check failed' );
}
```

**참고 자료**:
- [WordPress nonces Documentation - WooCommerce](https://woocommerce.com/document/wordpress-nonces/)
- [Nonces - Common APIs Handbook](https://developer.wordpress.org/apis/security/nonces/)
- [Should nonce be sanitized? - WordPress Stack Exchange](https://wordpress.stackexchange.com/questions/256513/should-nonce-be-sanitized)

---

#### 5.1.5 Capabilities (권한 체크)

**사용자 권한 확인**:
```php
if ( ! current_user_can( 'manage_woocommerce' ) ) {
    wp_die( 'You do not have permission to access this page.' );
}
```

**주요 WooCommerce Capabilities**:
- `manage_woocommerce`: WooCommerce 관리
- `edit_shop_orders`: 주문 편집
- `read_shop_orders`: 주문 읽기
- `delete_shop_orders`: 주문 삭제
- `edit_product`: 제품 편집

---

#### 5.1.6 SQL Injection 방어

**절대 사용 금지**:
```php
// ❌ 위험: SQL Injection 취약
$wpdb->query( "SELECT * FROM $wpdb->posts WHERE ID = {$_GET['id']}" );
```

**안전한 방법**:
```php
// ✅ 안전: Prepared Statements 사용
$id = absint( $_GET['id'] );
$result = $wpdb->get_row( $wpdb->prepare(
    "SELECT * FROM $wpdb->posts WHERE ID = %d",
    $id
) );
```

**prepare() 플레이스홀더**:
- `%d`: 정수
- `%f`: 실수
- `%s`: 문자열

---

### 5.2 성능 최적화

#### 5.2.1 캐싱 (Caching)

**1. Object Caching**

**Transients API 사용**:
```php
// 캐시 확인
$cached_data = get_transient( 'my_plugin_data' );
if ( false === $cached_data ) {
    // 캐시 없음 - 데이터 생성
    $cached_data = expensive_query_or_calculation();

    // 캐시 저장 (1시간)
    set_transient( 'my_plugin_data', $cached_data, HOUR_IN_SECONDS );
}

return $cached_data;
```

**WP Object Cache 사용**:
```php
$cache_key = 'my_plugin_products';
$products = wp_cache_get( $cache_key );

if ( false === $products ) {
    $products = expensive_product_query();
    wp_cache_set( $cache_key, $products, '', 3600 );
}
```

**Redis/Memcached 사용** (고급):
- Object Cache를 영구 저장소로 확장
- WooCommerce 성능 대폭 향상
- 플러그인: [Redis Object Cache](https://wordpress.org/plugins/redis-cache/)

---

**2. Page Caching**

**WooCommerce 동적 페이지 제외 필수**:
- Cart (장바구니)
- Checkout (체크아웃)
- My Account (내 계정)

**권장 캐싱 플러그인**:
- **WP Rocket** (상용, WooCommerce 자동 설정)
- **W3 Total Cache** (무료)
- **WP Super Cache** (무료)

**WP Rocket 설정 예시**:
```php
// 자동으로 WooCommerce 페이지 제외
// 추가 제외 필요 시:
add_filter( 'rocket_cache_reject_uri', 'exclude_custom_woocommerce_pages' );
function exclude_custom_woocommerce_pages( $uri ) {
    $uri[] = '/custom-cart/';
    return $uri;
}
```

**참고 자료**:
- [How to configure caching plugins for WooCommerce](https://developer.woocommerce.com/docs/best-practices/performance/configuring-caching-plugins/)
- [7 Tips for Using a Cache Plugin on Your WooCommerce Site](https://wp-rocket.me/wordpress-cache/cache-plugin-for-woocommerce/)

---

#### 5.2.2 데이터베이스 쿼리 최적화

**1. 느린 쿼리 탐지**
```php
// wp-config.php
define( 'SAVEQUERIES', true );
```

**Query Monitor로 확인**:
- 느린 쿼리 하이라이트
- 쿼리 실행 시간 및 호출 스택

---

**2. 효율적인 쿼리 작성**

**❌ 나쁜 예**:
```php
// 모든 제품을 가져온 후 PHP로 필터링
$products = wc_get_products( array( 'limit' => -1 ) );
$featured_products = array();
foreach ( $products as $product ) {
    if ( $product->is_featured() ) {
        $featured_products[] = $product;
    }
}
```

**✅ 좋은 예**:
```php
// 데이터베이스에서 직접 필터링
$featured_products = wc_get_products( array(
    'featured' => true,
    'limit' => 10,
) );
```

---

**3. 인덱싱**

**커스텀 테이블에 인덱스 추가**:
```sql
CREATE INDEX idx_product_name ON wp_my_plugin_products (product_name);
```

---

#### 5.2.3 코드 최적화

**1. Minification (코드 압축)**

**JavaScript/CSS 압축**:
- 캐싱 플러그인에서 제공 (WP Rocket, W3 Total Cache)
- 불필요한 공백, 줄바꿈 제거

---

**2. 이미지 최적화**

**권장 플러그인**:
- **Smush** (무료/상용)
- **ShortPixel** (무료/상용)
- **EWWW Image Optimizer** (무료/상용)

**WebP 포맷 사용**:
- 파일 크기 25-35% 감소
- 모던 브라우저 지원

---

**3. Lazy Loading (지연 로딩)**

**WordPress 네이티브 지원** (WP 5.5+):
```php
// 자동으로 이미지에 loading="lazy" 추가
```

**커스텀 구현**:
```html
<img src="placeholder.jpg" data-src="real-image.jpg" class="lazyload" />
```

**JavaScript 라이브러리**: [lazysizes](https://github.com/aFarkas/lazysizes)

---

#### 5.2.4 플러그인 평가 및 정리

**Query Monitor로 성능 영향 분석**:
- 각 플러그인의 쿼리 수
- 실행 시간

**WP Hive**:
- 플러그인 보안 및 성능 점수 확인
- [WP Hive](https://wphive.com/)

**불필요한 플러그인 제거**:
- 사용하지 않는 플러그인 비활성화/삭제
- 중복 기능 통합

**참고 자료**:
- [How to optimize performance for WooCommerce stores](https://developer.woocommerce.com/docs/best-practices/performance/performance-optimization/)
- [Performance best practices for WooCommerce extensions](https://developer.woocommerce.com/docs/best-practices/performance/performance-best-practices/)
- [18 Powerful Ways To Speed Up Your WooCommerce Store](https://kinsta.com/blog/speed-up-woocommerce/)

---

### 5.3 WordPress/WooCommerce 코딩 표준

#### 5.3.1 WordPress Coding Standards

**정의**: WordPress 코드의 가독성 및 유지보수성을 위한 표준

**주요 규칙**:
- **인덴트**: 탭 사용 (스페이스 아님)
- **중괄호**: 같은 줄에 여는 중괄호
- **네이밍**: 소문자 + 언더스코어 (`my_function_name`)
- **Yoda Conditions**: 상수를 왼쪽에 (`'yes' === $value`)

**예시**:
```php
<?php
// ✅ 올바른 예
function my_custom_function( $param1, $param2 ) {
    if ( 'active' === $param1 ) {
        return $param2 * 2;
    }
    return 0;
}

// ❌ 잘못된 예
function myCustomFunction($param1,$param2){
  if($param1=='active'){
    return $param2*2;
  }
  return 0;
}
```

**참고 자료**:
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

---

#### 5.3.2 WooCommerce Coding Standards

**정의**: WordPress Coding Standards를 확장한 WooCommerce 전용 표준

**추가 규칙**:
- `wc_clean()` 및 `wc_format_decimal()`은 안전한 함수로 인정
- WooCommerce 훅 및 필터 네이밍 규칙 준수

**참고 자료**:
- [WooCommerce extension development best practices](https://developer.woocommerce.com/docs/extensions/best-practices-extensions/extension-development-best-practices/)

---

#### 5.3.3 PHP_CodeSniffer로 코딩 표준 검증

**1. 설치**:
```bash
composer require --dev squizlabs/php_codesniffer
composer require --dev wp-coding-standards/wpcs
```

**2. WPCS 등록**:
```bash
vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs
```

**3. 표준 확인**:
```bash
vendor/bin/phpcs -i
# 출력: WordPress, WordPress-Core, WordPress-Docs, WordPress-Extra
```

**4. 코드 검증**:
```bash
# 전체 플러그인 검증
vendor/bin/phpcs --standard=WordPress my-plugin.php

# 특정 표준 사용
vendor/bin/phpcs --standard=WordPress-Core includes/

# 자동 수정 가능한 문제 수정
vendor/bin/phpcbf --standard=WordPress my-plugin.php
```

**5. phpcs.xml 설정 파일**:
```xml
<?xml version="1.0"?>
<ruleset name="My Plugin">
    <description>Coding standards for My WooCommerce Plugin</description>

    <!-- 검사할 파일/디렉토리 -->
    <file>.</file>

    <!-- 제외할 파일 -->
    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>
    <exclude-pattern>*/tests/*</exclude-pattern>

    <!-- WordPress 코딩 표준 사용 -->
    <rule ref="WordPress">
        <!-- 파일 주석 규칙 제외 -->
        <exclude name="Squiz.Commenting.FileComment"/>
    </rule>

    <!-- WooCommerce 호환 -->
    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="my-woocommerce-plugin"/>
            </property>
        </properties>
    </rule>
</ruleset>
```

**VS Code 통합**:
- 확장: **PHP CodeSniffer**
- settings.json:
```json
{
    "phpcs.enable": true,
    "phpcs.standard": "WordPress"
}
```

**참고 자료**:
- [WordPress Coding standards with PHP_CodeSniffer](https://juagonala.com/coding-standards-with-php_codesniffer/)
- [A Guide On How To Improve WordPress Coding Standards](https://artisansweb.net/guide-improve-wordpress-coding-standards/)

---

## 6. 추가 리소스

### 6.1 공식 문서

- **WooCommerce Developer Docs**: [https://developer.woocommerce.com/](https://developer.woocommerce.com/)
- **WordPress Developer Handbook**: [https://developer.wordpress.org/](https://developer.wordpress.org/)
- **WooCommerce Code Reference**: [https://woocommerce.github.io/code-reference/](https://woocommerce.github.io/code-reference/)

### 6.2 커뮤니티 및 포럼

- **WooCommerce Community Slack**: [https://woocommerce.com/community-slack/](https://woocommerce.com/community-slack/)
- **WordPress Stack Exchange**: [https://wordpress.stackexchange.com/](https://wordpress.stackexchange.com/)
- **WooCommerce Developer Blog**: [https://developer.woocommerce.com/blog/](https://developer.woocommerce.com/blog/)

### 6.3 유용한 도구

- **WP-CLI**: WordPress 커맨드라인 인터페이스 - [https://wp-cli.org/](https://wp-cli.org/)
- **MailHog**: 이메일 테스트 도구 - [https://github.com/mailhog/MailHog](https://github.com/mailhog/MailHog)
- **Adminer**: 가벼운 데이터베이스 관리 도구 - [https://www.adminer.org/](https://www.adminer.org/)

### 6.4 학습 자료

- **WooCommerce Plugin Development Guide**: [https://wisdmlabs.com/blog/woocommerce-plugin-development-guide/](https://wisdmlabs.com/blog/woocommerce-plugin-development-guide/)
- **Step-By-Step Journey into WooCommerce Plugin Development**: [https://saucal.com/blog/woocommerce-custom-plugin/](https://saucal.com/blog/woocommerce-custom-plugin/)
- **How to Create a WooCommerce Plugin**: [https://cmsminds.com/blog/woocommerce-plugin-development/](https://cmsminds.com/blog/woocommerce-plugin-development/)

---

## 7. 요약 체크리스트

### 개발 환경 설정 체크리스트

- [ ] PHP 8.3+ 설치
- [ ] WordPress 최신 버전 설치
- [ ] WooCommerce 최신 버전 설치
- [ ] MySQL 8.0+ 또는 MariaDB 10.6+ 설치
- [ ] 로컬 개발 환경 선택 (Docker/LAMP/Local 등)
- [ ] wp-config.php 디버그 모드 활성화
- [ ] IDE 설치 (PHPStorm 또는 VS Code)
- [ ] XDebug 설치 및 설정
- [ ] Query Monitor 플러그인 설치

### 플러그인 개발 체크리스트

- [ ] 플러그인 디렉토리 구조 생성
- [ ] 메인 플러그인 파일 작성 (헤더 포함)
- [ ] readme.txt 작성
- [ ] uninstall.php 작성 (필요 시)
- [ ] Activation/Deactivation Hook 구현
- [ ] WooCommerce 활성화 체크
- [ ] Text Domain 설정 (번역 준비)

### 보안 체크리스트

- [ ] 모든 사용자 입력 검증 (Validation)
- [ ] 모든 사용자 입력 살균 (Sanitization)
- [ ] 모든 출력 이스케이프 (Escaping)
- [ ] Nonce 사용 (CSRF 방어)
- [ ] 권한 체크 (Capabilities)
- [ ] SQL Prepared Statements 사용

### 성능 체크리스트

- [ ] Object Caching 구현 (Transients)
- [ ] 데이터베이스 쿼리 최적화
- [ ] 이미지 최적화
- [ ] Lazy Loading 적용
- [ ] 불필요한 플러그인 제거
- [ ] Query Monitor로 성능 분석

### 테스트 체크리스트

- [ ] PHPUnit 설치 및 설정
- [ ] 단위 테스트 작성
- [ ] 수동 테스트 (샘플 데이터)
- [ ] 다양한 WordPress/WooCommerce 버전 테스트
- [ ] 브라우저 호환성 테스트

### 코딩 표준 체크리스트

- [ ] WordPress Coding Standards 준수
- [ ] WooCommerce Coding Standards 준수
- [ ] PHP_CodeSniffer 설치
- [ ] phpcs.xml 설정
- [ ] 코드 검증 실행 (`phpcs`)
- [ ] 자동 수정 실행 (`phpcbf`)

---

## 마치며

이 가이드는 WooCommerce 플러그인 개발 환경 구축을 위한 포괄적인 정보를 제공합니다. 2025년 기준 최신 정보를 바탕으로 작성되었으며, 실제 개발 시 각 프로젝트의 요구사항에 맞게 조정하여 사용하시기 바랍니다.

**추가 질문 및 업데이트 요청**은 프로젝트 관리자에게 문의하세요.

---

**작성자**: Claude (Anthropic)
**최종 업데이트**: 2025-11-11
**버전**: 1.0.0

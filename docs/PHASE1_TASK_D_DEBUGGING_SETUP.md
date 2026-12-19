# WooCommerce 플러그인 개발 완전 디버깅 환경 설정 가이드

> **작성일**: 2025-11-11
> **대상**: WooCommerce 플러그인 개발자
> **환경**: Docker + WordPress + XDebug + VS Code

---

## 목차
1. [XDebug 설정 (Docker 환경)](#1-xdebug-설정-docker-환경)
2. [WordPress 디버그 모드](#2-wordpress-디버그-모드)
3. [Query Monitor 플러그인](#3-query-monitor-플러그인)
4. [커스텀 로거 클래스](#4-커스텀-로거-클래스)
5. [JavaScript 디버깅 설정](#5-javascript-디버깅-설정)
6. [문제 해결 가이드](#6-문제-해결-가이드)

---

## 1. XDebug 설정 (Docker 환경)

### 1.1 Docker Compose 설정

현재 `docker-compose.yml`에 이미 XDebug 환경 변수가 설정되어 있습니다:

```yaml
wordpress:
  image: wordpress:latest
  environment:
    # XDebug 설정
    PHP_IDE_CONFIG: "serverName=localhost"
    XDEBUG_MODE: "debug,develop"
    XDEBUG_CONFIG: "client_host=host.docker.internal client_port=9003"
```

**환경 변수 설명**:
- `PHP_IDE_CONFIG`: IDE 서버 이름 (VS Code path mapping에 사용)
- `XDEBUG_MODE`: XDebug 모드 (`debug` = 브레이크포인트, `develop` = 개발 도구)
- `XDEBUG_CONFIG`: 클라이언트 호스트와 포트 설정

### 1.2 XDebug 설치 확인

XDebug가 WordPress 컨테이너에 설치되어 있는지 확인:

```bash
# 컨테이너 접속
docker exec -it woocommerce-dev bash

# XDebug 확인
php -v | grep -i xdebug

# XDebug 설정 확인
php -i | grep -i xdebug
```

**XDebug가 없는 경우 설치**:

```bash
# 컨테이너 내부에서 실행
docker exec -it woocommerce-dev bash

# XDebug 설치
pecl install xdebug
docker-php-ext-enable xdebug

# php.ini 설정 추가
cat <<EOF >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
[xdebug]
zend_extension=xdebug.so
xdebug.mode=debug,develop
xdebug.start_with_request=yes
xdebug.client_host=host.docker.internal
xdebug.client_port=9003
xdebug.log=/tmp/xdebug.log
xdebug.idekey=VSCODE
EOF

# 컨테이너 재시작
docker-compose restart wordpress
```

### 1.3 VS Code 설정

**`.vscode/launch.json` 생성**:

```json
{
  "version": "0.2.0",
  "configurations": [
    {
      "name": "Listen for XDebug (Docker)",
      "type": "php",
      "request": "launch",
      "port": 9003,
      "pathMappings": {
        "/var/www/html/wp-content/plugins/my-woocommerce-plugin": "${workspaceFolder}/my-woocommerce-plugin",
        "/var/www/html": "${workspaceFolder}"
      },
      "log": true,
      "xdebugSettings": {
        "max_data": 65535,
        "show_hidden": 1,
        "max_children": 100,
        "max_depth": 5
      }
    },
    {
      "name": "Launch currently open script",
      "type": "php",
      "request": "launch",
      "program": "${file}",
      "cwd": "${fileDirname}",
      "port": 9003
    }
  ]
}
```

**설정 설명**:
- `port`: XDebug가 사용하는 포트 (기본값 9003)
- `pathMappings`: Docker 컨테이너 경로 → 로컬 경로 매핑
- `log`: XDebug 로그 활성화 (문제 해결용)

### 1.4 브레이크포인트 사용 방법

#### 단계별 디버깅 프로세스

1. **VS Code에서 XDebug 시작**:
   - `F5` 키 또는 `Run > Start Debugging` 클릭
   - 하단 상태바에 "Listening for XDebug" 표시 확인

2. **브레이크포인트 설정**:
   - 디버깅하려는 PHP 파일 열기
   - 줄 번호 왼쪽 클릭 → 빨간 점 표시
   - 예: `my-woocommerce-plugin/includes/class-main.php`의 `init()` 함수

3. **웹 브라우저에서 페이지 요청**:
   - http://localhost:8000 접속
   - 플러그인 기능 실행 (예: 상품 페이지 방문)

4. **디버깅 컨트롤**:
   - `F10`: Step Over (다음 줄)
   - `F11`: Step Into (함수 내부 진입)
   - `Shift + F11`: Step Out (함수 빠져나오기)
   - `F5`: Continue (다음 브레이크포인트까지)

5. **변수 확인**:
   - 왼쪽 `VARIABLES` 패널에서 변수 값 확인
   - 마우스 오버로 변수 값 미리보기
   - `WATCH` 패널에 표현식 추가

#### 실전 예제

```php
// my-woocommerce-plugin/includes/class-main.php
class My_WooCommerce_Plugin {

    public function init() {
        // 이 줄에 브레이크포인트 설정
        $this->load_dependencies();

        // 변수 확인 가능
        $plugin_version = $this->version;
        $plugin_name = $this->plugin_name;

        // WATCH 패널에 추가: $this->version
    }
}
```

### 1.5 XDebug 로그 확인

문제 발생 시 XDebug 로그 확인:

```bash
# 컨테이너 내부 로그 확인
docker exec -it woocommerce-dev cat /tmp/xdebug.log

# 실시간 로그 모니터링
docker exec -it woocommerce-dev tail -f /tmp/xdebug.log
```

---

## 2. WordPress 디버그 모드

### 2.1 wp-config-custom.php 설정

**파일 위치**: `/home/ubuntu/WooCommerce/wp-config-custom.php`

이 파일은 이미 `docker-compose.yml`에서 마운트되어 있습니다:

```yaml
volumes:
  - ./wp-config-custom.php:/var/www/html/wp-config-custom.php:ro
```

**wp-config-custom.php 전체 코드** (템플릿 파일 참조):

```php
<?php
/**
 * WordPress 디버그 설정
 *
 * 이 파일은 wp-config.php에서 require_once로 포함됩니다.
 *
 * @package WooCommerce_Plugin_Development
 */

// 1. 기본 디버그 모드
define('WP_DEBUG', true);

// 2. 디버그 로그 파일 저장
define('WP_DEBUG_LOG', true);

// 3. 화면에 에러 표시 (개발 환경에서만 true)
define('WP_DEBUG_DISPLAY', false);

// 4. PHP 에러 표시 (개발 환경에서만 true)
@ini_set('display_errors', 0);

// 5. 스크립트 디버그 (JavaScript/CSS 압축 비활성화)
define('SCRIPT_DEBUG', true);

// 6. 쿼리 디버그 (Query Monitor와 함께 사용)
define('SAVEQUERIES', true);

// 7. 로그 파일 위치 커스터마이징 (선택사항)
// define('WP_DEBUG_LOG', '/var/www/html/wp-content/debug.log');

// 8. 에러 로깅 레벨 설정
error_reporting(E_ALL);

// 9. WordPress 디버그 툴바 활성화
define('WP_DEBUG_TOOLBAR', true);

// 10. 로컬 환경 감지
if (!defined('WP_ENVIRONMENT_TYPE')) {
    define('WP_ENVIRONMENT_TYPE', 'local');
}

// 11. 자동 업데이트 비활성화 (개발 환경)
define('AUTOMATIC_UPDATER_DISABLED', true);

// 12. 파일 수정 허용 (플러그인/테마 편집기)
define('DISALLOW_FILE_EDIT', false);

// 13. 메모리 제한 증가
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');

// 14. WooCommerce 디버그 모드
define('WC_LOG_THRESHOLD', 'debug');

// 15. REST API 디버그
define('WP_DEBUG_REST_API', true);

// 16. AJAX 디버그
define('WP_DEBUG_AJAX', true);

// 17. Cron 디버그
define('WP_DEBUG_CRON', true);

// 18. 데이터베이스 에러 표시
define('WP_DEBUG_DB', true);

// 19. 로그 파일 권한 설정
if (file_exists(WP_CONTENT_DIR . '/debug.log')) {
    chmod(WP_CONTENT_DIR . '/debug.log', 0664);
}

// 20. 디버그 로그 함수 추가
if (!function_exists('write_log')) {
    /**
     * 디버그 로그 작성 헬퍼 함수
     *
     * @param mixed $log 로그할 데이터
     */
    function write_log($log) {
        if (is_array($log) || is_object($log)) {
            error_log(print_r($log, true));
        } else {
            error_log($log);
        }
    }
}
```

### 2.2 wp-config.php에 포함하기

**WordPress 설치 후 wp-config.php 수정**:

```bash
# 컨테이너 접속
docker exec -it woocommerce-dev bash

# wp-config.php 편집
vi /var/www/html/wp-config.php
```

**wp-config.php 하단에 추가** (DB 설정 이후, "That's all" 주석 전):

```php
/* 커스텀 디버그 설정 포함 */
if (file_exists(dirname(__FILE__) . '/wp-config-custom.php')) {
    require_once(dirname(__FILE__) . '/wp-config-custom.php');
}

/* That's all, stop editing! Happy publishing. */
```

### 2.3 디버그 상수 설명

| 상수 | 기본값 | 설명 |
|------|--------|------|
| `WP_DEBUG` | false | 디버그 모드 활성화 (필수) |
| `WP_DEBUG_LOG` | false | `/wp-content/debug.log`에 에러 로그 저장 |
| `WP_DEBUG_DISPLAY` | null | 화면에 에러 표시 (프로덕션: false) |
| `SCRIPT_DEBUG` | false | JS/CSS 압축 비활성화 |
| `SAVEQUERIES` | false | 모든 DB 쿼리 저장 (Query Monitor용) |
| `WC_LOG_THRESHOLD` | - | WooCommerce 로그 레벨 (debug, info, notice, warning, error) |

### 2.4 로그 파일 위치 및 모니터링

#### 로그 파일 위치

```bash
# WordPress 기본 로그
/var/www/html/wp-content/debug.log

# WooCommerce 로그
/var/www/html/wp-content/wc-logs/
```

#### 실시간 로그 모니터링

```bash
# Docker 호스트에서 실행
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/debug.log

# 특정 줄 수만 보기
docker exec -it woocommerce-dev tail -n 100 /var/www/html/wp-content/debug.log

# 로그 파일 검색
docker exec -it woocommerce-dev grep -i "error" /var/www/html/wp-content/debug.log

# WooCommerce 로그 확인
docker exec -it woocommerce-dev ls -lh /var/www/html/wp-content/wc-logs/
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/wc-logs/*.log
```

#### VS Code에서 로그 파일 실시간 보기

**VS Code 확장 설치**: "Log File Highlighter"

```bash
# wp-content 디렉토리 마운트 확인
ls -la /home/ubuntu/WooCommerce/wp-content/

# VS Code에서 파일 열기
code /home/ubuntu/WooCommerce/wp-content/debug.log
```

### 2.5 로그 작성 예제

```php
// 간단한 로그
error_log('디버그 메시지: 플러그인 초기화 시작');

// 변수 로그
$product_id = 123;
error_log('상품 ID: ' . $product_id);

// 배열/객체 로그 (write_log 함수 사용)
$product_data = [
    'id' => 123,
    'name' => '테스트 상품',
    'price' => 10000
];
write_log($product_data);

// WooCommerce 로거 사용
if (class_exists('WC_Logger')) {
    $logger = wc_get_logger();
    $logger->debug('디버그 메시지', array('source' => 'my-plugin'));
    $logger->info('정보 메시지', array('source' => 'my-plugin'));
    $logger->warning('경고 메시지', array('source' => 'my-plugin'));
    $logger->error('에러 메시지', array('source' => 'my-plugin'));
}
```

---

## 3. Query Monitor 플러그인

### 3.1 설치 방법

#### 방법 1: WordPress 관리자 대시보드

1. http://localhost:8000/wp-admin 로그인
2. **플러그인 > 새로 추가**
3. "Query Monitor" 검색
4. **지금 설치** → **활성화**

#### 방법 2: WP-CLI (권장)

```bash
# 컨테이너 접속
docker exec -it woocommerce-dev bash

# Query Monitor 설치
wp plugin install query-monitor --activate --allow-root

# 설치 확인
wp plugin list --allow-root | grep -i query
```

#### 방법 3: 수동 설치

```bash
# 호스트에서 다운로드
cd /home/ubuntu/WooCommerce/wp-content/plugins/
wget https://downloads.wordpress.org/plugin/query-monitor.latest-stable.zip
unzip query-monitor.latest-stable.zip
rm query-monitor.latest-stable.zip

# WordPress 관리자에서 활성화
```

### 3.2 주요 기능

#### 3.2.1 데이터베이스 쿼리 분석

- **Queries**: 모든 SQL 쿼리 목록
- **Slow Queries**: 느린 쿼리 (0.05초 이상)
- **Duplicate Queries**: 중복 쿼리 감지
- **Aggregate Query Times**: 쿼리 유형별 실행 시간

#### 3.2.2 PHP 에러 추적

- **PHP Errors**: Notice, Warning, Fatal Error 표시
- **Stack Trace**: 에러 발생 위치 추적
- **Silenced Errors**: `@` 연산자로 숨겨진 에러

#### 3.2.3 HTTP 요청 분석

- **HTTP Requests**: 외부 API 호출 모니터링
- **Response Time**: API 응답 시간
- **Failed Requests**: 실패한 요청

#### 3.2.4 Hooks & Actions

- **Hooks**: 실행된 모든 WordPress 훅
- **Actions**: add_action으로 등록된 콜백
- **Filters**: add_filter로 등록된 콜백

#### 3.2.5 성능 분석

- **Page Generation Time**: 페이지 로딩 시간
- **Memory Usage**: 메모리 사용량
- **Peak Memory**: 최대 메모리 사용량

### 3.3 사용 방법

#### 기본 사용법

1. **웹사이트 방문**: http://localhost:8000
2. **관리자 툴바 확인**: 상단에 Query Monitor 메뉴 표시
3. **패널 열기**: 툴바 클릭 → 하단에 디버그 패널 표시

#### 쿼리 분석 예제

```php
// 플러그인 코드
global $wpdb;

// 느린 쿼리 (Query Monitor가 자동 감지)
$results = $wpdb->get_results("
    SELECT * FROM {$wpdb->posts}
    WHERE post_type = 'product'
    AND post_status = 'publish'
    ORDER BY post_date DESC
");

// Query Monitor에서 확인:
// - Queries 탭: 쿼리 실행 시간, 호출 스택
// - Slow Queries: 0.05초 이상 쿼리
// - Caller: 쿼리를 호출한 파일과 함수
```

#### Hooks 디버깅 예제

```php
// 플러그인 코드
add_action('woocommerce_before_cart', function() {
    echo '<div class="custom-notice">장바구니 안내 메시지</div>';
}, 10);

// Query Monitor에서 확인:
// - Hooks 탭 > "woocommerce_before_cart" 검색
// - 등록된 콜백 함수, 우선순위, 파일 위치 확인
```

#### HTTP 요청 모니터링

```php
// 외부 API 호출
$response = wp_remote_get('https://api.example.com/products');

// Query Monitor에서 확인:
// - HTTP 탭: 요청 URL, 응답 시간, 상태 코드
// - 느린 API 호출 감지
```

### 3.4 고급 설정

#### Query Monitor 설정 커스터마이징

```php
// wp-config.php 또는 wp-config-custom.php에 추가

// Query Monitor 활성화 (특정 IP만)
define('QM_ENABLE_CAPS_PANEL', true);

// 관리자가 아니어도 사용 가능
define('QM_SHOW_ADMIN_BAR', true);

// AJAX 요청 디버깅
define('QM_ENABLE_AJAX_DEBUGGING', true);

// REST API 요청 디버깅
define('QM_ENABLE_REST_DEBUGGING', true);
```

---

## 4. 커스텀 로거 클래스

### 4.1 로거 클래스 코드

**파일 위치**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/includes/class-logger.php`

전체 코드는 별도 파일 참조 (아래 요약):

```php
<?php
/**
 * 커스텀 로거 클래스
 *
 * WordPress 디버그 로그와 별도로 플러그인 전용 로그 파일을 생성합니다.
 *
 * @package My_WooCommerce_Plugin
 */

class My_WooCommerce_Plugin_Logger {

    private static $instance = null;
    private $log_file;
    private $log_dir;
    private $min_level = 'debug';

    // 로그 레벨 (숫자가 높을수록 심각)
    private $levels = [
        'debug'   => 0,
        'info'    => 1,
        'notice'  => 2,
        'warning' => 3,
        'error'   => 4,
        'critical' => 5
    ];

    /**
     * 싱글톤 인스턴스 가져오기
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 생성자
     */
    private function __construct() {
        $this->log_dir = WP_CONTENT_DIR . '/my-plugin-logs';

        // 로그 디렉토리 생성
        if (!file_exists($this->log_dir)) {
            wp_mkdir_p($this->log_dir);
        }

        // 로그 파일 경로 (일별 로테이션)
        $this->log_file = $this->log_dir . '/plugin-' . date('Y-m-d') . '.log';

        // .htaccess로 로그 파일 보호
        $this->protect_log_directory();
    }

    // ... (나머지 메서드는 별도 파일 참조)
}

// 전역 함수로 편리하게 사용
function my_plugin_log($message, $level = 'info', $context = []) {
    $logger = My_WooCommerce_Plugin_Logger::get_instance();
    $logger->log($level, $message, $context);
}
```

### 4.2 사용 예제

```php
// 플러그인 코드에서 사용

// 1. 간단한 로그
my_plugin_log('플러그인 초기화 완료', 'info');

// 2. 변수와 함께 로그
$product_id = 123;
my_plugin_log('상품 처리 시작', 'debug', ['product_id' => $product_id]);

// 3. 에러 로그
try {
    // 위험한 작업
    $result = do_something_risky();
} catch (Exception $e) {
    my_plugin_log('에러 발생: ' . $e->getMessage(), 'error', [
        'exception' => $e->getTraceAsString()
    ]);
}

// 4. 배열/객체 로그
$product_data = [
    'id' => 123,
    'name' => '테스트 상품',
    'price' => 10000
];
my_plugin_log('상품 데이터', 'debug', $product_data);

// 5. 성능 측정
$start_time = microtime(true);
// ... 작업 수행
$end_time = microtime(true);
$duration = $end_time - $start_time;
my_plugin_log('작업 완료', 'info', [
    'duration' => round($duration, 4) . '초'
]);
```

### 4.3 로그 파일 확인 방법

```bash
# 호스트에서 로그 디렉토리 확인
ls -lh /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/

# 오늘 로그 파일 실시간 모니터링
tail -f /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log

# 특정 날짜 로그 확인
cat /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-2025-11-11.log

# 에러만 필터링
grep -i "error" /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-*.log

# 최근 100줄
tail -n 100 /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log
```

### 4.4 로그 레벨별 사용 가이드

| 레벨 | 사용 시점 | 예제 |
|------|----------|------|
| **debug** | 개발 중 상세 정보 | 함수 진입/종료, 변수 값 |
| **info** | 일반 정보 | 작업 완료, 상태 변경 |
| **notice** | 주목할 만한 이벤트 | 사용자 행동, 설정 변경 |
| **warning** | 경고 (에러 아님) | 비권장 기능 사용, 임시 문제 |
| **error** | 에러 발생 | 예외, 실패한 작업 |
| **critical** | 심각한 에러 | 시스템 장애, 데이터 손실 |

### 4.5 로그 로테이션 및 정리

로거 클래스는 자동으로 일별 로그 파일을 생성하지만, 오래된 로그는 수동 정리가 필요합니다.

**Cron으로 자동 정리** (wp-config-custom.php에 추가):

```php
// 30일 이상 된 로그 파일 삭제
add_action('init', function() {
    if (!wp_next_scheduled('my_plugin_clean_old_logs')) {
        wp_schedule_event(time(), 'daily', 'my_plugin_clean_old_logs');
    }
});

add_action('my_plugin_clean_old_logs', function() {
    $log_dir = WP_CONTENT_DIR . '/my-plugin-logs';
    $files = glob($log_dir . '/plugin-*.log');
    $now = time();

    foreach ($files as $file) {
        if (is_file($file)) {
            if ($now - filemtime($file) >= 30 * 24 * 60 * 60) { // 30일
                unlink($file);
            }
        }
    }
});
```

---

## 5. JavaScript 디버깅 설정

### 5.1 React DevTools 설치

WooCommerce Admin은 React로 작성되어 있으므로 React DevTools가 유용합니다.

#### Chrome 확장 설치

1. **Chrome 웹 스토어** 방문
2. "React Developer Tools" 검색
3. **설치** 클릭

#### 사용 방법

1. http://localhost:8000/wp-admin 접속
2. `F12` 키로 개발자 도구 열기
3. **Components** 탭: React 컴포넌트 트리 확인
4. **Profiler** 탭: React 렌더링 성능 분석

### 5.2 Chrome DevTools 사용법

#### Console 패널

```javascript
// 플러그인 JavaScript 코드 (admin.js)

// 1. 기본 로그
console.log('플러그인 JS 로드 완료');

// 2. 변수 로그
const productId = 123;
console.log('상품 ID:', productId);

// 3. 객체 로그
const productData = {
    id: 123,
    name: '테스트 상품',
    price: 10000
};
console.log('상품 데이터:', productData);

// 4. 테이블 형식 로그
console.table(productData);

// 5. 그룹 로그
console.group('상품 처리 시작');
console.log('ID:', productId);
console.log('데이터:', productData);
console.groupEnd();

// 6. 경고 및 에러
console.warn('경고: 재고 부족');
console.error('에러: API 호출 실패');

// 7. 성능 측정
console.time('API 호출');
// ... API 호출
console.timeEnd('API 호출'); // "API 호출: 234.56ms"
```

#### Sources 패널 (브레이크포인트)

1. **파일 열기**: `Sources > Page > localhost:8000 > wp-content/plugins/my-woocommerce-plugin/assets/js/admin.js`
2. **브레이크포인트 설정**: 줄 번호 클릭
3. **조건부 브레이크포인트**: 줄 번호 우클릭 → "Add conditional breakpoint"
4. **디버깅 컨트롤**:
   - `F8`: Resume (계속 실행)
   - `F10`: Step over (다음 줄)
   - `F11`: Step into (함수 내부)
   - `Shift + F11`: Step out (함수 빠져나오기)

#### Network 패널

AJAX 요청 모니터링:

```javascript
// AJAX 요청 코드
jQuery.ajax({
    url: ajaxurl,
    type: 'POST',
    data: {
        action: 'my_plugin_action',
        product_id: 123
    },
    success: function(response) {
        console.log('AJAX 성공:', response);
    },
    error: function(xhr, status, error) {
        console.error('AJAX 에러:', error);
    }
});

// Network 패널에서 확인:
// - Request URL: admin-ajax.php
// - Request Method: POST
// - Status Code: 200
// - Response: JSON 데이터
```

### 5.3 JavaScript 디버깅 예제 코드

**파일**: `my-woocommerce-plugin/assets/js/admin.js`

```javascript
(function($) {
    'use strict';

    // 디버그 모드 설정
    const DEBUG = true;

    /**
     * 디버그 로그 헬퍼 함수
     */
    function debugLog(message, data = null) {
        if (!DEBUG) return;

        const timestamp = new Date().toISOString();
        console.log(`[My Plugin ${timestamp}]`, message, data || '');
    }

    /**
     * 플러그인 초기화
     */
    function init() {
        debugLog('플러그인 초기화 시작');

        // DOM 준비 대기
        $(document).ready(function() {
            debugLog('DOM 준비 완료');

            // 이벤트 리스너 등록
            registerEventListeners();

            // 초기 데이터 로드
            loadInitialData();
        });
    }

    /**
     * 이벤트 리스너 등록
     */
    function registerEventListeners() {
        debugLog('이벤트 리스너 등록');

        // 버튼 클릭 이벤트
        $('#my-plugin-btn').on('click', function(e) {
            e.preventDefault();
            debugLog('버튼 클릭', { target: e.target });

            // AJAX 호출
            performAjaxRequest();
        });
    }

    /**
     * AJAX 요청 수행
     */
    function performAjaxRequest() {
        debugLog('AJAX 요청 시작');

        // 성능 측정 시작
        console.time('AJAX 요청');

        $.ajax({
            url: myPluginData.ajaxUrl, // wp_localize_script로 전달
            type: 'POST',
            data: {
                action: 'my_plugin_action',
                nonce: myPluginData.nonce,
                product_id: 123
            },
            beforeSend: function() {
                debugLog('AJAX 전송 중...');
            },
            success: function(response) {
                console.timeEnd('AJAX 요청');
                debugLog('AJAX 성공', response);

                // 응답 처리
                handleAjaxResponse(response);
            },
            error: function(xhr, status, error) {
                console.timeEnd('AJAX 요청');
                console.error('AJAX 에러:', {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });
            }
        });
    }

    /**
     * AJAX 응답 처리
     */
    function handleAjaxResponse(response) {
        if (response.success) {
            debugLog('데이터 처리 성공', response.data);

            // DOM 업데이트
            updateUI(response.data);
        } else {
            console.warn('데이터 처리 실패', response.data);
        }
    }

    /**
     * UI 업데이트
     */
    function updateUI(data) {
        debugLog('UI 업데이트', data);

        // Chrome DevTools에서 DOM 변경 확인
        $('#my-plugin-result').html(data.html);
    }

    /**
     * 초기 데이터 로드
     */
    function loadInitialData() {
        debugLog('초기 데이터 로드');

        // 로컬 스토리지 확인
        const cachedData = localStorage.getItem('my_plugin_data');
        if (cachedData) {
            debugLog('캐시된 데이터 발견', JSON.parse(cachedData));
        }
    }

    // 플러그인 초기화
    init();

})(jQuery);
```

### 5.4 React 컴포넌트 디버깅 (WooCommerce Admin)

```javascript
// WooCommerce Admin 확장 예제
import { Component } from '@wordpress/element';

class MyProductPanel extends Component {

    componentDidMount() {
        console.log('컴포넌트 마운트:', this.props);

        // React DevTools에서 확인 가능
        this.debugProps();
    }

    componentDidUpdate(prevProps, prevState) {
        console.log('컴포넌트 업데이트:', {
            prevProps,
            newProps: this.props
        });
    }

    debugProps() {
        // Props 확인
        console.group('Component Props');
        console.log('Product ID:', this.props.productId);
        console.log('Settings:', this.props.settings);
        console.groupEnd();
    }

    render() {
        console.log('렌더링 시작');

        return (
            <div className="my-product-panel">
                {/* React DevTools의 Components 탭에서 확인 */}
                <h2>상품 패널</h2>
            </div>
        );
    }
}
```

### 5.5 Source Maps 설정

빌드된 JavaScript 파일 디버깅을 위한 Source Maps 설정:

**webpack.config.js** (있는 경우):

```javascript
module.exports = {
    mode: 'development',
    devtool: 'source-map', // Source Map 생성

    // ... 기타 설정
};
```

**브라우저에서 Source Maps 사용**:

1. Chrome DevTools > Settings (F1)
2. "Enable JavaScript source maps" 체크
3. "Enable CSS source maps" 체크
4. Sources 패널에서 원본 파일 확인 가능

---

## 6. 문제 해결 가이드

### 6.1 XDebug 연결 안 됨

#### 증상
- VS Code에서 "Listening for XDebug"만 표시
- 브레이크포인트에 멈추지 않음

#### 해결 방법

```bash
# 1. XDebug 설치 확인
docker exec -it woocommerce-dev php -m | grep -i xdebug

# XDebug가 없으면 설치
docker exec -it woocommerce-dev bash
pecl install xdebug
docker-php-ext-enable xdebug

# 2. XDebug 설정 확인
docker exec -it woocommerce-dev php -i | grep -i xdebug.mode
# 출력: xdebug.mode => debug,develop

# 3. XDebug 로그 확인
docker exec -it woocommerce-dev cat /tmp/xdebug.log

# 4. 포트 확인 (9003 사용 중인지)
lsof -i :9003

# 5. VS Code 재시작 후 다시 시도
```

### 6.2 debug.log 파일 생성 안 됨

#### 증상
- `/wp-content/debug.log` 파일이 없음
- 에러가 기록되지 않음

#### 해결 방법

```bash
# 1. wp-config-custom.php 포함 확인
docker exec -it woocommerce-dev grep -i "wp-config-custom" /var/www/html/wp-config.php

# 2. 디렉토리 권한 확인
docker exec -it woocommerce-dev ls -la /var/www/html/wp-content/

# 3. 수동으로 로그 파일 생성
docker exec -it woocommerce-dev touch /var/www/html/wp-content/debug.log
docker exec -it woocommerce-dev chmod 666 /var/www/html/wp-content/debug.log

# 4. 에러 강제 발생으로 테스트
docker exec -it woocommerce-dev bash -c "echo '<?php trigger_error(\"테스트 에러\"); ?>' > /var/www/html/wp-content/test-error.php"
# 브라우저에서 http://localhost:8000/wp-content/test-error.php 접속
```

### 6.3 Query Monitor 패널이 안 보임

#### 증상
- Query Monitor 설치했지만 툴바에 안 보임

#### 해결 방법

```bash
# 1. 플러그인 활성화 확인
docker exec -it woocommerce-dev wp plugin list --allow-root

# 2. 관리자 툴바 활성화 확인
# WordPress 관리자 > 사용자 > 프로필 > "사이트를 볼 때 툴바 보기" 체크

# 3. 캐시 삭제
docker exec -it woocommerce-dev wp cache flush --allow-root

# 4. 브라우저 캐시 삭제
# Ctrl + Shift + Delete

# 5. Query Monitor 재설치
docker exec -it woocommerce-dev wp plugin uninstall query-monitor --allow-root
docker exec -it woocommerce-dev wp plugin install query-monitor --activate --allow-root
```

### 6.4 커스텀 로거 로그 파일 생성 안 됨

#### 증상
- `my_plugin_log()` 함수 호출했지만 로그 파일 없음

#### 해결 방법

```bash
# 1. 로그 디렉토리 존재 확인
docker exec -it woocommerce-dev ls -la /var/www/html/wp-content/my-plugin-logs/

# 2. 디렉토리 수동 생성 및 권한 설정
docker exec -it woocommerce-dev mkdir -p /var/www/html/wp-content/my-plugin-logs
docker exec -it woocommerce-dev chmod 777 /var/www/html/wp-content/my-plugin-logs

# 3. 로거 클래스 로드 확인
docker exec -it woocommerce-dev wp eval "var_dump(class_exists('My_WooCommerce_Plugin_Logger'));" --allow-root
# 출력: bool(true) 기대

# 4. 테스트 로그 작성
docker exec -it woocommerce-dev wp eval "my_plugin_log('테스트 로그', 'info');" --allow-root

# 5. 로그 파일 확인
docker exec -it woocommerce-dev cat /var/www/html/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log
```

### 6.5 JavaScript 브레이크포인트 작동 안 함

#### 증상
- Chrome DevTools에서 브레이크포인트 설정했지만 멈추지 않음

#### 해결 방법

1. **캐시된 파일 확인**:
   - `Ctrl + Shift + R`: 강력한 새로고침
   - Chrome DevTools > Network > "Disable cache" 체크

2. **파일 경로 확인**:
   - Sources 패널에서 올바른 파일인지 확인
   - 축소된(minified) 파일이 아닌 원본 파일인지 확인

3. **SCRIPT_DEBUG 활성화**:
   ```php
   // wp-config-custom.php
   define('SCRIPT_DEBUG', true);
   ```

4. **Source Maps 확인**:
   - `.js.map` 파일이 같은 디렉토리에 있는지 확인

### 6.6 AJAX 요청 디버깅 안 됨

#### 증상
- Network 패널에서 AJAX 요청이 안 보임

#### 해결 방법

```javascript
// 1. AJAX 요청에 콘솔 로그 추가
jQuery.ajax({
    url: ajaxurl,
    type: 'POST',
    data: { action: 'my_action' },
    beforeSend: function() {
        console.log('AJAX 전송 시작');
    },
    success: function(response) {
        console.log('AJAX 성공:', response);
    },
    error: function(xhr, status, error) {
        console.error('AJAX 에러:', error, xhr.responseText);
    }
});

// 2. Network 패널 필터링
// Network 패널 > "Fetch/XHR" 필터 클릭

// 3. Preserve log 활성화
// Network 패널 > "Preserve log" 체크
```

---

## 요약 체크리스트

### 디버깅 환경 설정 완료 확인

- [ ] **XDebug**
  - [ ] XDebug 설치 확인 (`php -m | grep xdebug`)
  - [ ] VS Code launch.json 생성
  - [ ] 브레이크포인트 테스트 성공

- [ ] **WordPress 디버그**
  - [ ] wp-config-custom.php 생성
  - [ ] wp-config.php에 포함 확인
  - [ ] debug.log 파일 생성 확인

- [ ] **Query Monitor**
  - [ ] 플러그인 설치 및 활성화
  - [ ] 관리자 툴바에 메뉴 표시 확인
  - [ ] Queries 패널 동작 확인

- [ ] **커스텀 로거**
  - [ ] class-logger.php 파일 생성
  - [ ] 로그 디렉토리 생성 확인
  - [ ] 테스트 로그 작성 성공

- [ ] **JavaScript 디버깅**
  - [ ] React DevTools 설치
  - [ ] Chrome DevTools 브레이크포인트 테스트
  - [ ] Console 로그 확인

---

## 추가 리소스

### 공식 문서
- [XDebug 공식 문서](https://xdebug.org/docs/)
- [Query Monitor GitHub](https://github.com/johnbillion/query-monitor)
- [WordPress 디버깅 가이드](https://wordpress.org/documentation/article/debugging-in-wordpress/)
- [Chrome DevTools 가이드](https://developer.chrome.com/docs/devtools/)

### 유용한 도구
- **VS Code 확장**:
  - PHP Debug (XDebug 지원)
  - Log File Highlighter (로그 파일 하이라이팅)
  - WordPress Snippets (WordPress 코드 스니펫)

- **Chrome 확장**:
  - React Developer Tools
  - Redux DevTools (Redux 사용 시)
  - WP Plugin Info (플러그인 정보 확인)

### 추천 학습 자료
- [WordPress Plugin Developer Handbook](https://developer.wordpress.org/plugins/)
- [WooCommerce Developer Resources](https://woocommerce.com/document/create-a-plugin/)
- [PHP Debugging Best Practices](https://www.php.net/manual/en/debugger.php)

---

**작성자**: WooCommerce Plugin Development Team
**최종 수정**: 2025-11-11
**버전**: 1.0.0

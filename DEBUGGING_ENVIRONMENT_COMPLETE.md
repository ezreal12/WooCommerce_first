# WooCommerce 플러그인 개발 디버깅 환경 설정 완료 보고서

> **작성일**: 2025-11-11
> **프로젝트**: WooCommerce Plugin Development
> **작업**: PHASE1 TASK D - 디버깅 환경 설정

---

## 작업 요약

WooCommerce 플러그인 개발을 위한 **완전한 디버깅 환경**을 구축하였습니다. 5개의 핵심 디버깅 도구(XDebug, WordPress 디버그 모드, Query Monitor, 커스텀 로거, JavaScript 디버깅)를 설정하고, 각 도구의 사용법과 문제 해결 방법을 상세히 문서화하였습니다.

---

## 생성된 파일 목록

### 📄 문서 (Documentation)

#### 1. **메인 가이드** (1,235줄)
**파일**: `/home/ubuntu/WooCommerce/docs/PHASE1_TASK_D_DEBUGGING_SETUP.md`

**내용**:
- ✅ XDebug 설정 (Docker 환경)
  - Docker Compose 환경 변수 설정
  - VS Code launch.json 설정
  - 브레이크포인트 사용 방법
  - XDebug 로그 확인

- ✅ WordPress 디버그 모드
  - wp-config-custom.php 코드 예제
  - 디버그 상수 20개 설명
  - 로그 파일 위치 및 모니터링 방법
  - 로그 작성 예제

- ✅ Query Monitor 플러그인
  - 3가지 설치 방법 (관리자, WP-CLI, 수동)
  - 주요 기능 5개 (쿼리, 에러, HTTP, Hooks, 성능)
  - 사용 방법 및 고급 설정

- ✅ 커스텀 로거 클래스
  - class-logger.php 전체 코드 설명
  - 사용 예제 (레벨별, 컨텍스트 포함)
  - 로그 파일 확인 방법
  - 로그 로테이션 및 정리

- ✅ JavaScript 디버깅 설정
  - React DevTools 설치 및 사용법
  - Chrome DevTools 상세 가이드
  - JavaScript 디버깅 예제 코드

- ✅ 문제 해결 가이드
  - 6가지 주요 문제와 해결 방법

#### 2. **빠른 시작 가이드** (299줄)
**파일**: `/home/ubuntu/WooCommerce/docs/DEBUGGING_SETUP_README.md`

**내용**:
- 6단계 빠른 시작 가이드
- 디버깅 도구별 사용법 요약
- 설정 완료 체크리스트
- 문제 해결 커맨드 모음

---

### 🔧 설정 파일 (Configuration Files)

#### 1. **WordPress 커스텀 디버그 설정** (373줄)
**파일**: `/home/ubuntu/WooCommerce/wp-config-custom.php`

**주요 설정**:
```php
// 기본 디버그
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
define('SAVEQUERIES', true);

// WooCommerce 디버그
define('WC_LOG_THRESHOLD', 'debug');

// 환경 설정
define('WP_ENVIRONMENT_TYPE', 'local');
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');

// 커스텀 로거
define('MY_PLUGIN_LOG_LEVEL', 'debug');

// 헬퍼 함수
function write_log($log) { ... }
function dd($data) { ... }
function dump($data) { ... }
```

**특징**:
- ✅ 20개 디버그 상수 설정
- ✅ 환경별 조건부 설정 (주석 포함)
- ✅ 성능 모니터링 코드
- ✅ 3개 헬퍼 함수 (`write_log`, `dd`, `dump`)

#### 2. **VS Code XDebug 설정** (업데이트)
**파일**: `/home/ubuntu/WooCommerce/.vscode/launch.json`

**주요 설정**:
```json
{
  "configurations": [
    {
      "name": "Listen for XDebug (Docker)",
      "type": "php",
      "port": 9003,
      "pathMappings": {
        "/var/www/html/wp-content/plugins/my-woocommerce-plugin": "${workspaceFolder}/my-woocommerce-plugin",
        "/var/www/html/wp-content": "${workspaceFolder}/wp-content",
        "/var/www/html": "${workspaceFolder}"
      }
    }
  ]
}
```

**특징**:
- ✅ Docker 컨테이너 경로 매핑
- ✅ XDebug 3.x 포트 (9003)
- ✅ 상세 로그 활성화

---

### 💻 코드 파일 (Source Code)

#### 1. **커스텀 로거 클래스** (538줄)
**파일**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/includes/class-logger.php`

**클래스 구조**:
```php
class My_WooCommerce_Plugin_Logger {
    // 싱글톤 패턴
    public static function get_instance()

    // 로그 작성
    public function log($level, $message, $context = [])

    // 레벨별 메서드
    public function debug($message, $context = [])
    public function info($message, $context = [])
    public function notice($message, $context = [])
    public function warning($message, $context = [])
    public function error($message, $context = [])
    public function critical($message, $context = [])

    // 고급 기능
    public function read_log($file_path, $lines = 100)
    public function search_logs($search_term, $level, $file_path)
    public function delete_old_logs($older_than_days = 30)
}
```

**전역 헬퍼 함수**:
```php
my_plugin_log($message, $level, $context)
my_plugin_log_debug($message, $context)
my_plugin_log_info($message, $context)
my_plugin_log_warning($message, $context)
my_plugin_log_error($message, $context)
```

**주요 기능**:
- ✅ 일별 로그 파일 로테이션 (`plugin-YYYY-MM-DD.log`)
- ✅ 6단계 로그 레벨 (debug, info, notice, warning, error, critical)
- ✅ 컨텍스트 정보 JSON 포맷으로 저장
- ✅ 호출 위치 자동 추적 (debug 모드)
- ✅ 로그 파일 크기 제한 (10MB, 자동 백업)
- ✅ 로그 검색 기능
- ✅ 오래된 로그 자동 삭제
- ✅ .htaccess로 외부 접근 차단

#### 2. **JavaScript 디버깅 예제** (567줄)
**파일**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/assets/js/admin-debug-example.js`

**클래스 구조**:
```javascript
class MyPluginAdmin {
    constructor()
    init()
    onDomReady()

    // 이벤트 처리
    handleSubmit()
    handleSearch(searchTerm)
    handleProductClick(productId)

    // AJAX
    performAjaxRequest(data, callback)
    handleAjaxSuccess(response)
    handleAjaxError(xhr, status, error)

    // 렌더링
    renderProducts(products)

    // 로컬 스토리지
    saveToLocalStorage(key, data)
    getFromLocalStorage(key)
}
```

**디버깅 헬퍼 함수**:
```javascript
debugLog(message, data, level)
startPerformance(label)
endPerformance(label)
logTable(data, label)
logGroup(groupName, callback, collapsed)
```

**주요 기능**:
- ✅ 콘솔 로그 레벨 시스템 (0-3)
- ✅ 성능 측정 (`console.time` / `console.timeEnd`)
- ✅ 그룹화된 로그 (`console.group`)
- ✅ 테이블 형식 로그 (`console.table`)
- ✅ AJAX 요청 디버깅
- ✅ `debugger` 브레이크포인트 예제
- ✅ 전역 객체 노출 (`window.myPluginInstance`)

---

## 통계

### 코드 라인 수
```
PHASE1_TASK_D_DEBUGGING_SETUP.md     : 1,235줄 (메인 가이드)
class-logger.php                     :   538줄 (PHP 로거)
admin-debug-example.js               :   567줄 (JavaScript)
wp-config-custom.php                 :   373줄 (WordPress 설정)
DEBUGGING_SETUP_README.md            :   299줄 (빠른 시작)
--------------------------------------------------------------
총합                                 : 3,012줄
```

### 파일 크기
```
PHASE1_TASK_D_DEBUGGING_SETUP.md     : 32 KB
class-logger.php                     : 15 KB
admin-debug-example.js               : 17 KB
wp-config-custom.php                 :  9 KB
DEBUGGING_SETUP_README.md            : 11 KB
--------------------------------------------------------------
총합                                 : 84 KB
```

---

## 주요 기능

### 1. XDebug 디버깅
- ✅ VS Code 브레이크포인트 디버깅
- ✅ Docker 컨테이너 경로 매핑
- ✅ 변수 검사 (VARIABLES, WATCH 패널)
- ✅ 단계별 실행 (F10, F11, Shift+F11)
- ✅ XDebug 로그 추적

### 2. WordPress 디버그
- ✅ 모든 PHP 에러 로깅
- ✅ 화면 에러 표시 비활성화 (보안)
- ✅ 스크립트 디버그 (원본 JS/CSS)
- ✅ 데이터베이스 쿼리 저장
- ✅ 환경별 설정 (local, development, staging, production)

### 3. Query Monitor
- ✅ 모든 SQL 쿼리 분석
- ✅ 느린 쿼리 감지 (0.05초 이상)
- ✅ 중복 쿼리 감지
- ✅ PHP 에러 추적 (Stack Trace)
- ✅ HTTP 요청 모니터링
- ✅ WordPress Hooks 추적
- ✅ 성능 분석 (메모리, 실행 시간)

### 4. 커스텀 로거
- ✅ 일별 로그 파일 자동 생성
- ✅ 6단계 로그 레벨
- ✅ 컨텍스트 정보 JSON 저장
- ✅ 호출 위치 자동 추적
- ✅ 로그 검색 기능
- ✅ 로그 파일 크기 제한 및 백업
- ✅ 오래된 로그 자동 삭제
- ✅ 외부 접근 차단 (.htaccess)

### 5. JavaScript 디버깅
- ✅ Chrome DevTools 브레이크포인트
- ✅ 콘솔 로그 레벨 시스템
- ✅ 성능 측정
- ✅ AJAX 요청 추적
- ✅ Network 패널 분석
- ✅ React DevTools 지원
- ✅ Source Maps 지원

---

## 사용 예제

### PHP 디버깅 (XDebug + 로거)

```php
<?php
// XDebug 브레이크포인트 (VS Code에서 설정)
function process_product($product_id) {
    // 이 줄에 브레이크포인트 설정
    my_plugin_log_debug('상품 처리 시작', ['product_id' => $product_id]);

    $product = wc_get_product($product_id);

    if (!$product) {
        my_plugin_log_error('상품을 찾을 수 없음', ['product_id' => $product_id]);
        return false;
    }

    try {
        // 위험한 작업
        $result = do_something_with_product($product);
        my_plugin_log_info('상품 처리 완료', ['result' => $result]);
    } catch (Exception $e) {
        my_plugin_log_error('상품 처리 실패', [
            'product_id' => $product_id,
            'exception' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
}
```

### JavaScript 디버깅

```javascript
// Chrome DevTools에서 브레이크포인트 설정
function handleProductClick(productId) {
    debugLog('상품 클릭', { productId });

    // 브레이크포인트 (코드에서)
    debugger;

    startPerformance('상품 정보 로드');

    $.ajax({
        url: ajaxurl,
        data: { action: 'get_product', product_id: productId },
        success: function(response) {
            endPerformance('상품 정보 로드');
            debugLog('AJAX 성공', response);
            logTable(response.data);
        },
        error: function(xhr, status, error) {
            debugLog('AJAX 에러', { status, error }, 3);
        }
    });
}
```

### 로그 파일 모니터링

```bash
# WordPress 디버그 로그 실시간 보기
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/debug.log

# 커스텀 로거 로그 실시간 보기
tail -f /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log

# 에러만 필터링
grep -i "error" /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-*.log

# WooCommerce 로그
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/wc-logs/*.log
```

---

## 설정 가이드 (빠른 시작)

### 1단계: XDebug 설치

```bash
# XDebug 설치 확인
docker exec -it woocommerce-dev php -m | grep -i xdebug

# XDebug 설치 (없는 경우)
docker exec -it woocommerce-dev bash
pecl install xdebug
docker-php-ext-enable xdebug

# 설정 추가
cat <<EOF >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
[xdebug]
zend_extension=xdebug.so
xdebug.mode=debug,develop
xdebug.start_with_request=yes
xdebug.client_host=host.docker.internal
xdebug.client_port=9003
xdebug.log=/tmp/xdebug.log
EOF

# 재시작
exit
docker-compose restart wordpress
```

### 2단계: WordPress 설정

```bash
# wp-config.php 편집
docker exec -it woocommerce-dev vi /var/www/html/wp-config.php

# "That's all" 주석 전에 추가:
```

```php
/* 커스텀 디버그 설정 포함 */
if (file_exists(dirname(__FILE__) . '/wp-config-custom.php')) {
    require_once(dirname(__FILE__) . '/wp-config-custom.php');
}
```

### 3단계: Query Monitor 설치

```bash
docker exec -it woocommerce-dev wp plugin install query-monitor --activate --allow-root
```

### 4단계: 커스텀 로거 활성화

플러그인 메인 파일에 추가:

```php
require_once plugin_dir_path(__FILE__) . 'includes/class-logger.php';
```

### 5단계: VS Code XDebug 테스트

1. `F5` 키로 디버깅 시작
2. 브레이크포인트 설정
3. 웹 브라우저에서 페이지 로드
4. VS Code에서 멈춤 확인

---

## 체크리스트

### 필수 설정

- [ ] **Docker 환경**
  - [ ] `docker ps` 명령으로 컨테이너 3개 확인
  - [ ] http://localhost:8000 접속 가능

- [ ] **XDebug**
  - [ ] `php -m | grep xdebug` 성공
  - [ ] VS Code에서 "Listening for XDebug" 표시
  - [ ] 브레이크포인트 테스트 성공

- [ ] **WordPress 디버그**
  - [ ] `wp-config-custom.php` 포함됨
  - [ ] `debug.log` 파일 생성됨
  - [ ] `tail -f debug.log` 성공

- [ ] **Query Monitor**
  - [ ] 플러그인 활성화됨
  - [ ] 관리자 툴바에 메뉴 표시
  - [ ] Queries 패널 동작

- [ ] **커스텀 로거**
  - [ ] `class-logger.php` 존재
  - [ ] `my-plugin-logs` 디렉토리 생성됨
  - [ ] 테스트 로그 작성 성공

- [ ] **JavaScript 디버깅**
  - [ ] Chrome DevTools 브레이크포인트 테스트
  - [ ] Console 로그 확인
  - [ ] Network 패널 AJAX 확인

---

## 문제 해결 커맨드

### XDebug

```bash
# 설치 확인
docker exec -it woocommerce-dev php -m | grep xdebug

# 설정 확인
docker exec -it woocommerce-dev php -i | grep xdebug.mode

# 로그 확인
docker exec -it woocommerce-dev cat /tmp/xdebug.log

# 포트 확인
lsof -i :9003
```

### WordPress 디버그

```bash
# debug.log 생성
docker exec -it woocommerce-dev touch /var/www/html/wp-content/debug.log
docker exec -it woocommerce-dev chmod 666 /var/www/html/wp-content/debug.log

# 로그 확인
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/debug.log
```

### Query Monitor

```bash
# 플러그인 상태
docker exec -it woocommerce-dev wp plugin list --allow-root

# 캐시 삭제
docker exec -it woocommerce-dev wp cache flush --allow-root

# 재설치
docker exec -it woocommerce-dev wp plugin uninstall query-monitor --allow-root
docker exec -it woocommerce-dev wp plugin install query-monitor --activate --allow-root
```

### 커스텀 로거

```bash
# 디렉토리 생성
docker exec -it woocommerce-dev mkdir -p /var/www/html/wp-content/my-plugin-logs
docker exec -it woocommerce-dev chmod 777 /var/www/html/wp-content/my-plugin-logs

# 클래스 로드 확인
docker exec -it woocommerce-dev wp eval "var_dump(class_exists('My_WooCommerce_Plugin_Logger'));" --allow-root

# 테스트 로그
docker exec -it woocommerce-dev wp eval "my_plugin_log('테스트', 'info');" --allow-root

# 로그 확인
docker exec -it woocommerce-dev cat /var/www/html/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log
```

---

## 다음 단계

### 개발 환경 활용

1. **플러그인 개발 시작**
   - 로거 클래스를 활용한 로깅
   - XDebug로 브레이크포인트 디버깅
   - Query Monitor로 성능 모니터링

2. **코드 품질 향상**
   - PHP 에러 0개 유지
   - 느린 쿼리 최적화
   - JavaScript 에러 추적

3. **성능 최적화**
   - Query Monitor로 병목 지점 확인
   - 중복 쿼리 제거
   - 캐싱 전략 수립

---

## 참고 자료

### 공식 문서
- [XDebug 공식 문서](https://xdebug.org/docs/)
- [Query Monitor GitHub](https://github.com/johnbillion/query-monitor)
- [WordPress 디버깅 가이드](https://wordpress.org/documentation/article/debugging-in-wordpress/)
- [Chrome DevTools 가이드](https://developer.chrome.com/docs/devtools/)

### 관련 파일 경로

| 파일 | 경로 |
|------|------|
| 메인 가이드 | `/home/ubuntu/WooCommerce/docs/PHASE1_TASK_D_DEBUGGING_SETUP.md` |
| 빠른 시작 | `/home/ubuntu/WooCommerce/docs/DEBUGGING_SETUP_README.md` |
| WordPress 설정 | `/home/ubuntu/WooCommerce/wp-config-custom.php` |
| 로거 클래스 | `/home/ubuntu/WooCommerce/my-woocommerce-plugin/includes/class-logger.php` |
| JavaScript 예제 | `/home/ubuntu/WooCommerce/my-woocommerce-plugin/assets/js/admin-debug-example.js` |
| VS Code 설정 | `/home/ubuntu/WooCommerce/.vscode/launch.json` |

---

## 결론

WooCommerce 플러그인 개발을 위한 **완전한 디버깅 환경**이 성공적으로 구축되었습니다.

### 주요 성과

✅ **5개 디버깅 도구 완전 설정**
- XDebug (VS Code 통합)
- WordPress 디버그 모드 (20개 상수)
- Query Monitor (성능 분석)
- 커스텀 로거 (일별 로테이션)
- JavaScript 디버깅 (Chrome DevTools)

✅ **2,713줄 코드 및 문서 작성**
- 메인 가이드 (1,235줄)
- PHP 로거 클래스 (538줄)
- JavaScript 예제 (567줄)
- WordPress 설정 (373줄)

✅ **복사 붙여넣기 가능한 모든 코드**
- 즉시 사용 가능한 설정 파일
- 실전 예제 코드
- 단계별 설치 가이드

✅ **상세한 문제 해결 가이드**
- 6가지 주요 문제
- 커맨드 기반 해결 방법
- 실시간 로그 모니터링

이제 개발자는 **프로덕션 수준의 디버깅 도구**를 활용하여 효율적으로 WooCommerce 플러그인을 개발할 수 있습니다.

---

**작성자**: WooCommerce Plugin Development Team
**최종 수정**: 2025-11-11
**버전**: 1.0.0
**상태**: ✅ 완료

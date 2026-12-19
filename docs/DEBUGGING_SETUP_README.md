# 디버깅 환경 설정 완료 안내

## 생성된 파일 목록

### 1. 문서
- **`/home/ubuntu/WooCommerce/docs/PHASE1_TASK_D_DEBUGGING_SETUP.md`**
  - 완전한 디버깅 환경 설정 가이드
  - 5개 주요 섹션: XDebug, WordPress 디버그, Query Monitor, 커스텀 로거, JavaScript 디버깅
  - 문제 해결 가이드 포함

### 2. 설정 파일
- **`/home/ubuntu/WooCommerce/wp-config-custom.php`**
  - WordPress 디버그 설정 템플릿
  - 20개 디버그 상수 설정
  - 헬퍼 함수 포함 (`write_log`, `dd`, `dump`)

- **`/home/ubuntu/WooCommerce/.vscode/launch.json`**
  - VS Code XDebug 설정 (업데이트됨)
  - Docker 경로 매핑 설정

### 3. 코드 파일
- **`/home/ubuntu/WooCommerce/my-woocommerce-plugin/includes/class-logger.php`**
  - 커스텀 로거 클래스 (완전한 구현)
  - 일별 로그 로테이션
  - 로그 레벨 필터링
  - 로그 검색 기능

- **`/home/ubuntu/WooCommerce/my-woocommerce-plugin/assets/js/admin-debug-example.js`**
  - JavaScript 디버깅 예제
  - Chrome DevTools 활용 예제
  - AJAX 디버깅 패턴

---

## 빠른 시작 가이드

### 1단계: Docker 환경 확인

```bash
# Docker 컨테이너 상태 확인
docker ps | grep woocommerce

# 예상 출력:
# woocommerce-dev      (WordPress 컨테이너)
# woocommerce-db       (MySQL 컨테이너)
# woocommerce-phpmyadmin (phpMyAdmin 컨테이너)
```

### 2단계: XDebug 설치 확인

```bash
# XDebug 설치 확인
docker exec -it woocommerce-dev php -m | grep -i xdebug

# XDebug가 없으면 설치
docker exec -it woocommerce-dev bash
pecl install xdebug
docker-php-ext-enable xdebug

# XDebug 설정 추가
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
exit
docker-compose restart wordpress
```

### 3단계: WordPress 디버그 설정

```bash
# WordPress 컨테이너에 접속
docker exec -it woocommerce-dev bash

# wp-config.php 편집
vi /var/www/html/wp-config.php

# 아래 내용을 "That's all, stop editing!" 주석 전에 추가:
```

```php
/* 커스텀 디버그 설정 포함 */
if (file_exists(dirname(__FILE__) . '/wp-config-custom.php')) {
    require_once(dirname(__FILE__) . '/wp-config-custom.php');
}

/* That's all, stop editing! Happy publishing. */
```

```bash
# 저장 후 종료
# :wq

# 로그 디렉토리 권한 설정
chmod 666 /var/www/html/wp-content/debug.log

exit
```

### 4단계: Query Monitor 설치

```bash
# WP-CLI로 설치 (권장)
docker exec -it woocommerce-dev wp plugin install query-monitor --activate --allow-root

# 또는 WordPress 관리자에서 수동 설치:
# http://localhost:8000/wp-admin/plugin-install.php?s=query+monitor&tab=search
```

### 5단계: 커스텀 로거 활성화

플러그인 메인 파일 (`my-woocommerce-plugin.php`)에 로거 클래스 포함:

```php
<?php
/**
 * Plugin Name: My WooCommerce Plugin
 */

// 로거 클래스 로드
require_once plugin_dir_path(__FILE__) . 'includes/class-logger.php';

// 플러그인 초기화 시 로그 작성
add_action('plugins_loaded', function() {
    my_plugin_log('플러그인 로드 완료', 'info');
});
```

### 6단계: VS Code XDebug 테스트

1. **VS Code 열기**:
   ```bash
   code /home/ubuntu/WooCommerce
   ```

2. **XDebug 시작**:
   - `F5` 키 또는 `Run > Start Debugging`
   - 하단 상태바에 "Listening for XDebug" 표시 확인

3. **브레이크포인트 설정**:
   - `my-woocommerce-plugin/includes/class-logger.php` 열기
   - `log()` 함수의 첫 줄에 브레이크포인트 설정 (줄 번호 클릭)

4. **웹 브라우저 테스트**:
   - http://localhost:8000 접속
   - 플러그인 기능 실행
   - VS Code에서 브레이크포인트에 멈추는지 확인

---

## 디버깅 도구별 사용법

### XDebug (VS Code)

```bash
# XDebug 로그 실시간 모니터링
docker exec -it woocommerce-dev tail -f /tmp/xdebug.log
```

**VS Code에서**:
- `F5`: 디버깅 시작
- `F10`: Step Over (다음 줄)
- `F11`: Step Into (함수 내부)
- `Shift + F11`: Step Out (함수 빠져나오기)

### WordPress 디버그 로그

```bash
# 실시간 로그 보기
docker exec -it woocommerce-dev tail -f /var/www/html/wp-content/debug.log

# 에러만 필터링
docker exec -it woocommerce-dev grep -i "error" /var/www/html/wp-content/debug.log

# 최근 100줄
docker exec -it woocommerce-dev tail -n 100 /var/www/html/wp-content/debug.log
```

**코드에서 로그 작성**:
```php
// 간단한 로그
error_log('디버그 메시지');

// 배열/객체 로그
write_log($product_data);

// WooCommerce 로거
$logger = wc_get_logger();
$logger->debug('디버그 메시지', array('source' => 'my-plugin'));
```

### Query Monitor

1. **웹사이트 접속**: http://localhost:8000
2. **관리자 툴바 확인**: 상단에 Query Monitor 메뉴
3. **패널 열기**: 툴바 클릭 → 하단에 디버그 패널

**주요 탭**:
- **Queries**: 모든 SQL 쿼리 목록
- **Slow Queries**: 느린 쿼리 (0.05초 이상)
- **PHP Errors**: PHP 에러, 경고, 알림
- **HTTP**: 외부 API 호출
- **Hooks**: WordPress 훅 실행 내역

### 커스텀 로거

```php
// 기본 사용
my_plugin_log('메시지', 'info');

// 컨텍스트 포함
my_plugin_log('상품 처리', 'debug', ['product_id' => 123]);

// 레벨별 헬퍼 함수
my_plugin_log_debug('디버그 메시지');
my_plugin_log_info('정보 메시지');
my_plugin_log_warning('경고 메시지');
my_plugin_log_error('에러 메시지');

// 에러 처리 예제
try {
    do_something_risky();
} catch (Exception $e) {
    my_plugin_log_error('에러: ' . $e->getMessage(), [
        'trace' => $e->getTraceAsString()
    ]);
}
```

**로그 파일 확인**:
```bash
# 오늘 로그
tail -f /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log

# 모든 로그 파일
ls -lh /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/

# 에러 검색
grep -i "error" /home/ubuntu/WooCommerce/wp-content/my-plugin-logs/plugin-*.log
```

### JavaScript 디버깅 (Chrome DevTools)

1. **Chrome DevTools 열기**: `F12` 키
2. **Sources 패널**:
   - `my-woocommerce-plugin/assets/js/admin-debug-example.js` 열기
   - 줄 번호 클릭으로 브레이크포인트 설정
3. **Console 패널**:
   - 로그 메시지 확인
   - `myPluginInstance` 전역 변수 접근

**코드에서 디버깅**:
```javascript
// 브레이크포인트 (코드에서)
debugger;

// 콘솔 로그
console.log('메시지', data);
console.table(data);

// 성능 측정
console.time('API 호출');
// ... 작업
console.timeEnd('API 호출');

// 전역 객체 접근 (Console에서)
myPluginInstance.settings
myPluginInstance.cache
```

---

## 체크리스트

### 설정 완료 확인

- [ ] **Docker 환경**
  - [ ] `docker ps` 명령으로 컨테이너 3개 확인
  - [ ] http://localhost:8000 접속 가능

- [ ] **XDebug**
  - [ ] `docker exec -it woocommerce-dev php -m | grep xdebug` 성공
  - [ ] VS Code에서 "Listening for XDebug" 표시
  - [ ] 브레이크포인트 테스트 성공

- [ ] **WordPress 디버그**
  - [ ] `wp-config.php`에 `wp-config-custom.php` 포함됨
  - [ ] `debug.log` 파일 생성 확인
  - [ ] `tail -f debug.log` 명령으로 로그 확인 가능

- [ ] **Query Monitor**
  - [ ] 플러그인 활성화 확인
  - [ ] 관리자 툴바에 Query Monitor 메뉴 표시
  - [ ] Queries 패널 동작 확인

- [ ] **커스텀 로거**
  - [ ] `class-logger.php` 파일 존재
  - [ ] `my-plugin-logs` 디렉토리 생성됨
  - [ ] 테스트 로그 작성 성공

- [ ] **JavaScript 디버깅**
  - [ ] Chrome DevTools 브레이크포인트 테스트
  - [ ] Console 로그 확인
  - [ ] Network 패널에서 AJAX 요청 확인

---

## 문제 해결

### XDebug 연결 안 됨

```bash
# 1. XDebug 설치 확인
docker exec -it woocommerce-dev php -m | grep xdebug

# 2. XDebug 설정 확인
docker exec -it woocommerce-dev php -i | grep xdebug.mode

# 3. 포트 확인
lsof -i :9003

# 4. XDebug 로그 확인
docker exec -it woocommerce-dev cat /tmp/xdebug.log
```

### debug.log 파일 생성 안 됨

```bash
# 1. 디렉토리 권한 확인
docker exec -it woocommerce-dev ls -la /var/www/html/wp-content/

# 2. 수동 파일 생성
docker exec -it woocommerce-dev touch /var/www/html/wp-content/debug.log
docker exec -it woocommerce-dev chmod 666 /var/www/html/wp-content/debug.log

# 3. 테스트 에러 발생
docker exec -it woocommerce-dev wp eval "trigger_error('테스트 에러');" --allow-root

# 4. 로그 확인
docker exec -it woocommerce-dev cat /var/www/html/wp-content/debug.log
```

### Query Monitor 안 보임

```bash
# 1. 플러그인 활성화 확인
docker exec -it woocommerce-dev wp plugin list --allow-root

# 2. 캐시 삭제
docker exec -it woocommerce-dev wp cache flush --allow-root

# 3. Query Monitor 재설치
docker exec -it woocommerce-dev wp plugin uninstall query-monitor --allow-root
docker exec -it woocommerce-dev wp plugin install query-monitor --activate --allow-root
```

### 커스텀 로거 작동 안 함

```bash
# 1. 로그 디렉토리 생성
docker exec -it woocommerce-dev mkdir -p /var/www/html/wp-content/my-plugin-logs
docker exec -it woocommerce-dev chmod 777 /var/www/html/wp-content/my-plugin-logs

# 2. 클래스 로드 확인
docker exec -it woocommerce-dev wp eval "var_dump(class_exists('My_WooCommerce_Plugin_Logger'));" --allow-root

# 3. 테스트 로그 작성
docker exec -it woocommerce-dev wp eval "my_plugin_log('테스트', 'info');" --allow-root

# 4. 로그 파일 확인
docker exec -it woocommerce-dev cat /var/www/html/wp-content/my-plugin-logs/plugin-$(date +%Y-%m-%d).log
```

---

## 추가 리소스

### 공식 문서
- [XDebug 공식 문서](https://xdebug.org/docs/)
- [Query Monitor GitHub](https://github.com/johnbillion/query-monitor)
- [WordPress 디버깅](https://wordpress.org/documentation/article/debugging-in-wordpress/)
- [Chrome DevTools](https://developer.chrome.com/docs/devtools/)

### 관련 파일
- **메인 가이드**: `/home/ubuntu/WooCommerce/docs/PHASE1_TASK_D_DEBUGGING_SETUP.md`
- **WordPress 설정**: `/home/ubuntu/WooCommerce/wp-config-custom.php`
- **로거 클래스**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/includes/class-logger.php`
- **JavaScript 예제**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/assets/js/admin-debug-example.js`

### VS Code 확장 (권장)
- PHP Debug (XDebug 지원)
- Log File Highlighter
- WordPress Snippets

### Chrome 확장 (권장)
- React Developer Tools
- Redux DevTools
- WP Plugin Info

---

**작성일**: 2025-11-11
**작성자**: WooCommerce Plugin Development Team
**버전**: 1.0.0

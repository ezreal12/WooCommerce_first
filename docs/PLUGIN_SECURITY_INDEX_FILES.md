# WordPress 플러그인 보안 index.php 파일 가이드

> **목적**: 직접 디렉토리 접근 방지 (Directory Listing Protection)
> **작성일**: 2025-11-11
> **적용 대상**: 모든 플러그인 디렉토리

---

## 📋 목차

1. [개요](#1-개요)
2. [왜 필요한가](#2-왜-필요한가)
3. [index.php 템플릿](#3-indexphp-템플릿)
4. [자동 생성 스크립트](#4-자동-생성-스크립트)
5. [적용 대상 디렉토리](#5-적용-대상-디렉토리)

---

## 1. 개요

WordPress 플러그인 개발 시, 모든 디렉토리에 `index.php` 파일을 배치하여 직접 접근을 방지하는 것이 보안 모범 사례입니다.

---

## 2. 왜 필요한가

### 2.1 문제 상황

**시나리오**: 서버 설정이 잘못되어 디렉토리 리스팅이 활성화된 경우

```
https://example.com/wp-content/plugins/my-plugin/includes/
```

위 URL 접근 시:
- ❌ **잘못된 경우**: 디렉토리 내 모든 파일 목록 노출
  ```
  Index of /wp-content/plugins/my-plugin/includes/
  - class-core.php
  - class-admin.php
  - class-api.php
  ```

- ✅ **올바른 경우**: 빈 페이지 또는 에러 (index.php가 로드됨)

---

### 2.2 보안 위험

- **소스 코드 노출**: 공격자가 파일 구조 파악
- **정보 수집**: 취약점 분석을 위한 정보 제공
- **WordPress.org 심사 실패**: 플러그인 등록 시 보안 요구사항 미충족

---

## 3. index.php 템플릿

### 3.1 표준 템플릿 (권장)

```php
<?php
/**
 * Silence is golden.
 *
 * This file prevents directory listing.
 */
```

**특징**:
- WordPress 공식 표준
- 최소한의 코드
- PHP 문법적으로 유효

---

### 3.2 엄격한 템플릿 (선택적)

```php
<?php
/**
 * Silence is golden.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
```

**특징**:
- `ABSPATH` 상수 확인 (WordPress 환경에서만 실행)
- 직접 접근 시 즉시 종료

---

### 3.3 리다이렉트 템플릿 (고급)

```php
<?php
/**
 * Redirect to home page if accessed directly.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    header( 'HTTP/1.0 403 Forbidden' );
    exit;
}
```

**특징**:
- 403 Forbidden 헤더 반환
- 명시적인 접근 거부

---

## 4. 자동 생성 스크립트

### 4.1 Bash 스크립트

**파일명**: `create-index-files.sh`

```bash
#!/bin/bash

# 모든 디렉토리에 index.php 생성
find . -type d -not -path '*/\.*' -not -path '*/node_modules/*' -not -path '*/vendor/*' | while read dir; do
    if [ ! -f "$dir/index.php" ]; then
        cat > "$dir/index.php" << 'EOF'
<?php
/**
 * Silence is golden.
 */
EOF
        echo "Created: $dir/index.php"
    fi
done

echo "All index.php files created!"
```

**사용법**:
```bash
chmod +x create-index-files.sh
./create-index-files.sh
```

---

### 4.2 PHP 스크립트

**파일명**: `create-index-files.php`

```php
<?php
/**
 * Create index.php in all directories
 */

$base_dir = __DIR__;
$template = "<?php\n/**\n * Silence is golden.\n */\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($base_dir),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $file) {
    if ($file->isDir() && !preg_match('/\/(\.git|node_modules|vendor)/', $file->getPathname())) {
        $index_file = $file->getPathname() . '/index.php';

        if (!file_exists($index_file)) {
            file_put_contents($index_file, $template);
            echo "Created: $index_file\n";
        }
    }
}

echo "All index.php files created!\n";
```

**사용법**:
```bash
php create-index-files.php
```

---

### 4.3 WP-CLI 명령어

```bash
# 모든 플러그인 디렉토리에 index.php 생성
wp scaffold plugin-tests my-woocommerce-plugin --force

# 또는 수동으로
find . -type d -exec sh -c 'test ! -f "$1/index.php" && echo "<?php // Silence is golden." > "$1/index.php"' _ {} \;
```

---

## 5. 적용 대상 디렉토리

### 5.1 필수 적용 디렉토리

```
my-woocommerce-plugin/
├── includes/
│   ├── index.php                 # ✅ 필수
│   ├── Admin/
│   │   ├── index.php             # ✅ 필수
│   │   └── views/
│   │       └── index.php         # ✅ 필수
│   ├── API/
│   │   └── index.php             # ✅ 필수
│   ├── Models/
│   │   └── index.php             # ✅ 필수
│   ├── Services/
│   │   └── index.php             # ✅ 필수
│   └── Traits/
│       └── index.php             # ✅ 필수
├── assets/
│   ├── index.php                 # ✅ 필수
│   ├── css/
│   │   └── index.php             # ✅ 필수
│   ├── images/
│   │   └── index.php             # ✅ 필수
│   └── js/
│       └── index.php             # ✅ 필수
├── templates/
│   ├── index.php                 # ✅ 필수
│   ├── admin/
│   │   └── index.php             # ✅ 필수
│   └── public/
│       └── index.php             # ✅ 필수
├── languages/
│   └── index.php                 # ✅ 필수
└── tests/
    ├── index.php                 # ⚠️ 선택적 (개발 환경)
    └── php/
        └── index.php             # ⚠️ 선택적
```

---

### 5.2 제외 대상 디렉토리

- `node_modules/` - npm 의존성 (자체 관리)
- `vendor/` - Composer 의존성 (자체 관리)
- `.git/` - Git 저장소
- `.github/` - GitHub Actions (서버에 배포 안 됨)
- `ai_working/` - AI 작업 디렉토리 (서버에 배포 안 됨)
- `docs/` - 문서 (서버에 배포 안 됨)

---

## 6. 검증 방법

### 6.1 수동 확인

```bash
# 모든 index.php 파일 찾기
find . -name "index.php" | sort

# index.php가 없는 디렉토리 찾기
find . -type d -not -path '*/\.*' -not -path '*/node_modules/*' -not -path '*/vendor/*' | while read dir; do
    test ! -f "$dir/index.php" && echo "Missing: $dir"
done
```

---

### 6.2 자동 검증 스크립트

**파일명**: `verify-index-files.sh`

```bash
#!/bin/bash

MISSING_COUNT=0

echo "Checking for missing index.php files..."

find . -type d \
    -not -path '*/\.*' \
    -not -path '*/node_modules/*' \
    -not -path '*/vendor/*' \
    -not -path '*/ai_working/*' \
    -not -path '*/docs/*' | while read dir; do

    if [ ! -f "$dir/index.php" ]; then
        echo "❌ Missing: $dir/index.php"
        ((MISSING_COUNT++))
    fi
done

if [ $MISSING_COUNT -eq 0 ]; then
    echo "✅ All directories have index.php files!"
    exit 0
else
    echo "❌ $MISSING_COUNT directories missing index.php"
    exit 1
fi
```

---

### 6.3 WordPress.org 배포 전 체크

```bash
# ZIP 파일 생성 전 검증
./verify-index-files.sh

# 통과 시 ZIP 생성
zip -r my-plugin.zip my-woocommerce-plugin/ \
    -x "*.git*" \
    -x "*node_modules*" \
    -x "*vendor*" \
    -x "*.env*"
```

---

## 7. 모범 사례

### 7.1 플러그인 활성화 시 자동 생성

**파일**: `includes/class-activator.php`

```php
<?php

namespace MyPlugin;

class Activator {
    public static function activate() {
        self::create_index_files();
    }

    private static function create_index_files() {
        $template = "<?php\n/**\n * Silence is golden.\n */\n";

        $dirs = array(
            MY_PLUGIN_PATH . 'includes/',
            MY_PLUGIN_PATH . 'includes/Admin/',
            MY_PLUGIN_PATH . 'assets/',
            MY_PLUGIN_PATH . 'assets/css/',
            MY_PLUGIN_PATH . 'assets/js/',
            MY_PLUGIN_PATH . 'templates/',
            MY_PLUGIN_PATH . 'languages/',
        );

        foreach ( $dirs as $dir ) {
            $index_file = $dir . 'index.php';

            if ( ! file_exists( $index_file ) ) {
                file_put_contents( $index_file, $template );
            }
        }
    }
}
```

---

### 7.2 CI/CD 파이프라인 통합

**GitHub Actions**: `.github/workflows/ci.yml`

```yaml
name: CI

on: [push, pull_request]

jobs:
  security-check:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3

      - name: Check index.php files
        run: |
          chmod +x ./verify-index-files.sh
          ./verify-index-files.sh
```

---

## 8. 요약

### 8.1 핵심 포인트

- ✅ 모든 디렉토리에 `index.php` 배치
- ✅ "Silence is golden" 템플릿 사용
- ✅ 자동 생성 스크립트 활용
- ✅ WordPress.org 배포 전 검증

---

### 8.2 빠른 시작

```bash
# 1. 스크립트 다운로드/생성
cat > create-index-files.sh << 'EOF'
#!/bin/bash
find . -type d -not -path '*/\.*' -not -path '*/node_modules/*' -not -path '*/vendor/*' | while read dir; do
    if [ ! -f "$dir/index.php" ]; then
        echo '<?php /** Silence is golden. */' > "$dir/index.php"
    fi
done
EOF

# 2. 실행
chmod +x create-index-files.sh
./create-index-files.sh

# 3. 검증
find . -name "index.php" | wc -l
```

---

**작성 완료일**: 2025-11-11
**관련 문서**: PHASE2_TASK_B_PLUGIN_STRUCTURE.md

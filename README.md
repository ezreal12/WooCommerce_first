# My WooCommerce Plugin

현대적인 기술 스택(React, TypeScript, PHP)을 활용한 WooCommerce 플러그인 개발 프로젝트입니다.

## 🎯 프로젝트 개요

**목표**: WooCommerce 플러그인 개발 및 판매
**기술 스택**: PHP 8.2+ | React 18 | TypeScript 5 | WordPress 6.0+ | WooCommerce 7.0+
**라이선스**: GPL v2+

## 📁 프로젝트 구조

```
my-woocommerce-plugin/
├── includes/              # PHP 핵심 클래스 (PSR-4)
│   ├── Admin/            # 관리자 기능
│   ├── API/              # REST API 엔드포인트
│   ├── Models/           # 데이터 모델
│   ├── Services/         # 비즈니스 로직
│   ├── Traits/           # 재사용 가능한 기능
│   ├── class-core.php    # 메인 싱글톤 클래스
│   ├── class-loader.php  # 액션/필터 관리
│   └── class-i18n.php    # 국제화
│
├── src/                   # TypeScript/React 소스
│   ├── admin/            # 관리자 페이지 컴포넌트
│   ├── blocks/           # 블록 에디터 컴포넌트
│   └── types/            # TypeScript 타입 정의
│
├── assets/                # 빌드된 CSS/JS
│   ├── css/              # 스타일시트
│   ├── js/               # JavaScript 번들
│   └── images/           # 이미지 파일
│
├── templates/             # PHP 템플릿
│   └── admin/            # 관리자 페이지 템플릿
│
├── tests/                 # 테스트 파일
│   ├── unit/             # 단위 테스트
│   └── integration/       # 통합 테스트
│
├── languages/             # 번역 파일 (.po, .pot)
├── docs/                  # 개발 문서
│   └── reports/          # 에이전트 분석 보고서
│
├── my-woocommerce-plugin.php  # 메인 플러그인 파일
├── uninstall.php              # 플러그인 제거 스크립트
├── readme.txt                 # WordPress.org 표준 문서
├── composer.json              # PHP 의존성
├── package.json               # JavaScript 의존성
├── phpcs.xml                  # 코딩 표준
├── phpstan.neon               # 정적 분석
├── tsconfig.json              # TypeScript 설정
├── webpack.config.js          # 번들 설정
└── docker-compose.yml         # 개발 환경
```

## 🚀 빠른 시작

### 1. 환경 설정

```bash
# PHP 의존성 설치
composer install

# JavaScript 의존성 설치
npm install  # 또는 pnpm install

# (선택) 의존성 검증
./scripts/verify-setup.sh
```

### 2. 개발 시작

```bash
# TypeScript/React 개발 서버 실행
npm start

# 프로덕션 빌드
npm run build

# 코드 포매팅
npm run format

# 린팅 및 테스트
npm run lint:js
npm run test:js
```

### 3. 플러그인 활성화

```bash
# Docker WordPress 실행 (docker-compose.yml 필요)
docker-compose up -d

# WordPress 관리자 접속
# http://localhost:8000
# - 사용자명: admin
# - 비밀번호: ${WP_ADMIN_PASSWORD}
```

## 📖 주요 명령어

| 명령어 | 설명 |
|--------|------|
| `npm start` | 개발 서버 실행 (Hot Reload) |
| `npm run build` | 프로덕션 빌드 |
| `npm run lint:js` | JavaScript 린팅 |
| `npm run test:js` | JavaScript 단위 테스트 |
| `composer test` | PHP 단위 테스트 |
| `composer phpstan` | PHP 정적 분석 |
| `composer phpcs` | PHP 코딩 표준 검사 |
| `npm run format` | 코드 자동 포매팅 |

## 🔧 개발 워크플로우

### 1. 플러그인 파일 구조

**메인 플러그인 파일** (`my-woocommerce-plugin.php`):
```php
<?php
/**
 * Plugin Name: My WooCommerce Plugin
 * Version: 1.0.0
 * Text Domain: my-woocommerce-plugin
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Composer 오토로더
require_once __DIR__ . '/vendor/autoload.php';

// 플러그인 초기화
MyPlugin\Core::instance();
```

### 2. PHP 클래스 구조

모든 PHP 클래스는 `includes/` 디렉토리에 위치하며, PSR-4 오토로더를 따릅니다:

```php
namespace MyPlugin;

class My_Class {
    // 클래스 정의
}

// composer.json에서 PSR-4 설정:
// "psr-4": { "MyPlugin\\": "includes/" }
```

### 3. React/TypeScript 개발

`src/` 디렉토리에서 React 컴포넌트 개발:

```typescript
// src/admin/Example.tsx
import { useState } from 'react';

export default function Example() {
  const [count, setCount] = useState(0);

  return (
    <button onClick={() => setCount(count + 1)}>
      Count: {count}
    </button>
  );
}
```

### 4. WordPress 후크 활용

플러그인에서 WordPress 액션/필터 사용:

```php
// includes/class-loader.php
add_action( 'plugins_loaded', [ $this, 'init' ], 10 );
add_filter( 'manage_posts_columns', [ $this, 'add_custom_column' ], 10 );
add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 10 );
```

## 📊 개발 환경

### Docker Compose 활용

```bash
# WordPress, MySQL, phpMyAdmin 실행
docker-compose up -d

# 서비스 상태 확인
docker-compose ps

# 로그 확인
docker-compose logs -f wordpress

# 서비스 중지
docker-compose down
```

### 디버깅

XDebug를 사용한 PHP 디버깅:
- VS Code에서 자동 설정됨
- 중단점 설정 후 `docker-compose up -d` 실행
- 관리자 페이지 접속 시 자동으로 디버거 연결

## 📝 코드 표준

### PHP 코딩 표준

```bash
# 코딩 표준 검사
composer phpcs

# 자동 수정
composer phpcs -- --fix
```

- WordPress Coding Standard 준수
- PSR-4 네임스페이스 사용
- 모든 함수/클래스에 주석 작성

### JavaScript 코딩 표준

```bash
# 린팅 및 포매팅
npm run lint:js
npm run format
```

- ESLint + Prettier
- TypeScript 엄격 모드
- Jest를 사용한 단위 테스트

## 🧪 테스트

### PHP 단위 테스트

```bash
composer test

# 특정 테스트만 실행
composer test -- --filter TestClassName
```

### JavaScript 단위 테스트

```bash
npm run test:js

# Watch 모드
npm run test:js -- --watch
```

## 🌍 국제화 (i18n)

```bash
# 번역 파일 생성 (.pot, .po)
npm run i18n

# 번역 파일 위치
languages/
├── my-woocommerce-plugin.pot  # 템플릿
├── my-woocommerce-plugin-ko_KR.po
└── my-woocommerce-plugin-ko_KR.mo
```

## 📦 배포

### WordPress.org 제출

1. readme.txt 업데이트
2. 버전 번호 업데이트
3. 번역 파일 추가
4. 공식 저장소에 제출

### 자체 배포

```bash
# 프로덕션 빌드
npm run build

# ZIP 파일 생성
zip -r my-woocommerce-plugin.zip \
  my-woocommerce-plugin/ \
  -x "*.git*" "node_modules/*" "vendor/*" "tests/*"
```

## 🐛 문제 해결

### npm install 실패

```bash
# Node.js 버전 확인 (20.x LTS 필수)
node --version

# npm 캐시 정리
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

### composer install 실패

```bash
# PHP 버전 확인 (7.4+ 필수)
php --version

# Composer 업데이트
composer self-update
composer install --no-dev
```

### Docker 문제

```bash
# 컨테이너 재시작
docker-compose restart wordpress

# 모든 컨테이너 재생성
docker-compose down
docker-compose up -d
```

## 📚 추가 문서

- [Phase 2 개발 현황](./PHASE2_DEVELOPMENT_PROGRESS.md)
- [Boilerplate 분석](./docs/PHASE2_TASK_A_BOILERPLATE_ANALYSIS.md)
- [플러그인 구조](./docs/PHASE2_TASK_B_PLUGIN_STRUCTURE.md)
- [의존성 설정](./docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md)
- [핵심 파일](./docs/PHASE2_TASK_D_MAIN_FILES.md)

## 🤝 기여

1. 코딩 표준 준수 (`composer phpcs`)
2. 테스트 작성 및 통과 (`composer test`)
3. 문서 업데이트

## 📄 라이선스

GPL v2 or later

---

**시작하기**: `npm install && npm start` ⚡

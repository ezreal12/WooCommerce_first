# WooCommerce 플러그인 개발 - Composer 및 npm 완전 초기화 가이드

> **작성일**: 2025-11-11
> **목적**: WooCommerce 플러그인 개발을 위한 PHP/JavaScript 의존성 관리 환경 구축
> **적용 대상**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin`

---

## 목차

1. [개요](#개요)
2. [Composer 설정](#composer-설정)
3. [npm/pnpm 설정](#npmpnpm-설정)
4. [품질 도구 설정](#품질-도구-설정)
5. [TypeScript 설정](#typescript-설정)
6. [설치 및 검증](#설치-및-검증)
7. [워크플로우](#워크플로우)
8. [트러블슈팅](#트러블슈팅)

---

## 개요

### 아키텍처

```
my-woocommerce-plugin/
├── composer.json          # PHP 의존성 관리
├── package.json           # JavaScript 의존성 관리
├── .nvmrc                 # Node.js 버전 고정
├── phpcs.xml              # PHP 코딩 표준
├── phpstan.neon           # PHP 정적 분석
├── tsconfig.json          # TypeScript 설정
├── .prettierrc            # 코드 포맷팅
├── .eslintrc.js           # JavaScript Linting
├── vendor/                # Composer 패키지 (Git 제외)
├── node_modules/          # npm 패키지 (Git 제외)
├── includes/              # PHP 소스 코드
├── assets/src/            # TypeScript/React 소스
└── assets/dist/           # 빌드된 JS/CSS
```

### 핵심 도구

| 도구 | 목적 | 버전 |
|------|------|------|
| Composer | PHP 의존성 관리 | 2.x |
| pnpm | JavaScript 의존성 관리 | 8.x |
| PHPUnit | PHP 단위 테스트 | 9.x |
| PHPStan | PHP 정적 분석 | 1.x |
| PHPCS | PHP 코딩 표준 검사 | 3.x |
| @wordpress/scripts | WordPress 공식 빌드 도구 | 27.x |
| TypeScript | 타입 안전성 | 5.x |

---

## Composer 설정

### 1. composer.json 생성

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/composer.json`

```json
{
  "name": "yourvendor/my-woocommerce-plugin",
  "description": "A professional WooCommerce plugin with advanced features",
  "type": "wordpress-plugin",
  "license": "GPL-2.0-or-later",
  "authors": [
    {
      "name": "Your Name",
      "email": "your.email@example.com",
      "homepage": "https://yourwebsite.com",
      "role": "Developer"
    }
  ],
  "keywords": [
    "wordpress",
    "woocommerce",
    "plugin",
    "e-commerce"
  ],
  "homepage": "https://github.com/yourvendor/my-woocommerce-plugin",
  "support": {
    "issues": "https://github.com/yourvendor/my-woocommerce-plugin/issues",
    "source": "https://github.com/yourvendor/my-woocommerce-plugin"
  },
  "require": {
    "php": ">=7.4",
    "composer/installers": "^2.2"
  },
  "require-dev": {
    "phpunit/phpunit": "^9.6",
    "phpstan/phpstan": "^1.10",
    "phpstan/extension-installer": "^1.3",
    "szepeviktor/phpstan-wordpress": "^1.3",
    "squizlabs/php_codesniffer": "^3.7",
    "wp-coding-standards/wpcs": "^3.0",
    "dealerdirect/phpcodesniffer-composer-installer": "^1.0",
    "phpcompatibility/phpcompatibility-wp": "^2.1",
    "automattic/phpcs-neutron-standard": "^1.7",
    "brain/monkey": "^2.6",
    "mockery/mockery": "^1.6"
  },
  "autoload": {
    "psr-4": {
      "YourVendor\\MyWooCommercePlugin\\": "includes/"
    }
  },
  "autoload-dev": {
    "psr-4": {
      "YourVendor\\MyWooCommercePlugin\\Tests\\": "tests/"
    }
  },
  "scripts": {
    "test": [
      "@php vendor/bin/phpunit --colors=always"
    ],
    "test:coverage": [
      "@php vendor/bin/phpunit --coverage-html coverage --colors=always"
    ],
    "phpstan": [
      "@php vendor/bin/phpstan analyse --memory-limit=2G"
    ],
    "phpcs": [
      "@php vendor/bin/phpcs"
    ],
    "phpcbf": [
      "@php vendor/bin/phpcbf"
    ],
    "lint": [
      "@phpcs",
      "@phpstan"
    ],
    "fix": [
      "@phpcbf"
    ],
    "check-all": [
      "@lint",
      "@test"
    ]
  },
  "scripts-descriptions": {
    "test": "Run PHPUnit tests",
    "test:coverage": "Run PHPUnit with code coverage report",
    "phpstan": "Run PHPStan static analysis",
    "phpcs": "Check coding standards with PHPCS",
    "phpcbf": "Auto-fix coding standards violations",
    "lint": "Run all linters (PHPCS + PHPStan)",
    "fix": "Auto-fix code style issues",
    "check-all": "Run all quality checks (lint + test)"
  },
  "config": {
    "allow-plugins": {
      "composer/installers": true,
      "dealerdirect/phpcodesniffer-composer-installer": true,
      "phpstan/extension-installer": true
    },
    "optimize-autoloader": true,
    "sort-packages": true,
    "preferred-install": "dist",
    "platform": {
      "php": "7.4"
    }
  },
  "extra": {
    "installer-paths": {
      "vendor/{$vendor}/{$name}/": [
        "type:wordpress-plugin"
      ]
    }
  },
  "minimum-stability": "stable",
  "prefer-stable": true
}
```

### 2. 주요 의존성 설명

#### 필수 의존성 (require)

- **php**: `>=7.4` - WordPress 6.4+ 최소 요구사항
- **composer/installers**: WordPress 플러그인 타입 인식

#### 개발 의존성 (require-dev)

| 패키지 | 목적 | 사용 명령어 |
|--------|------|-------------|
| phpunit/phpunit | 단위 테스트 프레임워크 | `composer test` |
| phpstan/phpstan | 정적 분석 (타입 체크) | `composer phpstan` |
| szepeviktor/phpstan-wordpress | WordPress 함수 타입 정의 | 자동 적용 |
| squizlabs/php_codesniffer | 코딩 표준 검사 | `composer phpcs` |
| wp-coding-standards/wpcs | WordPress 코딩 표준 | 자동 적용 |
| phpcompatibility/phpcompatibility-wp | PHP 버전 호환성 검사 | 자동 적용 |
| brain/monkey | WordPress 함수 모킹 | 테스트 코드에서 사용 |
| mockery/mockery | 고급 모킹 라이브러리 | 테스트 코드에서 사용 |

#### PSR-4 Autoload

```php
// includes/MyClass.php
namespace YourVendor\MyWooCommercePlugin;

class MyClass {
    // ...
}

// my-woocommerce-plugin.php
require_once __DIR__ . '/vendor/autoload.php';

use YourVendor\MyWooCommercePlugin\MyClass;

$instance = new MyClass();
```

---

## npm/pnpm 설정

### 1. package.json 생성

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/package.json`

```json
{
  "name": "my-woocommerce-plugin",
  "version": "1.0.0",
  "description": "A professional WooCommerce plugin with React-based admin interface",
  "author": "Your Name <your.email@example.com>",
  "license": "GPL-2.0-or-later",
  "private": true,
  "engines": {
    "node": ">=20.0.0",
    "pnpm": ">=8.0.0"
  },
  "scripts": {
    "start": "wp-scripts start",
    "build": "wp-scripts build",
    "build:production": "NODE_ENV=production wp-scripts build",
    "check-engines": "wp-scripts check-engines",
    "check-licenses": "wp-scripts check-licenses",
    "format": "wp-scripts format",
    "lint:css": "wp-scripts lint-style",
    "lint:js": "wp-scripts lint-js",
    "lint:md:docs": "wp-scripts lint-md-docs",
    "lint:pkg-json": "wp-scripts lint-pkg-json",
    "packages-update": "wp-scripts packages-update",
    "plugin-zip": "wp-scripts plugin-zip",
    "test:e2e": "wp-scripts test-e2e",
    "test:unit": "wp-scripts test-unit-js",
    "test:unit:watch": "wp-scripts test-unit-js --watch",
    "test:coverage": "wp-scripts test-unit-js --coverage",
    "clean": "rm -rf assets/dist node_modules",
    "prepare": "husky install"
  },
  "devDependencies": {
    "@types/jest": "^29.5.11",
    "@types/node": "^20.10.6",
    "@types/react": "^18.2.46",
    "@types/react-dom": "^18.2.18",
    "@types/wordpress__block-editor": "^11.5.9",
    "@types/wordpress__blocks": "^12.5.9",
    "@types/wordpress__components": "^23.0.9",
    "@types/wordpress__data": "^9.1.9",
    "@types/wordpress__editor": "^13.6.7",
    "@wordpress/scripts": "^27.1.0",
    "@wordpress/env": "^9.1.0",
    "eslint": "^8.56.0",
    "eslint-config-prettier": "^9.1.0",
    "eslint-plugin-prettier": "^5.1.2",
    "husky": "^8.0.3",
    "lint-staged": "^15.2.0",
    "prettier": "^3.1.1",
    "typescript": "^5.3.3"
  },
  "dependencies": {
    "@wordpress/api-fetch": "^7.1.0",
    "@wordpress/components": "^27.1.0",
    "@wordpress/data": "^10.1.0",
    "@wordpress/element": "^6.1.0",
    "@wordpress/i18n": "^5.1.0",
    "@wordpress/icons": "^10.1.0",
    "@wordpress/notices": "^5.1.0",
    "react": "^18.2.0",
    "react-dom": "^18.2.0"
  },
  "lint-staged": {
    "*.{js,jsx,ts,tsx}": [
      "wp-scripts format",
      "wp-scripts lint-js --fix"
    ],
    "*.{css,scss}": [
      "wp-scripts format",
      "wp-scripts lint-style --fix"
    ],
    "*.php": [
      "composer phpcbf"
    ]
  }
}
```

### 2. .nvmrc 생성

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/.nvmrc`

```
20.10.0
```

**사용법**:

```bash
# NVM 설치되어 있으면
nvm use

# 또는 자동 적용 (direnv 사용)
echo "use nvm" > .envrc
direnv allow
```

### 3. 주요 의존성 설명

#### WordPress 공식 패키지

| 패키지 | 목적 |
|--------|------|
| @wordpress/scripts | Webpack, Babel, ESLint 등 통합 빌드 도구 |
| @wordpress/api-fetch | WordPress REST API 호출 |
| @wordpress/components | 재사용 가능한 UI 컴포넌트 |
| @wordpress/data | 전역 상태 관리 (Redux 기반) |
| @wordpress/element | React 래퍼 |
| @wordpress/i18n | 다국어 지원 |
| @wordpress/icons | 공식 아이콘 세트 |

#### 타입 정의 (@types/*)

- TypeScript 개발 시 자동완성 및 타입 체크 지원
- WordPress 함수/컴포넌트에 대한 정확한 타입 정보

#### 개발 도구

- **eslint**: JavaScript 코드 품질 검사
- **prettier**: 코드 포맷팅 (일관된 스타일)
- **husky**: Git hooks 관리 (커밋 전 자동 검사)
- **lint-staged**: 변경된 파일만 검사 (속도 향상)

---

## 품질 도구 설정

### 1. phpcs.xml

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/phpcs.xml`

```xml
<?xml version="1.0"?>
<ruleset name="My WooCommerce Plugin Coding Standards">
    <description>WordPress and WooCommerce coding standards for My WooCommerce Plugin</description>

    <!-- 검사할 파일 패턴 -->
    <file>./includes</file>
    <file>./my-woocommerce-plugin.php</file>

    <!-- 제외할 파일/디렉토리 -->
    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>
    <exclude-pattern>*/tests/*</exclude-pattern>
    <exclude-pattern>*/assets/*</exclude-pattern>

    <!-- 인자 설정 -->
    <arg name="extensions" value="php"/>
    <arg name="colors"/>
    <arg value="sp"/> <!-- Show sniff codes and progress -->
    <arg name="parallel" value="8"/> <!-- 병렬 처리로 속도 향상 -->

    <!-- WordPress 코딩 표준 -->
    <rule ref="WordPress">
        <!-- 파일 주석 요구사항 완화 -->
        <exclude name="Squiz.Commenting.FileComment.Missing"/>
        <exclude name="Squiz.Commenting.FileComment.MissingPackageTag"/>

        <!-- 변수명 제약 완화 (PSR-2 스타일 허용) -->
        <exclude name="WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase"/>

        <!-- 배열 선언 스타일 완화 -->
        <exclude name="WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound"/>
    </rule>

    <!-- WooCommerce 표준 추가 -->
    <rule ref="WooCommerce-Core"/>

    <!-- WordPress VIP 표준 (선택적) -->
    <!-- <rule ref="WordPress-VIP-Go"/> -->

    <!-- PHP 호환성 검사 (PHP 7.4+) -->
    <config name="testVersion" value="7.4-"/>
    <rule ref="PHPCompatibilityWP"/>

    <!-- 텍스트 도메인 검사 -->
    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="my-woocommerce-plugin"/>
            </property>
        </properties>
    </rule>

    <!-- 네임스페이스 및 클래스명 검사 -->
    <rule ref="WordPress.NamingConventions.PrefixAllGlobals">
        <properties>
            <property name="prefixes" type="array">
                <element value="my_wc"/>
                <element value="MY_WC"/>
                <element value="YourVendor\MyWooCommercePlugin"/>
            </property>
        </properties>
    </rule>

    <!-- 보안 검사 강화 -->
    <rule ref="WordPress.Security"/>
    <rule ref="WordPress.DB.PreparedSQL"/>
    <rule ref="WordPress.WP.PreparedSQL"/>

    <!-- 최소 지원 WP/PHP 버전 -->
    <config name="minimum_supported_wp_version" value="6.4"/>
</ruleset>
```

### 2. phpstan.neon

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/phpstan.neon`

```neon
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon

parameters:
    level: 8

    # 분석할 경로
    paths:
        - includes/
        - my-woocommerce-plugin.php

    # 제외할 경로
    excludePaths:
        - vendor/
        - node_modules/
        - tests/
        - assets/

    # WordPress 환경 설정
    bootstrapFiles:
        - tests/bootstrap-phpstan.php

    # WordPress 상수 정의
    stubFiles:
        - phpstan/wordpress-stubs.php

    # 무시할 에러 패턴 (신중하게 사용)
    ignoreErrors:
        # WordPress 전역 변수
        - '#Undefined variable: \$wpdb#'
        - '#Variable \$post might not be defined#'

        # WooCommerce 동적 속성 (필요시)
        # - '#Access to an undefined property WC_Product::\$.*#'

    # 타입 검사 엄격도
    checkMissingIterableValueType: false
    checkGenericClassInNonGenericObjectType: false

    # 성능 최적화
    tmpDir: var/phpstan
    parallel:
        maximumNumberOfProcesses: 4
        processTimeout: 300.0
```

### 3. phpstan/wordpress-stubs.php

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/phpstan/wordpress-stubs.php`

```php
<?php
/**
 * PHPStan WordPress 상수 스텁
 *
 * @package MyWooCommercePlugin
 */

// WordPress 상수
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', '/var/www/html/' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
    define( 'WP_DEBUG', true );
}

// WooCommerce 상수
if ( ! defined( 'WC_ABSPATH' ) ) {
    define( 'WC_ABSPATH', ABSPATH . 'wp-content/plugins/woocommerce/' );
}

// 플러그인 상수
if ( ! defined( 'MY_WC_PLUGIN_FILE' ) ) {
    define( 'MY_WC_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'MY_WC_PLUGIN_DIR' ) ) {
    define( 'MY_WC_PLUGIN_DIR', __DIR__ );
}

if ( ! defined( 'MY_WC_PLUGIN_VERSION' ) ) {
    define( 'MY_WC_PLUGIN_VERSION', '1.0.0' );
}
```

### 4. tests/bootstrap-phpstan.php

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/tests/bootstrap-phpstan.php`

```php
<?php
/**
 * PHPStan Bootstrap
 *
 * @package MyWooCommercePlugin
 */

// Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

// WordPress stubs for PHPStan
require_once __DIR__ . '/../phpstan/wordpress-stubs.php';

// 전역 변수 초기화
global $wpdb, $post, $wp_query;

$wpdb     = new stdClass();
$post     = new stdClass();
$wp_query = new stdClass();
```

---

## TypeScript 설정

### 1. tsconfig.json

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/tsconfig.json`

```json
{
  "compilerOptions": {
    "target": "ES2020",
    "lib": ["ES2020", "DOM", "DOM.Iterable"],
    "module": "ESNext",
    "moduleResolution": "node",
    "jsx": "react",
    "esModuleInterop": true,
    "allowSyntheticDefaultImports": true,
    "strict": true,
    "skipLibCheck": true,
    "forceConsistentCasingInFileNames": true,
    "resolveJsonModule": true,
    "declaration": true,
    "declarationMap": true,
    "sourceMap": true,
    "outDir": "./assets/dist",
    "baseUrl": "./",
    "paths": {
      "@/*": ["assets/src/*"],
      "@components/*": ["assets/src/components/*"],
      "@utils/*": ["assets/src/utils/*"],
      "@hooks/*": ["assets/src/hooks/*"],
      "@types/*": ["assets/src/types/*"]
    },
    "typeRoots": ["./node_modules/@types", "./assets/src/types"],
    "types": [
      "jest",
      "node",
      "wordpress__block-editor",
      "wordpress__blocks",
      "wordpress__components",
      "wordpress__data",
      "wordpress__editor"
    ]
  },
  "include": [
    "assets/src/**/*"
  ],
  "exclude": [
    "node_modules",
    "vendor",
    "assets/dist",
    "**/*.spec.ts",
    "**/*.test.ts"
  ]
}
```

### 2. WordPress 전역 타입 정의

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/assets/src/types/wordpress.d.ts`

```typescript
/**
 * WordPress 전역 객체 타입 정의
 */

// wp 전역 객체 확장
declare global {
  interface Window {
    wp: typeof import('@wordpress/element') & {
      data: typeof import('@wordpress/data');
      apiFetch: typeof import('@wordpress/api-fetch');
      i18n: typeof import('@wordpress/i18n');
      components: typeof import('@wordpress/components');
      element: typeof import('@wordpress/element');
    };

    // 플러그인 설정 객체
    myWcPluginSettings?: {
      apiUrl: string;
      nonce: string;
      currentUserId: number;
      isAdmin: boolean;
    };
  }
}

export {};
```

---

## 코드 포맷팅 설정

### 1. .prettierrc

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/.prettierrc`

```json
{
  "arrowParens": "always",
  "bracketSpacing": true,
  "endOfLine": "lf",
  "htmlWhitespaceSensitivity": "css",
  "jsxBracketSameLine": false,
  "jsxSingleQuote": false,
  "printWidth": 100,
  "proseWrap": "preserve",
  "quoteProps": "as-needed",
  "semi": true,
  "singleQuote": true,
  "tabWidth": 2,
  "trailingComma": "es5",
  "useTabs": false,
  "overrides": [
    {
      "files": "*.php",
      "options": {
        "parser": "php",
        "phpVersion": "7.4",
        "printWidth": 120,
        "tabWidth": 4,
        "useTabs": true
      }
    }
  ]
}
```

### 2. .prettierignore

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/.prettierignore`

```
# Dependencies
vendor/
node_modules/

# Build outputs
assets/dist/
build/
coverage/

# WordPress core files
wp-admin/
wp-includes/
wp-content/uploads/

# Logs
*.log

# OS files
.DS_Store
Thumbs.db
```

### 3. .eslintrc.js

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/.eslintrc.js`

```javascript
module.exports = {
  extends: [
    'plugin:@wordpress/eslint-plugin/recommended',
    'plugin:prettier/recommended',
  ],
  parser: '@typescript-eslint/parser',
  parserOptions: {
    ecmaVersion: 2020,
    sourceType: 'module',
    ecmaFeatures: {
      jsx: true,
    },
  },
  settings: {
    react: {
      version: 'detect',
    },
  },
  rules: {
    // WordPress 규칙 커스터마이징
    '@wordpress/no-unsafe-wp-apis': 'warn',
    '@wordpress/dependency-group': 'error',

    // Prettier 충돌 방지
    'prettier/prettier': 'error',

    // TypeScript 규칙
    'no-unused-vars': 'off',
    '@typescript-eslint/no-unused-vars': ['error', { argsIgnorePattern: '^_' }],

    // React 규칙
    'react/prop-types': 'off', // TypeScript 사용 시 불필요
    'react/react-in-jsx-scope': 'off', // React 17+ 자동 import
  },
  overrides: [
    {
      files: ['*.ts', '*.tsx'],
      rules: {
        '@typescript-eslint/explicit-module-boundary-types': 'off',
      },
    },
  ],
};
```

---

## Git Hooks 설정

### 1. Husky 설정

**설치 후 자동 생성**: `.husky/pre-commit`

```bash
#!/usr/bin/env sh
. "$(dirname -- "$0")/_/husky.sh"

pnpm lint-staged
```

### 2. .gitignore 업데이트

**파일 경로**: `/home/ubuntu/WooCommerce/my-woocommerce-plugin/.gitignore`

```gitignore
# Dependencies
/vendor/
/node_modules/

# Build outputs
/assets/dist/
/build/
/coverage/
/var/

# Logs
*.log
npm-debug.log*
yarn-debug.log*
yarn-error.log*
pnpm-debug.log*

# Environment variables
.env
.env.local
.env.production

# IDE
.vscode/
.idea/
*.swp
*.swo
*~

# OS
.DS_Store
Thumbs.db

# Testing
phpunit.xml
.phpunit.result.cache

# Temporary files
*.tmp
*.bak
*.cache
```

---

## 설치 및 검증

### 단계 1: Composer 설치

```bash
cd /home/ubuntu/WooCommerce/my-woocommerce-plugin

# Composer 의존성 설치
composer install

# 설치 검증
composer validate
composer diagnose

# Autoload 덤프 재생성
composer dump-autoload -o
```

**예상 출력**:

```
Loading composer repositories with package information
Updating dependencies
Lock file operations: 50+ installs, 0 updates, 0 removals
  - Installing phpunit/phpunit (9.6.x)
  - Installing phpstan/phpstan (1.10.x)
  - Installing squizlabs/php_codesniffer (3.7.x)
  ...
Generating optimized autoload files
```

### 단계 2: pnpm 설치

```bash
# Node.js 버전 확인
node -v  # v20.10.0 이상 필요

# pnpm 설치 (미설치 시)
npm install -g pnpm

# 의존성 설치
pnpm install

# 설치 검증
pnpm list
```

**예상 출력**:

```
 WARN  deprecated packages found:
 ...
Progress: resolved 1000+, reused 950, downloaded 50, added 1000
Done in 30s
```

### 단계 3: Husky 초기화

```bash
# Git hooks 설치
pnpm prepare

# 확인
ls -la .husky/
```

### 단계 4: 품질 도구 검증

```bash
# PHPCS 표준 확인
vendor/bin/phpcs -i
# 출력: WordPress, WordPress-Core, WordPress-Docs, WooCommerce-Core, PHPCompatibilityWP

# PHPStan 버전 확인
vendor/bin/phpstan --version

# ESLint 설정 검증
pnpm eslint --print-config assets/src/index.tsx
```

---

## 워크플로우

### 개발 모드 시작

```bash
# 프론트엔드 개발 서버 (Hot Module Replacement)
pnpm start

# 브라우저에서 확인
# http://localhost:3000 (또는 WordPress 사이트 URL)
```

**start 명령어는 다음을 수행**:

- TypeScript → JavaScript 컴파일
- SCSS → CSS 컴파일
- 파일 변경 감지 및 자동 재빌드
- 소스맵 생성 (디버깅용)

### 프로덕션 빌드

```bash
# 최적화된 빌드 생성
pnpm run build:production

# 생성된 파일 확인
ls -lh assets/dist/
```

**빌드 결과**:

```
assets/dist/
├── admin.js          # 압축된 JS (200KB → 80KB)
├── admin.js.map      # 소스맵
├── admin.css         # 압축된 CSS
└── admin.asset.php   # 의존성 정보
```

### 코드 품질 검사

```bash
# PHP 코딩 표준 검사
composer phpcs

# PHP 정적 분석
composer phpstan

# JavaScript Linting
pnpm lint:js

# CSS Linting
pnpm lint:css

# 전체 검사 (CI/CD에서 사용)
composer check-all && pnpm lint:js && pnpm lint:css
```

### 자동 수정

```bash
# PHP 코드 자동 수정
composer phpcbf

# JavaScript 코드 자동 포맷팅
pnpm format
```

### 테스트 실행

```bash
# PHP 단위 테스트
composer test

# JavaScript 단위 테스트
pnpm test:unit

# 코드 커버리지 생성
composer test:coverage  # PHP
pnpm test:coverage      # JavaScript
```

### Git 커밋 워크플로우

```bash
# 파일 수정
vim includes/MyClass.php
vim assets/src/components/MyComponent.tsx

# Git add (자동으로 pre-commit hook 실행됨)
git add .

# Pre-commit hook이 실행되어:
# 1. 변경된 PHP 파일에 PHPCBF 실행
# 2. 변경된 JS/TS 파일에 ESLint --fix 실행
# 3. 변경된 CSS 파일에 Stylelint --fix 실행

git commit -m "feat: Add new product filter component"
```

---

## 플러그인 배포 준비

### ZIP 파일 생성

```bash
# WordPress.org 배포용 ZIP 생성
pnpm run plugin-zip

# 생성된 파일
ls -lh my-woocommerce-plugin.zip
```

**포함되는 파일**:

- `includes/` - PHP 소스
- `assets/dist/` - 빌드된 JS/CSS
- `languages/` - 번역 파일
- `README.txt` - WordPress.org 설명
- `my-woocommerce-plugin.php` - 메인 파일

**제외되는 파일**:

- `vendor/` - Composer 패키지
- `node_modules/` - npm 패키지
- `assets/src/` - 소스 파일
- `.git/` - Git 메타데이터
- `tests/` - 테스트 코드

---

## CI/CD 통합 (GitHub Actions)

**파일 경로**: `.github/workflows/quality-checks.yml`

```yaml
name: Quality Checks

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  php-quality:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '7.4'
          tools: composer:v2

      - name: Install Composer dependencies
        run: composer install --prefer-dist --no-progress

      - name: Run PHPCS
        run: composer phpcs

      - name: Run PHPStan
        run: composer phpstan

      - name: Run PHPUnit
        run: composer test

  js-quality:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Setup Node.js
        uses: actions/setup-node@v4
        with:
          node-version-file: '.nvmrc'

      - name: Setup pnpm
        uses: pnpm/action-setup@v2
        with:
          version: 8

      - name: Install dependencies
        run: pnpm install

      - name: Run ESLint
        run: pnpm lint:js

      - name: Run Stylelint
        run: pnpm lint:css

      - name: Run TypeScript type check
        run: pnpm tsc --noEmit

      - name: Run Jest tests
        run: pnpm test:coverage

      - name: Build
        run: pnpm build:production
```

---

## 트러블슈팅

### 문제 1: Composer가 너무 느림

**해결책**:

```bash
# Prestissimo 플러그인 설치 (병렬 다운로드)
composer global require hirak/prestissimo

# 또는 Composer 2.x 사용 (기본적으로 빠름)
composer self-update
```

### 문제 2: PHPCS가 WordPress 표준을 인식하지 못함

**원인**: dealerdirect/phpcodesniffer-composer-installer가 제대로 실행되지 않음

**해결책**:

```bash
# 수동으로 표준 등록
vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs,vendor/phpcompatibility/phpcompatibility-wp

# 확인
vendor/bin/phpcs -i
```

### 문제 3: PHPStan 메모리 부족

**해결책**:

```bash
# 메모리 제한 증가
php -d memory_limit=2G vendor/bin/phpstan analyse

# 또는 composer.json 스크립트에 추가 (이미 포함됨)
"phpstan": "@php vendor/bin/phpstan analyse --memory-limit=2G"
```

### 문제 4: pnpm 설치 실패 (peer dependencies)

**해결책**:

```bash
# 엄격한 peer 의존성 무시
pnpm install --no-strict-peer-dependencies

# 또는 .npmrc 설정
echo "strict-peer-dependencies=false" > .npmrc
```

### 문제 5: TypeScript 컴파일 에러 (WordPress 타입)

**원인**: @types/wordpress__* 패키지 누락

**해결책**:

```bash
# 필요한 타입 패키지 설치
pnpm add -D @types/wordpress__components @types/wordpress__data @types/wordpress__element

# tsconfig.json에 types 추가 (이미 포함됨)
```

### 문제 6: Husky hooks가 실행되지 않음

**해결책**:

```bash
# Husky 재설치
pnpm remove husky
pnpm add -D husky
pnpm prepare

# Git hooks 권한 확인
chmod +x .husky/pre-commit
```

### 문제 7: WordPress 환경에서 Composer autoload 충돌

**원인**: 다른 플러그인과 Composer 버전 충돌

**해결책**:

```php
// my-woocommerce-plugin.php

// Mozart로 의존성 네임스페이스 분리 (고급)
// composer.json에 추가:
{
  "require-dev": {
    "coenjacobs/mozart": "^0.7"
  },
  "extra": {
    "mozart": {
      "dep_namespace": "YourVendor\\MyWooCommercePlugin\\Vendor\\",
      "dep_directory": "/vendor-prefixed/",
      "classmap_directory": "/classes/",
      "classmap_prefix": "YourVendor_MyWooCommercePlugin_"
    }
  }
}
```

---

## 체크리스트

**설치 완료 확인**:

- [ ] `composer install` 성공
- [ ] `pnpm install` 성공
- [ ] `vendor/bin/phpcs -i` WordPress 표준 표시
- [ ] `vendor/bin/phpstan --version` 정상 출력
- [ ] `pnpm lint:js` 실행 가능
- [ ] `pnpm start` 개발 서버 구동
- [ ] `pnpm build` 빌드 성공
- [ ] `.husky/pre-commit` 파일 존재 및 실행 권한
- [ ] `composer test` PHPUnit 실행
- [ ] `pnpm test:unit` Jest 실행

**품질 검사 통과**:

- [ ] `composer phpcs` 에러 없음 (또는 수정 완료)
- [ ] `composer phpstan` Level 8 통과
- [ ] `pnpm lint:js` 에러 없음
- [ ] `pnpm lint:css` 에러 없음
- [ ] 모든 테스트 통과 (PHP + JS)

**프로덕션 준비**:

- [ ] `.gitignore` 설정 완료
- [ ] `pnpm run plugin-zip` ZIP 생성 성공
- [ ] README.txt 작성 (WordPress.org용)
- [ ] 라이선스 파일 포함
- [ ] 버전 번호 일치 (composer.json, package.json, 메인 파일)

---

## 다음 단계

1. **PHPUnit 테스트 작성**: `tests/` 디렉토리에 단위 테스트 추가
2. **Jest 테스트 작성**: `assets/src/**/*.test.tsx` React 컴포넌트 테스트
3. **CI/CD 파이프라인 구축**: GitHub Actions 또는 GitLab CI
4. **문서 자동 생성**: phpDocumentor, JSDoc
5. **성능 모니터링**: Query Monitor, Xdebug Profiler

---

## 참고 자료

- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WooCommerce Development Guide](https://github.com/woocommerce/woocommerce/wiki)
- [@wordpress/scripts Documentation](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-scripts/)
- [PHPStan WordPress Extension](https://github.com/szepeviktor/phpstan-wordpress)
- [TypeScript Handbook](https://www.typescriptlang.org/docs/)
- [pnpm Documentation](https://pnpm.io/)

---

**작성자**: Claude Code Agent
**최종 수정**: 2025-11-11
**버전**: 1.0.0

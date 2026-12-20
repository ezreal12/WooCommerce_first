# WooCommerce_first

WordPress/WooCommerce 플러그인(`my-woocommerce-plugin`) 개발 작업 공간입니다. 플러그인 스캐폴드, Docker 기반 로컬 개발 환경, 개발 문서와 VS Code/XDebug 설정 스크립트를 함께 담고 있습니다.

Last updated: 2026-12-20

## 주요 내용

- **`my-woocommerce-plugin/`**: "My WooCommerce Plugin" v1.0.0 플러그인 소스
  - PHP 클래스: `includes/`(`Core`, `Loader`, `Activator`, `Deactivator`, `I18n`, `Logger`), `admin/class-admin.php`, `public/class-public.php` (`MyWooCommercePlugin` 네임스페이스)
  - 플러그인 로드 시 PHP 7.4 이상 검사, HPOS(`custom_order_tables`) 호환 선언, 플러그인 목록의 설정/문서/지원 링크 등록
  - `@wordpress/scripts` 기반 JS/TS 빌드·린트 설정(`package.json`), Composer 품질 도구 설정(`composer.json`)
  - WordPress.org 형식의 `readme.txt`
- **`docker-compose.yml`**: WordPress, MySQL 8.0, phpMyAdmin 로컬 개발 스택
- **`docs/`**: Phase 1(개발 환경·IDE·디버깅) / Phase 2(플러그인 구조·의존성·메인 파일) 작업 문서
- **루트 문서**: `PROJECT_SUMMARY.md`, `DEVELOPMENT_ROADMAP.md`, `PHASE1_DEVELOPMENT_PROGRESS.md`, `PHASE2_DEVELOPMENT_PROGRESS.md`, `README_IDE_SETUP.md`, `SETUP_SUMMARY.md` 등 개발 기록
- **루트 스크립트**: `create-plugin-structure.sh`, `verify-plugin-structure.sh`, `install-vscode-extensions.sh`, `vscode-setup-check.sh`

## 사용법

### 1. 플러그인 의존성 설치 및 검증

```bash
cd my-woocommerce-plugin

# 자동 설치 스크립트 (PHP >= 7.4, Composer, Node.js >= 20, pnpm 확인 후 composer/pnpm 설치)
./install-dependencies.sh

# 설정 검증
./verify-setup.sh
```

수동 설치:

```bash
cd my-woocommerce-plugin
composer install
pnpm install
```

### 2. JavaScript/TypeScript 명령

`my-woocommerce-plugin/package.json`에 정의된 스크립트입니다.

```bash
cd my-woocommerce-plugin

pnpm start              # wp-scripts 개발 모드
pnpm build              # 빌드
pnpm build:production   # 프로덕션 빌드
pnpm lint:js            # ESLint
pnpm lint:css           # Stylelint
pnpm format             # wp-scripts format
pnpm test:unit          # Jest 단위 테스트
pnpm test:coverage      # 커버리지 포함 단위 테스트
pnpm plugin-zip         # 플러그인 ZIP 생성
```

### 3. PHP 품질 검사 명령

`my-woocommerce-plugin/composer.json`에 정의된 스크립트입니다.

```bash
cd my-woocommerce-plugin

composer phpcs      # WordPress/WooCommerce 코딩 표준 검사
composer phpcbf     # 코딩 표준 자동 수정
composer phpstan    # PHPStan 정적 분석 (level 8)
composer test       # PHPUnit 실행
composer lint       # phpcs + phpstan
composer check-all  # lint + test
```

### 4. Docker 개발 환경

`docker-compose.yml`은 다음 환경 변수를 참조합니다: `WORDPRESS_DB_PASSWORD`, `MYSQL_PASSWORD`, `MYSQL_ROOT_PASSWORD`, `PMA_PASSWORD`. 또한 루트의 `wp-config-custom.php`를 읽기 전용으로 마운트합니다(이 파일은 저장소에 포함되어 있지 않으므로 직접 준비해야 합니다).

```bash
docker-compose up -d     # WordPress(8000), MySQL(3306), phpMyAdmin(8080) 실행
docker-compose ps
docker-compose logs -f wordpress
docker-compose down
```

### 5. VS Code / XDebug

```bash
./install-vscode-extensions.sh   # VS Code 확장 일괄 설치
./vscode-setup-check.sh          # VS Code 설정 확인
```

XDebug 설정은 루트의 `xdebug.ini`에 있으며, 관련 안내는 `README_IDE_SETUP.md`, `docs/PHASE1_TASK_C_IDE_SETUP.md`, `docs/PHASE1_TASK_D_DEBUGGING_SETUP.md`에 있습니다.

### 6. 플러그인 구조 생성·검증 스크립트

```bash
./create-plugin-structure.sh   # 플러그인 기본 디렉터리/파일 생성
./verify-plugin-structure.sh   # 구조 검증
```

## 저장소 구조

```text
WooCommerce_first/
├── my-woocommerce-plugin/          # 플러그인 본체
│   ├── my-woocommerce-plugin.php   # 플러그인 메인 파일 (v1.0.0)
│   ├── includes/                   # PHP 핵심 클래스
│   ├── admin/                      # 관리자 영역 클래스 및 자산
│   ├── public/                     # 공개 영역 클래스 및 자산
│   ├── assets/src/                 # TypeScript 소스 (현재 types/wordpress.d.ts)
│   ├── assets/js/                  # admin-debug-example.js
│   ├── phpstan/                    # PHPStan 스텁
│   ├── tests/                      # bootstrap-phpstan.php
│   ├── .github/workflows/          # quality-checks.yml (PHP/JS 품질 검사 CI)
│   ├── composer.json / package.json / phpcs.xml / phpstan.neon / tsconfig.json
│   ├── install-dependencies.sh / verify-setup.sh
│   ├── readme.txt / README.md / QUICK_REFERENCE.md
│   └── uninstall.php
├── docs/                           # Phase 1·2 개발 문서
├── wp-content/                     # WordPress wp-content 마운트용 기본 파일
├── docker-compose.yml
├── xdebug.ini
├── create-plugin-structure.sh
├── verify-plugin-structure.sh
├── install-vscode-extensions.sh
├── vscode-setup-check.sh
├── PROJECT_SUMMARY.md
├── DEVELOPMENT_ROADMAP.md
├── README_IDE_SETUP.md
├── SETUP_SUMMARY.md
├── PHASE1_DEVELOPMENT_PROGRESS.md
├── PHASE2_DEVELOPMENT_PROGRESS.md
└── DEBUGGING_ENVIRONMENT_COMPLETE.md
```

루트에는 리서치/계획 문서(`WooCommerce_Plugin_Development_Final_Plan_2025.md`, `WooCommerce_Plugin_Sales_Distribution_Report_2025.md`, `woocommerce_plugin_development_ecosystem_2025.md`, `wordpress-plugin-boilerplate-woocommerce-research.md`)도 있습니다.

## 요구사항 및 주의사항

- **플러그인 요구사항**: PHP 7.4 이상, WordPress 6.0 이상, WooCommerce 7.0 이상 (`WC tested up to: 9.0`). 플러그인 헤더와 `composer.json`, `package.json` 기준 라이선스는 GPL-2.0-or-later입니다. 별도 `LICENSE` 파일은 저장소에 없습니다.
- **개발 도구 요구사항**: Composer 2.x, Node.js 20.x(`.nvmrc`: `20.10.0`), pnpm 8 이상 (`package.json`의 `engines`).
- **현재 저장소 상태**
  - `vendor/`, `node_modules/`, `assets/dist/`와 lockfile은 저장소에 커밋되어 있지 않습니다.
  - `tests/`에는 `bootstrap-phpstan.php`만 있습니다(별도 PHPUnit 테스트 클래스 없음).
  - `my-woocommerce-plugin.php`의 WooCommerce 활성화 검사 호출은 "temporarily disabled for demo purposes" 주석으로 비활성화되어 있습니다.
  - `docker-compose.yml`이 참조하는 `wp-config-custom.php`와 VS Code 설정 디렉터리(`.vscode/`)는 저장소에 포함되어 있지 않습니다.
  - 플러그인 헤더·`readme.txt`의 작성자/URL 등 일부 값은 `Your Name`, `https://example.com` 같은 플레이스홀더입니다.
- **문서**: `my-woocommerce-plugin/README.md`와 루트 문서 일부는 스캐폴드 초기 시점 기준의 설명을 포함하므로, 실제 파일과 다른 부분은 이 README와 실제 소스를 기준으로 확인하세요.

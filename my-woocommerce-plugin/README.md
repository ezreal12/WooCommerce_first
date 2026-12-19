# My WooCommerce Plugin

A professional WooCommerce plugin with modern development stack.

## 빠른 시작

### 1. 의존성 설치

```bash
# 자동 설치 스크립트 (권장)
./install-dependencies.sh

# 또는 수동 설치
composer install
pnpm install
```

### 2. 개발 서버 시작

```bash
pnpm start
```

### 3. 프로덕션 빌드

```bash
pnpm build:production
```

## 개발 환경 요구사항

- **PHP**: 7.4 이상
- **Node.js**: 20.x LTS 이상
- **Composer**: 2.x
- **pnpm**: 8.x 이상

## 사용 가능한 명령어

### PHP 명령어

```bash
composer test              # PHPUnit 테스트 실행
composer test:coverage     # 코드 커버리지 리포트 생성
composer phpstan           # PHPStan 정적 분석
composer phpcs             # 코딩 표준 검사
composer phpcbf            # 코딩 표준 자동 수정
composer lint              # PHPCS + PHPStan
composer check-all         # 모든 품질 검사
```

### JavaScript 명령어

```bash
pnpm start                 # 개발 서버 (Hot Reload)
pnpm build                 # 개발용 빌드
pnpm build:production      # 프로덕션 빌드 (최적화)
pnpm lint:js               # ESLint 검사
pnpm lint:css              # Stylelint 검사
pnpm format                # Prettier 포맷팅
pnpm test:unit             # Jest 테스트
pnpm test:coverage         # 코드 커버리지
pnpm plugin-zip            # 배포용 ZIP 생성
```

## 프로젝트 구조

```
my-woocommerce-plugin/
├── includes/                    # PHP 소스 코드
│   └── ...                      # PSR-4 Autoload
├── assets/
│   ├── src/                     # TypeScript/React 소스
│   │   ├── components/
│   │   ├── hooks/
│   │   ├── utils/
│   │   └── types/
│   └── dist/                    # 빌드 출력
├── tests/                       # PHP 테스트
├── phpstan/                     # PHPStan 설정
├── .github/workflows/           # CI/CD
├── composer.json                # PHP 의존성
├── package.json                 # JavaScript 의존성
├── phpcs.xml                    # PHP 코딩 표준
├── phpstan.neon                 # PHP 정적 분석
├── tsconfig.json                # TypeScript 설정
└── my-woocommerce-plugin.php    # 메인 플러그인 파일
```

## 코드 품질 표준

- **PHP**: WordPress Coding Standards + WooCommerce Core Standards
- **JavaScript**: WordPress ESLint 규칙 + Prettier
- **TypeScript**: Strict mode 활성화
- **정적 분석**: PHPStan Level 8
- **테스트 커버리지**: 목표 80% 이상

## Git Hooks

커밋 전 자동으로 다음 검사가 실행됩니다:

- PHP 파일: PHPCBF 자동 수정
- JavaScript/TypeScript: ESLint + Prettier
- CSS/SCSS: Stylelint + Prettier

## 배포

```bash
# WordPress.org 배포용 ZIP 생성
pnpm run plugin-zip

# 생성된 파일: my-woocommerce-plugin.zip
```

## 라이선스

GPL-2.0-or-later

## 문서

상세한 설정 가이드는 [docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md](../docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md) 참조

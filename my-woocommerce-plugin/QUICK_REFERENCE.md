# 빠른 참조 가이드

## 설치 (처음 한 번만)

```bash
# 자동 설치
./install-dependencies.sh

# 설정 검증
./verify-setup.sh
```

## 일상 개발 워크플로우

### 1. 개발 시작

```bash
# 개발 서버 시작 (Hot Reload)
pnpm start
```

### 2. 코드 작성

- **PHP**: `includes/` 디렉토리
- **JavaScript/TypeScript**: `assets/src/` 디렉토리
- **스타일**: `assets/src/**/*.scss`

### 3. 커밋 전 검사

```bash
# PHP 검사
composer phpcs           # 코딩 표준
composer phpstan         # 정적 분석
composer test            # 단위 테스트

# JavaScript 검사
pnpm lint:js             # ESLint
pnpm lint:css            # Stylelint

# 자동 수정
composer phpcbf          # PHP 자동 수정
pnpm format              # JS/CSS 포맷팅
```

### 4. Git 커밋

```bash
git add .
git commit -m "feat: Add new feature"
# 자동으로 pre-commit hook 실행됨
```

### 5. 프로덕션 빌드

```bash
pnpm build:production
```

## 자주 사용하는 명령어

### PHP

| 명령어 | 설명 |
|--------|------|
| `composer phpcs` | 코딩 표준 검사 |
| `composer phpcbf` | 코딩 표준 자동 수정 |
| `composer phpstan` | 정적 분석 (타입 체크) |
| `composer test` | PHPUnit 테스트 |
| `composer check-all` | 모든 검사 실행 |

### JavaScript

| 명령어 | 설명 |
|--------|------|
| `pnpm start` | 개발 서버 (Hot Reload) |
| `pnpm build` | 개발용 빌드 |
| `pnpm build:production` | 프로덕션 빌드 |
| `pnpm lint:js` | ESLint 검사 |
| `pnpm lint:css` | Stylelint 검사 |
| `pnpm format` | Prettier 포맷팅 |
| `pnpm test:unit` | Jest 테스트 |
| `pnpm plugin-zip` | 배포용 ZIP 생성 |

## 트러블슈팅

### Composer 느림

```bash
composer install --prefer-dist --optimize-autoloader
```

### PHPCS 표준 인식 안됨

```bash
vendor/bin/phpcs -i
vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs
```

### pnpm 설치 실패

```bash
pnpm install --no-strict-peer-dependencies
```

### Git hooks 작동 안함

```bash
pnpm prepare
chmod +x .husky/pre-commit
```

### 빌드 캐시 문제

```bash
rm -rf assets/dist node_modules/.cache
pnpm build
```

## 파일 위치 빠른 찾기

| 항목 | 위치 |
|------|------|
| PHP 클래스 | `includes/*.php` |
| React 컴포넌트 | `assets/src/components/*.tsx` |
| TypeScript 타입 | `assets/src/types/*.d.ts` |
| 스타일 | `assets/src/**/*.scss` |
| 테스트 | `tests/*.php`, `assets/src/**/*.test.tsx` |
| 빌드 출력 | `assets/dist/` |
| 설정 파일 | 프로젝트 루트 (`composer.json`, `package.json` 등) |

## 코드 스니펫

### PHP 클래스 템플릿

```php
<?php
namespace YourVendor\MyWooCommercePlugin;

class MyClass {
    public function __construct() {
        // ...
    }
}
```

### React 컴포넌트 템플릿

```typescript
import { FC } from 'react';

interface MyComponentProps {
  title: string;
}

export const MyComponent: FC<MyComponentProps> = ({ title }) => {
  return <div>{title}</div>;
};
```

## 배포 체크리스트

- [ ] `composer check-all` 통과
- [ ] `pnpm lint:js` 통과
- [ ] `pnpm test:unit` 통과
- [ ] 버전 번호 업데이트 (composer.json, package.json, 메인 파일)
- [ ] `pnpm build:production` 실행
- [ ] `pnpm plugin-zip` ZIP 생성
- [ ] README.txt 업데이트
- [ ] CHANGELOG.md 업데이트

## 도움말

- **전체 가이드**: [docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md](../docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md)
- **메인 파일 가이드**: [docs/PHASE2_TASK_D_MAIN_FILES.md](../docs/PHASE2_TASK_D_MAIN_FILES.md)
- **WordPress 코딩 표준**: https://developer.wordpress.org/coding-standards/
- **WooCommerce 개발 문서**: https://github.com/woocommerce/woocommerce/wiki
- **@wordpress/scripts**: https://developer.wordpress.org/block-editor/reference-guides/packages/packages-scripts/

---

## 📁 메인 파일 구조

### my-woocommerce-plugin.php
메인 플러그인 파일 (WordPress 플러그인 헤더, WooCommerce 메타데이터, 초기화)

### uninstall.php
플러그인 제거 스크립트 (데이터 완전 삭제)

### readme.txt
WordPress.org 표준 플러그인 설명

### includes/
- **class-core.php**: 메인 클래스 (싱글톤)
- **class-loader.php**: Hook 관리자
- **class-i18n.php**: 국제화
- **class-activator.php**: 활성화 처리
- **class-deactivator.php**: 비활성화 처리

### admin/
- **class-admin.php**: 관리자 영역 기능
- **css/admin.css**: 관리자 스타일
- **js/admin.js**: 관리자 스크립트

### public/
- **class-public.php**: 공개 영역 기능
- **css/public.css**: 공개 스타일
- **js/public.js**: 공개 스크립트

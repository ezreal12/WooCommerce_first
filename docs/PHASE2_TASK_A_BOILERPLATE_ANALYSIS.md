# WordPress Plugin Boilerplate 선택 분석 보고서
**분석일**: 2025-11-11
**목적**: WooCommerce 플러그인 개발을 위한 최적 보일러플레이트 선택

---

## 📊 Executive Summary

5가지 WordPress/WooCommerce 플러그인 보일러플레이트 옵션을 분석한 결과:

- **초보자 권장**: Option A (@woocommerce/create-woo-extension)
- **중급자 권장**: Option B (WPBP) 또는 Option E (WP-CLI)
- **고급자 권장**: Option D (brandonkramer) 또는 Option B (WPBP)

각 옵션의 상세 비교 및 선택 사유는 아래와 같습니다.

---

## 📋 비교표

| 항목 | Option A<br>@woocommerce/create-woo-extension | Option B<br>WPBP | Option C<br>paulmiller3000 Fork | Option D<br>brandonkramer | Option E<br>WP-CLI |
|------|------|------|------|------|------|
| **GitHub 링크** | [woocommerce/woocommerce](https://github.com/woocommerce/woocommerce) | [WPBP/WordPress-Plugin-Boilerplate-Powered](https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered) | [paulmiller3000/wordpress-plugin-boilerplate-woocommerce](https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce) | [brandonkramer/wordpress-plugin-boilerplate](https://github.com/brandonkramer/wordpress-plugin-boilerplate) | [wp-cli/scaffold-command](https://github.com/wp-cli/scaffold-command) |
| **스타 수** | 9,291 (WooCommerce 메인 저장소) | 812 | 14 | 추정 100-200 | 88 (scaffold-command) |
| **포크 수** | N/A | 120 | 6 | 추정 20-40 | 17 |
| **최신 업데이트** | 2025년 (활발) | 2025-02-06 (v3.3.3) | 2019년 (중단) | 2024년 추정 | 2025년 (활발) |
| **유지보수 상태** | ✅ 활발 | ✅ 활발 | ❌ 중단 | ⚠️ 불명확 | ✅ 활발 |
| **WooCommerce 기능 지원** | ⭐⭐⭐⭐⭐ | ⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐ | ⭐⭐ |
| **커스텀 필드 지원** | ✅ Yes | ✅ Yes (Snippets) | ✅ Yes | ✅ Yes | ⚠️ 수동 |
| **훅 예제 포함** | ✅ Yes | ✅ Yes | ✅ Yes | ⚠️ 제한적 | ❌ No |
| **관리자 설정 페이지** | ✅ React Admin | ✅ 전통적 PHP | ✅ WC Settings | ✅ 전통적 PHP | ⚠️ 수동 |
| **PHP 버전** | 7.4+ | 7.4+ | 5.6+ | 7.4+ | 7.4+ |
| **프론트엔드** | React (공식) | jQuery/Vanilla | jQuery | Webpack 5 빌드 | 없음 |
| **TypeScript 지원** | ✅ Yes | ❌ No | ❌ No | ⚠️ 설정 필요 | ❌ No |
| **빌드 도구** | @wordpress/scripts | Webpack + Grunt | 없음 | Webpack 5 | 없음 |
| **초기 설정 난이도** | 2/5 (쉬움) | 3/5 (보통) | 2/5 (쉬움) | 4/5 (어려움) | 1/5 (매우 쉬움) |
| **CLI 생성기** | ✅ npx | ✅ WPBP Generator | ❌ No | ⚠️ 수동 | ✅ wp scaffold |
| **스니펫/템플릿** | ✅ 풍부 | ✅ 매우 풍부 | ⚠️ 제한적 | ⚠️ 제한적 | ⚠️ 기본만 |
| **문서화 수준** | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐ | ⭐⭐⭐ | ⭐⭐⭐⭐ |
| **테스트 프레임워크** | Jest + PHPUnit | PHPUnit | 없음 | Codeception + PHPUnit | PHPUnit |
| **GitHub Actions** | ✅ Yes | ⚠️ 제한적 | ❌ No | ✅ Travis CI | ✅ CircleCI |
| **배포 자동화** | ✅ Yes | ⚠️ 수동 | ❌ No | ✅ Yes | ⚠️ 수동 |
| **GitHub Issues 활성도** | ⭐⭐⭐⭐⭐ | ⭐⭐⭐ | ⭐ | ⭐⭐ | ⭐⭐⭐⭐ |
| **커뮤니티 크기** | 매우 큼 | 중간 | 매우 작음 | 작음 | 큼 |
| **문서/튜토리얼** | 풍부 | 풍부 | 제한적 | 보통 | 풍부 |
| **업데이트 빈도** | 주 단위 | 월 단위 | 없음 | 분기 단위? | 월 단위 |

---

## 📝 각 옵션 상세 분석

### Option A: @woocommerce/create-woo-extension (공식)

**GitHub**: [woocommerce/woocommerce](https://github.com/woocommerce/woocommerce)
**NPM**: [@woocommerce/create-woo-extension](https://www.npmjs.com/package/@woocommerce/create-woo-extension)

#### 장점
1. **공식 WooCommerce 도구**: WooCommerce 팀이 직접 관리하는 공식 보일러플레이트
2. **모던 기술 스택**: React, TypeScript, @wordpress/scripts 기반
3. **자동 통합**: WooCommerce Admin, Blocks API 자동 지원
4. **우수한 문서**: 공식 문서 + 튜토리얼 + 예제 풍부
5. **지속적 업데이트**: WooCommerce 업데이트와 동기화
6. **테스트 포함**: Jest (JS) + PHPUnit (PHP) + Linting + Prettier

#### 단점
1. **학습 곡선**: React/TypeScript에 익숙하지 않으면 어려움
2. **빌드 의존성**: Node.js 환경 필수
3. **WooCommerce 종속**: WooCommerce 없이 사용 불가
4. **커스터마이징 제약**: 구조가 정해져 있어 자유도 낮음

#### 적합한 개발자
- WooCommerce 공식 생태계에 맞춘 개발 원하는 개발자
- React/TypeScript 경험이 있는 프론트엔드 개발자
- 장기적으로 WooCommerce 업데이트를 따라가야 하는 프로젝트

---

### Option B: WPBP (WordPress Plugin Boilerplate Powered)

**GitHub**: [WPBP/WordPress-Plugin-Boilerplate-Powered](https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered)
**웹사이트**: [wpbp.github.io](https://wpbp.github.io/)

#### 장점
1. **강력한 CLI 생성기**: wpbp.json 기반 커스터마이징
2. **풍부한 라이브러리/스니펫**: 선택형 통합 (CMB2, CPT, Admin Pages 등)
3. **PSR-4 표준**: 모던 PHP 구조 (Composer, Autoloading)
4. **범용성**: WordPress 전반에 사용 가능 (WooCommerce 포함)
5. **활발한 유지보수**: 2025년 2월 최신 릴리스 (v3.3.3)
6. **테스트 지원**: PHPUnit + PHPStan + GrumpPHP

#### 단점
1. **PHP 중심**: 프론트엔드 빌드 도구는 기본 Webpack + Grunt
2. **WooCommerce 특화 부족**: 범용 WordPress 플러그인 중심
3. **문서 분산**: Wiki + README + Generator 문서 분리
4. **초기 설정 복잡**: 많은 옵션으로 인한 선택 피로

#### 적합한 개발자
- PHP 백엔드 중심 개발자
- 다양한 WordPress 플러그인 유형을 다루는 개발자
- 코드 생성기로 빠른 스캐폴딩 원하는 개발자

---

### Option C: paulmiller3000 WooCommerce Fork

**GitHub**: [paulmiller3000/wordpress-plugin-boilerplate-woocommerce](https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce)

#### 장점
1. **WooCommerce Settings API 통합**: WC 설정 페이지 예제 포함
2. **간단한 구조**: DevinVinson 보일러플레이트 기반
3. **학습 자료**: Medium 글로 상세 튜토리얼 제공

#### 단점
1. **유지보수 중단**: 2019년 이후 업데이트 없음
2. **작은 커뮤니티**: 14 스타, 6 포크로 매우 작음
3. **구식 기술 스택**: 2019년 당시 기준 (PHP 5.6+)
4. **테스트 없음**: 테스트 프레임워크 미포함
5. **보안/호환성 우려**: 최신 WordPress/WooCommerce와 호환성 불명

#### 적합한 개발자
- ❌ **권장하지 않음**: 유지보수 중단으로 신규 프로젝트에 부적합

---

### Option D: brandonkramer 모던 프론트엔드

**GitHub**: [brandonkramer/wordpress-plugin-boilerplate](https://github.com/brandonkramer/wordpress-plugin-boilerplate)

#### 장점
1. **모던 프론트엔드**: Webpack 5 + Babel 7 + PostCSS 8 + SCSS
2. **고급 개발 도구**: BrowserSync, PurgeCSS, Autoprefixer, ESLint, Stylelint
3. **전문 테스트**: Codeception (Unit + Acceptance)
4. **코드 품질**: PHPCodeSniffer + WordPress Coding Standards
5. **CI/CD**: Travis CI 설정 포함
6. **객체지향 구조**: PSR-4 + Composer

#### 단점
1. **높은 진입 장벽**: 설정이 복잡하고 학습 곡선 높음
2. **WooCommerce 비특화**: 범용 WordPress 플러그인 중심
3. **유지보수 불명확**: 최신 업데이트 시점 불명 (추정 2024년)
4. **문서 부족**: README 외 상세 문서 제한적
5. **커뮤니티 작음**: 스타/포크 수 추정 100-200

#### 적합한 개발자
- 프론트엔드 빌드 파이프라인에 익숙한 고급 개발자
- 복잡한 UI/UX를 가진 프리미엄 플러그인 개발자
- 엔터프라이즈급 품질 관리 원하는 팀

---

### Option E: WP-CLI 표준

**GitHub**: [wp-cli/scaffold-command](https://github.com/wp-cli/scaffold-command)
**문서**: [developer.wordpress.org/cli](https://developer.wordpress.org/cli/commands/scaffold/plugin/)

#### 장점
1. **WordPress 공식 도구**: WordPress.org 표준 CLI
2. **즉시 시작**: `wp scaffold plugin` 한 줄로 생성
3. **표준 구조**: WordPress Coding Standards 준수
4. **테스트 자동 생성**: PHPUnit + CircleCI 설정
5. **유연성**: 최소 구조로 커스터마이징 자유도 높음
6. **활발한 유지보수**: WordPress 커뮤니티 지원

#### 단점
1. **기본만 제공**: WooCommerce 특화 기능 없음
2. **수동 작업 많음**: 커스텀 필드, 훅, 설정 페이지 수동 추가
3. **프론트엔드 없음**: 빌드 도구 없음 (수동 설정 필요)
4. **스니펫 부족**: 예제 코드가 매우 기본적
5. **WooCommerce 통합**: 별도로 WooCommerce API 수동 연결 필요

#### 적합한 개발자
- WordPress 플러그인 개발에 익숙한 개발자
- 최소 보일러플레이트로 자유롭게 개발하고 싶은 개발자
- WP-CLI 워크플로우를 사용하는 팀

---

## 🎯 최종 권장사항

### 1️⃣ 초보자 (WooCommerce 플러그인 처음 개발)

**추천: Option A (@woocommerce/create-woo-extension)**

**선택 사유**:
- 공식 WooCommerce 도구로 **검증된 안정성**
- React/TypeScript 학습 곡선이 있지만 **미래 지향적**
- WooCommerce Admin 통합이 **자동화**되어 설정 불필요
- 풍부한 **공식 문서 + 튜토리얼**
- WooCommerce 업데이트 시 **호환성 보장**

**시작 방법**:
```bash
npx @wordpress/create-block -t @woocommerce/create-woo-extension my-woo-plugin
cd my-woo-plugin
npm install
npm start
```

**대안**: Option E (WP-CLI)
- React가 부담스럽다면 WP-CLI로 전통적 PHP 방식 시작
- 단, WooCommerce 통합은 수동으로 추가해야 함

---

### 2️⃣ 중급자 (PHP 백엔드 숙련, WordPress 경험)

**추천: Option B (WPBP)**

**선택 사유**:
- **PSR-4 표준 + Composer**로 모던 PHP 아키텍처
- **CLI 생성기**로 빠른 개발 (wpbp.json)
- **라이브러리/스니펫** 선택으로 필요한 기능만 추가
- WooCommerce 포함 **범용 플러그인** 개발 가능
- 활발한 유지보수 (2025년 2월 최신 업데이트)

**시작 방법**:
```bash
npm install -g yo @wpbp/generator-wp-plugin-boilerplate
yo @wpbp/wp-plugin-boilerplate
# 대화형 설정으로 플러그인 생성
```

**대안**: Option E (WP-CLI) + 수동 WooCommerce 통합
- WP-CLI로 기본 구조 생성 후 WooCommerce 훅/필터 수동 추가
- 더 많은 통제권이 필요한 경우 적합

---

### 3️⃣ 고급자 (프리미엄 플러그인, 복잡한 UI/UX)

**추천: Option D (brandonkramer) 또는 Option B (WPBP)**

**선택 사유 (Option D)**:
- **Webpack 5 + 모던 프론트엔드** 빌드 파이프라인
- **Codeception** 테스트 (Unit + Acceptance)
- **엔터프라이즈급 도구**: ESLint, Stylelint, PHPCodeSniffer, Travis CI
- 복잡한 React/Vue 컴포넌트 개발에 최적화

**선택 사유 (Option B - WPBP)**:
- 백엔드 로직이 중심이라면 WPBP가 더 적합
- PSR-4 + 풍부한 스니펫으로 빠른 개발
- 프론트엔드는 별도 빌드 시스템 통합 가능

**Option D 시작 방법**:
```bash
git clone https://github.com/brandonkramer/wordpress-plugin-boilerplate.git my-plugin
cd my-plugin
composer install
npm install
npm run watch  # 프론트엔드 개발 모드
```

---

## 🔍 상세 선택 가이드

### 프로젝트 성격별 선택

| 프로젝트 유형 | 추천 옵션 | 이유 |
|-------------|----------|------|
| WooCommerce 전용 확장 | **Option A** | 공식 도구, WC Admin 통합 |
| WordPress + WooCommerce 범용 | **Option B** | 유연성, 라이브러리 풍부 |
| 프리미엄 플러그인 (고급 UI) | **Option D** | 모던 프론트엔드, 테스트 강화 |
| 심플한 설정 플러그인 | **Option E** | 최소 보일러플레이트 |
| 레거시 코드베이스 유지보수 | **Option C** | ❌ 권장 안 함 (Option E 사용) |

### 기술 스택별 선택

| 선호 기술 | 추천 옵션 | 비고 |
|----------|----------|------|
| React + TypeScript | **Option A** | WooCommerce 공식 React 생태계 |
| 전통적 PHP + jQuery | **Option B** or **Option E** | 범용성, 커스터마이징 |
| Webpack + 모던 JS | **Option D** | 고급 빌드 파이프라인 |
| 최소 의존성 | **Option E** | 순수 PHP, 수동 설정 |

### 팀 규모별 선택

| 팀 규모 | 추천 옵션 | 이유 |
|--------|----------|------|
| 솔로 개발자 | **Option A** or **Option E** | 빠른 시작, 문서 풍부 |
| 소규모 팀 (2-5명) | **Option B** | CLI 생성기, 협업 용이 |
| 중대형 팀 (5명+) | **Option D** | 코드 품질 도구, CI/CD |

---

## 📌 결론 및 실행 계획

### 최종 선택: **Option A (@woocommerce/create-woo-extension)**

**선택 근거**:
1. **WooCommerce 플러그인 개발**이 주 목적이므로 공식 도구가 최적
2. **React + TypeScript**는 학습 곡선이 있지만 장기적 이점 큼
   - WooCommerce Admin 통합 자동화
   - 블록 기반 UI 트렌드에 적합
   - 미래 WooCommerce 업데이트와 호환성 보장
3. **풍부한 문서 + 커뮤니티**로 문제 해결 용이
4. **테스트 자동화** (Jest + PHPUnit) 포함으로 품질 관리 가능
5. **npx 한 줄 명령**으로 즉시 시작 가능

### 대안 고려

- **Option B (WPBP)**: React가 부담스럽거나 WordPress 범용 플러그인도 개발할 경우
- **Option E (WP-CLI)**: 최소 보일러플레이트로 완전한 통제권 원할 경우

### 다음 단계

1. **Option A 실행**:
   ```bash
   npx @wordpress/create-block \
     --template @woocommerce/create-woo-extension \
     woocommerce-custom-plugin
   cd woocommerce-custom-plugin
   npm install
   npm start
   ```

2. **학습 자료**:
   - [공식 문서](https://developer.woocommerce.com/docs/how-to-build-your-first-extension/)
   - [React 기반 WC 확장 튜토리얼](https://developer.woocommerce.com/2020/11/13/tutorial-adding-react-support-to-a-woocommerce-extension/)
   - [WC Admin 통합 가이드](https://developer.woocommerce.com/docs/integrating-admin-pages-into-woocommerce-extensions/)

3. **프로젝트 설정**:
   - TypeScript 설정 확인
   - ESLint + Prettier 설정
   - PHPUnit + Jest 테스트 작성
   - GitHub Actions CI/CD 설정

---

## 📚 참고 자료

### Option A
- [NPM 패키지](https://www.npmjs.com/package/@woocommerce/create-woo-extension)
- [WooCommerce 확장 개발 가이드](https://developer.woocommerce.com/extension-developer-guide/creating-your-first-extension/)
- [WC Admin 통합](https://developer.woocommerce.com/docs/integrating-admin-pages-into-woocommerce-extensions/)

### Option B
- [GitHub 저장소](https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered)
- [공식 웹사이트](https://wpbp.github.io/)
- [WPBP Wiki](https://wpbp.github.io/wiki.html)

### Option C
- [GitHub 저장소](https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce)
- [Medium 튜토리얼](https://medium.com/@paulmiller3000/how-to-extend-woocommerce-with-the-wordpress-plugin-boilerplate-adac178b5a9b)

### Option D
- [GitHub 저장소](https://github.com/brandonkramer/wordpress-plugin-boilerplate)
- [Packagist 패키지](https://packagist.org/packages/wpstrap/wordpress-plugin-boilerplate)

### Option E
- [WP-CLI 공식 문서](https://developer.wordpress.org/cli/commands/scaffold/plugin/)
- [WP-CLI GitHub](https://github.com/wp-cli/scaffold-command)
- [WP-CLI 플러그인 테스트 가이드](https://developer.wordpress.org/cli/commands/scaffold/plugin-tests/)

---

**보고서 작성자**: Claude Code Agent
**보고서 버전**: 1.0
**최종 업데이트**: 2025-11-11

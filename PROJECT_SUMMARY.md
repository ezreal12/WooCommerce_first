# WooCommerce 플러그인 개발 프로젝트

**프로젝트 상태**: 🚀 Phase 2 완료, Phase 3 준비 중
**마지막 업데이트**: 2025-11-23
**저장소**: `/home/ubuntu/WooCommerce`

---

## 📌 프로젝트 개요

WordPress와 WooCommerce를 위한 **전문적인 커스텀 플러그인** 개발 프로젝트입니다.

### 핵심 목표
- 최신 기술 스택 (React 18, TypeScript 5, PHP 8.2+)
- WordPress/WooCommerce 표준 준수
- 엔터프라이즈급 코드 품질
- 완전한 자동화 및 문서화

---

## 🏗️ 프로젝트 구조

```
WooCommerce/
├── my-woocommerce-plugin/          # 메인 플러그인 디렉토리
│   ├── includes/                   # PHP 클래스 (PSR-4)
│   │   ├── class-core.php         # 메인 싱글톤 클래스
│   │   ├── class-loader.php       # 액션/필터 관리
│   │   ├── class-activator.php    # 활성화 훅
│   │   ├── class-deactivator.php  # 비활성화 훅
│   │   ├── class-i18n.php         # 국제화/번역
│   │   ├── class-logger.php       # 커스텀 로거
│   │   ├── Admin/                 # 관리자 기능
│   │   ├── API/                   # REST API
│   │   ├── Models/                # 데이터 모델
│   │   └── Services/              # 비즈니스 로직
│   │
│   ├── assets/                     # 프론트엔드 자산
│   │   ├── src/                   # TypeScript/React 소스
│   │   │   ├── admin/            # 관리자 컴포넌트
│   │   │   ├── blocks/           # Gutenberg 블록
│   │   │   └── types/            # 타입 정의
│   │   ├── css/                  # 컴파일된 CSS
│   │   └── js/                   # 컴파일된 JavaScript
│   │
│   ├── templates/                  # PHP 템플릿
│   │   ├── admin/                # 관리자 템플릿
│   │   └── public/               # 공개 템플릿
│   │
│   ├── tests/                      # 테스트
│   │   ├── php/                  # PHPUnit 테스트
│   │   └── js/                   # Jest 테스트
│   │
│   ├── languages/                  # 번역 파일 (i18n)
│   ├── .github/workflows/          # CI/CD 워크플로우
│   │
│   ├── composer.json              # PHP 의존성
│   ├── package.json               # JavaScript 의존성
│   ├── phpcs.xml                 # PHP 코딩 표준
│   ├── phpstan.neon              # 정적 분석 (Level 8)
│   ├── tsconfig.json             # TypeScript 설정
│   ├── .eslintrc.js              # JavaScript 린트
│   ├── .prettierrc                # 코드 포매팅
│   │
│   ├── my-woocommerce-plugin.php  # 플러그인 메인 파일
│   ├── uninstall.php              # 제거 스크립트
│   ├── readme.txt                 # WordPress.org 설명
│   └── README.md                  # 개발자 가이드
│
├── docs/                           # 프로젝트 문서
│   ├── PHASE1_TASK_*.md           # Phase 1 가이드
│   ├── PHASE2_TASK_*.md           # Phase 2 가이드
│   └── PLUGIN_SECURITY_INDEX_FILES.md
│
├── .vscode/                        # VS Code 설정
│   ├── settings.json
│   ├── launch.json
│   ├── extensions.json
│   └── tasks.json
│
├── docker-compose.yml              # Docker 환경
├── wp-config-custom.php            # WordPress 커스텀 설정
├── xdebug.ini                      # XDebug 설정
│
├── CLAUDE.md                       # 프로젝트 개발 규칙
├── README.md                       # 프로젝트 시작 가이드
└── DEVELOPMENT_ROADMAP.md          # 향후 계획
```

---

## 🔧 기술 스택

### Backend (PHP)
- **PHP**: 8.2+ (최소: 7.4)
- **WordPress**: 6.0+
- **WooCommerce**: 7.0+
- **Composer**: PSR-4 오토로더
- **PHPUnit**: 단위 테스트
- **PHPStan**: 정적 분석 (Level 8)
- **PHPCS**: WordPress 코딩 표준

### Frontend (JavaScript/TypeScript)
- **Node.js**: 20 LTS
- **React**: 18
- **TypeScript**: 5
- **@wordpress/scripts**: 자동화 도구
- **Jest**: 단위 테스트
- **ESLint**: JavaScript 린트
- **Prettier**: 코드 포매팅

### Development Tools
- **Docker Compose**: WordPress + MySQL + phpMyAdmin
- **XDebug**: PHP 디버깅
- **VS Code**: IDE + 26개 확장
- **GitHub Actions**: CI/CD

---

## 🚀 빠른 시작

### 1단계: 개발 환경 시작
```bash
# Docker 시작
docker-compose up -d

# WordPress 초기화 (첫 실행만)
docker exec woocommerce-dev wp core install \
  --url=http://localhost:8000 \
  --title="WooCommerce Dev" \
  --admin_user=admin \
  --admin_password="$WP_ADMIN_PASSWORD" \
  --admin_email=admin@example.com
```

### 2단계: 플러그인 개발 환경 설정
```bash
cd my-woocommerce-plugin

# PHP 의존성 설치
composer install

# JavaScript 의존성 설치
npm install

# 빌드
npm run build
```

### 3단계: 개발 서버 시작
```bash
# PHP 개발
npm run start      # TypeScript 감시 모드
php -S localhost:8001  # 로컬 서버 (선택)

# 또는 Docker에서 직접 개발
docker-compose logs -f wordpress
```

### 4단계: IDE 설정 (첫 실행만)
```bash
cd /home/ubuntu/WooCommerce

# VS Code 확장 자동 설치
./install-vscode-extensions.sh

# 설정 검증
./vscode-setup-check.sh
```

---

## 📊 개발 단계 (Phase)

| 단계 | 상태 | 내용 | 기간 |
|------|------|------|------|
| **Phase 1** | ✅ 완료 | 개발 환경 구축 | 완료 |
| **Phase 2** | ✅ 완료 | 플러그인 기본 구조 | 완료 |
| **Phase 3** | ⏳ 예정 | 핵심 기능 개발 | 4-8주 |
| **Phase 4** | ⏳ 예정 | 테스트 자동화 | 1-2주 |
| **Phase 5** | ⏳ 예정 | 배포 자동화 | 1주 |
| **Phase 6** | ⏳ 예정 | 마케팅/판매 준비 | 2-3주 |

---

## 📚 주요 문서

### 설정 및 설치
- [IDE 설정 가이드](docs/PHASE1_TASK_C_IDE_SETUP.md)
- [디버깅 환경 설정](docs/PHASE1_TASK_D_DEBUGGING_SETUP.md)
- [도구 설치 가이드](docs/PHASE1_TASK_B_TOOLS_INSTALLATION.md)

### 플러그인 개발
- [플러그인 구조 가이드](docs/PHASE2_TASK_B_PLUGIN_STRUCTURE.md)
- [Composer & npm 설정](docs/PHASE2_TASK_C_COMPOSER_NPM_SETUP.md)
- [메인 파일 작성 가이드](docs/PHASE2_TASK_D_MAIN_FILES.md)

### 보안
- [보안 index.php 가이드](docs/PLUGIN_SECURITY_INDEX_FILES.md)

### 개발 규칙
- [프로젝트 개발 규칙](CLAUDE.md)
- [개발 로드맵](DEVELOPMENT_ROADMAP.md)

---

## 🎯 현재 Phase

### Phase 3: 핵심 기능 개발 (준비 중)

**목표 기능:**
- 고급 상품 관리 기능
- 커스텀 주문 처리
- 결제 게이트웨이 통합
- REST API 엔드포인트
- Gutenberg 블록 지원

**준비 완료 상태:**
- ✅ 개발 환경 구축 (Phase 1)
- ✅ 플러그인 구조 생성 (Phase 2)
- ⏳ 의존성 설치 대기
- ⏳ 첫 번째 기능 개발 대기

---

## 🔍 코드 품질 기준

### PHP
- PSR-4 오토로더 준수
- WordPress 코딩 표준 (PHPCS)
- PHPStan Level 8 (최고 수준)
- 80% 이상 테스트 커버리지

### JavaScript/TypeScript
- ESLint 규칙 준수
- 타입 안정성 (strict mode)
- Jest 단위 테스트
- Prettier 자동 포매팅

### 문서화
- 모든 함수에 JSDoc/PHPDoc
- README.md 포함
- 사용 예제 제공

---

## 🛠️ 개발 워크플로우

### 로컬 개발
```bash
# 1. 기능 브랜치 생성
git checkout -b feature/new-feature

# 2. 코드 작성
# - PHP는 includes/ 또는 includes/Admin 에 작성
# - JavaScript/React는 assets/src/ 에 작성
# - 테스트는 tests/ 에 작성

# 3. 린트 및 포매팅
npm run format    # Prettier + ESLint
npm run phpcs     # PHP CodeSniffer

# 4. 정적 분석
npm run phpstan   # PHPStan Level 8
npm run lint      # ESLint

# 5. 테스트 실행
npm run test      # Jest (JavaScript)
npm run test:php  # PHPUnit (PHP)

# 6. 빌드
npm run build

# 7. 커밋 및 푸시
git add .
git commit -m "feat: Add new feature"
git push origin feature/new-feature
```

### CI/CD (GitHub Actions)
- 매 푸시마다 자동 테스트 및 린트
- PHP CodeSniffer 자동 검사
- PHPStan 정적 분석
- Jest 단위 테스트
- 커버리지 레포트 생성

---

## 🌐 배포 전략

### WordPress.org 플러그인 스토어
- readme.txt 작성 완료
- 자동 배포 스크립트 (Phase 5)
- 릴리즈 자동화 (GitHub Actions)

### GitHub 릴리즈
- 자동 체인지로그 생성
- 빌드 결과물 첨부
- 릴리즈 노트 자동 작성

---

## 📞 문제 해결

### Docker 문제
```bash
# 포트 충돌 정리
docker-compose down -v

# 재시작
docker-compose up -d
```

### 의존성 문제
```bash
# Composer 캐시 정리
composer clear-cache
composer install

# npm 캐시 정리
npm cache clean --force
npm install
```

### XDebug 문제
- VS Code launch.json 확인
- xdebug.ini 설정 확인
- Docker 로그: `docker-compose logs -f wordpress`

---

## 📞 지원

### 문서
- 모든 가이드는 `/docs` 디렉토리에 있습니다
- 각 Phase별 상세 가이드를 참고하세요

### 자동화 스크립트
- `install-vscode-extensions.sh`: VS Code 확장 자동 설치
- `vscode-setup-check.sh`: IDE 설정 검증
- `install-dependencies.sh`: PHP/JavaScript 의존성 설치
- `verify-setup.sh`: 설정 검증

---

## 📝 라이센스

프로젝트의 라이센스는 별도 LICENSE 파일을 참고하세요.

---

**프로젝트 시작 날짜**: 2025-11-11
**마지막 업데이트**: 2025-11-23
**유지보수자**: WooCommerce 개발 팀

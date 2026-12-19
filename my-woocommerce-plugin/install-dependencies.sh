#!/bin/bash

# WooCommerce 플러그인 의존성 설치 스크립트
# 사용법: ./install-dependencies.sh

set -e  # 에러 발생시 중단

echo "=========================================="
echo "WooCommerce 플러그인 의존성 설치 시작"
echo "=========================================="

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 성공 메시지
success() {
    echo -e "${GREEN}✓ $1${NC}"
}

# 경고 메시지
warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# 에러 메시지
error() {
    echo -e "${RED}✗ $1${NC}"
    exit 1
}

# 1. PHP 버전 확인
echo ""
echo "1. PHP 버전 확인 중..."
PHP_VERSION=$(php -r 'echo PHP_VERSION;')
PHP_MAJOR=$(php -r 'echo PHP_MAJOR_VERSION;')
PHP_MINOR=$(php -r 'echo PHP_MINOR_VERSION;')

if [ "$PHP_MAJOR" -lt 7 ] || ([ "$PHP_MAJOR" -eq 7 ] && [ "$PHP_MINOR" -lt 4 ]); then
    error "PHP 7.4 이상이 필요합니다. 현재 버전: $PHP_VERSION"
else
    success "PHP 버전: $PHP_VERSION"
fi

# 2. Composer 설치 확인
echo ""
echo "2. Composer 확인 중..."
if ! command -v composer &> /dev/null; then
    error "Composer가 설치되어 있지 않습니다. https://getcomposer.org/ 에서 설치하세요."
else
    COMPOSER_VERSION=$(composer --version | grep -oP '\d+\.\d+\.\d+' | head -1)
    success "Composer 버전: $COMPOSER_VERSION"
fi

# 3. Node.js 버전 확인
echo ""
echo "3. Node.js 버전 확인 중..."
if ! command -v node &> /dev/null; then
    error "Node.js가 설치되어 있지 않습니다. https://nodejs.org/ 에서 설치하세요."
else
    NODE_VERSION=$(node -v)
    NODE_MAJOR=$(node -v | cut -d'.' -f1 | sed 's/v//')

    if [ "$NODE_MAJOR" -lt 20 ]; then
        error "Node.js 20.x 이상이 필요합니다. 현재 버전: $NODE_VERSION"
    else
        success "Node.js 버전: $NODE_VERSION"
    fi
fi

# 4. pnpm 설치 확인
echo ""
echo "4. pnpm 확인 중..."
if ! command -v pnpm &> /dev/null; then
    warning "pnpm이 설치되어 있지 않습니다. 설치를 시도합니다..."
    npm install -g pnpm
    success "pnpm 설치 완료"
else
    PNPM_VERSION=$(pnpm -v)
    success "pnpm 버전: $PNPM_VERSION"
fi

# 5. Composer 의존성 설치
echo ""
echo "5. Composer 패키지 설치 중..."
if [ -f "composer.json" ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
    success "Composer 패키지 설치 완료"
else
    error "composer.json 파일을 찾을 수 없습니다."
fi

# 6. Composer 검증
echo ""
echo "6. Composer 설정 검증 중..."
composer validate --no-check-publish
success "Composer 설정 검증 완료"

# 7. pnpm 의존성 설치
echo ""
echo "7. npm 패키지 설치 중..."
if [ -f "package.json" ]; then
    pnpm install --no-strict-peer-dependencies
    success "npm 패키지 설치 완료"
else
    error "package.json 파일을 찾을 수 없습니다."
fi

# 8. PHPCS 표준 확인
echo ""
echo "8. PHPCS 코딩 표준 확인 중..."
PHPCS_STANDARDS=$(vendor/bin/phpcs -i)
if [[ "$PHPCS_STANDARDS" == *"WordPress"* ]] && [[ "$PHPCS_STANDARDS" == *"WooCommerce-Core"* ]]; then
    success "PHPCS 표준: $PHPCS_STANDARDS"
else
    warning "WordPress 또는 WooCommerce 표준이 누락되었습니다. 재설정 중..."
    vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs,vendor/woocommerce/woocommerce-sniffs
fi

# 9. Husky hooks 설치
echo ""
echo "9. Git hooks (Husky) 설치 중..."
if [ -d ".git" ]; then
    pnpm prepare
    success "Git hooks 설치 완료"
else
    warning "Git 저장소가 아닙니다. Git hooks를 건너뜁니다."
fi

# 10. 디렉토리 생성
echo ""
echo "10. 필수 디렉토리 생성 중..."
mkdir -p var/phpstan
mkdir -p coverage
mkdir -p assets/dist
success "디렉토리 생성 완료"

# 11. 권한 설정
echo ""
echo "11. 스크립트 실행 권한 설정 중..."
if [ -f "install-dependencies.sh" ]; then
    chmod +x install-dependencies.sh
fi

echo ""
echo "=========================================="
echo "설치 완료! 다음 명령어로 검증하세요:"
echo "=========================================="
echo ""
echo "  PHP 품질 검사:"
echo "    composer phpcs         # 코딩 표준 검사"
echo "    composer phpstan       # 정적 분석"
echo "    composer test          # 단위 테스트"
echo ""
echo "  JavaScript 품질 검사:"
echo "    pnpm lint:js           # ESLint"
echo "    pnpm lint:css          # Stylelint"
echo "    pnpm test:unit         # Jest 테스트"
echo ""
echo "  개발 시작:"
echo "    pnpm start             # 개발 서버 시작"
echo "    pnpm build             # 프로덕션 빌드"
echo ""
echo "  전체 검사:"
echo "    composer check-all     # PHP 전체 검사"
echo ""
echo "=========================================="

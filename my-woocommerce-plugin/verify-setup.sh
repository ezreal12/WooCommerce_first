#!/bin/bash

# WooCommerce 플러그인 설정 검증 스크립트
# 사용법: ./verify-setup.sh

set -e

echo "=========================================="
echo "WooCommerce 플러그인 설정 검증"
echo "=========================================="

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

success() {
    echo -e "${GREEN}✓ $1${NC}"
}

warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

error() {
    echo -e "${RED}✗ $1${NC}"
}

info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

ERRORS=0
WARNINGS=0

# 1. 필수 파일 존재 확인
echo ""
info "1. 필수 설정 파일 확인 중..."
FILES=(
    "composer.json"
    "package.json"
    ".nvmrc"
    "phpcs.xml"
    "phpstan.neon"
    "tsconfig.json"
    ".prettierrc"
    ".eslintrc.js"
    ".gitignore"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        success "$file 존재"
    else
        error "$file 누락"
        ((ERRORS++))
    fi
done

# 2. 디렉토리 확인
echo ""
info "2. 필수 디렉토리 확인 중..."
DIRS=(
    "includes"
    "assets/src"
    "tests"
    "phpstan"
    ".github/workflows"
)

for dir in "${DIRS[@]}"; do
    if [ -d "$dir" ]; then
        success "$dir/ 존재"
    else
        warning "$dir/ 누락 (자동 생성 가능)"
        ((WARNINGS++))
    fi
done

# 3. Composer 의존성 확인
echo ""
info "3. Composer 의존성 확인 중..."
if [ -d "vendor" ]; then
    if [ -f "vendor/autoload.php" ]; then
        success "Composer 패키지 설치됨"

        # PHPCS 확인
        if [ -f "vendor/bin/phpcs" ]; then
            success "PHPCS 설치됨"
        else
            error "PHPCS 미설치"
            ((ERRORS++))
        fi

        # PHPStan 확인
        if [ -f "vendor/bin/phpstan" ]; then
            success "PHPStan 설치됨"
        else
            error "PHPStan 미설치"
            ((ERRORS++))
        fi

        # PHPUnit 확인
        if [ -f "vendor/bin/phpunit" ]; then
            success "PHPUnit 설치됨"
        else
            error "PHPUnit 미설치"
            ((ERRORS++))
        fi
    else
        error "Composer autoload 누락"
        ((ERRORS++))
    fi
else
    warning "vendor/ 디렉토리 없음 (composer install 필요)"
    ((WARNINGS++))
fi

# 4. npm 의존성 확인
echo ""
info "4. npm 의존성 확인 중..."
if [ -d "node_modules" ]; then
    success "npm 패키지 설치됨"

    # @wordpress/scripts 확인
    if [ -d "node_modules/@wordpress/scripts" ]; then
        success "@wordpress/scripts 설치됨"
    else
        error "@wordpress/scripts 미설치"
        ((ERRORS++))
    fi

    # TypeScript 확인
    if [ -f "node_modules/.bin/tsc" ]; then
        success "TypeScript 설치됨"
    else
        warning "TypeScript 미설치"
        ((WARNINGS++))
    fi
else
    warning "node_modules/ 디렉토리 없음 (pnpm install 필요)"
    ((WARNINGS++))
fi

# 5. Git hooks 확인
echo ""
info "5. Git hooks 확인 중..."
if [ -d ".husky" ]; then
    success "Husky 설정됨"

    if [ -f ".husky/pre-commit" ]; then
        success "pre-commit hook 존재"
    else
        warning "pre-commit hook 누락"
        ((WARNINGS++))
    fi
else
    warning "Husky 미설정 (pnpm prepare 필요)"
    ((WARNINGS++))
fi

# 6. PHPCS 표준 확인
echo ""
info "6. PHPCS 코딩 표준 확인 중..."
if [ -f "vendor/bin/phpcs" ]; then
    PHPCS_STANDARDS=$(vendor/bin/phpcs -i 2>/dev/null || echo "")

    if [[ "$PHPCS_STANDARDS" == *"WordPress"* ]]; then
        success "WordPress 표준 설치됨"
    else
        error "WordPress 표준 누락"
        ((ERRORS++))
    fi

    if [[ "$PHPCS_STANDARDS" == *"WooCommerce-Core"* ]]; then
        success "WooCommerce 표준 설치됨"
    else
        warning "WooCommerce 표준 누락 (선택적)"
        ((WARNINGS++))
    fi

    if [[ "$PHPCS_STANDARDS" == *"PHPCompatibilityWP"* ]]; then
        success "PHP 호환성 검사 설치됨"
    else
        warning "PHP 호환성 검사 누락"
        ((WARNINGS++))
    fi
fi

# 7. 빌드 디렉토리 확인
echo ""
info "7. 빌드 출력 디렉토리 확인 중..."
if [ -d "assets/dist" ]; then
    warning "assets/dist/ 존재 (빌드 후 생성됨)"
else
    info "assets/dist/ 없음 (정상 - 빌드 후 생성됨)"
fi

# 8. JSON 파일 유효성 검사
echo ""
info "8. JSON 파일 유효성 검사 중..."
if command -v jq &> /dev/null; then
    if jq . composer.json > /dev/null 2>&1; then
        success "composer.json 유효함"
    else
        error "composer.json 형식 오류"
        ((ERRORS++))
    fi

    if jq . package.json > /dev/null 2>&1; then
        success "package.json 유효함"
    else
        error "package.json 형식 오류"
        ((ERRORS++))
    fi

    if jq . tsconfig.json > /dev/null 2>&1; then
        success "tsconfig.json 유효함"
    else
        error "tsconfig.json 형식 오류"
        ((ERRORS++))
    fi
else
    warning "jq 미설치 (JSON 검증 건너뜀)"
    ((WARNINGS++))
fi

# 9. PHP 문법 검사
echo ""
info "9. PHP 파일 문법 검사 중..."
PHP_FILES_COUNT=$(find includes -name "*.php" 2>/dev/null | wc -l)
if [ "$PHP_FILES_COUNT" -gt 0 ]; then
    success "PHP 파일 $PHP_FILES_COUNT 개 발견"

    # 샘플 파일 문법 검사
    SAMPLE_PHP=$(find includes -name "*.php" | head -1)
    if [ -n "$SAMPLE_PHP" ]; then
        if php -l "$SAMPLE_PHP" > /dev/null 2>&1; then
            success "PHP 문법 정상 ($SAMPLE_PHP)"
        else
            error "PHP 문법 오류 발견"
            ((ERRORS++))
        fi
    fi
else
    warning "PHP 파일 없음 (개발 진행 전)"
    ((WARNINGS++))
fi

# 10. 실행 권한 확인
echo ""
info "10. 스크립트 실행 권한 확인 중..."
SCRIPTS=(
    "install-dependencies.sh"
    "verify-setup.sh"
)

for script in "${SCRIPTS[@]}"; do
    if [ -f "$script" ]; then
        if [ -x "$script" ]; then
            success "$script 실행 가능"
        else
            warning "$script 실행 권한 없음 (chmod +x 필요)"
            ((WARNINGS++))
        fi
    fi
done

# 결과 요약
echo ""
echo "=========================================="
echo "검증 결과 요약"
echo "=========================================="

if [ $ERRORS -eq 0 ] && [ $WARNINGS -eq 0 ]; then
    echo -e "${GREEN}✓ 모든 검사 통과! 설정이 완벽합니다.${NC}"
    exit 0
elif [ $ERRORS -eq 0 ]; then
    echo -e "${YELLOW}⚠ 경고 $WARNINGS 개 발견 (선택적 개선 사항)${NC}"
    echo ""
    echo "다음 명령어로 해결 가능:"
    echo "  composer install    # Composer 의존성 설치"
    echo "  pnpm install        # npm 의존성 설치"
    echo "  pnpm prepare        # Git hooks 설치"
    exit 0
else
    echo -e "${RED}✗ 에러 $ERRORS 개, 경고 $WARNINGS 개 발견${NC}"
    echo ""
    echo "다음 명령어로 해결:"
    echo "  ./install-dependencies.sh    # 자동 설치"
    echo ""
    echo "또는 수동으로:"
    echo "  composer install"
    echo "  pnpm install"
    echo "  pnpm prepare"
    exit 1
fi

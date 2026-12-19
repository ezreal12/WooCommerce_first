#!/bin/bash

###############################################################################
# WooCommerce 플러그인 구조 검증 스크립트
#
# 목적: 플러그인 디렉토리 구조 및 필수 파일 검증
# 작성일: 2025-11-11
# 사용법: ./verify-plugin-structure.sh
###############################################################################

set -e

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# 카운터 초기화
TOTAL_CHECKS=0
PASSED_CHECKS=0
FAILED_CHECKS=0

# 로그 함수
log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_pass() {
    echo -e "${GREEN}[PASS]${NC} $1"
    ((PASSED_CHECKS++))
    ((TOTAL_CHECKS++))
}

log_fail() {
    echo -e "${RED}[FAIL]${NC} $1"
    ((FAILED_CHECKS++))
    ((TOTAL_CHECKS++))
}

log_warning() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

# 배너 출력
print_banner() {
    echo -e "${BLUE}"
    echo "╔═══════════════════════════════════════════════════════════╗"
    echo "║                                                           ║"
    echo "║      WooCommerce Plugin Structure Verifier v1.0.0         ║"
    echo "║                                                           ║"
    echo "╚═══════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

# 플러그인 디렉토리 확인
check_plugin_directory() {
    log_info "플러그인 디렉토리 확인 중..."

    if [ -d "my-woocommerce-plugin" ]; then
        log_pass "플러그인 디렉토리 존재: my-woocommerce-plugin/"
        cd my-woocommerce-plugin
    else
        log_fail "플러그인 디렉토리가 존재하지 않습니다: my-woocommerce-plugin/"
        exit 1
    fi
}

# 필수 디렉토리 확인
check_required_directories() {
    log_info "필수 디렉토리 확인 중..."

    local required_dirs=(
        "includes"
        "includes/Admin"
        "includes/API"
        "includes/Blocks"
        "includes/Models"
        "includes/Services"
        "includes/Traits"
        "src"
        "src/admin"
        "src/admin/components"
        "src/admin/hooks"
        "src/admin/styles"
        "src/blocks"
        "src/types"
        "assets"
        "assets/css"
        "assets/images"
        "assets/js"
        "templates"
        "templates/admin"
        "templates/public"
        "tests"
        "tests/php"
        "tests/php/unit"
        "tests/php/integration"
        "tests/js"
        "tests/js/__tests__"
        "docs"
        "docs/reports"
        "docs/reports/analysis"
        "docs/reports/design"
        "docs/reports/testing"
        "languages"
        ".github"
        ".github/workflows"
    )

    for dir in "${required_dirs[@]}"; do
        if [ -d "$dir" ]; then
            log_pass "✓ $dir"
        else
            log_fail "✗ $dir (누락)"
        fi
    done
}

# 필수 파일 확인
check_required_files() {
    log_info "필수 파일 확인 중..."

    local required_files=(
        ".gitignore"
        ".editorconfig"
        "README.md"
        "LICENSE"
        "CHANGELOG.md"
    )

    for file in "${required_files[@]}"; do
        if [ -f "$file" ]; then
            log_pass "✓ $file"
        else
            log_fail "✗ $file (누락)"
        fi
    done
}

# .gitkeep 파일 확인
check_gitkeep_files() {
    log_info ".gitkeep 파일 확인 중..."

    local gitkeep_dirs=(
        "includes/Admin"
        "includes/API"
        "includes/Blocks"
        "includes/Models"
        "includes/Services"
        "includes/Traits"
        "src/admin/components"
        "src/admin/hooks"
        "src/blocks"
        "src/types"
        "assets/css"
        "assets/images"
        "assets/js"
        "templates/admin"
        "templates/public"
        "tests/php/unit"
        "tests/php/integration"
        "tests/js/__tests__"
        "languages"
    )

    for dir in "${gitkeep_dirs[@]}"; do
        if [ -f "$dir/.gitkeep" ]; then
            log_pass "✓ $dir/.gitkeep"
        else
            log_fail "✗ $dir/.gitkeep (누락)"
        fi
    done
}

# 권한 확인
check_permissions() {
    log_info "파일 및 디렉토리 권한 확인 중..."

    # 디렉토리 권한 확인 (755)
    local wrong_dir_perms=$(find . -type d ! -perm 755 2>/dev/null | wc -l)

    if [ "$wrong_dir_perms" -eq 0 ]; then
        log_pass "모든 디렉토리 권한 정상 (755)"
    else
        log_fail "$wrong_dir_perms 개의 디렉토리 권한이 잘못됨 (755 아님)"
    fi

    # 파일 권한 확인 (644)
    local wrong_file_perms=$(find . -type f ! -perm 644 2>/dev/null | wc -l)

    if [ "$wrong_file_perms" -eq 0 ]; then
        log_pass "모든 파일 권한 정상 (644)"
    else
        log_fail "$wrong_file_perms 개의 파일 권한이 잘못됨 (644 아님)"
    fi
}

# .gitignore 내용 확인
check_gitignore_content() {
    log_info ".gitignore 내용 확인 중..."

    if [ -f ".gitignore" ]; then
        local required_ignores=(
            "node_modules"
            "vendor"
            "build"
            ".env"
        )

        for pattern in "${required_ignores[@]}"; do
            if grep -q "$pattern" .gitignore; then
                log_pass "✓ .gitignore에 '$pattern' 포함"
            else
                log_fail "✗ .gitignore에 '$pattern' 누락"
            fi
        done
    else
        log_fail ".gitignore 파일이 존재하지 않습니다"
    fi
}

# 메인 플러그인 파일 확인 (선택적)
check_main_plugin_file() {
    log_info "메인 플러그인 파일 확인 중..."

    if [ -f "my-woocommerce-plugin.php" ]; then
        log_pass "✓ my-woocommerce-plugin.php 존재"

        # 플러그인 헤더 확인
        if grep -q "Plugin Name:" my-woocommerce-plugin.php; then
            log_pass "✓ 플러그인 헤더 포함"
        else
            log_fail "✗ 플러그인 헤더 누락"
        fi

        # PHP 문법 확인
        if php -l my-woocommerce-plugin.php > /dev/null 2>&1; then
            log_pass "✓ PHP 문법 검사 통과"
        else
            log_fail "✗ PHP 문법 에러"
        fi
    else
        log_warning "메인 플러그인 파일 아직 미생성 (Task D에서 생성 예정)"
    fi
}

# composer.json 확인 (선택적)
check_composer_json() {
    log_info "composer.json 확인 중..."

    if [ -f "composer.json" ]; then
        log_pass "✓ composer.json 존재"

        # JSON 문법 확인
        if php -r "json_decode(file_get_contents('composer.json')); if(json_last_error() !== JSON_ERROR_NONE) exit(1);" 2>/dev/null; then
            log_pass "✓ composer.json JSON 문법 정상"
        else
            log_fail "✗ composer.json JSON 문법 에러"
        fi

        # PSR-4 autoload 확인
        if grep -q "psr-4" composer.json; then
            log_pass "✓ PSR-4 autoload 설정 포함"
        else
            log_fail "✗ PSR-4 autoload 설정 누락"
        fi
    else
        log_warning "composer.json 아직 미생성 (Task C에서 생성 예정)"
    fi
}

# package.json 확인 (선택적)
check_package_json() {
    log_info "package.json 확인 중..."

    if [ -f "package.json" ]; then
        log_pass "✓ package.json 존재"

        # JSON 문법 확인
        if node -e "require('./package.json')" 2>/dev/null; then
            log_pass "✓ package.json JSON 문법 정상"
        else
            log_fail "✗ package.json JSON 문법 에러"
        fi
    else
        log_warning "package.json 아직 미생성 (Task C에서 생성 예정)"
    fi
}

# Git 초기화 확인
check_git_init() {
    log_info "Git 저장소 확인 중..."

    if [ -d ".git" ]; then
        log_pass "✓ Git 저장소 초기화됨"
    else
        log_warning "Git 저장소 아직 초기화 안 됨 (git init 실행 필요)"
    fi
}

# 디렉토리 트리 출력
print_directory_tree() {
    log_info "디렉토리 구조 출력 중..."

    if command -v tree &> /dev/null; then
        echo
        tree -L 2 -d -I 'node_modules|vendor'
        echo
    else
        echo
        find . -type d -not -path '*/\.*' -not -path '*/node_modules/*' -not -path '*/vendor/*' | sort | sed 's|^\./||'
        echo
    fi
}

# 통계 출력
print_statistics() {
    log_info "통계 정보..."

    local total_dirs=$(find . -type d 2>/dev/null | wc -l)
    local total_files=$(find . -type f 2>/dev/null | wc -l)
    local total_gitkeep=$(find . -name ".gitkeep" 2>/dev/null | wc -l)

    echo -e "  총 디렉토리: ${YELLOW}$total_dirs${NC}"
    echo -e "  총 파일: ${YELLOW}$total_files${NC}"
    echo -e "  .gitkeep 파일: ${YELLOW}$total_gitkeep${NC}"
}

# 최종 보고서 출력
print_final_report() {
    echo
    echo -e "${BLUE}╔═══════════════════════════════════════════════════════════╗${NC}"
    echo -e "${BLUE}║                                                           ║${NC}"
    echo -e "${BLUE}║                   검증 결과 요약                          ║${NC}"
    echo -e "${BLUE}║                                                           ║${NC}"
    echo -e "${BLUE}╚═══════════════════════════════════════════════════════════╝${NC}"
    echo

    local pass_rate=0
    if [ $TOTAL_CHECKS -gt 0 ]; then
        pass_rate=$((PASSED_CHECKS * 100 / TOTAL_CHECKS))
    fi

    echo -e "  총 검사 항목: ${YELLOW}$TOTAL_CHECKS${NC}"
    echo -e "  통과: ${GREEN}$PASSED_CHECKS${NC}"
    echo -e "  실패: ${RED}$FAILED_CHECKS${NC}"
    echo -e "  통과율: ${YELLOW}${pass_rate}%${NC}"
    echo

    if [ $FAILED_CHECKS -eq 0 ]; then
        echo -e "${GREEN}┌─────────────────────────────────────────────────────────┐${NC}"
        echo -e "${GREEN}│                                                         │${NC}"
        echo -e "${GREEN}│              🎉 모든 검증 통과! 🎉                      │${NC}"
        echo -e "${GREEN}│                                                         │${NC}"
        echo -e "${GREEN}└─────────────────────────────────────────────────────────┘${NC}"
        echo
        log_info "다음 단계: Task C (composer.json, package.json 작성)"
    elif [ $pass_rate -ge 80 ]; then
        echo -e "${YELLOW}┌─────────────────────────────────────────────────────────┐${NC}"
        echo -e "${YELLOW}│                                                         │${NC}"
        echo -e "${YELLOW}│            ⚠️  일부 항목 수정 필요 ⚠️                   │${NC}"
        echo -e "${YELLOW}│                                                         │${NC}"
        echo -e "${YELLOW}└─────────────────────────────────────────────────────────┘${NC}"
        echo
        log_warning "실패한 항목을 확인하고 수정하세요"
    else
        echo -e "${RED}┌─────────────────────────────────────────────────────────┐${NC}"
        echo -e "${RED}│                                                         │${NC}"
        echo -e "${RED}│              ❌ 많은 항목 실패 ❌                       │${NC}"
        echo -e "${RED}│                                                         │${NC}"
        echo -e "${RED}└─────────────────────────────────────────────────────────┘${NC}"
        echo
        log_fail "플러그인 구조 재생성을 권장합니다"
    fi
}

# 메인 실행 함수
main() {
    print_banner
    check_plugin_directory

    # 필수 검증
    check_required_directories
    check_required_files
    check_gitkeep_files
    check_permissions
    check_gitignore_content

    # 선택적 검증
    check_main_plugin_file
    check_composer_json
    check_package_json
    check_git_init

    # 통계 및 보고서
    print_statistics
    print_directory_tree
    print_final_report
}

# 스크립트 실행
main

exit 0

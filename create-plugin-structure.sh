#!/bin/bash

###############################################################################
# WooCommerce 플러그인 기본 구조 자동 생성 스크립트
#
# 목적: 완전한 플러그인 디렉토리 구조 및 초기 파일 생성
# 작성일: 2025-11-11
# 사용법: ./create-plugin-structure.sh
###############################################################################

set -e  # 에러 발생 시 즉시 중단

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# 로그 함수
log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# 배너 출력
print_banner() {
    echo -e "${GREEN}"
    echo "╔═══════════════════════════════════════════════════════════╗"
    echo "║                                                           ║"
    echo "║     WooCommerce Plugin Structure Generator v1.0.0         ║"
    echo "║                                                           ║"
    echo "╚═══════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

# 현재 위치 확인
check_location() {
    log_info "현재 위치 확인 중..."
    CURRENT_DIR=$(pwd)

    if [[ "$CURRENT_DIR" != "/home/ubuntu/WooCommerce" ]]; then
        log_warning "현재 위치: $CURRENT_DIR"
        log_warning "권장 위치: /home/ubuntu/WooCommerce"
        read -p "계속 진행하시겠습니까? (y/n): " -n 1 -r
        echo
        if [[ ! $REPLY =~ ^[Yy]$ ]]; then
            log_error "사용자가 취소했습니다."
            exit 1
        fi
    else
        log_success "위치 확인 완료: $CURRENT_DIR"
    fi
}

# 플러그인 디렉토리 생성
create_plugin_directory() {
    log_info "플러그인 메인 디렉토리 생성 중..."

    PLUGIN_DIR="my-woocommerce-plugin"

    if [ -d "$PLUGIN_DIR" ]; then
        log_warning "디렉토리가 이미 존재합니다: $PLUGIN_DIR"
        read -p "기존 디렉토리를 삭제하고 다시 생성하시겠습니까? (y/n): " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            log_warning "기존 디렉토리 백업 중..."
            mv "$PLUGIN_DIR" "${PLUGIN_DIR}_backup_$(date +%Y%m%d_%H%M%S)"
            log_success "백업 완료"
        else
            log_error "사용자가 취소했습니다."
            exit 1
        fi
    fi

    mkdir -p "$PLUGIN_DIR"
    cd "$PLUGIN_DIR"
    log_success "플러그인 디렉토리 생성 완료: $(pwd)"
}

# PHP 디렉토리 생성
create_php_structure() {
    log_info "PHP 디렉토리 구조 생성 중..."

    # includes 디렉토리
    mkdir -p includes/{Admin/views,API,Blocks,Models,Services,Traits}

    # .gitkeep 파일 생성
    touch includes/{Admin/,API/,Blocks/,Models/,Services/,Traits/}.gitkeep
    touch includes/Admin/views/.gitkeep

    log_success "PHP 디렉토리 구조 생성 완료"
}

# TypeScript/React 디렉토리 생성
create_src_structure() {
    log_info "TypeScript/React 디렉토리 구조 생성 중..."

    # src 디렉토리
    mkdir -p src/{admin/{components,hooks,styles},blocks,types}

    # .gitkeep 파일 생성
    touch src/{admin/components/,admin/hooks/,admin/styles/,blocks/,types/}.gitkeep

    log_success "TypeScript/React 디렉토리 구조 생성 완료"
}

# 정적 파일 디렉토리 생성
create_assets_structure() {
    log_info "정적 파일 디렉토리 구조 생성 중..."

    # assets 디렉토리
    mkdir -p assets/{css,images,js}

    # .gitkeep 파일 생성
    touch assets/{css/,images/,js/}.gitkeep

    log_success "정적 파일 디렉토리 구조 생성 완료"
}

# 템플릿 디렉토리 생성
create_templates_structure() {
    log_info "템플릿 디렉토리 구조 생성 중..."

    # templates 디렉토리
    mkdir -p templates/{admin,public}

    # .gitkeep 파일 생성
    touch templates/{admin/,public/}.gitkeep

    log_success "템플릿 디렉토리 구조 생성 완료"
}

# 테스트 디렉토리 생성
create_tests_structure() {
    log_info "테스트 디렉토리 구조 생성 중..."

    # tests 디렉토리
    mkdir -p tests/{php/{unit,integration,acceptance},js/__tests__}

    # .gitkeep 파일 생성
    touch tests/{php/unit/,php/integration/,php/acceptance/,js/__tests__/}.gitkeep

    log_success "테스트 디렉토리 구조 생성 완료"
}

# 문서 디렉토리 생성
create_docs_structure() {
    log_info "문서 디렉토리 구조 생성 중..."

    # docs 디렉토리
    mkdir -p docs/reports/{analysis,design,testing}

    # .gitkeep 파일 생성
    touch docs/reports/{analysis/,design/,testing/}.gitkeep

    log_success "문서 디렉토리 구조 생성 완료"
}

# AI 작업 디렉토리 생성
create_ai_structure() {
    log_info "AI 작업 디렉토리 구조 생성 중..."

    # ai_working 디렉토리
    mkdir -p ai_working/{sessions,contracts,specs}

    # amplifier 디렉토리
    mkdir -p amplifier/my-plugin

    # .gitkeep 파일 생성
    touch ai_working/{sessions/,contracts/,specs/}.gitkeep
    touch amplifier/my-plugin/.gitkeep

    log_success "AI 작업 디렉토리 구조 생성 완료"
}

# 번역 디렉토리 생성
create_languages_structure() {
    log_info "번역 디렉토리 구조 생성 중..."

    # languages 디렉토리
    mkdir -p languages

    # .gitkeep 파일 생성
    touch languages/.gitkeep

    log_success "번역 디렉토리 구조 생성 완료"
}

# CI/CD 디렉토리 생성
create_github_structure() {
    log_info "CI/CD 디렉토리 구조 생성 중..."

    # .github 디렉토리
    mkdir -p .github/workflows

    # .gitkeep 파일 생성
    touch .github/workflows/.gitkeep

    log_success "CI/CD 디렉토리 구조 생성 완료"
}

# Husky 디렉토리 생성
create_husky_structure() {
    log_info "Husky 디렉토리 구조 생성 중..."

    # .husky 디렉토리
    mkdir -p .husky

    # .gitkeep 파일 생성
    touch .husky/.gitkeep

    log_success "Husky 디렉토리 구조 생성 완료"
}

# .gitignore 파일 생성
create_gitignore() {
    log_info ".gitignore 파일 생성 중..."

    cat > .gitignore << 'EOF'
# WordPress
wp-config.php
.htaccess
/.wordpress-org

# Dependencies
/node_modules/
/vendor/

# Build files
/build/
/assets/css/*.css
/assets/js/*.js
/assets/js/*.asset.php
*.map

# IDE
.vscode/
.idea/
*.swp
*.swo
*~

# OS
.DS_Store
Thumbs.db

# Logs
*.log
npm-debug.log*
yarn-debug.log*
yarn-error.log*

# Environment
.env
.env.local
.env.*.local

# Testing
/coverage/
/.phpunit.cache/
/tests/php/wordpress/
/tests/php/wordpress-tests-lib/

# Misc
*.zip
*.tar.gz
.cache/
.temp/
EOF

    log_success ".gitignore 파일 생성 완료"
}

# .editorconfig 파일 생성
create_editorconfig() {
    log_info ".editorconfig 파일 생성 중..."

    cat > .editorconfig << 'EOF'
# EditorConfig is awesome: https://EditorConfig.org

root = true

[*]
charset = utf-8
end_of_line = lf
insert_final_newline = true
trim_trailing_whitespace = true
indent_style = tab
indent_size = 4

[*.{json,yml,yaml}]
indent_style = space
indent_size = 2

[*.md]
trim_trailing_whitespace = false

[*.{ts,tsx,js,jsx}]
indent_style = space
indent_size = 2
EOF

    log_success ".editorconfig 파일 생성 완료"
}

# README.md 파일 생성
create_readme() {
    log_info "README.md 파일 생성 중..."

    cat > README.md << 'EOF'
# My WooCommerce Plugin

A modern WooCommerce plugin built with React, TypeScript, and WordPress best practices.

## 📋 Requirements

- WordPress 6.0+
- WooCommerce 7.0+
- PHP 7.4+
- Node.js 18+

## 🚀 Installation

### Development Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/my-woocommerce-plugin.git
   cd my-woocommerce-plugin
   ```

2. Install dependencies:
   ```bash
   composer install
   pnpm install
   ```

3. Build assets:
   ```bash
   pnpm run build
   ```

4. Activate the plugin in WordPress admin.

## 🛠️ Development

### Start development mode:
```bash
pnpm run start
```

### Build for production:
```bash
pnpm run build
```

### Run tests:
```bash
# PHP tests
composer test

# JavaScript tests
pnpm run test
```

### Code quality:
```bash
# PHP CodeSniffer
composer phpcs

# PHPStan
composer phpstan

# ESLint
pnpm run lint:js
```

## 📁 Project Structure

```
my-woocommerce-plugin/
├── includes/        # PHP classes (PSR-4 autoloaded)
├── src/             # TypeScript/React source files
├── assets/          # Built CSS/JS files
├── templates/       # PHP templates
├── tests/           # PHPUnit + Jest tests
├── docs/            # Documentation
└── languages/       # Translation files
```

## 📖 Documentation

- [User Guide](docs/user-guide.md)
- [Developer Guide](docs/developer-guide.md)
- [API Reference](docs/api-reference.md)

## 🤝 Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on our code of conduct and the process for submitting pull requests.

## 📄 License

This project is licensed under the GPL-2.0+ License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Built with [@wordpress/scripts](https://www.npmjs.com/package/@wordpress/scripts)
- Inspired by [WooCommerce extension best practices](https://woocommerce.com/document/create-a-plugin/)
EOF

    log_success "README.md 파일 생성 완료"
}

# LICENSE 파일 생성
create_license() {
    log_info "LICENSE 파일 생성 중..."

    cat > LICENSE << 'EOF'
                    GNU GENERAL PUBLIC LICENSE
                       Version 2, June 1991

Copyright (C) 1989, 1991 Free Software Foundation, Inc.
51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA

Everyone is permitted to copy and distribute verbatim copies
of this license document, but changing it is not allowed.

[Full GPL-2.0 license text would go here]

For the full text, see: https://www.gnu.org/licenses/gpl-2.0.html
EOF

    log_success "LICENSE 파일 생성 완료"
}

# CHANGELOG.md 파일 생성
create_changelog() {
    log_info "CHANGELOG.md 파일 생성 중..."

    cat > CHANGELOG.md << 'EOF'
# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Initial plugin structure
- Basic development environment setup

## [1.0.0] - 2025-11-11

### Added
- Initial release
- Plugin scaffolding and directory structure
EOF

    log_success "CHANGELOG.md 파일 생성 완료"
}

# 권한 설정
set_permissions() {
    log_info "파일 및 디렉토리 권한 설정 중..."

    # 디렉토리: 755
    find . -type d -exec chmod 755 {} \;

    # 파일: 644
    find . -type f -exec chmod 644 {} \;

    log_success "권한 설정 완료"
}

# 구조 검증
verify_structure() {
    log_info "디렉토리 구조 검증 중..."

    local failed=0

    # 필수 디렉토리 확인
    local required_dirs=(
        "includes"
        "src"
        "assets"
        "templates"
        "tests"
        "docs"
        "languages"
        ".github/workflows"
    )

    for dir in "${required_dirs[@]}"; do
        if [ -d "$dir" ]; then
            log_success "✓ $dir"
        else
            log_error "✗ $dir (누락)"
            failed=1
        fi
    done

    if [ $failed -eq 0 ]; then
        log_success "모든 필수 디렉토리 확인 완료"
    else
        log_error "일부 디렉토리가 누락되었습니다"
        exit 1
    fi
}

# 최종 보고서 출력
print_summary() {
    echo
    echo -e "${GREEN}╔═══════════════════════════════════════════════════════════╗${NC}"
    echo -e "${GREEN}║                                                           ║${NC}"
    echo -e "${GREEN}║               플러그인 구조 생성 완료!                    ║${NC}"
    echo -e "${GREEN}║                                                           ║${NC}"
    echo -e "${GREEN}╚═══════════════════════════════════════════════════════════╝${NC}"
    echo

    log_info "생성된 디렉토리 개수: $(find . -type d | wc -l)"
    log_info "생성된 파일 개수: $(find . -type f | wc -l)"
    echo

    log_info "다음 단계:"
    echo -e "  1. ${YELLOW}cd my-woocommerce-plugin${NC}"
    echo -e "  2. ${YELLOW}composer install${NC} (PHP 의존성 설치)"
    echo -e "  3. ${YELLOW}pnpm install${NC} (npm 의존성 설치)"
    echo -e "  4. Task C, D 진행 (composer.json, package.json, 메인 플러그인 파일 작성)"
    echo

    log_success "전체 작업 완료!"
}

# 메인 실행 함수
main() {
    print_banner
    check_location
    create_plugin_directory

    # 모든 구조 생성
    create_php_structure
    create_src_structure
    create_assets_structure
    create_templates_structure
    create_tests_structure
    create_docs_structure
    create_ai_structure
    create_languages_structure
    create_github_structure
    create_husky_structure

    # 설정 파일 생성
    create_gitignore
    create_editorconfig
    create_readme
    create_license
    create_changelog

    # 권한 설정
    set_permissions

    # 검증
    verify_structure

    # 최종 보고서
    print_summary
}

# 스크립트 실행
main

exit 0

#!/bin/bash
# vscode-setup-check.sh
# VS Code 설정 검증 스크립트

echo "=========================================="
echo "🔍 VS Code 설정 검증 시작..."
echo "=========================================="
echo ""

# 1. VS Code 설치 확인
echo "1️⃣  VS Code 설치 확인"
echo "------------------------------------------"
if command -v code &> /dev/null; then
    VERSION=$(code --version | head -n 1)
    echo "✅ VS Code 설치됨: $VERSION"
else
    echo "❌ VS Code가 설치되지 않음"
    echo "   설치 방법: https://code.visualstudio.com/download"
    exit 1
fi
echo ""

# 2. 필수 확장 확인
echo "2️⃣  필수 확장 설치 확인 (우선순위 높음)"
echo "------------------------------------------"
REQUIRED_EXTENSIONS=(
    "bmewburn.vscode-intelephense-client:PHP Intelephense"
    "johnbillion.vscode-wordpress-hooks:WordPress Hooks IntelliSense"
    "xdebug.php-debug:PHP Debug"
    "claudiosanches.woocommerce-snippets:WooCommerce Snippets"
    "wordpresstoolbox.wordpress-toolbox:WordPress Toolbox"
    "eamodio.gitlens:GitLens"
    "rangav.vscode-thunder-client:Thunder Client"
    "esbenp.prettier-vscode:Prettier"
)

INSTALLED_COUNT=0
TOTAL_COUNT=${#REQUIRED_EXTENSIONS[@]}

for ext_info in "${REQUIRED_EXTENSIONS[@]}"; do
    IFS=':' read -r ext_id ext_name <<< "$ext_info"
    if code --list-extensions | grep -q "$ext_id"; then
        echo "✅ $ext_name"
        ((INSTALLED_COUNT++))
    else
        echo "❌ $ext_name (미설치)"
        echo "   설치 명령: code --install-extension $ext_id"
    fi
done

echo ""
echo "📊 설치 현황: $INSTALLED_COUNT / $TOTAL_COUNT"
echo ""

# 3. 설정 파일 확인
echo "3️⃣  설정 파일 존재 확인"
echo "------------------------------------------"
CONFIG_FILES=(
    ".vscode/settings.json:워크스페이스 설정"
    ".vscode/launch.json:디버그 설정"
    ".vscode/extensions.json:권장 확장 목록"
    ".vscode/tasks.json:빌드 태스크"
    ".editorconfig:에디터 설정"
    "xdebug.ini:XDebug 설정"
)

CONFIG_COUNT=0
CONFIG_TOTAL=${#CONFIG_FILES[@]}

for file_info in "${CONFIG_FILES[@]}"; do
    IFS=':' read -r file_path file_desc <<< "$file_info"
    if [ -f "/home/ubuntu/WooCommerce/$file_path" ]; then
        echo "✅ $file_desc ($file_path)"
        ((CONFIG_COUNT++))
    else
        echo "❌ $file_desc ($file_path) 없음"
    fi
done

echo ""
echo "📊 설정 파일: $CONFIG_COUNT / $CONFIG_TOTAL"
echo ""

# 4. PHP 실행 파일 확인
echo "4️⃣  PHP 환경 확인"
echo "------------------------------------------"
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | head -n 1)
    echo "✅ PHP 설치됨: $PHP_VERSION"

    # XDebug 확인
    if php -m | grep -q "xdebug"; then
        echo "✅ XDebug 확장 로드됨"
    else
        echo "⚠️  XDebug 확장 없음 (디버깅 제한)"
    fi
else
    echo "⚠️  PHP가 설치되지 않음 (로컬 디버깅 제한)"
fi
echo ""

# 5. PHPCS 확인
echo "5️⃣  코드 품질 도구 확인"
echo "------------------------------------------"
if command -v phpcs &> /dev/null; then
    PHPCS_VERSION=$(phpcs --version)
    echo "✅ PHPCS 설치됨: $PHPCS_VERSION"

    # WordPress Coding Standards 확인
    if phpcs -i | grep -q "WordPress"; then
        echo "✅ WordPress Coding Standards 설치됨"
    else
        echo "⚠️  WordPress Coding Standards 미설치"
        echo "   설치 가이드: https://github.com/WordPress/WordPress-Coding-Standards"
    fi
else
    echo "⚠️  PHPCS 미설치 - WordPress Coding Standards 사용 불가"
    echo "   설치 명령: composer global require squizlabs/php_codesniffer"
fi
echo ""

# 6. Docker 확인
echo "6️⃣  Docker 환경 확인"
echo "------------------------------------------"
if command -v docker &> /dev/null; then
    DOCKER_VERSION=$(docker --version)
    echo "✅ Docker 설치됨: $DOCKER_VERSION"

    if command -v docker-compose &> /dev/null; then
        COMPOSE_VERSION=$(docker-compose --version)
        echo "✅ Docker Compose 설치됨: $COMPOSE_VERSION"
    else
        echo "⚠️  Docker Compose 미설치"
    fi
else
    echo "⚠️  Docker 미설치 (컨테이너 개발 환경 불가)"
fi
echo ""

# 7. Git 확인
echo "7️⃣  Git 환경 확인"
echo "------------------------------------------"
if command -v git &> /dev/null; then
    GIT_VERSION=$(git --version)
    echo "✅ Git 설치됨: $GIT_VERSION"

    if [ -d "/home/ubuntu/WooCommerce/.git" ]; then
        echo "✅ Git 저장소 초기화됨"
    else
        echo "⚠️  Git 저장소 미초기화 (git init 필요)"
    fi
else
    echo "❌ Git 미설치"
fi
echo ""

# 8. 종합 평가
echo "=========================================="
echo "📋 종합 평가"
echo "=========================================="

SCORE=0
MAX_SCORE=100

# VS Code 설치 (20점)
if command -v code &> /dev/null; then
    ((SCORE+=20))
fi

# 필수 확장 (40점)
EXTENSION_SCORE=$((INSTALLED_COUNT * 40 / TOTAL_COUNT))
((SCORE+=EXTENSION_SCORE))

# 설정 파일 (20점)
CONFIG_SCORE=$((CONFIG_COUNT * 20 / CONFIG_TOTAL))
((SCORE+=CONFIG_SCORE))

# PHP (10점)
if command -v php &> /dev/null; then
    ((SCORE+=10))
fi

# PHPCS (5점)
if command -v phpcs &> /dev/null; then
    ((SCORE+=5))
fi

# Docker (5점)
if command -v docker &> /dev/null; then
    ((SCORE+=5))
fi

echo "점수: $SCORE / $MAX_SCORE"
echo ""

if [ $SCORE -ge 90 ]; then
    echo "🎉 우수! VS Code 개발 환경이 완벽하게 구성되었습니다."
elif [ $SCORE -ge 70 ]; then
    echo "✅ 양호! 기본 개발이 가능합니다. 몇 가지 추가 설정을 권장합니다."
elif [ $SCORE -ge 50 ]; then
    echo "⚠️  보통! 필수 구성 요소가 부족합니다. 추가 설치가 필요합니다."
else
    echo "❌ 불충분! 개발 환경 설정이 크게 부족합니다. 가이드를 참조하세요."
fi

echo ""
echo "=========================================="
echo "📚 다음 단계"
echo "=========================================="
echo "1. 누락된 확장 설치: 위 목록의 '미설치' 항목 설치"
echo "2. PHPCS 설치: composer global require squizlabs/php_codesniffer"
echo "3. WordPress Coding Standards 설치"
echo "4. VS Code 재시작: code . --reuse-window"
echo "5. 상세 가이드: docs/PHASE1_TASK_C_IDE_SETUP.md"
echo ""
echo "✅ 검증 완료!"

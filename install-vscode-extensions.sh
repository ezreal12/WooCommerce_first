#!/bin/bash
# install-vscode-extensions.sh
# VS Code 확장 일괄 설치 스크립트

echo "=========================================="
echo "🚀 VS Code 확장 일괄 설치 시작"
echo "=========================================="
echo ""

# VS Code 설치 확인
if ! command -v code &> /dev/null; then
    echo "❌ VS Code가 설치되지 않았습니다."
    echo "   먼저 VS Code를 설치해주세요: https://code.visualstudio.com/"
    exit 1
fi

echo "✅ VS Code 버전: $(code --version | head -n 1)"
echo ""

# 확장 목록
EXTENSIONS=(
    # PHP 개발 핵심
    "bmewburn.vscode-intelephense-client"
    "zobo.php-intellisense"
    "xdebug.php-debug"
    "felixfbecker.php-debug"

    # WordPress/WooCommerce
    "wordpresstoolbox.wordpress-toolbox"
    "johnbillion.vscode-wordpress-hooks"
    "claudiosanches.wordpress-snippets"
    "tungvn.wordpress-snippet"
    "claudiosanches.woocommerce-snippets"

    # 코드 품질 및 포맷팅
    "dbaeumer.vscode-eslint"
    "esbenp.prettier-vscode"
    "editorconfig.editorconfig"
    "phpcs.vscode-phpcs"
    "ikappas.phpcs"

    # Git 도구
    "eamodio.gitlens"
    "donjayamanne.githistory"
    "mhutchie.git-graph"

    # API 테스트
    "rangav.vscode-thunder-client"
    "humao.rest-client"

    # 유틸리티
    "streetsidesoftware.code-spell-checker"
    "gruntfuggly.todo-tree"
    "aaron-bond.better-comments"
    "shardulm94.trailing-spaces"
    "mechatroner.rainbow-csv"

    # Docker
    "ms-azuretools.vscode-docker"
    "ms-vscode-remote.remote-containers"
)

TOTAL=${#EXTENSIONS[@]}
SUCCESS=0
SKIP=0
FAIL=0

echo "📦 총 $TOTAL개 확장 설치 예정..."
echo ""

# 각 확장 설치
for i in "${!EXTENSIONS[@]}"; do
    EXT="${EXTENSIONS[$i]}"
    NUM=$((i+1))

    echo "[$NUM/$TOTAL] $EXT"

    # 이미 설치되었는지 확인
    if code --list-extensions | grep -q "^$EXT$"; then
        echo "   ⏭️  이미 설치됨 (건너뜀)"
        ((SKIP++))
        continue
    fi

    # 설치 시도
    if code --install-extension "$EXT" --force > /dev/null 2>&1; then
        echo "   ✅ 설치 완료"
        ((SUCCESS++))
    else
        echo "   ❌ 설치 실패"
        ((FAIL++))
    fi

    # API 속도 제한 방지
    sleep 0.5
done

echo ""
echo "=========================================="
echo "📊 설치 결과"
echo "=========================================="
echo "✅ 성공: $SUCCESS"
echo "⏭️  건너뜀: $SKIP (이미 설치됨)"
echo "❌ 실패: $FAIL"
echo "📦 총: $TOTAL"
echo ""

if [ $FAIL -eq 0 ]; then
    echo "🎉 모든 확장이 성공적으로 설치되었습니다!"
    echo ""
    echo "다음 단계:"
    echo "1. VS Code 재시작: code . --reuse-window"
    echo "2. 설정 검증: ./vscode-setup-check.sh"
    echo "3. 가이드 참조: docs/PHASE1_TASK_C_IDE_SETUP.md"
else
    echo "⚠️  일부 확장 설치에 실패했습니다."
    echo "   VS Code 마켓플레이스에서 수동으로 설치해주세요."
    echo "   또는 다시 실행해보세요: ./install-vscode-extensions.sh"
fi

echo ""
echo "✅ 스크립트 완료!"

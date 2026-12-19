# WooCommerce 플러그인 개발을 위한 VS Code IDE 완전 설정 가이드

> **작성일**: 2025-11-11
> **대상**: WooCommerce 플러그인 개발자 (초보자 포함)
> **목적**: VS Code를 WooCommerce/WordPress 개발 환경으로 최적화

---

## 📋 목차

1. [VS Code 설치 및 기본 설정](#1-vs-code-설치-및-기본-설정)
2. [필수 확장 설치 (20개)](#2-필수-확장-설치-20개)
3. [워크스페이스 설정](#3-워크스페이스-설정)
4. [디버그 설정 (XDebug)](#4-디버그-설정-xdebug)
5. [추천 Extensions Pack 구성](#5-추천-extensions-pack-구성)
6. [폴더 구조 및 설정 검증](#6-폴더-구조-및-설정-검증)

---

## 1. VS Code 설치 및 기본 설정

### 1.1 VS Code 설치

**Linux (Ubuntu/Debian)**
```bash
# Microsoft GPG 키 추가
wget -qO- https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor > packages.microsoft.gpg
sudo install -D -o root -g root -m 644 packages.microsoft.gpg /etc/apt/keyrings/packages.microsoft.gpg

# VS Code 저장소 추가
sudo sh -c 'echo "deb [arch=amd64,arm64,armhf signed-by=/etc/apt/keyrings/packages.microsoft.gpg] https://packages.microsoft.com/repos/code stable main" > /etc/apt/sources.list.d/vscode.list'

# 설치
sudo apt update
sudo apt install code -y

# 확인
code --version
```

**macOS**
```bash
# Homebrew 사용
brew install --cask visual-studio-code

# 확인
code --version
```

**Windows**
- https://code.visualstudio.com/download 에서 Installer 다운로드
- 설치 시 "Add to PATH" 옵션 체크 필수

### 1.2 기본 설정 확인

```bash
# VS Code 실행
code .

# 명령 팔레트 열기 (Ctrl+Shift+P 또는 Cmd+Shift+P)
# "Preferences: Open Settings (JSON)" 입력
```

---

## 2. 필수 확장 설치 (20개)

### 2.1 일괄 설치 명령어

**터미널에서 한 번에 설치** (권장)

```bash
# PHP 개발 핵심 확장
code --install-extension bmewburn.vscode-intelephense-client
code --install-extension zobo.php-intellisense
code --install-extension felixfbecker.php-debug
code --install-extension xdebug.php-debug

# WordPress 전용 확장
code --install-extension wordpresstoolbox.wordpress-toolbox
code --install-extension johnbillion.vscode-wordpress-hooks
code --install-extension claudiosanches.wordpress-snippets
code --install-extension tungvn.wordpress-snippet

# WooCommerce 전용
code --install-extension claudiosanches.woocommerce-snippets

# 코드 품질 및 포맷팅
code --install-extension dbaeumer.vscode-eslint
code --install-extension esbenp.prettier-vscode
code --install-extension editorconfig.editorconfig
code --install-extension phpcs.vscode-phpcs
code --install-extension ikappas.phpcs

# Git 도구
code --install-extension eamodio.gitlens
code --install-extension donjayamanne.githistory
code --install-extension mhutchie.git-graph

# API 테스트
code --install-extension rangav.vscode-thunder-client
code --install-extension humao.rest-client

# 유틸리티
code --install-extension streetsidesoftware.code-spell-checker
code --install-extension gruntfuggly.todo-tree
code --install-extension aaron-bond.better-comments
code --install-extension shardulm94.trailing-spaces
code --install-extension mechatroner.rainbow-csv

# Docker 지원
code --install-extension ms-azuretools.vscode-docker
code --install-extension ms-vscode-remote.remote-containers
```

### 2.2 확장별 상세 설명

| 확장 ID | 이름 | 용도 | 우선순위 |
|---------|------|------|----------|
| `bmewburn.vscode-intelephense-client` | **PHP Intelephense** | PHP 자동완성, 정의 이동, 타입 추론 | ⭐⭐⭐⭐⭐ |
| `johnbillion.vscode-wordpress-hooks` | **WordPress Hooks IntelliSense** | WP 훅/필터 자동완성 | ⭐⭐⭐⭐⭐ |
| `xdebug.php-debug` | **PHP Debug** | XDebug 디버깅 (브레이크포인트, 변수 검사) | ⭐⭐⭐⭐⭐ |
| `claudiosanches.woocommerce-snippets` | **WooCommerce Snippets** | WooCommerce 코드 스니펫 | ⭐⭐⭐⭐⭐ |
| `wordpresstoolbox.wordpress-toolbox` | **WordPress Toolbox** | WP 함수 자동완성, 코드 생성 | ⭐⭐⭐⭐ |
| `eamodio.gitlens` | **GitLens** | Git 히스토리, blame, 비교 | ⭐⭐⭐⭐ |
| `rangav.vscode-thunder-client` | **Thunder Client** | REST API 테스트 (Postman 대체) | ⭐⭐⭐⭐ |
| `esbenp.prettier-vscode` | **Prettier** | 코드 자동 포맷팅 | ⭐⭐⭐⭐ |
| `dbaeumer.vscode-eslint` | **ESLint** | JavaScript 린팅 | ⭐⭐⭐ |
| `phpcs.vscode-phpcs` | **PHP_CodeSniffer** | PHP 코딩 표준 검사 (WordPress Coding Standards) | ⭐⭐⭐⭐ |
| `streetsidesoftware.code-spell-checker` | **Code Spell Checker** | 오타 검사 | ⭐⭐⭐ |
| `gruntfuggly.todo-tree` | **Todo Tree** | TODO/FIXME 주석 추적 | ⭐⭐⭐ |
| `ms-azuretools.vscode-docker` | **Docker** | Docker 컨테이너 관리 | ⭐⭐⭐ |
| `humao.rest-client` | **REST Client** | .http 파일로 API 테스트 | ⭐⭐⭐ |
| `aaron-bond.better-comments` | **Better Comments** | 주석 하이라이팅 | ⭐⭐ |
| `shardulm94.trailing-spaces` | **Trailing Spaces** | 후행 공백 하이라이팅 | ⭐⭐ |
| `mechatroner.rainbow-csv` | **Rainbow CSV** | CSV 파일 컬러링 | ⭐⭐ |
| `donjayamanne.githistory` | **Git History** | Git 로그 시각화 | ⭐⭐ |
| `mhutchie.git-graph` | **Git Graph** | Git 브랜치 그래프 | ⭐⭐ |
| `editorconfig.editorconfig` | **EditorConfig** | 에디터 설정 표준화 | ⭐⭐ |

### 2.3 설치 확인

```bash
# 설치된 확장 목록 확인
code --list-extensions

# 특정 확장 검증
code --list-extensions | grep "intelephense"
code --list-extensions | grep "wordpress"
```

---

## 3. 워크스페이스 설정

### 3.1 .vscode/settings.json 생성

**경로**: `/home/ubuntu/WooCommerce/.vscode/settings.json`

```bash
# 파일 생성 명령어
cat > /home/ubuntu/WooCommerce/.vscode/settings.json << 'EOF'
{
  // ========================================
  // PHP 설정 (Intelephense)
  // ========================================
  "php.suggest.basic": false,
  "intelephense.stubs": [
    "apache",
    "bcmath",
    "bz2",
    "calendar",
    "com_dotnet",
    "Core",
    "ctype",
    "curl",
    "date",
    "dba",
    "dom",
    "enchant",
    "exif",
    "FFI",
    "fileinfo",
    "filter",
    "fpm",
    "ftp",
    "gd",
    "gettext",
    "gmp",
    "hash",
    "iconv",
    "imap",
    "intl",
    "json",
    "ldap",
    "libxml",
    "mbstring",
    "meta",
    "mysqli",
    "oci8",
    "odbc",
    "openssl",
    "pcntl",
    "pcre",
    "PDO",
    "pdo_ibm",
    "pdo_mysql",
    "pdo_pgsql",
    "pdo_sqlite",
    "pgsql",
    "Phar",
    "posix",
    "pspell",
    "readline",
    "Reflection",
    "session",
    "shmop",
    "SimpleXML",
    "snmp",
    "soap",
    "sockets",
    "sodium",
    "SPL",
    "sqlite3",
    "standard",
    "superglobals",
    "sysvmsg",
    "sysvsem",
    "sysvshm",
    "tidy",
    "tokenizer",
    "xml",
    "xmlreader",
    "xmlrpc",
    "xmlwriter",
    "xsl",
    "Zend OPcache",
    "zip",
    "zlib",
    "wordpress",
    "woocommerce"
  ],
  "intelephense.files.maxSize": 5000000,
  "intelephense.environment.includePaths": [
    "/home/ubuntu/WooCommerce/vendor",
    "/home/ubuntu/WooCommerce/wordpress",
    "/home/ubuntu/WooCommerce/wp-content/plugins"
  ],
  "intelephense.completion.triggerParameterHints": true,
  "intelephense.completion.insertUseDeclaration": true,
  "intelephense.diagnostics.undefinedFunctions": false,
  "intelephense.diagnostics.undefinedConstants": false,
  "intelephense.diagnostics.undefinedClassConstants": false,

  // ========================================
  // WordPress 설정
  // ========================================
  "wordpress-toolbox.textDomain": "your-plugin-textdomain",
  "wordpress-toolbox.prefix": "your_prefix",
  "wordpress-hooks.enable": true,

  // ========================================
  // PHP CodeSniffer (PHPCS) 설정
  // ========================================
  "phpcs.enable": true,
  "phpcs.standard": "WordPress",
  "phpcs.executablePath": "/usr/local/bin/phpcs",
  "phpcs.showSources": true,
  "phpcs.showWarnings": true,
  "phpcs.errorSeverity": 5,
  "phpcs.warningSeverity": 5,
  "phpcs.ignorePatterns": [
    "*/vendor/*",
    "*/node_modules/*",
    "*/wordpress/*"
  ],

  // ========================================
  // PHP Debug (XDebug) 설정
  // ========================================
  "php.validate.executablePath": "/usr/bin/php",
  "php.debug.executablePath": "/usr/bin/php",

  // ========================================
  // 에디터 설정
  // ========================================
  "editor.formatOnSave": true,
  "editor.defaultFormatter": "esbenp.prettier-vscode",
  "editor.tabSize": 4,
  "editor.insertSpaces": false, // WordPress는 탭 사용
  "editor.detectIndentation": true,
  "editor.renderWhitespace": "boundary",
  "editor.rulers": [80, 120],
  "editor.wordWrap": "off",
  "editor.bracketPairColorization.enabled": true,
  "editor.guides.bracketPairs": true,
  "editor.codeActionsOnSave": {
    "source.fixAll.eslint": "explicit",
    "source.organizeImports": "explicit"
  },

  // ========================================
  // 파일별 포맷터 설정
  // ========================================
  "[php]": {
    "editor.defaultFormatter": "bmewburn.vscode-intelephense-client",
    "editor.formatOnSave": false, // PHPCS로 대체
    "editor.tabSize": 4,
    "editor.insertSpaces": false
  },
  "[javascript]": {
    "editor.defaultFormatter": "esbenp.prettier-vscode",
    "editor.tabSize": 2,
    "editor.insertSpaces": true
  },
  "[json]": {
    "editor.defaultFormatter": "esbenp.prettier-vscode",
    "editor.tabSize": 2,
    "editor.insertSpaces": true
  },
  "[markdown]": {
    "editor.defaultFormatter": "esbenp.prettier-vscode",
    "editor.wordWrap": "on"
  },

  // ========================================
  // 파일 제외 설정
  // ========================================
  "files.exclude": {
    "**/.git": true,
    "**/.svn": true,
    "**/.hg": true,
    "**/CVS": true,
    "**/.DS_Store": true,
    "**/node_modules": true,
    "**/vendor": true,
    "**/.phpcs.cache": true
  },
  "files.watcherExclude": {
    "**/.git/objects/**": true,
    "**/node_modules/**": true,
    "**/vendor/**": true,
    "**/wordpress/**": true
  },
  "search.exclude": {
    "**/node_modules": true,
    "**/vendor": true,
    "**/wordpress": true,
    "**/*.log": true
  },

  // ========================================
  // Git 설정
  // ========================================
  "git.autofetch": true,
  "git.confirmSync": false,
  "git.enableSmartCommit": true,
  "gitlens.codeLens.enabled": true,
  "gitlens.currentLine.enabled": true,

  // ========================================
  // Todo Tree 설정
  // ========================================
  "todo-tree.general.tags": [
    "TODO",
    "FIXME",
    "NOTE",
    "BUG",
    "HACK",
    "XXX",
    "[ ]",
    "[x]"
  ],
  "todo-tree.highlights.defaultHighlight": {
    "foreground": "white",
    "type": "text"
  },
  "todo-tree.highlights.customHighlight": {
    "TODO": {
      "icon": "check",
      "iconColour": "#0080ff"
    },
    "FIXME": {
      "icon": "alert",
      "iconColour": "#ff0000"
    },
    "BUG": {
      "icon": "bug",
      "iconColour": "#ff8c00"
    },
    "NOTE": {
      "icon": "note",
      "iconColour": "#00ff00"
    }
  },

  // ========================================
  // Better Comments 설정
  // ========================================
  "better-comments.tags": [
    {
      "tag": "!",
      "color": "#FF2D00",
      "strikethrough": false,
      "underline": false,
      "backgroundColor": "transparent",
      "bold": false,
      "italic": false
    },
    {
      "tag": "?",
      "color": "#3498DB",
      "strikethrough": false,
      "underline": false,
      "backgroundColor": "transparent",
      "bold": false,
      "italic": false
    },
    {
      "tag": "//",
      "color": "#474747",
      "strikethrough": true,
      "underline": false,
      "backgroundColor": "transparent",
      "bold": false,
      "italic": false
    },
    {
      "tag": "todo",
      "color": "#FF8C00",
      "strikethrough": false,
      "underline": false,
      "backgroundColor": "transparent",
      "bold": false,
      "italic": false
    },
    {
      "tag": "*",
      "color": "#98C379",
      "strikethrough": false,
      "underline": false,
      "backgroundColor": "transparent",
      "bold": false,
      "italic": false
    }
  ],

  // ========================================
  // 스펠링 체크 설정
  // ========================================
  "cSpell.language": "en",
  "cSpell.words": [
    "woocommerce",
    "wordpress",
    "wpdb",
    "nonce",
    "ajax",
    "escaping",
    "sanitizing",
    "autoload",
    "metabox",
    "enqueue",
    "dequeue",
    "uninstall",
    "multisite",
    "xmlns",
    "textdomain"
  ],
  "cSpell.enableFiletypes": [
    "php",
    "javascript",
    "markdown"
  ],

  // ========================================
  // Thunder Client 설정
  // ========================================
  "thunder-client.saveToWorkspace": true,
  "thunder-client.workspaceRelativePath": ".vscode/thunder-tests",

  // ========================================
  // 기타 설정
  // ========================================
  "files.eol": "\n",
  "files.trimTrailingWhitespace": true,
  "files.insertFinalNewline": true,
  "explorer.confirmDelete": false,
  "explorer.confirmDragAndDrop": false,
  "workbench.editor.enablePreview": false,
  "workbench.startupEditor": "newUntitledFile",
  "terminal.integrated.defaultProfile.linux": "bash"
}
EOF

echo "✅ .vscode/settings.json 생성 완료"
```

### 3.2 .editorconfig 생성

**경로**: `/home/ubuntu/WooCommerce/.editorconfig`

```bash
cat > /home/ubuntu/WooCommerce/.editorconfig << 'EOF'
# EditorConfig for WooCommerce Plugin Development
# https://editorconfig.org

root = true

[*]
charset = utf-8
end_of_line = lf
insert_final_newline = true
trim_trailing_whitespace = true

# WordPress PHP Standards
[*.php]
indent_style = tab
indent_size = 4

# JavaScript/JSON
[*.{js,json}]
indent_style = space
indent_size = 2

# YAML
[*.{yml,yaml}]
indent_style = space
indent_size = 2

# Markdown
[*.md]
trim_trailing_whitespace = false
EOF

echo "✅ .editorconfig 생성 완료"
```

---

## 4. 디버그 설정 (XDebug)

### 4.1 .vscode/launch.json 생성

**경로**: `/home/ubuntu/WooCommerce/.vscode/launch.json`

```bash
cat > /home/ubuntu/WooCommerce/.vscode/launch.json << 'EOF'
{
  "version": "0.2.0",
  "configurations": [
    {
      "name": "Listen for XDebug (Docker)",
      "type": "php",
      "request": "launch",
      "port": 9003,
      "pathMappings": {
        "/var/www/html/wp-content/plugins/your-plugin": "${workspaceFolder}/src",
        "/var/www/html": "${workspaceFolder}/wordpress"
      },
      "log": true,
      "xdebugSettings": {
        "max_data": 65535,
        "show_hidden": 1,
        "max_children": 100,
        "max_depth": 5
      },
      "hostname": "0.0.0.0"
    },
    {
      "name": "Listen for XDebug (Local)",
      "type": "php",
      "request": "launch",
      "port": 9003,
      "pathMappings": {
        "/var/www/html/wp-content/plugins/your-plugin": "${workspaceFolder}/src"
      },
      "log": true
    },
    {
      "name": "Launch Current File",
      "type": "php",
      "request": "launch",
      "program": "${file}",
      "cwd": "${fileDirname}",
      "port": 9003,
      "runtimeArgs": [
        "-dxdebug.start_with_request=yes"
      ],
      "env": {
        "XDEBUG_MODE": "debug,develop",
        "XDEBUG_CONFIG": "client_port=9003"
      }
    },
    {
      "name": "Debug WP-CLI Command",
      "type": "php",
      "request": "launch",
      "program": "/usr/local/bin/wp",
      "args": [
        "plugin",
        "list"
      ],
      "cwd": "${workspaceFolder}",
      "port": 9003,
      "runtimeArgs": [
        "-dxdebug.start_with_request=yes"
      ]
    }
  ]
}
EOF

echo "✅ .vscode/launch.json 생성 완료"
```

### 4.2 XDebug 설정 (Docker 환경)

**docker-compose.yml 예제** (WordPress + XDebug)

```yaml
version: '3.8'

services:
  wordpress:
    image: wordpress:latest
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db:3306
      WORDPRESS_DB_USER: wordpress
      WORDPRESS_DB_PASSWORD: ${WORDPRESS_DB_PASSWORD}
      WORDPRESS_DB_NAME: wordpress
      XDEBUG_CONFIG: "client_host=host.docker.internal remote_enable=1"
      XDEBUG_MODE: debug
    volumes:
      - ./src:/var/www/html/wp-content/plugins/your-plugin
      - ./xdebug.ini:/usr/local/etc/php/conf.d/xdebug.ini

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
      MYSQL_DATABASE: wordpress
      MYSQL_USER: wordpress
      MYSQL_PASSWORD: ${MYSQL_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

**xdebug.ini 파일**

```bash
cat > /home/ubuntu/WooCommerce/xdebug.ini << 'EOF'
[xdebug]
zend_extension=xdebug.so
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_host=host.docker.internal
xdebug.client_port=9003
xdebug.idekey=VSCODE
xdebug.log=/tmp/xdebug.log
xdebug.log_level=7
EOF

echo "✅ xdebug.ini 생성 완료"
```

### 4.3 디버깅 사용 방법

1. **브레이크포인트 설정**
   - PHP 파일에서 라인 번호 왼쪽 클릭 (빨간 점 표시)

2. **디버그 시작**
   - `F5` 키 또는 Run > Start Debugging
   - "Listen for XDebug (Docker)" 선택

3. **브라우저에서 XDebug 트리거**
   ```bash
   # 크롬 확장: Xdebug Helper 설치
   # URL에 쿼리 추가
   http://localhost:8080/?XDEBUG_SESSION_START=VSCODE
   ```

4. **변수 검사**
   - Variables 패널에서 현재 스코프 변수 확인
   - Watch 패널에서 표현식 평가

5. **디버그 콘솔**
   - 하단 Debug Console에서 PHP 표현식 실행

---

## 5. 추천 Extensions Pack 구성

### 5.1 extensions.json 생성

**경로**: `/home/ubuntu/WooCommerce/.vscode/extensions.json`

```bash
cat > /home/ubuntu/WooCommerce/.vscode/extensions.json << 'EOF'
{
  "recommendations": [
    // PHP 개발
    "bmewburn.vscode-intelephense-client",
    "zobo.php-intellisense",
    "xdebug.php-debug",
    "felixfbecker.php-debug",

    // WordPress/WooCommerce
    "wordpresstoolbox.wordpress-toolbox",
    "johnbillion.vscode-wordpress-hooks",
    "claudiosanches.wordpress-snippets",
    "tungvn.wordpress-snippet",
    "claudiosanches.woocommerce-snippets",

    // 코드 품질
    "dbaeumer.vscode-eslint",
    "esbenp.prettier-vscode",
    "editorconfig.editorconfig",
    "phpcs.vscode-phpcs",
    "ikappas.phpcs",

    // Git
    "eamodio.gitlens",
    "donjayamanne.githistory",
    "mhutchie.git-graph",

    // API 테스트
    "rangav.vscode-thunder-client",
    "humao.rest-client",

    // 유틸리티
    "streetsidesoftware.code-spell-checker",
    "gruntfuggly.todo-tree",
    "aaron-bond.better-comments",
    "shardulm94.trailing-spaces",
    "mechatroner.rainbow-csv",

    // Docker
    "ms-azuretools.vscode-docker",
    "ms-vscode-remote.remote-containers"
  ],
  "unwantedRecommendations": [
    "felixfbecker.php-intellisense" // Intelephense와 충돌
  ]
}
EOF

echo "✅ .vscode/extensions.json 생성 완료"
```

### 5.2 팀원에게 확장 설치 권장

팀원이 프로젝트를 열면 VS Code가 자동으로 권장 확장 설치를 제안합니다.

**수동 설치 안내**:
```bash
# 프로젝트 루트에서
code --install-extension-pack .vscode/extensions.json
```

---

## 6. 폴더 구조 및 설정 검증

### 6.1 권장 워크스페이스 폴더 구조

```
WooCommerce/
├── .vscode/
│   ├── settings.json           # 워크스페이스 설정
│   ├── launch.json             # 디버그 설정
│   ├── extensions.json         # 권장 확장 목록
│   ├── tasks.json              # 빌드 태스크 (선택)
│   └── thunder-tests/          # Thunder Client 테스트 (자동 생성)
├── .editorconfig               # 에디터 설정 표준
├── .gitignore
├── docker-compose.yml          # Docker 환경
├── xdebug.ini                  # XDebug 설정
├── src/                        # 플러그인 소스코드
│   ├── your-plugin.php         # 메인 플러그인 파일
│   ├── includes/               # 핵심 클래스
│   ├── admin/                  # 관리자 페이지
│   ├── public/                 # 프론트엔드
│   └── assets/                 # JS/CSS
├── tests/                      # 유닛 테스트
├── docs/                       # 문서
├── wordpress/                  # WordPress 코어 (심볼릭 링크)
└── README.md
```

### 6.2 설정 검증 체크리스트

**터미널에서 검증 스크립트 실행**

```bash
#!/bin/bash
# vscode-setup-check.sh

echo "🔍 VS Code 설정 검증 시작..."

# 1. VS Code 설치 확인
if command -v code &> /dev/null; then
    echo "✅ VS Code 설치됨: $(code --version | head -n 1)"
else
    echo "❌ VS Code가 설치되지 않음"
    exit 1
fi

# 2. 필수 확장 확인
REQUIRED_EXTENSIONS=(
    "bmewburn.vscode-intelephense-client"
    "johnbillion.vscode-wordpress-hooks"
    "xdebug.php-debug"
    "claudiosanches.woocommerce-snippets"
    "rangav.vscode-thunder-client"
)

for ext in "${REQUIRED_EXTENSIONS[@]}"; do
    if code --list-extensions | grep -q "$ext"; then
        echo "✅ $ext 설치됨"
    else
        echo "❌ $ext 미설치 - 'code --install-extension $ext' 실행 필요"
    fi
done

# 3. 설정 파일 확인
CONFIG_FILES=(
    ".vscode/settings.json"
    ".vscode/launch.json"
    ".vscode/extensions.json"
    ".editorconfig"
)

for file in "${CONFIG_FILES[@]}"; do
    if [ -f "/home/ubuntu/WooCommerce/$file" ]; then
        echo "✅ $file 존재"
    else
        echo "❌ $file 없음"
    fi
done

# 4. PHP 실행 파일 확인
if command -v php &> /dev/null; then
    echo "✅ PHP 설치됨: $(php -v | head -n 1)"
else
    echo "⚠️  PHP가 설치되지 않음 (디버깅 제한)"
fi

# 5. PHPCS 확인
if command -v phpcs &> /dev/null; then
    echo "✅ PHPCS 설치됨: $(phpcs --version)"
else
    echo "⚠️  PHPCS 미설치 - WordPress Coding Standards 사용 불가"
fi

echo ""
echo "🎉 검증 완료!"
```

**실행 방법**:
```bash
chmod +x vscode-setup-check.sh
./vscode-setup-check.sh
```

### 6.3 최종 확인 단계

1. **VS Code 재시작**
   ```bash
   code . --reuse-window
   ```

2. **확장 활성화 확인**
   - `Ctrl+Shift+P` → "Developer: Show Running Extensions" 실행
   - Intelephense, WordPress Hooks, PHP Debug 활성화 확인

3. **PHP IntelliSense 테스트**
   ```php
   <?php
   // 타이핑 시 자동완성 확인
   add_action( // 자동완성 메뉴 표시
   wp_get_current_user(); // 정의 이동 (F12) 가능
   ```

4. **디버깅 테스트**
   - F5 키로 "Listen for XDebug" 시작
   - 브레이크포인트 설정 후 WordPress 페이지 로드
   - 브레이크포인트에서 정지 확인

5. **Thunder Client 테스트**
   - 사이드바에서 Thunder Client 아이콘 클릭
   - New Request → GET `http://localhost:8080/wp-json/wp/v2/posts`
   - 응답 확인

---

## 7. 고급 설정 (선택 사항)

### 7.1 tasks.json (빌드 태스크)

**경로**: `/home/ubuntu/WooCommerce/.vscode/tasks.json`

```json
{
  "version": "2.0.0",
  "tasks": [
    {
      "label": "PHPCS - Check WordPress Standards",
      "type": "shell",
      "command": "phpcs",
      "args": [
        "--standard=WordPress",
        "--extensions=php",
        "--ignore=*/vendor/*,*/node_modules/*",
        "${workspaceFolder}/src"
      ],
      "problemMatcher": {
        "owner": "php",
        "fileLocation": "absolute",
        "pattern": {
          "regexp": "^(.*):(\\d+):(\\d+):\\s+(warning|error)\\s+-\\s+(.*)$",
          "file": 1,
          "line": 2,
          "column": 3,
          "severity": 4,
          "message": 5
        }
      },
      "group": {
        "kind": "test",
        "isDefault": true
      }
    },
    {
      "label": "PHPCBF - Auto Fix Coding Standards",
      "type": "shell",
      "command": "phpcbf",
      "args": [
        "--standard=WordPress",
        "${workspaceFolder}/src"
      ]
    },
    {
      "label": "Run PHPUnit Tests",
      "type": "shell",
      "command": "vendor/bin/phpunit",
      "args": [
        "--testdox"
      ],
      "group": {
        "kind": "test"
      }
    },
    {
      "label": "Build Plugin ZIP",
      "type": "shell",
      "command": "bash",
      "args": [
        "-c",
        "cd src && zip -r ../your-plugin.zip . -x '*.git*' -x 'node_modules/*' -x 'tests/*'"
      ],
      "group": {
        "kind": "build",
        "isDefault": true
      }
    }
  ]
}
```

**실행 방법**:
- `Ctrl+Shift+B` → 빌드 태스크 실행
- `Ctrl+Shift+P` → "Tasks: Run Task" → 태스크 선택

### 7.2 키보드 단축키 커스터마이징

**경로**: `Preferences: Open Keyboard Shortcuts (JSON)`

```json
[
  {
    "key": "ctrl+shift+f",
    "command": "phpcs.fixFile",
    "when": "editorLangId == php"
  },
  {
    "key": "ctrl+shift+t",
    "command": "workbench.action.tasks.runTask",
    "args": "Run PHPUnit Tests"
  },
  {
    "key": "f10",
    "command": "workbench.debug.action.focusRepl"
  }
]
```

### 7.3 스니펫 커스터마이징

**경로**: `Preferences: Configure User Snippets` → `php.json`

```json
{
  "WooCommerce Action Hook": {
    "prefix": "wcaction",
    "body": [
      "add_action( '${1:woocommerce_hook}', '${2:callback_function}', ${3:10}, ${4:1} );",
      "",
      "function ${2:callback_function}( $${5:args} ) {",
      "\t${0:// Your code here}",
      "}"
    ],
    "description": "WooCommerce action hook with callback"
  },
  "WooCommerce Filter Hook": {
    "prefix": "wcfilter",
    "body": [
      "add_filter( '${1:woocommerce_filter}', '${2:callback_function}', ${3:10}, ${4:1} );",
      "",
      "function ${2:callback_function}( $${5:value} ) {",
      "\t${0:// Modify and return value}",
      "\treturn $${5:value};",
      "}"
    ],
    "description": "WooCommerce filter hook with callback"
  },
  "Register Custom Post Type": {
    "prefix": "wpcpt",
    "body": [
      "add_action( 'init', '${1:register_custom_post_type}' );",
      "",
      "function ${1:register_custom_post_type}() {",
      "\tregister_post_type( '${2:post_type}',",
      "\t\tarray(",
      "\t\t\t'labels'      => array(",
      "\t\t\t\t'name'          => __( '${3:Post Type}', '${4:textdomain}' ),",
      "\t\t\t\t'singular_name' => __( '${3:Post Type}', '${4:textdomain}' ),",
      "\t\t\t),",
      "\t\t\t'public'      => true,",
      "\t\t\t'has_archive' => true,",
      "\t\t\t'supports'    => array( 'title', 'editor', 'thumbnail' ),",
      "\t\t)",
      "\t);",
      "}"
    ],
    "description": "Register WordPress custom post type"
  }
}
```

---

## 8. 트러블슈팅

### 8.1 일반적인 문제 해결

#### 문제 1: Intelephense가 WordPress 함수를 인식하지 못함

**해결 방법**:
```bash
# WordPress Stubs 설치
composer require --dev php-stubs/wordpress-stubs
composer require --dev php-stubs/woocommerce-stubs

# settings.json에 경로 추가
"intelephense.environment.includePaths": [
    "${workspaceFolder}/vendor/php-stubs"
]
```

#### 문제 2: XDebug 연결 실패

**확인 사항**:
1. Docker 컨테이너에서 XDebug 활성화 확인
   ```bash
   docker exec -it wordpress_container php -v
   # "with Xdebug" 표시 확인
   ```

2. 포트 충돌 확인
   ```bash
   lsof -i :9003
   # 다른 프로세스가 사용 중이면 종료
   ```

3. 방화벽 확인
   ```bash
   sudo ufw allow 9003/tcp
   ```

#### 문제 3: PHPCS가 작동하지 않음

**해결 방법**:
```bash
# Composer로 PHPCS 설치
composer global require "squizlabs/php_codesniffer=*"

# WordPress Coding Standards 설치
git clone https://github.com/WordPress/WordPress-Coding-Standards.git wpcs
phpcs --config-set installed_paths /path/to/wpcs

# 확인
phpcs -i
# 출력: WordPress, WordPress-Core, WordPress-Docs, WordPress-Extra
```

#### 문제 4: 확장이 비활성화됨

**해결 방법**:
```bash
# 확장 캐시 삭제
rm -rf ~/.vscode/extensions
code --list-extensions
code --install-extension bmewburn.vscode-intelephense-client

# VS Code 재시작
```

### 8.2 성능 최적화

**설정 추가** (대형 프로젝트):
```json
{
  "files.watcherExclude": {
    "**/vendor/**": true,
    "**/wordpress/**": true,
    "**/node_modules/**": true
  },
  "search.followSymlinks": false,
  "search.useIgnoreFiles": true,
  "intelephense.files.exclude": [
    "**/vendor/**",
    "**/wordpress/**",
    "**/node_modules/**"
  ]
}
```

---

## 9. 추가 리소스

### 9.1 공식 문서
- [VS Code PHP 설정 가이드](https://code.visualstudio.com/docs/languages/php)
- [Intelephense 문서](https://intelephense.com/)
- [XDebug 설정 가이드](https://xdebug.org/docs/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

### 9.2 커뮤니티 리소스
- [WooCommerce Developer Resources](https://github.com/woocommerce/woocommerce/wiki)
- [WordPress StackExchange](https://wordpress.stackexchange.com/)
- [VS Code 확장 마켓플레이스](https://marketplace.visualstudio.com/)

### 9.3 유용한 명령어 모음

```bash
# 확장 백업
code --list-extensions > extensions-backup.txt

# 확장 일괄 설치 (백업에서)
cat extensions-backup.txt | xargs -L 1 code --install-extension

# 설정 동기화 활성화
# Settings Sync 기능 사용 (VS Code 계정 로그인)

# 워크스페이스 설정 내보내기
cp .vscode/settings.json settings-backup.json
```

---

## 10. 체크리스트 (설정 완료 확인)

- [ ] VS Code 설치 완료 (`code --version` 확인)
- [ ] 20개 필수 확장 설치 완료
- [ ] `.vscode/settings.json` 생성 및 적용
- [ ] `.vscode/launch.json` XDebug 설정 완료
- [ ] `.vscode/extensions.json` 권장 확장 목록 생성
- [ ] `.editorconfig` 생성
- [ ] PHP IntelliSense 자동완성 작동 확인
- [ ] WordPress 함수 정의 이동 (F12) 테스트
- [ ] XDebug 브레이크포인트 디버깅 테스트
- [ ] Thunder Client API 요청 테스트
- [ ] PHPCS 코딩 표준 검사 작동 확인
- [ ] GitLens 커밋 히스토리 확인
- [ ] Todo Tree TODO 주석 추적 확인
- [ ] 스니펫 자동완성 테스트 (`wcaction`, `wcfilter`)
- [ ] 검증 스크립트 실행 (`vscode-setup-check.sh`)
- [ ] 팀원에게 설정 공유 (Git에 `.vscode/` 커밋)

---

## 11. 마무리

이 가이드를 완료하면 WooCommerce 플러그인 개발에 최적화된 VS Code 환경이 구축됩니다.

**다음 단계**:
1. **PHASE1_TASK_D**: 개발 환경 테스트 (Hello World 플러그인 작성 및 디버깅)
2. **PHASE1_TASK_E**: Git 워크플로우 설정 (브랜치 전략, 커밋 컨벤션)
3. **PHASE2**: 실제 플러그인 개발 시작 (Boilerplate 기반)

**질문/피드백**:
- 설정 중 문제 발생 시 GitHub Issues 또는 팀 채팅 활용
- 추가 확장 추천 환영 (팀 표준화 논의 후 추가)

**작성자**: Claude Code AI Assistant
**최종 업데이트**: 2025-11-11
**버전**: 1.0.0

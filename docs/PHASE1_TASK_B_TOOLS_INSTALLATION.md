# WooCommerce 플러그인 개발 필수 도구 설치 가이드

> **작성일**: 2025-11-11
> **대상 환경**: Linux (Ubuntu/Debian), macOS, Windows WSL2
> **목적**: WooCommerce 플러그인 개발을 위한 모든 필수 도구 설치

---

## 📋 목차

1. [설치 전 체크리스트](#설치-전-체크리스트)
2. [PHP 8.2+ 설치](#1-php-82-설치)
3. [Composer 설치](#2-composer-설치)
4. [Node.js 20 LTS 설치 (NVM)](#3-nodejs-20-lts-설치-nvm-사용)
5. [pnpm 설치](#4-pnpm-설치)
6. [WP-CLI 설치](#5-wp-cli-설치)
7. [설치 완료 체크리스트](#설치-완료-체크리스트)
8. [트러블슈팅](#트러블슈팅)

---

## 설치 전 체크리스트

### 현재 시스템 상태 확인

```bash
# 운영체제 확인
uname -a
lsb_release -a  # Ubuntu/Debian

# 현재 설치된 도구 확인
php --version
composer --version
node --version
pnpm --version
wp --version
```

### 권장 시스템 요구사항

- **OS**: Ubuntu 20.04+, macOS 11+, Windows 10+ (WSL2)
- **메모리**: 최소 4GB RAM (8GB 권장)
- **디스크**: 최소 10GB 여유 공간
- **권한**: sudo 권한 필요 (일부 설치에서)

---

## 1. PHP 8.2+ 설치

### 1.1 Ubuntu/Debian Linux

```bash
# 시스템 업데이트
sudo apt update && sudo apt upgrade -y

# PPA 저장소 추가 (최신 PHP 버전용)
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# PHP 8.2 및 필수 확장 설치
sudo apt install -y \
  php8.2 \
  php8.2-cli \
  php8.2-common \
  php8.2-curl \
  php8.2-mbstring \
  php8.2-mysql \
  php8.2-xml \
  php8.2-zip \
  php8.2-gd \
  php8.2-intl \
  php8.2-bcmath \
  php8.2-soap \
  php8.2-imagick

# 설치 확인
php --version
php -m | grep -E 'curl|mbstring|mysql|xml|zip'
```

**예상 출력**:
```
PHP 8.2.x (cli) (built: ...)
Copyright (c) The PHP Group
Zend Engine v4.2.x, ...
```

### 1.2 macOS (Homebrew)

```bash
# Homebrew 설치 (미설치 시)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# PHP 8.2 설치
brew install php@8.2

# PATH 설정 (.zshrc 또는 .bash_profile)
echo 'export PATH="/opt/homebrew/opt/php@8.2/bin:$PATH"' >> ~/.zshrc
echo 'export PATH="/opt/homebrew/opt/php@8.2/sbin:$PATH"' >> ~/.zshrc
source ~/.zshrc

# 설치 확인
php --version
```

### 1.3 Windows WSL2 (Ubuntu)

```bash
# WSL2에서 위 Ubuntu/Debian 명령어와 동일
sudo apt update
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2 php8.2-cli php8.2-common php8.2-curl php8.2-mbstring php8.2-mysql php8.2-xml php8.2-zip php8.2-gd php8.2-intl php8.2-bcmath

# 설치 확인
php --version
```

### 1.4 PHP 설정 최적화 (선택사항)

```bash
# php.ini 파일 위치 찾기
php --ini

# 주요 설정 확인/수정
sudo nano /etc/php/8.2/cli/php.ini
```

**권장 설정**:
```ini
memory_limit = 512M
max_execution_time = 300
upload_max_filesize = 64M
post_max_size = 64M
```

---

## 2. Composer 설치

### 2.1 공통 (Linux, macOS, WSL2)

```bash
# Composer 설치 스크립트 다운로드 및 실행
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

# 설치 파일 검증 (SHA-384 체크섬)
php -r "if (hash_file('sha384', 'composer-setup.php') === file_get_contents('https://composer.github.io/installer.sig')) { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"

# Composer 설치 (전역)
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# 설치 파일 정리
php -r "unlink('composer-setup.php');"

# 설치 확인
composer --version
```

**예상 출력**:
```
Composer version 2.x.x ...
```

### 2.2 설치 후 설정

```bash
# Composer 글로벌 bin 디렉토리 PATH 추가
echo 'export PATH="$HOME/.composer/vendor/bin:$PATH"' >> ~/.bashrc  # Linux/WSL
echo 'export PATH="$HOME/.composer/vendor/bin:$PATH"' >> ~/.zshrc   # macOS
source ~/.bashrc  # 또는 source ~/.zshrc

# Composer 자동완성 설치 (선택사항)
composer global require bamarni/symfony-console-autocomplete
composer-autocomplete --install
```

### 2.3 macOS 특정 설정

```bash
# Homebrew로 설치 (대안 방법)
brew install composer

# 설치 확인
composer --version
```

---

## 3. Node.js 20 LTS 설치 (NVM 사용)

### 3.1 NVM 설치

**Linux/WSL2**:
```bash
# NVM 설치 스크립트 실행
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash

# 또는 wget 사용
wget -qO- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash

# 환경 변수 로드
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
[ -s "$NVM_DIR/bash_completion" ] && \. "$NVM_DIR/bash_completion"

# .bashrc 또는 .zshrc에 자동 추가 확인
cat ~/.bashrc | grep NVM_DIR  # Linux
cat ~/.zshrc | grep NVM_DIR   # macOS

# 추가되지 않았다면 수동 추가
echo 'export NVM_DIR="$HOME/.nvm"' >> ~/.bashrc
echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> ~/.bashrc
source ~/.bashrc
```

**macOS**:
```bash
# Homebrew로 NVM 설치 (대안)
brew install nvm

# 환경 변수 설정
mkdir ~/.nvm
echo 'export NVM_DIR="$HOME/.nvm"' >> ~/.zshrc
echo '[ -s "/opt/homebrew/opt/nvm/nvm.sh" ] && \. "/opt/homebrew/opt/nvm/nvm.sh"' >> ~/.zshrc
echo '[ -s "/opt/homebrew/opt/nvm/etc/bash_completion.d/nvm" ] && \. "/opt/homebrew/opt/nvm/etc/bash_completion.d/nvm"' >> ~/.zshrc
source ~/.zshrc
```

### 3.2 Node.js 20 LTS 설치

```bash
# NVM 설치 확인
nvm --version

# 사용 가능한 LTS 버전 확인
nvm ls-remote --lts

# Node.js 20 LTS 설치
nvm install 20

# 기본 버전으로 설정
nvm use 20
nvm alias default 20

# 설치 확인
node --version   # v20.x.x
npm --version    # 10.x.x
```

**예상 출력**:
```
v20.18.0
10.8.2
```

### 3.3 여러 Node.js 버전 관리 (선택사항)

```bash
# 설치된 버전 목록
nvm ls

# 특정 버전 설치
nvm install 18
nvm install 22

# 버전 전환
nvm use 20

# 프로젝트별 버전 설정 (.nvmrc 파일)
echo "20" > .nvmrc
nvm use  # .nvmrc 파일 읽어서 자동 전환
```

---

## 4. pnpm 설치

### 4.1 npm을 통한 설치 (권장)

```bash
# 전역 설치
npm install -g pnpm

# 설치 확인
pnpm --version
```

**예상 출력**:
```
10.x.x
```

### 4.2 공식 스크립트를 통한 설치 (대안)

**Linux/macOS/WSL2**:
```bash
# curl 사용
curl -fsSL https://get.pnpm.io/install.sh | sh -

# 또는 wget 사용
wget -qO- https://get.pnpm.io/install.sh | sh -

# 환경 변수 로드
export PNPM_HOME="$HOME/.local/share/pnpm"
export PATH="$PNPM_HOME:$PATH"

# .bashrc 또는 .zshrc에 추가
echo 'export PNPM_HOME="$HOME/.local/share/pnpm"' >> ~/.bashrc
echo 'export PATH="$PNPM_HOME:$PATH"' >> ~/.bashrc
source ~/.bashrc
```

### 4.3 Homebrew를 통한 설치 (macOS)

```bash
brew install pnpm

# 설치 확인
pnpm --version
```

### 4.4 pnpm 설정 최적화

```bash
# 스토어 위치 확인
pnpm store path

# 글로벌 bin 디렉토리 확인
pnpm bin -g

# PATH에 추가 (자동으로 추가되지 않은 경우)
echo 'export PATH="$(pnpm bin -g):$PATH"' >> ~/.bashrc
source ~/.bashrc

# 설정 확인
pnpm config list
```

---

## 5. WP-CLI 설치

### 5.1 공통 설치 (Linux, macOS, WSL2)

```bash
# WP-CLI Phar 파일 다운로드
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar

# 실행 가능한지 확인
php wp-cli.phar --info

# 실행 권한 부여 및 전역 설치
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# 설치 확인
wp --info
```

**예상 출력**:
```
OS:     Linux 6.x.x #1 SMP ...
Shell:  /bin/bash
PHP binary:     /usr/bin/php8.2
PHP version:    8.2.x
php.ini used:   /etc/php/8.2/cli/php.ini
MySQL binary:
MySQL version:
SQL modes:
WP-CLI root dir:        phar://wp-cli.phar/vendor/wp-cli/wp-cli
WP-CLI vendor dir:      phar://wp-cli.phar/vendor
WP-CLI packages dir:
WP-CLI global config:
WP-CLI project config:
WP-CLI version: 2.x.x
```

### 5.2 bash 자동완성 설치 (선택사항)

```bash
# 자동완성 스크립트 다운로드
sudo curl https://raw.githubusercontent.com/wp-cli/wp-cli/v2.10.0/utils/wp-completion.bash -o /etc/bash_completion.d/wp-completion.bash

# .bashrc에 추가
echo 'source /etc/bash_completion.d/wp-completion.bash' >> ~/.bashrc
source ~/.bashrc

# macOS의 경우
brew install bash-completion
sudo curl https://raw.githubusercontent.com/wp-cli/wp-cli/v2.10.0/utils/wp-completion.bash -o /usr/local/etc/bash_completion.d/wp-completion.bash
echo '[ -f /usr/local/etc/bash_completion ] && . /usr/local/etc/bash_completion' >> ~/.bash_profile
source ~/.bash_profile
```

### 5.3 WP-CLI 패키지 설치 (개발용 확장)

```bash
# Scaffold 패키지 (플러그인/테마 생성)
wp package install wp-cli/scaffold-command

# Doctor 패키지 (환경 진단)
wp package install wp-cli/doctor-command

# Profile 패키지 (성능 분석)
wp package install wp-cli/profile-command

# 설치된 패키지 확인
wp package list
```

---

## 설치 완료 체크리스트

### ✅ 모든 도구 버전 확인

```bash
#!/bin/bash
# 이 스크립트를 check-tools.sh로 저장 후 실행

echo "=== WooCommerce 개발 환경 체크 ==="
echo ""

# PHP 확인
echo "1. PHP 버전:"
php --version | head -n 1
echo ""

# Composer 확인
echo "2. Composer 버전:"
composer --version
echo ""

# Node.js 확인
echo "3. Node.js 버전:"
node --version
echo ""

# pnpm 확인
echo "4. pnpm 버전:"
pnpm --version
echo ""

# WP-CLI 확인
echo "5. WP-CLI 버전:"
wp --version
echo ""

# PHP 필수 확장 확인
echo "6. PHP 필수 확장:"
php -m | grep -E 'curl|mbstring|mysql|xml|zip|gd|intl|bcmath' | sort
echo ""

echo "=== 체크 완료 ==="
```

**실행 방법**:
```bash
chmod +x check-tools.sh
./check-tools.sh
```

### ✅ 예상 출력 (모든 도구 정상 설치)

```
=== WooCommerce 개발 환경 체크 ===

1. PHP 버전:
PHP 8.2.25 (cli) (built: Oct 24 2024 19:47:45) (NTS)

2. Composer 버전:
Composer version 2.8.3 2024-10-23 10:15:45

3. Node.js 버전:
v20.18.0

4. pnpm 버전:
10.9.0

5. WP-CLI 버전:
WP-CLI 2.11.0

6. PHP 필수 확장:
bcmath
curl
gd
intl
mbstring
mysqli
mysqlnd
xml
xmlreader
xmlwriter
zip

=== 체크 완료 ===
```

### ✅ 최종 검증 테스트

```bash
# PHP로 간단한 스크립트 실행
php -r "echo 'PHP 동작 확인: OK\n';"

# Composer로 버전 정보 출력
composer diagnose

# Node.js로 간단한 스크립트 실행
node -e "console.log('Node.js 동작 확인: OK');"

# pnpm으로 프로젝트 초기화 테스트
mkdir /tmp/pnpm-test && cd /tmp/pnpm-test
pnpm init
cat package.json
cd - && rm -rf /tmp/pnpm-test

# WP-CLI로 명령어 목록 확인
wp cli info
```

---

## 트러블슈팅

### 🔧 PHP 관련 문제

#### 문제 1: `add-apt-repository` 명령어를 찾을 수 없음

```bash
# 해결: software-properties-common 설치
sudo apt update
sudo apt install -y software-properties-common
```

#### 문제 2: PHP 확장이 설치되지 않음

```bash
# 설치된 확장 확인
php -m

# 특정 확장 재설치
sudo apt install -y php8.2-curl php8.2-mbstring php8.2-mysql

# 확장 활성화 확인
php -r "if (extension_loaded('curl')) echo 'curl OK\n'; else echo 'curl NOT loaded\n';"
```

#### 문제 3: PHP 버전이 여러 개 설치됨

```bash
# 설치된 PHP 버전 확인
ls /usr/bin/php*

# 기본 버전 변경
sudo update-alternatives --config php

# 특정 버전 제거
sudo apt remove php7.4 php7.4-*
```

---

### 🔧 Composer 관련 문제

#### 문제 1: Composer 명령어를 찾을 수 없음

```bash
# PATH 확인
echo $PATH | grep composer

# Composer 위치 확인
which composer

# 수동으로 심볼릭 링크 생성
sudo ln -s /usr/local/bin/composer /usr/bin/composer

# 또는 재설치
sudo rm /usr/local/bin/composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer
```

#### 문제 2: Composer 메모리 부족 오류

```bash
# 임시로 메모리 제한 해제
php -d memory_limit=-1 /usr/local/bin/composer install

# 또는 환경 변수 설정
export COMPOSER_MEMORY_LIMIT=-1
composer install
```

#### 문제 3: Composer 느린 다운로드

```bash
# 한국 미러 사용 (Packagist Korea)
composer config -g repos.packagist composer https://packagist.kr

# 또는 글로벌 설정 파일 수정
nano ~/.composer/config.json
```

```json
{
    "repositories": [
        {
            "type": "composer",
            "url": "https://packagist.kr"
        }
    ]
}
```

---

### 🔧 Node.js/NVM 관련 문제

#### 문제 1: NVM 명령어를 찾을 수 없음

```bash
# NVM 설치 확인
ls -la ~/.nvm

# 환경 변수 수동 로드
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"

# .bashrc 또는 .zshrc에 영구 추가
cat >> ~/.bashrc << 'EOF'
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
[ -s "$NVM_DIR/bash_completion" ] && \. "$NVM_DIR/bash_completion"
EOF

source ~/.bashrc
```

#### 문제 2: Node.js 버전 전환이 안 됨

```bash
# 현재 사용 중인 버전 확인
nvm current

# 설치된 모든 버전 확인
nvm ls

# 기본 버전 재설정
nvm alias default 20
nvm use default

# 새 터미널 열기 후 확인
node --version
```

#### 문제 3: npm 글로벌 패키지 권한 오류

```bash
# npm 글로벌 디렉토리 변경
mkdir ~/.npm-global
npm config set prefix '~/.npm-global'

# PATH 추가
echo 'export PATH=~/.npm-global/bin:$PATH' >> ~/.bashrc
source ~/.bashrc

# 다시 설치
npm install -g pnpm
```

---

### 🔧 pnpm 관련 문제

#### 문제 1: pnpm 명령어를 찾을 수 없음

```bash
# npm으로 재설치
npm install -g pnpm

# PATH 확인
echo $PATH | grep pnpm

# pnpm bin 디렉토리 확인
npm bin -g

# PATH에 수동 추가
export PATH="$(npm bin -g):$PATH"
echo 'export PATH="$(npm bin -g):$PATH"' >> ~/.bashrc
source ~/.bashrc
```

#### 문제 2: pnpm 스토어 권한 오류

```bash
# 스토어 위치 확인
pnpm store path

# 권한 수정
sudo chown -R $(whoami) $(pnpm store path)

# 또는 스토어 재생성
pnpm store prune
```

#### 문제 3: pnpm 버전 충돌

```bash
# 현재 버전 확인
pnpm --version

# 최신 버전으로 업그레이드
npm install -g pnpm@latest

# 특정 버전 설치
npm install -g pnpm@9
```

---

### 🔧 WP-CLI 관련 문제

#### 문제 1: wp 명령어를 찾을 수 없음

```bash
# WP-CLI 위치 확인
which wp

# 수동 설치 (재설치)
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
php wp-cli.phar --info
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# 심볼릭 링크 확인
ls -la /usr/local/bin/wp
```

#### 문제 2: WP-CLI PHP 버전 오류

```bash
# WP-CLI가 사용하는 PHP 확인
wp cli info

# 특정 PHP 버전으로 실행
php8.2 /usr/local/bin/wp --info

# 또는 shebang 수정
sudo nano /usr/local/bin/wp
```

첫 줄을 수정:
```bash
#!/usr/bin/php8.2
<?php
...
```

#### 문제 3: WP-CLI 권한 오류

```bash
# WP-CLI 설정 디렉토리 권한 수정
mkdir -p ~/.wp-cli
chmod 755 ~/.wp-cli

# WP-CLI 캐시 정리
rm -rf ~/.wp-cli/cache/*
```

---

### 🔧 일반적인 문제

#### 문제 1: 명령어 실행 후 "command not found"

```bash
# PATH 환경 변수 확인
echo $PATH

# .bashrc 또는 .zshrc 재로드
source ~/.bashrc  # Linux/WSL
source ~/.zshrc   # macOS

# 새 터미널 세션 시작
exec bash  # 또는 exec zsh
```

#### 문제 2: sudo 권한 없음

```bash
# 현재 사용자 확인
whoami

# sudoers 그룹 확인
groups

# sudo 그룹에 사용자 추가 (root 권한 필요)
su -
usermod -aG sudo username
exit

# 다시 로그인 후 확인
groups
```

#### 문제 3: 포트 충돌 (개발 서버 실행 시)

```bash
# 포트 사용 중인 프로세스 확인
sudo lsof -i :8080  # PHP 내장 서버
sudo lsof -i :3000  # Node.js 개발 서버

# 프로세스 종료
sudo kill -9 <PID>

# 또는 다른 포트 사용
php -S localhost:8081
npm run dev -- --port 3001
```

---

## 📚 추가 리소스

### 공식 문서

- **PHP**: https://www.php.net/manual/en/
- **Composer**: https://getcomposer.org/doc/
- **NVM**: https://github.com/nvm-sh/nvm
- **Node.js**: https://nodejs.org/docs/
- **pnpm**: https://pnpm.io/
- **WP-CLI**: https://wp-cli.org/

### 커뮤니티

- **PHP Korea**: https://www.facebook.com/groups/phpkorea
- **Node.js Korea**: https://nodejs.github.io/nodejs-ko/
- **WordPress Korea**: https://wordpress.org/support/forum/korea/

### 도움말 명령어

```bash
# 각 도구의 도움말 확인
php --help
composer help
nvm help
node --help
pnpm help
wp help
```

---

## 🎯 다음 단계

도구 설치가 완료되면 다음 작업을 진행하세요:

1. **WooCommerce 플러그인 개발 환경 구축**
   - WordPress 로컬 설치
   - WooCommerce 플러그인 설치
   - 개발용 플러그인 스캐폴딩

2. **의존성 설치**
   ```bash
   # PHP 의존성
   composer install

   # JavaScript 의존성
   pnpm install
   ```

3. **개발 서버 실행**
   ```bash
   # WordPress 내장 서버
   wp server --host=localhost --port=8080

   # 또는 PHP 내장 서버
   php -S localhost:8080
   ```

---

**작성자**: Claude Code
**문서 버전**: 1.0
**최종 수정**: 2025-11-11

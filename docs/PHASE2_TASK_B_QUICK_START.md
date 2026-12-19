# Task B: 플러그인 구조 생성 빠른 시작 가이드

> **5분 안에 완전한 플러그인 구조 생성하기**
> **작성일**: 2025-11-11

---

## 🚀 빠른 시작 (3가지 방법)

### 방법 1: 자동 스크립트 (권장) ⚡

```bash
# 위치 이동
cd /home/ubuntu/WooCommerce

# 스크립트 실행
./create-plugin-structure.sh

# 검증
./verify-plugin-structure.sh
```

**소요 시간**: 1분

---

### 방법 2: 공식 npx 명령어 🎯

```bash
cd /home/ubuntu/WooCommerce

# 플러그인 생성
npx @woocommerce/create-woo-extension my-woocommerce-plugin

# 대화형 프롬프트 응답
# - Plugin name: My WooCommerce Plugin
# - Description: A modern WooCommerce plugin
# - Author: Your Name
# - TypeScript: Yes
# - React: Yes
# - wp-env: Yes

# 의존성 설치
cd my-woocommerce-plugin
pnpm install
composer install

# 빌드 테스트
pnpm run build
```

**소요 시간**: 5-10분 (의존성 설치 포함)

---

### 방법 3: WP-CLI + 수동 확장 🛠️

```bash
cd /home/ubuntu/WooCommerce

# WP-CLI로 기본 플러그인 생성
wp scaffold plugin my-woocommerce-plugin \
  --plugin_name="My WooCommerce Plugin" \
  --plugin_description="A modern WooCommerce plugin" \
  --plugin_author="Your Name"

# 추가 디렉토리 생성
cd my-woocommerce-plugin
mkdir -p src/{admin,blocks} assets/{css,js} templates docs tests/js

# 이후 composer.json, package.json 수동 작성 (Task C)
```

**소요 시간**: 15-20분 (수동 설정 포함)

---

## ✅ 생성 후 즉시 확인할 것

### 1. 디렉토리 구조 확인

```bash
cd /home/ubuntu/WooCommerce/my-woocommerce-plugin
tree -L 2 -d

# 또는
ls -la
```

**예상 출력**:
```
includes/
src/
assets/
templates/
tests/
docs/
languages/
.github/
```

---

### 2. 필수 파일 확인

```bash
ls -la | grep -E '(\.gitignore|README|LICENSE)'
```

**예상 출력**:
```
.gitignore
.editorconfig
README.md
LICENSE
CHANGELOG.md
```

---

### 3. 권한 확인

```bash
# 디렉토리: 755
find . -type d -not -perm 755 | wc -l
# 출력: 0 (정상)

# 파일: 644
find . -type f -not -perm 644 | wc -l
# 출력: 0 (정상)
```

---

## 🔍 검증 체크리스트

```bash
cd /home/ubuntu/WooCommerce

# 전체 검증 (자동)
./verify-plugin-structure.sh
```

**수동 체크리스트**:
- [ ] `my-woocommerce-plugin/` 디렉토리 존재
- [ ] `includes/`, `src/`, `assets/` 디렉토리 존재
- [ ] `.gitignore` 파일 존재 및 내용 확인
- [ ] `README.md` 파일 존재
- [ ] 모든 디렉토리 권한 755
- [ ] 모든 파일 권한 644

---

## 📂 생성된 전체 구조 (축약)

```
my-woocommerce-plugin/
├── includes/                    # PHP 클래스
│   ├── Admin/                   # 관리자 기능
│   ├── API/                     # REST API
│   ├── Models/                  # 데이터 모델
│   └── Services/                # 비즈니스 로직
├── src/                         # TypeScript/React
│   ├── admin/                   # 관리자 UI
│   │   ├── components/
│   │   └── hooks/
│   └── blocks/                  # Gutenberg 블록
├── assets/                      # 빌드된 파일
│   ├── css/
│   ├── images/
│   └── js/
├── templates/                   # PHP 템플릿
│   ├── admin/
│   └── public/
├── tests/                       # 테스트
│   ├── php/
│   └── js/
├── docs/                        # 문서
├── languages/                   # 번역
└── .github/workflows/           # CI/CD
```

**총 디렉토리**: 30개
**총 파일**: 60-80개 (초기 상태)

---

## 🔧 문제 해결

### 문제 1: 스크립트 권한 에러

**증상**:
```
bash: ./create-plugin-structure.sh: Permission denied
```

**해결**:
```bash
chmod +x /home/ubuntu/WooCommerce/create-plugin-structure.sh
```

---

### 문제 2: 디렉토리가 이미 존재

**증상**:
```
Directory already exists: my-woocommerce-plugin/
```

**해결**:
```bash
# 백업 후 삭제
mv my-woocommerce-plugin my-woocommerce-plugin_backup_$(date +%Y%m%d)

# 또는 스크립트가 자동으로 백업 (Y 선택)
./create-plugin-structure.sh
# 프롬프트: "Delete existing directory? (y/n)" → y
```

---

### 문제 3: npx 명령어 실패

**증상**:
```
npm ERR! code ENOTFOUND
```

**해결**:
```bash
# Node.js 버전 확인 (>= 18 필요)
node -v

# npm 업데이트
npm install -g npm@latest

# 재시도
npx @woocommerce/create-woo-extension my-woocommerce-plugin
```

---

## 📝 다음 단계

### 즉시 실행 가능

1. **Task C**: `composer.json`, `package.json` 작성
2. **Task D**: `my-woocommerce-plugin.php` 메인 파일 작성
3. **Git 초기화**:
   ```bash
   cd my-woocommerce-plugin
   git init
   git add .
   git commit -m "Initial plugin structure"
   ```

---

### 의존성 설치 (Task C에서)

```bash
# PHP 의존성
composer install

# JavaScript 의존성
pnpm install

# 빌드
pnpm run build
```

---

## 🎯 성공 기준

### Task B 완료 조건

- ✅ 모든 필수 디렉토리 생성 완료 (30개)
- ✅ `.gitignore`, `README.md` 등 설정 파일 생성
- ✅ 권한 설정 완료 (755/644)
- ✅ `verify-plugin-structure.sh` 검증 통과

---

## 📊 예상 결과

### 디렉토리 통계

```bash
cd my-woocommerce-plugin

# 디렉토리 개수
find . -type d | wc -l
# 출력: 약 30-35개

# 파일 개수
find . -type f | wc -l
# 출력: 약 60-80개 (초기 상태)

# .gitkeep 파일 개수
find . -name ".gitkeep" | wc -l
# 출력: 약 20개
```

---

### 검증 스크립트 출력 예시

```
╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║      WooCommerce Plugin Structure Verifier v1.0.0         ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝

[INFO] 플러그인 디렉토리 확인 중...
[PASS] 플러그인 디렉토리 존재: my-woocommerce-plugin/

[INFO] 필수 디렉토리 확인 중...
[PASS] ✓ includes
[PASS] ✓ includes/Admin
[PASS] ✓ src
...

[INFO] 통계 정보...
  총 디렉토리: 32
  총 파일: 65
  .gitkeep 파일: 21

╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║                   검증 결과 요약                          ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝

  총 검사 항목: 50
  통과: 50
  실패: 0
  통과율: 100%

┌─────────────────────────────────────────────────────────┐
│                                                         │
│              🎉 모든 검증 통과! 🎉                      │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 🔗 관련 문서

- **상세 가이드**: [PHASE2_TASK_B_PLUGIN_STRUCTURE.md](./PHASE2_TASK_B_PLUGIN_STRUCTURE.md)
- **보안 가이드**: [PLUGIN_SECURITY_INDEX_FILES.md](./PLUGIN_SECURITY_INDEX_FILES.md)
- **스크립트**:
  - `/home/ubuntu/WooCommerce/create-plugin-structure.sh`
  - `/home/ubuntu/WooCommerce/verify-plugin-structure.sh`

---

## 💡 팁

### 자주 사용하는 명령어

```bash
# 현재 위치 확인
pwd

# 플러그인 디렉토리로 이동
cd /home/ubuntu/WooCommerce/my-woocommerce-plugin

# 디렉토리 구조 시각화
tree -L 2 -d

# 특정 파일 찾기
find . -name "*.php" -type f

# 권한 일괄 수정
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
```

---

### VS Code에서 열기

```bash
cd /home/ubuntu/WooCommerce/my-woocommerce-plugin
code .
```

---

## ⚡ 1분 완성 치트시트

```bash
# 1. 위치 이동
cd /home/ubuntu/WooCommerce

# 2. 스크립트 실행
./create-plugin-structure.sh

# 3. 검증
./verify-plugin-structure.sh

# 4. Git 초기화
cd my-woocommerce-plugin
git init
git add .
git commit -m "Initial structure"

# 완료!
```

---

**작성 완료일**: 2025-11-11
**소요 시간**: 1-5분 (방법에 따라)
**다음 단계**: Task C (composer.json, package.json)

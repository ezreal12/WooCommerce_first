# VS Code IDE 빠른 설정 가이드 (5분 완성)

> **목표**: WooCommerce 플러그인 개발 환경을 5분 안에 구축

---

## 📌 단계별 체크리스트

### ☑️ 1단계: 확장 설치 (2분)

터미널에서 실행:

```bash
cd /home/ubuntu/WooCommerce
./install-vscode-extensions.sh
```

**무슨 일이 일어나나요?**
- 26개의 필수 VS Code 확장이 자동으로 설치됩니다
- PHP, WordPress, WooCommerce 개발에 필요한 모든 도구 포함

**예상 출력**:
```
🚀 VS Code 확장 일괄 설치 시작
✅ VS Code 버전: 1.95.0

[1/26] bmewburn.vscode-intelephense-client
   ✅ 설치 완료
...
🎉 모든 확장이 성공적으로 설치되었습니다!
```

---

### ☑️ 2단계: VS Code 재시작 (30초)

```bash
code . --reuse-window
```

**또는** VS Code 명령 팔레트 (Ctrl+Shift+P):
- "Developer: Reload Window" 입력

---

### ☑️ 3단계: 설정 검증 (1분)

```bash
./vscode-setup-check.sh
```

**예상 출력**:
```
🔍 VS Code 설정 검증 시작...

1️⃣  VS Code 설치 확인
✅ VS Code 설치됨: 1.95.0

2️⃣  필수 확장 설치 확인
✅ PHP Intelephense
✅ WordPress Hooks IntelliSense
✅ PHP Debug
...
📊 설치 현황: 8 / 8

📋 종합 평가
점수: 95 / 100
🎉 우수! VS Code 개발 환경이 완벽하게 구성되었습니다.
```

---

### ☑️ 4단계: 기능 테스트 (1분)

#### 테스트 1: PHP IntelliSense 확인

새 파일 `test.php` 생성:

```php
<?php
// 타이핑 시 자동완성 확인
add_action( // <- 자동완성 메뉴가 나타나야 함
```

**결과**: `add_action` 타이핑 시 WP 함수 자동완성 메뉴 표시

#### 테스트 2: 정의 이동 (F12) 확인

```php
<?php
wp_get_current_user(); // <- 커서를 함수명에 놓고 F12 누르기
```

**결과**: WordPress 함수 정의로 이동 (Intelephense 스텁)

#### 테스트 3: 스니펫 확인

새 줄에서 `wcaction` 타이핑 후 Tab:

```php
<?php
// wcaction [Tab] 입력 시 아래 코드 자동 생성
add_action( 'woocommerce_hook', 'callback_function', 10, 1 );

/**
 * Description of what this function does
 */
function callback_function( $args ) {
    // Your code here
}
```

**결과**: WooCommerce 액션 훅 템플릿 자동 생성

---

## 🎯 설정 완료 확인

모든 단계가 성공하면:

- ✅ PHP 자동완성 작동
- ✅ WordPress/WooCommerce 함수 인식
- ✅ F12로 정의 이동 가능
- ✅ 스니펫 자동 생성 작동
- ✅ GitLens로 Git 히스토리 확인 가능
- ✅ Thunder Client로 API 테스트 가능

---

## 🚨 문제 해결

### 문제: "code 명령을 찾을 수 없습니다"

**해결**:
```bash
# Linux
sudo apt install code

# macOS
brew install --cask visual-studio-code

# Windows
# https://code.visualstudio.com/ 에서 설치
```

### 문제: "확장 설치 실패"

**해결**:
```bash
# 확장 캐시 삭제
rm -rf ~/.vscode/extensions

# 다시 설치
./install-vscode-extensions.sh
```

### 문제: "PHP IntelliSense가 작동하지 않음"

**해결**:
1. VS Code 재시작
2. 명령 팔레트 (Ctrl+Shift+P) → "Developer: Show Running Extensions"
3. Intelephense 활성화 확인
4. 설정 확인: `.vscode/settings.json`에서 `php.suggest.basic: false` 확인

---

## 📚 다음 단계

1. **상세 가이드 읽기**: `docs/PHASE1_TASK_C_IDE_SETUP.md`
2. **디버깅 설정**: XDebug 구성 (도커 환경)
3. **첫 플러그인 개발**: Hello World 플러그인 작성
4. **테스트 실행**: PHPUnit 테스트 작성

---

## 💡 유용한 단축키

| 단축키 | 기능 |
|--------|------|
| `Ctrl+Shift+P` | 명령 팔레트 열기 |
| `F12` | 정의로 이동 |
| `Shift+F12` | 모든 참조 찾기 |
| `Ctrl+.` | 빠른 수정 |
| `F5` | 디버깅 시작 |
| `Ctrl+Shift+F` | 전체 파일에서 검색 |
| `Ctrl+Shift+B` | 빌드 태스크 실행 |

---

## ✅ 체크리스트 (인쇄용)

- [ ] 확장 설치 완료 (`./install-vscode-extensions.sh`)
- [ ] VS Code 재시작
- [ ] 설정 검증 완료 (`./vscode-setup-check.sh` 95점 이상)
- [ ] PHP 자동완성 테스트 (add_action 타이핑)
- [ ] 정의 이동 테스트 (F12)
- [ ] 스니펫 테스트 (wcaction [Tab])
- [ ] GitLens 활성화 확인
- [ ] Thunder Client 아이콘 표시 확인

**모든 항목 완료 시 개발 준비 완료!** 🎉

---

**작성**: Claude Code AI
**버전**: 1.0.0
**최종 업데이트**: 2025-11-11

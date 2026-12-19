# WooCommerce 플러그인 개발 생태계 조사 보고서 (2025)

## 목차
1. [인기 있는 개발 프레임워크 및 라이브러리](#1-인기-있는-개발-프레임워크-및-라이브러리)
2. [플러그인 개발 도구 및 CLI](#2-플러그인-개발-도구-및-cli)
3. [프론트엔드 기술](#3-프론트엔드-기술)
4. [모범 오픈소스 플러그인](#4-모범-오픈소스-플러그인)
5. [개발 생산성 도구](#5-개발-생산성-도구)
6. [대중적인 개발 언어 및 스택](#6-대중적인-개발-언어-및-스택)

---

## 1. 인기 있는 개발 프레임워크 및 라이브러리

### 1.1 WordPress Plugin Boilerplate (WPPB)

**개요**
WordPress Plugin Boilerplate는 WordPress 플러그인 개발의 표준화된 기초 프레임워크로, 전 세계 개발자들이 사용하는 가장 인기 있는 스타터 킷입니다.

**주요 특징**
- **객체지향 설계(OOD)**: 유사한 기능을 그룹화하고 구획화된 아키텍처 제공
- **국제화/현지화 지원**: 템플릿에 언어 파일 포함
- **상세한 문서화**: WIKI 문서, PHPDoc 스타일 주석, 인라인 코멘트 제공
- **WordPress 코딩 표준 준수**: 일관된 코드 스타일 유지

**설치 및 사용**

```bash
# GitHub에서 클론
git clone https://github.com/DevinVinson/WordPress-Plugin-Boilerplate.git my-plugin

# 또는 웹 생성기 사용
# https://wppb.me/ 방문하여 GUI로 생성
```

**링크**
- 공식 사이트: https://wppb.me/
- GitHub: https://github.com/DevinVinson/WordPress-Plugin-Boilerplate
- 튜토리얼: https://github.com/JoeSz/WordPress-Plugin-Boilerplate-Tutorial

### 1.2 WordPress Plugin Boilerplate for WooCommerce

**개요**
표준 WPPB를 WooCommerce 전용으로 확장한 포크 버전으로, WooCommerce Settings 페이지에 새로운 탭과 섹션을 추가하는 기능이 포함되어 있습니다.

**설치**

```bash
git clone https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce.git
```

**링크**
- GitHub: https://github.com/paulmiller3000/wordpress-plugin-boilerplate-woocommerce

### 1.3 WordPress Plugin Boilerplate Powered (WPBP)

**개요**
WPPB보다 더 강력한 솔루션으로, 코드 조직화뿐만 아니라 다양한 라이브러리와 스니펫이 통합되어 있습니다.

**주요 특징**
- 추가 라이브러리 통합
- 코드 스니펫 포함
- 고급 기능 지원

**링크**
- 공식 사이트: https://wpbp.github.io/

### 1.4 Advanced Custom Fields (ACF)

**개요**
ACF는 WordPress에 커스텀 필드를 추가할 수 있는 강력한 플러그인이자 개발 프레임워크로, 200만 개 이상의 사이트에서 사용되고 있습니다.

**주요 특징**
- **Field Builder**: 클릭 몇 번으로 필드 추가 가능
- **직관적인 API**: `get_field()`, `the_field()` 같은 간단한 함수 제공
- **ACF Blocks**: Gutenberg 블록 개발을 위한 PHP 기반 프레임워크
- **Repeater Field** (PRO): 반복 가능한 서브 필드
- **Flexible Content** (PRO): 다중 레이아웃 옵션

**사용 예시**

```php
<?php
// 커스텀 필드 값 가져오기
$value = get_field('field_name');

// 커스텀 필드 출력
the_field('field_name');

// ACF Block 등록
add_action('acf/init', 'my_acf_blocks_init');
function my_acf_blocks_init() {
    if (function_exists('acf_register_block_type')) {
        acf_register_block_type(array(
            'name'              => 'testimonial',
            'title'             => __('Testimonial'),
            'render_template'   => 'template-parts/blocks/testimonial.php',
            'icon'              => 'admin-comments',
            'keywords'          => array('testimonial', 'quote'),
        ));
    }
}
?>
```

**설치**

```bash
# WordPress.org에서 설치 (무료 버전)
wp plugin install advanced-custom-fields --activate

# 또는 Composer로 설치
composer require wpackagist-plugin/advanced-custom-fields
```

**링크**
- 공식 사이트: https://www.advancedcustomfields.com/
- GitHub: https://github.com/AdvancedCustomFields/acf
- 문서: https://www.advancedcustomfields.com/resources/

### 1.5 PHP 프레임워크 (WordPress 호환성)

#### Laravel Components
WordPress 플러그인에서 Laravel의 컴포넌트들을 부분적으로 사용할 수 있습니다:
- **Eloquent ORM**: 데이터베이스 추상화
- **Collections**: 데이터 조작
- **Validation**: 입력 검증

**설치**

```bash
composer require illuminate/support
composer require illuminate/database
```

#### Symfony Components
WordPress와 호환되는 Symfony 컴포넌트:
- **HttpFoundation**: HTTP 요청/응답 처리
- **Validator**: 데이터 검증
- **Console**: CLI 도구 개발

**설치**

```bash
composer require symfony/http-foundation
composer require symfony/validator
```

---

## 2. 플러그인 개발 도구 및 CLI

### 2.1 WP-CLI (WordPress Command Line Interface)

**개요**
WP-CLI는 WordPress의 공식 커맨드라인 인터페이스로, 브라우저 없이 WordPress를 관리할 수 있습니다.

**현재 안정 버전**: 2.12.0

**주요 기능**
- 플러그인 업데이트
- 멀티사이트 구성
- 데이터베이스 작업
- 사용자 관리
- 콘텐츠 생성/수정

**설치 방법**

```bash
# Phar 파일 다운로드 (권장)
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
php wp-cli.phar --info
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# Homebrew로 설치 (macOS)
brew install wp-cli

# Composer로 설치
composer require wp-cli/wp-cli
```

**플러그인 스캐폴딩 예시**

```bash
# 플러그인 생성
wp scaffold plugin my-plugin

# 플러그인 테스트 생성
wp scaffold plugin-tests my-plugin

# 커스텀 포스트 타입 생성
wp scaffold post-type book --label=Book --textdomain=my-plugin

# Taxonomy 생성
wp scaffold taxonomy genre --post_types=book
```

**링크**
- 공식 사이트: https://wp-cli.org/
- 문서: https://make.wordpress.org/cli/handbook/
- Packagist: https://packagist.org/packages/wp-cli/wp-cli

### 2.2 Composer (PHP 의존성 관리)

**개요**
Composer는 PHP 프로젝트의 의존성을 관리하는 도구로, WordPress 플러그인 개발에서 필수적입니다.

**설치**

```bash
# Linux/macOS
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Windows
# https://getcomposer.org/Composer-Setup.exe 다운로드 및 실행
```

**WordPress 플러그인에서 사용 예시**

```json
{
    "name": "vendor/my-woocommerce-plugin",
    "description": "WooCommerce 플러그인",
    "type": "wordpress-plugin",
    "require": {
        "php": ">=7.4",
        "wpackagist-plugin/woocommerce": "*"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0",
        "phpstan/phpstan": "^1.0",
        "wp-coding-standards/wpcs": "^3.0"
    },
    "autoload": {
        "psr-4": {
            "MyPlugin\\": "src/"
        }
    },
    "repositories": [
        {
            "type": "composer",
            "url": "https://wpackagist.org"
        }
    ]
}
```

**Composer + WP-CLI 자동화**

```bash
# WordPress 설치
composer create-project roots/bedrock my-site

# 플러그인 설치
composer require wpackagist-plugin/woocommerce
composer require wpackagist-plugin/advanced-custom-fields

# 개발 도구 설치
composer require --dev phpunit/phpunit
composer require --dev squizlabs/php_codesniffer
```

**링크**
- 공식 사이트: https://getcomposer.org/
- WPackagist: https://wpackagist.org/ (WordPress 플러그인/테마 Composer 저장소)

### 2.3 WP Composer

**개요**
WP-CLI와 Composer를 통합하여 WordPress 테마/플러그인 의존성을 관리하는 WP-CLI 패키지입니다.

**설치**

```bash
wp package install rxnlabs/wp-composer
```

**사용 예시**

```bash
# 플러그인 의존성 추가
wp composer require woocommerce

# 테마 의존성 추가
wp composer require-theme storefront
```

**링크**
- GitHub: https://rxnlabs.github.io/wp-composer/

### 2.4 Node.js 기반 빌드 도구

#### 2.4.1 Webpack

**개요**
모듈 번들러로, JavaScript, CSS, 이미지 등을 최적화하고 번들링합니다.

**설치**

```bash
npm install --save-dev webpack webpack-cli
```

**WordPress 플러그인용 webpack.config.js 예시**

```javascript
const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');

module.exports = {
    entry: {
        'admin': './src/admin/index.js',
        'frontend': './src/frontend/index.js'
    },
    output: {
        path: path.resolve(__dirname, 'dist'),
        filename: '[name].bundle.js'
    },
    module: {
        rules: [
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                        presets: ['@babel/preset-env', '@babel/preset-react']
                    }
                }
            },
            {
                test: /\.scss$/,
                use: [
                    MiniCssExtractPlugin.loader,
                    'css-loader',
                    'sass-loader'
                ]
            }
        ]
    },
    plugins: [
        new MiniCssExtractPlugin({
            filename: '[name].css'
        })
    ]
};
```

**package.json 스크립트**

```json
{
    "scripts": {
        "build": "webpack --mode production",
        "dev": "webpack --mode development --watch"
    }
}
```

**링크**
- 공식 사이트: https://webpack.js.org/

#### 2.4.2 Gulp

**개요**
태스크 러너로, 파일 변경 감지와 자동화된 작업 실행에 특화되어 있습니다. WordPress 개발에서는 Browsersync와의 통합이 뛰어나 개발자 경험이 우수합니다.

**설치**

```bash
npm install --save-dev gulp gulp-sass gulp-autoprefixer gulp-uglify
npm install --save-dev browser-sync
```

**WordPress 플러그인용 gulpfile.js 예시**

```javascript
const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const autoprefixer = require('gulp-autoprefixer');
const uglify = require('gulp-uglify');
const browserSync = require('browser-sync').create();

// Sass 컴파일
gulp.task('styles', function() {
    return gulp.src('./src/scss/**/*.scss')
        .pipe(sass().on('error', sass.logError))
        .pipe(autoprefixer())
        .pipe(gulp.dest('./assets/css'))
        .pipe(browserSync.stream());
});

// JavaScript 최소화
gulp.task('scripts', function() {
    return gulp.src('./src/js/**/*.js')
        .pipe(uglify())
        .pipe(gulp.dest('./assets/js'))
        .pipe(browserSync.stream());
});

// BrowserSync
gulp.task('serve', function() {
    browserSync.init({
        proxy: 'localhost/wordpress',
        notify: false
    });

    gulp.watch('./src/scss/**/*.scss', gulp.series('styles'));
    gulp.watch('./src/js/**/*.js', gulp.series('scripts'));
    gulp.watch('./**/*.php').on('change', browserSync.reload);
});

// 기본 태스크
gulp.task('default', gulp.series('styles', 'scripts', 'serve'));
```

**링크**
- 공식 사이트: https://gulpjs.com/
- Gulp + WordPress 가이드: https://css-tricks.com/gulp-for-wordpress-initial-setup/

#### 2.4.3 Webpack + Gulp 통합

많은 개발자들이 두 도구를 함께 사용합니다:
- **Webpack**: JavaScript 번들링, 코드 스플리팅
- **Gulp**: 파일 감시, BrowserSync, 기타 자동화 작업

**설치**

```bash
npm install --save-dev gulp webpack webpack-stream
```

**통합 예시**

```javascript
const gulp = require('gulp');
const webpack = require('webpack-stream');

gulp.task('webpack', function() {
    return gulp.src('src/index.js')
        .pipe(webpack(require('./webpack.config.js')))
        .pipe(gulp.dest('dist/'));
});

gulp.task('watch', function() {
    gulp.watch('src/**/*.js', gulp.series('webpack'));
});
```

**링크**
- GitHub: https://github.com/Corjen/wordpress-gulp-webpack-composer-starter-pack

---

## 3. 프론트엔드 기술

### 3.1 React와 WordPress/WooCommerce 통합

**개요**
Gutenberg(WordPress 블록 에디터)는 React로 작성되어 있어, React는 WordPress 프론트엔드 개발의 사실상 표준입니다.

**주요 특징**
- WordPress REST API와 통합
- WooCommerce REST API 활용
- Gutenberg 블록 개발
- 관리자 인터페이스 개발

**React 블록 개발 환경 설정**

```bash
# @wordpress/scripts 설치 (공식 WordPress 빌드 도구)
npm install --save-dev @wordpress/scripts

# package.json에 스크립트 추가
```

```json
{
    "scripts": {
        "start": "wp-scripts start",
        "build": "wp-scripts build",
        "format": "wp-scripts format",
        "lint:js": "wp-scripts lint-js",
        "packages-update": "wp-scripts packages-update"
    }
}
```

**Gutenberg 블록 개발 예시**

```javascript
// block.json
{
    "$schema": "https://schemas.wp.org/trunk/block.json",
    "apiVersion": 2,
    "name": "my-plugin/custom-block",
    "title": "Custom Block",
    "category": "widgets",
    "icon": "smiley",
    "editorScript": "file:./index.js",
    "editorStyle": "file:./editor.css",
    "style": "file:./style.css"
}
```

```javascript
// index.js
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';

registerBlockType('my-plugin/custom-block', {
    edit: () => {
        const blockProps = useBlockProps();
        return (
            <div {...blockProps}>
                <h2>Hello from React Block!</h2>
            </div>
        );
    },
    save: () => {
        const blockProps = useBlockProps.save();
        return (
            <div {...blockProps}>
                <h2>Hello from React Block!</h2>
            </div>
        );
    },
});
```

**WooCommerce REST API 사용 예시**

```javascript
import apiFetch from '@wordpress/api-fetch';

// 상품 목록 가져오기
apiFetch({ path: '/wc/v3/products' })
    .then((products) => {
        console.log(products);
    });

// 새 상품 생성
apiFetch({
    path: '/wc/v3/products',
    method: 'POST',
    data: {
        name: 'New Product',
        type: 'simple',
        regular_price: '21.99'
    }
}).then((product) => {
    console.log('Created:', product);
});
```

**링크**
- WordPress Scripts: https://www.npmjs.com/package/@wordpress/scripts
- Block Editor Handbook: https://developer.wordpress.org/block-editor/
- WooCommerce REST API: https://woocommerce.github.io/woocommerce-rest-api-docs/

### 3.2 Vue.js와 WordPress 통합

**개요**
Vue.js도 WordPress와 통합 가능하지만, Gutenberg 블록 개발에서는 제한사항이 있습니다. 주로 관리자 페이지나 헤드리스 WordPress 프론트엔드에 사용됩니다.

**사용 시나리오**
- 커스텀 관리자 페이지
- 헤드리스 WordPress 프론트엔드
- WooCommerce REST API 기반 SPA

**Vue.js + WordPress REST API 예시**

```javascript
// Vue 3 Composition API
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
    setup() {
        const products = ref([]);

        const fetchProducts = async () => {
            try {
                const response = await axios.get(
                    '/wp-json/wc/v3/products',
                    {
                        auth: {
                            username: 'consumer_key',
                            password: process.env.WC_CONSUMER_SECRET
                        }
                    }
                );
                products.value = response.data;
            } catch (error) {
                console.error('Error fetching products:', error);
            }
        };

        onMounted(() => {
            fetchProducts();
        });

        return { products };
    }
};
```

**Gutenberg 블록에서 Vue.js 사용 (제한적)**

```javascript
// vuera 라이브러리 사용 (React 컴포넌트로 Vue 래핑)
import { registerBlockType } from '@wordpress/blocks';
import { VueInReact } from 'vuera';
import MyVueComponent from './MyVueComponent.vue';

const VueBlock = VueInReact(MyVueComponent);

registerBlockType('my-plugin/vue-block', {
    edit: VueBlock,
    save: () => null // 동적 블록
});
```

**권장사항**
- **React 우선**: Gutenberg 블록 개발
- **Vue.js**: 독립적인 관리자 페이지나 헤드리스 프론트엔드

**링크**
- Vue.js + WordPress: https://snipcart.com/blog/wordpress-vue-headless
- Vuera (Vue in React): https://github.com/akxcv/vuera

### 3.3 TypeScript와 WordPress

**개요**
TypeScript는 WordPress Gutenberg 시대에 점점 중요해지고 있으며, WooCommerce Admin도 TypeScript를 지원합니다.

**주요 장점**
- 타입 안정성
- IDE 자동완성 개선
- 런타임 전 오류 감지
- React와 뛰어난 호환성

**TypeScript 설정**

```bash
# TypeScript 설치
npm install --save-dev typescript @types/wordpress__blocks @types/wordpress__data
npm install --save-dev @types/react @types/react-dom

# tsconfig.json 생성
npx tsc --init
```

**tsconfig.json 예시**

```json
{
    "compilerOptions": {
        "target": "ES2020",
        "module": "esnext",
        "lib": ["ES2020", "DOM"],
        "jsx": "react",
        "moduleResolution": "node",
        "esModuleInterop": true,
        "skipLibCheck": true,
        "strict": true,
        "resolveJsonModule": true,
        "isolatedModules": true,
        "noEmit": true
    },
    "include": ["src/**/*"],
    "exclude": ["node_modules"]
}
```

**TypeScript로 Gutenberg 블록 작성**

```typescript
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { BlockEditProps, BlockSaveProps } from '@wordpress/blocks';

interface BlockAttributes {
    message: string;
}

registerBlockType<BlockAttributes>('my-plugin/typescript-block', {
    edit: ({ attributes, setAttributes }: BlockEditProps<BlockAttributes>) => {
        const blockProps = useBlockProps();

        return (
            <div {...blockProps}>
                <input
                    type="text"
                    value={attributes.message}
                    onChange={(e) => setAttributes({ message: e.target.value })}
                />
            </div>
        );
    },

    save: ({ attributes }: BlockSaveProps<BlockAttributes>) => {
        const blockProps = useBlockProps.save();
        return <div {...blockProps}>{attributes.message}</div>;
    },
});
```

**링크**
- TypeScript 공식: https://www.typescriptlang.org/
- TypeScript + WordPress: https://pantheon.io/blog/typescript-wordpress-basics

### 3.4 WooCommerce Modern JavaScript Stack

**개요**
WooCommerce는 다음과 같은 최신 JavaScript 스택을 사용합니다:

**핵심 도구**
- **NVM (Node Version Manager)**: Node 버전 관리
- **PNPM**: 패키지 관리 (npm보다 빠르고 효율적)
- **TypeScript**: 타입 안정성
- **React**: UI 개발
- **@wordpress/scripts**: 빌드 도구

**WooCommerce 플러그인 개발 환경 설정**

```bash
# NVM으로 Node 버전 관리
nvm install 20
nvm use 20

# PNPM 설치
npm install -g pnpm

# WooCommerce 스타일 프로젝트 초기화
pnpm init

# 의존성 설치
pnpm add react react-dom
pnpm add -D @wordpress/scripts typescript @types/react @types/react-dom
```

**.nvmrc 파일**

```
20.11.0
```

**package.json**

```json
{
    "name": "my-woocommerce-extension",
    "version": "1.0.0",
    "scripts": {
        "start": "wp-scripts start",
        "build": "wp-scripts build",
        "lint:js": "wp-scripts lint-js"
    },
    "devDependencies": {
        "@types/react": "^18.0.0",
        "@types/react-dom": "^18.0.0",
        "@wordpress/scripts": "^27.0.0",
        "typescript": "^5.0.0"
    },
    "dependencies": {
        "react": "^18.0.0",
        "react-dom": "^18.0.0"
    }
}
```

**링크**
- WooCommerce Modern JavaScript: https://developer.woocommerce.com/modern-javascript-and-woocommerce-101/

---

## 4. 모범 오픈소스 플러그인

### 4.1 WooCommerce 공식 플러그인

#### 4.1.1 WooCommerce Core

**개요**
WooCommerce의 핵심 플러그인으로, WordPress에서 가장 인기 있는 이커머스 솔루션입니다.

**구조 분석**
- **Monorepo**: 모든 플러그인, 패키지, 도구를 포함
- **PSR-4 Autoloading**: 현대적인 PHP 클래스 자동 로딩
- **REST API**: RESTful API 제공
- **Hook System**: WordPress 액션/필터 활용

**주요 디렉토리 구조**

```
woocommerce/
├── includes/              # 핵심 PHP 클래스
│   ├── abstracts/        # 추상 클래스
│   ├── admin/            # 관리자 기능
│   ├── api/              # REST API
│   ├── class-*.php       # 개별 클래스 파일
├── assets/               # JS, CSS, 이미지
├── templates/            # PHP 템플릿 파일
├── i18n/                 # 언어 파일
├── packages/             # 재사용 가능한 패키지
└── tests/                # PHPUnit 테스트
```

**배울 수 있는 패턴**
- 싱글톤 패턴
- 팩토리 패턴
- 옵저버 패턴 (Hooks)
- 데이터 스토어 패턴

**링크**
- GitHub: https://github.com/woocommerce/woocommerce
- 개발자 문서: https://developer.woocommerce.com/

#### 4.1.2 WooCommerce PayPal Payments

**개요**
PayPal 결제 통합 플러그인으로, 결제 게이트웨이 개발의 모범 사례를 보여줍니다.

**핵심 학습 포인트**
- 결제 게이트웨이 인터페이스 구현
- API 인증 처리
- 웹훅 처리
- 에러 핸들링

**링크**
- GitHub: https://github.com/woocommerce/woocommerce-paypal-payments

#### 4.1.3 Google Listings and Ads

**개요**
Google과의 통합을 보여주는 플러그인으로, 외부 API 연동의 좋은 예시입니다.

**핵심 학습 포인트**
- OAuth 인증
- 외부 API 통합
- 데이터 동기화
- 백그라운드 작업

**링크**
- GitHub: https://github.com/woocommerce/google-listings-and-ads

#### 4.1.4 WC Smooth Generator

**개요**
테스트 데이터 생성 도구로, WP-CLI와의 통합을 보여줍니다.

**사용 예시**

```bash
# 100개의 상품 생성
wp wc generate products 100

# 50개의 주문 생성
wp wc generate orders 50

# 고객 생성
wp wc generate customers 20
```

**링크**
- GitHub: https://github.com/woocommerce/wc-smooth-generator

### 4.2 커뮤니티 플러그인

#### 4.2.1 Dokan - Multi-vendor Marketplace

**개요**
WooCommerce를 Amazon, eBay 스타일의 다중 판매자 마켓플레이스로 전환하는 플러그인입니다.

**아키텍처 특징**
- **프론트엔드**: React, Vue.js 혼합 사용
- **백엔드**: REST API 기반
- **테스트**: PHPUnit, Playwright
- **최소 PHP 버전**: 7.4
- **최소 Node 버전**: 20.x

**디렉토리 구조**

```
dokan/
├── includes/              # PHP 클래스
│   ├── abstracts/
│   ├── Admin/
│   ├── REST/
│   └── Vendor/
├── assets/
│   ├── src/              # React/Vue 소스
│   ├── js/
│   └── css/
├── templates/            # PHP 템플릿
└── tests/
    ├── php/             # PHPUnit 테스트
    └── pw/              # Playwright 테스트
```

**배울 수 있는 점**
- 복잡한 멀티 벤더 시스템 구조
- React + Vue.js 혼합 사용
- REST API 설계
- 프론트엔드 대시보드 구현
- 판매자 관리 시스템

**개발 환경 설정**

```bash
# 저장소 클론
git clone https://github.com/getdokan/dokan.git

# 의존성 설치
composer install
npm install

# 빌드
npm run build
```

**링크**
- GitHub: https://github.com/getdokan/dokan
- 공식 사이트: https://dokan.co/
- WordPress.org: https://wordpress.org/plugins/dokan-lite/

#### 4.2.2 CoCart - Headless WooCommerce

**개요**
WooCommerce를 헤드리스로 사용할 수 있게 해주는 REST API 플러그인입니다.

**주요 기능**
- 장바구니 API
- 제품 API
- 결제 API
- 세션 관리

**API 사용 예시**

```bash
# 장바구니에 상품 추가
curl -X POST https://example.com/wp-json/cocart/v2/cart/add-item \
  -H "Content-Type: application/json" \
  -d '{
    "id": "32",
    "quantity": "1"
  }'

# 장바구니 조회
curl https://example.com/wp-json/cocart/v2/cart
```

**링크**
- GitHub: https://github.com/co-cart/co-cart

#### 4.2.3 작고 교육적인 플러그인 예시

**awesome-woocommerce**

커뮤니티가 선별한 유용한 WooCommerce 플러그인과 코드 스니펫 모음입니다.

**포함 내용**
- 상품 관리 플러그인
- 결제 게이트웨이
- 배송 확장
- 마케팅 도구
- 분석 도구

**링크**
- GitHub: https://github.com/lukecav/awesome-woocommerce

---

## 5. 개발 생산성 도구

### 5.1 테스트 프레임워크

#### 5.1.1 PHPUnit (PHP 테스트)

**개요**
PHP의 사실상 표준 테스트 프레임워크입니다.

**WordPress 플러그인 테스트 설정 (2025 기준)**

```bash
# @wordpress/env 설치 (권장)
npm install -g @wordpress/env

# 플러그인 디렉토리 초기화
cd my-plugin

# 테스트 환경 설정
wp scaffold plugin-tests my-plugin

# 또는 WP-CLI로 스캐폴딩
wp-env start
```

**필수 의존성**

```bash
# Composer로 PHPUnit 설치
composer require --dev phpunit/phpunit:^9.0
composer require --dev yoast/phpunit-polyfills
```

**phpunit.xml.dist 예시**

```xml
<?xml version="1.0"?>
<phpunit
    bootstrap="tests/bootstrap.php"
    backupGlobals="false"
    colors="true"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true"
>
    <testsuites>
        <testsuite name="unit">
            <directory suffix=".php">tests/unit/</directory>
        </testsuite>
        <testsuite name="integration">
            <directory suffix=".php">tests/integration/</directory>
        </testsuite>
    </testsuites>
    <filter>
        <whitelist processUncoveredFilesFromWhitelist="true">
            <directory suffix=".php">includes/</directory>
        </whitelist>
    </filter>
</phpunit>
```

**테스트 작성 예시**

```php
<?php
// tests/unit/test-product.php

class Test_Product extends WP_UnitTestCase {

    public function test_product_creation() {
        $product = new WC_Product_Simple();
        $product->set_name('Test Product');
        $product->set_regular_price('10.00');
        $product_id = $product->save();

        $this->assertGreaterThan(0, $product_id);

        $loaded_product = wc_get_product($product_id);
        $this->assertEquals('Test Product', $loaded_product->get_name());
        $this->assertEquals('10.00', $loaded_product->get_regular_price());
    }

    public function test_product_stock() {
        $product = new WC_Product_Simple();
        $product->set_manage_stock(true);
        $product->set_stock_quantity(5);
        $product->save();

        $this->assertTrue($product->is_in_stock());

        $product->set_stock_quantity(0);
        $product->save();

        $this->assertFalse($product->is_in_stock());
    }
}
```

**테스트 실행**

```bash
# 모든 테스트 실행
./vendor/bin/phpunit

# 특정 테스트 실행
./vendor/bin/phpunit tests/unit/test-product.php

# 커버리지 리포트 생성
./vendor/bin/phpunit --coverage-html coverage/
```

**링크**
- PHPUnit: https://phpunit.de/
- WordPress PHPUnit: https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/
- 2025 가이드: https://blog.nateweller.com/2025/05/09/unit-testing-wordpress-plugins-in-2025-with-wordpress-env-and-phpunit/

#### 5.1.2 Jest (JavaScript 테스트)

**개요**
React/JavaScript 코드 테스트를 위한 프레임워크입니다.

**설치**

```bash
npm install --save-dev jest @testing-library/react @testing-library/jest-dom
```

**jest.config.js**

```javascript
module.exports = {
    testEnvironment: 'jsdom',
    setupFilesAfterEnv: ['<rootDir>/tests/setup-jest.js'],
    moduleNameMapper: {
        '\\.(css|less|scss|sass)$': 'identity-obj-proxy',
    },
    transform: {
        '^.+\\.(js|jsx|ts|tsx)$': 'babel-jest',
    },
};
```

**테스트 작성 예시**

```javascript
// tests/components/ProductCard.test.js
import { render, screen } from '@testing-library/react';
import ProductCard from '../../src/components/ProductCard';

describe('ProductCard', () => {
    const mockProduct = {
        id: 1,
        name: 'Test Product',
        price: '$10.00',
        image: 'test.jpg'
    };

    it('renders product name', () => {
        render(<ProductCard product={mockProduct} />);
        expect(screen.getByText('Test Product')).toBeInTheDocument();
    });

    it('renders product price', () => {
        render(<ProductCard product={mockProduct} />);
        expect(screen.getByText('$10.00')).toBeInTheDocument();
    });

    it('renders product image', () => {
        render(<ProductCard product={mockProduct} />);
        const image = screen.getByRole('img');
        expect(image).toHaveAttribute('src', 'test.jpg');
    });
});
```

**링크**
- Jest: https://jestjs.io/
- Testing Library: https://testing-library.com/

### 5.2 코드 품질 검사 도구

#### 5.2.1 PHPStan (PHP 정적 분석)

**개요**
PHP 코드의 타입 오류, 버그를 사전에 감지하는 정적 분석 도구입니다.

**설치**

```bash
composer require --dev phpstan/phpstan
composer require --dev szepeviktor/phpstan-wordpress
```

**phpstan.neon 설정**

```neon
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon

parameters:
    level: 8
    paths:
        - includes/
        - src/
    bootstrapFiles:
        - tests/phpstan/bootstrap.php
    ignoreErrors:
        - '#Function apply_filters invoked with#'
```

**실행**

```bash
# 분석 실행
./vendor/bin/phpstan analyse

# 특정 레벨로 실행 (0-9)
./vendor/bin/phpstan analyse --level 5
```

**Composer 스크립트**

```json
{
    "scripts": {
        "phpstan": "phpstan analyse --memory-limit=2G"
    }
}
```

**링크**
- PHPStan: https://phpstan.org/
- PHPStan WordPress Extension: https://github.com/szepeviktor/phpstan-wordpress

#### 5.2.2 PHP_CodeSniffer (WordPress Coding Standards)

**개요**
WordPress 코딩 표준을 강제하는 도구입니다.

**설치**

```bash
composer require --dev squizlabs/php_codesniffer
composer require --dev wp-coding-standards/wpcs
composer require --dev phpcompatibility/phpcompatibility-wp
composer require --dev dealerdirect/phpcodesniffer-composer-installer
```

**phpcs.xml 설정**

```xml
<?xml version="1.0"?>
<ruleset name="WordPress Coding Standards">
    <description>WordPress coding standards for my plugin</description>

    <!-- 검사할 파일 -->
    <file>./includes</file>
    <file>./src</file>

    <!-- 제외할 파일 -->
    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>

    <!-- WordPress 코딩 표준 -->
    <rule ref="WordPress">
        <exclude name="WordPress.Files.FileName"/>
    </rule>

    <!-- PHP 호환성 체크 -->
    <config name="testVersion" value="7.4-"/>
    <rule ref="PHPCompatibilityWP"/>

    <!-- 텍스트 도메인 체크 -->
    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="my-plugin"/>
            </property>
        </properties>
    </rule>
</ruleset>
```

**실행**

```bash
# 코드 스타일 체크
./vendor/bin/phpcs

# 자동 수정
./vendor/bin/phpcbf

# 특정 표준으로 체크
./vendor/bin/phpcs --standard=WordPress includes/
```

**Composer 스크립트**

```json
{
    "scripts": {
        "phpcs": "phpcs",
        "phpcbf": "phpcbf"
    }
}
```

**링크**
- PHP_CodeSniffer: https://github.com/squizlabs/PHP_CodeSniffer
- WordPress Coding Standards: https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards

#### 5.2.3 ESLint (JavaScript)

**개요**
JavaScript/TypeScript 코드 품질을 검사하는 도구입니다.

**설치**

```bash
npm install --save-dev eslint @wordpress/eslint-plugin
npm install --save-dev @typescript-eslint/eslint-plugin @typescript-eslint/parser
```

**.eslintrc.js 설정**

```javascript
module.exports = {
    extends: [
        'plugin:@wordpress/eslint-plugin/recommended',
        'plugin:@typescript-eslint/recommended',
    ],
    parser: '@typescript-eslint/parser',
    parserOptions: {
        ecmaVersion: 2020,
        sourceType: 'module',
        ecmaFeatures: {
            jsx: true,
        },
    },
    rules: {
        '@wordpress/no-unsafe-wp-apis': 'warn',
        'no-console': 'warn',
    },
    settings: {
        react: {
            version: 'detect',
        },
    },
};
```

**package.json 스크립트**

```json
{
    "scripts": {
        "lint:js": "eslint src/**/*.{js,jsx,ts,tsx}",
        "lint:js:fix": "eslint src/**/*.{js,jsx,ts,tsx} --fix"
    }
}
```

**링크**
- ESLint: https://eslint.org/
- WordPress ESLint Plugin: https://www.npmjs.com/package/@wordpress/eslint-plugin

### 5.3 Git/GitHub 워크플로우

#### 5.3.1 GitHub Actions

**개요**
CI/CD 파이프라인을 자동화하는 도구입니다.

**WordPress 플러그인용 기본 워크플로우**

`.github/workflows/main.yml`

```yaml
name: CI/CD

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest

    strategy:
      matrix:
        php: ['7.4', '8.0', '8.1', '8.2']
        wordpress: ['6.0', '6.1', '6.2', '6.3']

    steps:
    - name: Checkout
      uses: actions/checkout@v4

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ matrix.php }}
        extensions: mysqli
        coverage: xdebug

    - name: Install Composer dependencies
      run: composer install --prefer-dist --no-progress

    - name: Setup WordPress test environment
      run: bash bin/install-wp-tests.sh wordpress_test root '' localhost ${{ matrix.wordpress }}

    - name: Run PHPUnit tests
      run: vendor/bin/phpunit

    - name: Run PHPStan
      run: vendor/bin/phpstan analyse

    - name: Check coding standards
      run: vendor/bin/phpcs

  lint:
    runs-on: ubuntu-latest

    steps:
    - name: Checkout
      uses: actions/checkout@v4

    - name: Setup Node
      uses: actions/setup-node@v4
      with:
        node-version: '20'

    - name: Install dependencies
      run: npm ci

    - name: Run ESLint
      run: npm run lint:js

    - name: Build assets
      run: npm run build

  deploy:
    needs: [test, lint]
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'

    steps:
    - name: Checkout
      uses: actions/checkout@v4

    - name: WordPress Plugin Deploy
      uses: 10up/action-wordpress-plugin-deploy@stable
      env:
        SVN_USERNAME: ${{ secrets.SVN_USERNAME }}
        SVN_PASSWORD: ${{ secrets.SVN_PASSWORD }}
        SLUG: my-plugin
```

**WordPress.org 자동 배포**

`.github/workflows/deploy.yml`

```yaml
name: Deploy to WordPress.org

on:
  release:
    types: [published]

jobs:
  deploy:
    runs-on: ubuntu-latest

    steps:
    - name: Checkout
      uses: actions/checkout@v4

    - name: Build
      run: |
        composer install --no-dev --optimize-autoloader
        npm ci
        npm run build

    - name: WordPress Plugin Deploy
      uses: 10up/action-wordpress-plugin-deploy@stable
      with:
        generate-zip: true
      env:
        SVN_USERNAME: ${{ secrets.SVN_USERNAME }}
        SVN_PASSWORD: ${{ secrets.SVN_PASSWORD }}
        SLUG: my-plugin
```

**링크**
- GitHub Actions: https://github.com/features/actions
- WordPress Plugin Deploy Action: https://github.com/10up/action-wordpress-plugin-deploy

#### 5.3.2 Git Hooks (Husky)

**개요**
커밋 전 자동 검사를 실행하는 도구입니다.

**설치**

```bash
npm install --save-dev husky lint-staged
npx husky install
```

**package.json 설정**

```json
{
    "scripts": {
        "prepare": "husky install"
    },
    "lint-staged": {
        "*.php": [
            "vendor/bin/phpcs",
            "vendor/bin/phpstan analyse"
        ],
        "*.{js,jsx,ts,tsx}": [
            "eslint --fix",
            "prettier --write"
        ]
    }
}
```

**Pre-commit Hook 설정**

```bash
npx husky add .husky/pre-commit "npx lint-staged"
```

**링크**
- Husky: https://typicode.github.io/husky/

### 5.4 배포 자동화 도구

#### 5.4.1 Deployer.org

**개요**
PHP 애플리케이션 배포 도구입니다.

**설치**

```bash
composer require --dev deployer/deployer
```

**deploy.php 설정**

```php
<?php
namespace Deployer;

require 'recipe/wordpress.php';

// 프로젝트 설정
set('application', 'my-plugin');
set('repository', 'git@github.com:username/my-plugin.git');

// 호스트 설정
host('production')
    ->set('hostname', 'example.com')
    ->set('remote_user', 'deployer')
    ->set('deploy_path', '/var/www/wordpress/wp-content/plugins/my-plugin');

// 태스크
task('build', function () {
    runLocally('composer install --no-dev --optimize-autoloader');
    runLocally('npm ci');
    runLocally('npm run build');
});

task('deploy', [
    'deploy:prepare',
    'deploy:vendors',
    'build',
    'deploy:publish',
]);

after('deploy:failed', 'deploy:unlock');
```

**배포 실행**

```bash
./vendor/bin/dep deploy production
```

**링크**
- Deployer: https://deployer.org/
- GitHub Action: https://github.com/rtCamp/action-deploy-wordpress

---

## 6. 대중적인 개발 언어 및 스택

### 6.1 PHP 버전 권장사항

#### 현재 표준 (2025)

**WooCommerce 요구사항**
- **최소 버전**: PHP 7.4
- **권장 버전**: PHP 8.0 이상
- **최신 안정 버전**: PHP 8.3

#### PHP 버전별 특징

**PHP 7.4** (2019년 출시, 보안 지원 종료 2022년)
- 타입 속성 (Typed Properties)
- 화살표 함수 (Arrow Functions)
- Null 병합 할당 연산자 (??=)

```php
class Product {
    public string $name;
    public float $price;

    public function getDiscountedPrice(): float {
        return $this->price * 0.9;
    }
}

// 화살표 함수
$multiply = fn($a, $b) => $a * $b;
```

**PHP 8.0** (2020년 출시)
- JIT 컴파일러 (성능 향상)
- Named Arguments
- Union Types
- Match 표현식
- Nullsafe 연산자

```php
// Named Arguments
function create_product(string $name, float $price, bool $featured = false) {
    // ...
}
create_product(name: 'Product', price: 10.00, featured: true);

// Union Types
function processPayment(int|float $amount): void {
    // ...
}

// Match 표현식
$status = match ($order_status) {
    'pending' => 'Pending Payment',
    'processing' => 'Processing Order',
    'completed' => 'Completed',
    default => 'Unknown',
};

// Nullsafe 연산자
$country = $order?->get_billing_address()?->get_country();
```

**PHP 8.1** (2021년 출시)
- Enumerations (Enums)
- Readonly Properties
- Fibers (비동기 프로그래밍)
- First-class Callable Syntax

```php
// Enums
enum OrderStatus: string {
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}

$status = OrderStatus::PENDING;

// Readonly Properties
class Product {
    public function __construct(
        public readonly string $sku,
        public readonly float $price,
    ) {}
}
```

**PHP 8.2** (2022년 출시)
- Readonly Classes
- Disjunctive Normal Form Types
- Null, False, True 독립 타입

```php
// Readonly Class
readonly class Product {
    public function __construct(
        public string $name,
        public float $price,
    ) {}
}

// DNF Types
function process((Countable&Iterator)|array $items): void {
    // ...
}
```

**PHP 8.3** (2023년 출시, 최신)
- Typed Class Constants
- Dynamic Class Constant Fetch
- json_validate() 함수

```php
// Typed Class Constants
class Product {
    public const string TYPE = 'simple';
    public const int MAX_QUANTITY = 999;
}
```

#### 버전 선택 가이드

| 시나리오 | 권장 버전 | 이유 |
|---------|----------|------|
| 신규 프로젝트 | PHP 8.2+ | 최신 기능, 성능, 보안 |
| 기존 프로젝트 (마이그레이션) | PHP 8.0+ | 안정성과 기능의 균형 |
| 레거시 지원 필요 | PHP 7.4+ | 최소 요구사항 |
| 최대 호환성 | PHP 7.4 - 8.3 | 넓은 사용자 기반 |

**composer.json 버전 설정**

```json
{
    "require": {
        "php": ">=7.4"
    }
}
```

### 6.2 JavaScript/TypeScript 활용 추세

#### JavaScript 현황

**WooCommerce 개발에서의 역할 증가**
- Gutenberg 블록 에디터의 등장으로 클라이언트 사이드 비중 증가
- 전통적인 PHP 중심 → PHP + 현대적 JavaScript 혼합
- REST API를 통한 프론트엔드 분리 증가

**핵심 도구**
- **빌드 도구**: Webpack, @wordpress/scripts
- **패키지 관리**: npm, pnpm (WooCommerce 권장)
- **버전 관리**: NVM (Node Version Manager)

**권장 Node.js 버전**: 20.x LTS

**.nvmrc 파일**

```
20.11.0
```

**package.json 표준 구조**

```json
{
    "name": "my-woocommerce-plugin",
    "version": "1.0.0",
    "engines": {
        "node": ">=20.0.0",
        "npm": ">=10.0.0"
    },
    "scripts": {
        "start": "wp-scripts start",
        "build": "wp-scripts build",
        "lint:js": "wp-scripts lint-js",
        "format": "wp-scripts format",
        "test:js": "wp-scripts test-unit-js"
    },
    "devDependencies": {
        "@wordpress/scripts": "^27.0.0"
    }
}
```

#### TypeScript 채택 증가

**왜 TypeScript인가?**
- **타입 안정성**: 컴파일 타임 에러 감지
- **IDE 지원**: 자동완성, 리팩토링 도구
- **코드 문서화**: 타입이 자체 문서 역할
- **대규모 프로젝트**: 유지보수성 향상

**WooCommerce Admin의 TypeScript 지원**
WooCommerce Admin 프로젝트는 TypeScript 파일 체크 기능을 포함하여 TypeScript를 공식 지원합니다.

**TypeScript 설정 예시**

```typescript
// types/woocommerce.d.ts
declare module '@woocommerce/data' {
    export interface Product {
        id: number;
        name: string;
        price: string;
        regular_price: string;
        sale_price: string;
    }

    export function useProducts(): {
        products: Product[];
        isLoading: boolean;
        error: Error | null;
    };
}

// src/components/ProductList.tsx
import { useProducts } from '@woocommerce/data';

const ProductList: React.FC = () => {
    const { products, isLoading, error } = useProducts();

    if (isLoading) return <div>Loading...</div>;
    if (error) return <div>Error: {error.message}</div>;

    return (
        <ul>
            {products.map((product) => (
                <li key={product.id}>
                    {product.name} - {product.price}
                </li>
            ))}
        </ul>
    );
};

export default ProductList;
```

#### JavaScript vs TypeScript 비율 (2025 추세)

| 프로젝트 유형 | JavaScript | TypeScript | 비고 |
|--------------|-----------|------------|------|
| 신규 WooCommerce 확장 | 30% | 70% | TypeScript 선호 증가 |
| Gutenberg 블록 | 40% | 60% | TypeScript 채택 증가 |
| 레거시 플러그인 | 80% | 20% | 점진적 마이그레이션 |
| 대기업 프로젝트 | 10% | 90% | TypeScript 필수 |

### 6.3 가장 많이 사용되는 개발 스택

#### 스택 1: 전통적인 WordPress 스택

**구성**
- **백엔드**: PHP 7.4+
- **프론트엔드**: jQuery, vanilla JavaScript
- **데이터베이스**: MySQL 5.7+
- **빌드 도구**: Gulp
- **템플릿**: PHP 템플릿 시스템

**사용 시나리오**
- 레거시 프로젝트 유지보수
- 간단한 플러그인
- 전통적인 WordPress 테마

**장점**
- WordPress 생태계와 100% 호환
- 낮은 진입 장벽
- 풍부한 레퍼런스

**단점**
- 현대적 개발 경험 부족
- 대규모 프로젝트 확장성 제한
- 타입 안정성 부족

#### 스택 2: 현대적인 WooCommerce 스택 (권장)

**구성**
- **백엔드**: PHP 8.0+ (Composer)
- **프론트엔드**: React + TypeScript
- **빌드 도구**: @wordpress/scripts (Webpack 기반)
- **패키지 관리**: pnpm
- **테스트**: PHPUnit + Jest
- **코드 품질**: PHPStan + ESLint
- **API**: WordPress REST API + WooCommerce REST API

**사용 시나리오**
- 신규 WooCommerce 플러그인
- Gutenberg 블록 개발
- 관리자 대시보드
- SPA 스타일 인터페이스

**디렉토리 구조**

```
my-woocommerce-plugin/
├── includes/                 # PHP 클래스
│   ├── Admin/
│   ├── API/
│   ├── Models/
│   └── Services/
├── src/                     # TypeScript/React 소스
│   ├── admin/
│   │   ├── components/
│   │   ├── hooks/
│   │   └── index.tsx
│   └── blocks/
│       └── product-card/
│           ├── block.json
│           ├── edit.tsx
│           └── save.tsx
├── assets/
│   ├── css/
│   ├── images/
│   └── js/                  # 빌드된 JS
├── tests/
│   ├── php/                 # PHPUnit 테스트
│   └── js/                  # Jest 테스트
├── vendor/                  # Composer 의존성
├── node_modules/            # npm 의존성
├── .nvmrc
├── composer.json
├── package.json
├── phpunit.xml
├── phpstan.neon
├── tsconfig.json
└── my-plugin.php            # 메인 플러그인 파일
```

**장점**
- 최신 개발 도구
- 타입 안정성
- 뛰어난 개발 경험
- 성능 최적화
- 테스트 가능성

**단점**
- 학습 곡선
- 복잡한 빌드 프로세스
- 더 많은 의존성

#### 스택 3: 헤드리스 WooCommerce 스택

**구성**
- **백엔드**: WordPress + WooCommerce (REST API 전용)
- **프론트엔드**: Next.js, Nuxt.js, Gatsby 등
- **API**: WooCommerce REST API, GraphQL (WPGraphQL)
- **호스팅**: 프론트엔드와 백엔드 분리

**사용 시나리오**
- 고성능 이커머스
- 모바일 앱 + 웹 통합
- 다중 프론트엔드 (웹, 모바일, IoT)
- SEO 최적화 필요

**Next.js + WooCommerce 예시**

```typescript
// lib/woocommerce.ts
import WooCommerceRestApi from '@woocommerce/woocommerce-rest-api';

const api = new WooCommerceRestApi({
    url: process.env.NEXT_PUBLIC_WORDPRESS_URL!,
    consumerKey: process.env.WC_CONSUMER_KEY!,
    consumerSecret: process.env.WC_CONSUMER_SECRET!,
    version: 'wc/v3'
});

export async function getProducts() {
    try {
        const response = await api.get('products');
        return response.data;
    } catch (error) {
        console.error('Error fetching products:', error);
        return [];
    }
}

// pages/products/[slug].tsx
import { GetStaticProps, GetStaticPaths } from 'next';
import { getProducts } from '../../lib/woocommerce';

interface ProductPageProps {
    product: any;
}

export default function ProductPage({ product }: ProductPageProps) {
    return (
        <div>
            <h1>{product.name}</h1>
            <p>{product.price}</p>
            <div dangerouslySetInnerHTML={{ __html: product.description }} />
        </div>
    );
}

export const getStaticPaths: GetStaticPaths = async () => {
    const products = await getProducts();
    const paths = products.map((product: any) => ({
        params: { slug: product.slug }
    }));

    return { paths, fallback: 'blocking' };
};

export const getStaticProps: GetStaticProps = async ({ params }) => {
    const products = await getProducts();
    const product = products.find((p: any) => p.slug === params?.slug);

    return {
        props: { product },
        revalidate: 60
    };
};
```

**장점**
- 최고 성능
- SEO 최적화
- 현대적 프론트엔드 프레임워크
- 독립적인 배포

**단점**
- 복잡한 아키텍처
- 더 높은 개발 비용
- WordPress 테마 시스템 미사용

#### 스택 4: ACF + 커스텀 블록 스택

**구성**
- **백엔드**: PHP 8.0+
- **필드 관리**: Advanced Custom Fields PRO
- **블록**: ACF Blocks (PHP 기반)
- **프론트엔드**: 최소 JavaScript, 또는 Alpine.js
- **빌드 도구**: 간단한 Gulp 또는 Webpack

**사용 시나리오**
- 콘텐츠 중심 사이트
- 빠른 개발이 필요한 경우
- JavaScript를 최소화하고 싶은 경우
- 비개발자가 관리할 콘텐츠

**ACF Block 예시**

```php
// functions.php
add_action('acf/init', 'register_acf_blocks');

function register_acf_blocks() {
    if (function_exists('acf_register_block_type')) {
        acf_register_block_type(array(
            'name'              => 'product-showcase',
            'title'             => __('Product Showcase'),
            'description'       => __('Display featured products'),
            'render_template'   => 'template-parts/blocks/product-showcase.php',
            'category'          => 'woocommerce',
            'icon'              => 'products',
            'keywords'          => array('product', 'woocommerce', 'showcase'),
            'supports'          => array(
                'align' => true,
                'mode' => false,
                'jsx' => true
            )
        ));
    }
}

// template-parts/blocks/product-showcase.php
<?php
$products = get_field('featured_products');
$layout = get_field('layout_style') ?: 'grid';
?>

<div class="product-showcase product-showcase--<?php echo esc_attr($layout); ?>">
    <?php if ($products): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <?php echo get_the_post_thumbnail($product->ID, 'medium'); ?>
                <h3><?php echo get_the_title($product->ID); ?></h3>
                <p class="price"><?php echo wc_price(get_post_meta($product->ID, '_price', true)); ?></p>
                <a href="<?php echo get_permalink($product->ID); ?>" class="button">
                    View Product
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
```

**장점**
- 빠른 개발
- 낮은 복잡도
- 비개발자 친화적
- 안정적

**단점**
- 제한적인 인터랙티비티
- 대규모 SPA에 부적합
- ACF PRO 라이선스 비용

### 6.4 데이터베이스

**MySQL/MariaDB**
- WordPress 표준
- **권장 버전**: MySQL 8.0 또는 MariaDB 10.6+

**PostgreSQL**
- WordPress 공식 지원 안함
- 플러그인으로 가능하지만 비권장

---

## 7. 요약 및 권장사항

### 7.1 신규 WooCommerce 플러그인 개발 시작하기 (2025 권장 스택)

#### 필수 도구 설치

```bash
# PHP (최소 7.4, 권장 8.2+)
php -v

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js (NVM 사용 권장)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
nvm install 20
nvm use 20

# WP-CLI
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# pnpm (WooCommerce 권장)
npm install -g pnpm
```

#### 프로젝트 초기화

```bash
# 플러그인 디렉토리 생성
mkdir my-woocommerce-plugin
cd my-woocommerce-plugin

# WP-CLI로 플러그인 스캐폴딩
wp scaffold plugin my-woocommerce-plugin \
    --plugin_name="My WooCommerce Plugin" \
    --plugin_description="A modern WooCommerce plugin" \
    --plugin_author="Your Name" \
    --plugin_uri="https://example.com"

# Composer 초기화
composer init

# 개발 의존성 설치
composer require --dev phpunit/phpunit:^9.0
composer require --dev phpstan/phpstan
composer require --dev szepeviktor/phpstan-wordpress
composer require --dev wp-coding-standards/wpcs
composer require --dev yoast/phpunit-polyfills

# Node.js 초기화
pnpm init

# WordPress Scripts 설치
pnpm add -D @wordpress/scripts

# TypeScript 설치
pnpm add -D typescript @types/wordpress__blocks @types/react @types/react-dom

# .nvmrc 파일 생성
echo "20.11.0" > .nvmrc

# Git 초기화
git init
```

#### 디렉토리 구조 생성

```bash
mkdir -p includes/{Admin,API,Models,Services}
mkdir -p src/{admin,blocks}
mkdir -p assets/{css,images,js}
mkdir -p tests/{php,js}
mkdir -p templates
```

#### 설정 파일

**composer.json**

```json
{
    "name": "vendor/my-woocommerce-plugin",
    "description": "A modern WooCommerce plugin",
    "type": "wordpress-plugin",
    "require": {
        "php": ">=7.4"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0",
        "phpstan/phpstan": "^1.0",
        "szepeviktor/phpstan-wordpress": "^1.0",
        "wp-coding-standards/wpcs": "^3.0",
        "yoast/phpunit-polyfills": "^1.0"
    },
    "autoload": {
        "psr-4": {
            "MyPlugin\\": "includes/"
        }
    },
    "scripts": {
        "test": "phpunit",
        "phpstan": "phpstan analyse",
        "phpcs": "phpcs",
        "phpcbf": "phpcbf"
    }
}
```

**package.json**

```json
{
    "name": "my-woocommerce-plugin",
    "version": "1.0.0",
    "scripts": {
        "start": "wp-scripts start",
        "build": "wp-scripts build",
        "lint:js": "wp-scripts lint-js",
        "format": "wp-scripts format",
        "test:js": "wp-scripts test-unit-js"
    },
    "devDependencies": {
        "@types/react": "^18.0.0",
        "@types/react-dom": "^18.0.0",
        "@types/wordpress__blocks": "^12.0.0",
        "@wordpress/scripts": "^27.0.0",
        "typescript": "^5.0.0"
    }
}
```

**tsconfig.json**

```json
{
    "compilerOptions": {
        "target": "ES2020",
        "module": "esnext",
        "lib": ["ES2020", "DOM"],
        "jsx": "react",
        "moduleResolution": "node",
        "esModuleInterop": true,
        "skipLibCheck": true,
        "strict": true,
        "resolveJsonModule": true
    },
    "include": ["src/**/*"]
}
```

**phpstan.neon**

```neon
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon

parameters:
    level: 8
    paths:
        - includes/
```

**phpcs.xml**

```xml
<?xml version="1.0"?>
<ruleset name="WordPress Coding Standards">
    <file>./includes</file>
    <file>./my-woocommerce-plugin.php</file>

    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>

    <rule ref="WordPress"/>

    <config name="testVersion" value="7.4-"/>
    <rule ref="PHPCompatibilityWP"/>
</ruleset>
```

**.gitignore**

```
# WordPress
wp-config.php
wp-content/uploads/
wp-content/cache/

# Composer
vendor/
composer.lock

# Node
node_modules/
package-lock.json
pnpm-lock.yaml

# Build
assets/js/*.js
assets/css/*.css
*.asset.php

# IDE
.vscode/
.idea/
*.sublime-*

# OS
.DS_Store
Thumbs.db

# Tests
coverage/
.phpunit.result.cache
```

#### GitHub Actions 설정

**.github/workflows/ci.yml**

```yaml
name: CI

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest

    strategy:
      matrix:
        php: ['7.4', '8.0', '8.1', '8.2']

    steps:
    - uses: actions/checkout@v4

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ matrix.php }}

    - name: Install Composer dependencies
      run: composer install

    - name: Run PHPStan
      run: composer phpstan

    - name: Check coding standards
      run: composer phpcs

    - name: Setup Node
      uses: actions/setup-node@v4
      with:
        node-version: '20'

    - name: Install pnpm
      run: npm install -g pnpm

    - name: Install Node dependencies
      run: pnpm install

    - name: Run ESLint
      run: pnpm run lint:js

    - name: Build
      run: pnpm run build
```

### 7.2 학습 경로 권장

#### 초급 (1-2개월)
1. **WordPress 기초**
   - 플러그인 아키텍처
   - Hooks (Actions & Filters)
   - Custom Post Types

2. **WooCommerce 기초**
   - 제품 구조
   - 주문 시스템
   - 결제 게이트웨이

3. **개발 도구**
   - WP-CLI 기본 사용법
   - Composer 기초
   - Git 기초

#### 중급 (3-4개월)
1. **현대적인 개발**
   - WordPress REST API
   - React 기초
   - Gutenberg 블록 개발

2. **테스트**
   - PHPUnit 기초
   - Jest 기초

3. **코드 품질**
   - PHPStan
   - ESLint
   - WordPress Coding Standards

#### 고급 (6개월+)
1. **아키텍처**
   - 디자인 패턴
   - 대규모 플러그인 구조
   - 성능 최적화

2. **TypeScript**
   - TypeScript + React
   - WooCommerce Admin 확장

3. **헤드리스 WooCommerce**
   - Next.js + WooCommerce
   - GraphQL

### 7.3 유용한 리소스

#### 공식 문서
- WooCommerce 개발자 문서: https://developer.woocommerce.com/
- WordPress Block Editor Handbook: https://developer.wordpress.org/block-editor/
- WP-CLI Handbook: https://make.wordpress.org/cli/handbook/

#### GitHub 저장소
- WooCommerce Core: https://github.com/woocommerce/woocommerce
- WordPress Plugin Boilerplate: https://github.com/DevinVinson/WordPress-Plugin-Boilerplate
- Dokan Multi-vendor: https://github.com/getdokan/dokan
- Awesome WooCommerce: https://github.com/lukecav/awesome-woocommerce

#### 커뮤니티
- WooCommerce Developer Blog: https://developer.woocommerce.com/blog/
- WordPress.org Forums: https://wordpress.org/support/
- WooCommerce Slack: https://woocommerce.com/community-slack/

---

## 8. 결론

2025년 WooCommerce 플러그인 개발 생태계는 다음과 같은 특징을 보입니다:

### 주요 트렌드
1. **TypeScript 채택 증가**: 타입 안정성과 개발 경험 향상
2. **React 표준화**: Gutenberg 블록과 관리자 인터페이스
3. **PHP 8.x 전환**: 현대적인 PHP 기능 활용
4. **CI/CD 자동화**: GitHub Actions 기반 워크플로우
5. **헤드리스 아키텍처**: API 중심 개발 증가

### 권장 스택 (2025)
- **백엔드**: PHP 8.0+ + Composer
- **프론트엔드**: React + TypeScript
- **빌드**: @wordpress/scripts (Webpack)
- **패키지 관리**: pnpm
- **테스트**: PHPUnit + Jest
- **코드 품질**: PHPStan + ESLint
- **CI/CD**: GitHub Actions

### 시작하기 위한 핵심 도구
1. WordPress Plugin Boilerplate
2. WP-CLI
3. Composer
4. @wordpress/scripts
5. PHPStan & ESLint

이 보고서가 WooCommerce 플러그인 개발을 시작하거나 현대화하는 데 도움이 되기를 바랍니다.

---

**보고서 작성일**: 2025년 (실제 데이터는 2024-2025년 기준)
**작성자**: Claude Code
**버전**: 1.0

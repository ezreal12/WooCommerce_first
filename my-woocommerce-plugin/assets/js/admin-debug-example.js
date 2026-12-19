/**
 * WooCommerce 플러그인 관리자 페이지 JavaScript (디버깅 예제)
 *
 * 이 파일은 Chrome DevTools를 사용한 JavaScript 디버깅 예제를 포함합니다.
 *
 * @package My_WooCommerce_Plugin
 * @version 1.0.0
 */

(function($) {
    'use strict';

    // ========================================================================
    // 디버그 모드 설정
    // ========================================================================

    /**
     * 디버그 모드 활성화
     *
     * wp_localize_script로 전달된 값 또는 수동 설정
     */
    const DEBUG = typeof myPluginData !== 'undefined' ? myPluginData.debug : true;

    /**
     * 로그 레벨 (0: debug, 1: info, 2: warn, 3: error)
     */
    const LOG_LEVEL = 0;

    // ========================================================================
    // 디버그 헬퍼 함수
    // ========================================================================

    /**
     * 디버그 로그 출력
     *
     * @param {string} message - 로그 메시지
     * @param {*} data - 추가 데이터 (선택사항)
     * @param {number} level - 로그 레벨 (0-3)
     */
    function debugLog(message, data = null, level = 0) {
        if (!DEBUG || level < LOG_LEVEL) return;

        const timestamp = new Date().toISOString();
        const prefix = `[My Plugin ${timestamp}]`;

        switch (level) {
            case 0: // debug
                console.log(prefix, message, data || '');
                break;
            case 1: // info
                console.info(prefix, message, data || '');
                break;
            case 2: // warn
                console.warn(prefix, message, data || '');
                break;
            case 3: // error
                console.error(prefix, message, data || '');
                break;
        }
    }

    /**
     * 성능 측정 시작
     *
     * @param {string} label - 측정 레이블
     */
    function startPerformance(label) {
        if (!DEBUG) return;
        console.time(label);
    }

    /**
     * 성능 측정 종료
     *
     * @param {string} label - 측정 레이블
     */
    function endPerformance(label) {
        if (!DEBUG) return;
        console.timeEnd(label);
    }

    /**
     * 객체를 테이블 형식으로 출력
     *
     * @param {Object} data - 출력할 데이터
     * @param {string} label - 테이블 레이블
     */
    function logTable(data, label = '') {
        if (!DEBUG) return;
        if (label) console.log(label);
        console.table(data);
    }

    /**
     * 그룹화된 로그
     *
     * @param {string} groupName - 그룹 이름
     * @param {Function} callback - 로그 내용을 출력하는 콜백
     * @param {boolean} collapsed - 접힌 상태로 시작 여부
     */
    function logGroup(groupName, callback, collapsed = false) {
        if (!DEBUG) return;

        if (collapsed) {
            console.groupCollapsed(groupName);
        } else {
            console.group(groupName);
        }

        callback();
        console.groupEnd();
    }

    // ========================================================================
    // 플러그인 메인 클래스
    // ========================================================================

    /**
     * 플러그인 메인 클래스
     */
    class MyPluginAdmin {

        constructor() {
            debugLog('MyPluginAdmin 생성자 호출');

            this.settings = {
                ajaxUrl: myPluginData.ajaxUrl,
                nonce: myPluginData.nonce,
                productId: null
            };

            this.cache = {
                $productList: null,
                $searchInput: null,
                $submitBtn: null
            };

            this.init();
        }

        /**
         * 초기화
         */
        init() {
            debugLog('플러그인 초기화 시작', this.settings);

            // DOM 준비 대기
            $(document).ready(() => {
                debugLog('DOM 준비 완료');
                this.onDomReady();
            });
        }

        /**
         * DOM 준비 완료 후 실행
         */
        onDomReady() {
            startPerformance('플러그인 초기화');

            // DOM 요소 캐싱
            this.cacheElements();

            // 이벤트 리스너 등록
            this.registerEventListeners();

            // 초기 데이터 로드
            this.loadInitialData();

            endPerformance('플러그인 초기화');
        }

        /**
         * DOM 요소 캐싱
         */
        cacheElements() {
            debugLog('DOM 요소 캐싱 시작');

            this.cache.$productList = $('#my-plugin-product-list');
            this.cache.$searchInput = $('#my-plugin-search-input');
            this.cache.$submitBtn = $('#my-plugin-submit-btn');

            logTable({
                productList: this.cache.$productList.length,
                searchInput: this.cache.$searchInput.length,
                submitBtn: this.cache.$submitBtn.length
            }, 'DOM 요소 캐싱 결과:');
        }

        /**
         * 이벤트 리스너 등록
         */
        registerEventListeners() {
            debugLog('이벤트 리스너 등록 시작');

            // 제출 버튼 클릭
            this.cache.$submitBtn.on('click', (e) => {
                e.preventDefault();
                debugLog('제출 버튼 클릭', { target: e.target });

                // Chrome DevTools에서 브레이크포인트 설정 가능
                debugger; // 이 줄에서 실행 중단

                this.handleSubmit();
            });

            // 검색 입력 (디바운싱)
            this.cache.$searchInput.on('input', this.debounce((e) => {
                debugLog('검색 입력', { value: e.target.value });
                this.handleSearch(e.target.value);
            }, 500));

            // 상품 클릭
            this.cache.$productList.on('click', '.product-item', (e) => {
                const productId = $(e.currentTarget).data('product-id');
                debugLog('상품 클릭', { productId });
                this.handleProductClick(productId);
            });
        }

        /**
         * 디바운싱 함수
         *
         * @param {Function} func - 실행할 함수
         * @param {number} wait - 대기 시간 (밀리초)
         * @return {Function}
         */
        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        /**
         * 초기 데이터 로드
         */
        loadInitialData() {
            debugLog('초기 데이터 로드 시작');

            // 로컬 스토리지 확인
            const cachedData = this.getFromLocalStorage('my_plugin_data');

            if (cachedData) {
                logGroup('캐시된 데이터 발견', () => {
                    debugLog('데이터:', cachedData);
                    debugLog('타입:', typeof cachedData);
                    logTable(cachedData);
                });

                this.renderProducts(cachedData.products);
            } else {
                debugLog('캐시 없음, 서버에서 데이터 로드');
                this.fetchProducts();
            }
        }

        /**
         * 제출 처리
         */
        handleSubmit() {
            debugLog('제출 처리 시작');

            const searchTerm = this.cache.$searchInput.val();

            if (!searchTerm) {
                debugLog('검색어 없음', null, 2); // warn
                this.showNotice('검색어를 입력하세요.', 'warning');
                return;
            }

            this.performAjaxRequest({
                action: 'my_plugin_search',
                search_term: searchTerm
            });
        }

        /**
         * 검색 처리
         *
         * @param {string} searchTerm - 검색어
         */
        handleSearch(searchTerm) {
            debugLog('검색 처리', { searchTerm });

            if (searchTerm.length < 3) {
                debugLog('검색어 길이 부족', { length: searchTerm.length }, 1);
                return;
            }

            this.fetchProducts({ search: searchTerm });
        }

        /**
         * 상품 클릭 처리
         *
         * @param {number} productId - 상품 ID
         */
        handleProductClick(productId) {
            debugLog('상품 클릭 처리', { productId });

            this.settings.productId = productId;

            // 상품 상세 정보 요청
            this.performAjaxRequest({
                action: 'my_plugin_get_product',
                product_id: productId
            });
        }

        /**
         * 상품 목록 가져오기
         *
         * @param {Object} params - 쿼리 파라미터
         */
        fetchProducts(params = {}) {
            startPerformance('상품 목록 가져오기');

            this.performAjaxRequest({
                action: 'my_plugin_get_products',
                ...params
            }, (response) => {
                endPerformance('상품 목록 가져오기');

                if (response.success) {
                    this.renderProducts(response.data.products);

                    // 로컬 스토리지에 캐싱
                    this.saveToLocalStorage('my_plugin_data', response.data);
                }
            });
        }

        /**
         * AJAX 요청 수행
         *
         * @param {Object} data - 요청 데이터
         * @param {Function} successCallback - 성공 콜백
         */
        performAjaxRequest(data, successCallback = null) {
            logGroup('AJAX 요청', () => {
                debugLog('URL:', this.settings.ajaxUrl);
                debugLog('데이터:', data);
            }, true);

            startPerformance('AJAX 요청: ' + data.action);

            $.ajax({
                url: this.settings.ajaxUrl,
                type: 'POST',
                data: {
                    ...data,
                    nonce: this.settings.nonce
                },
                beforeSend: () => {
                    debugLog('AJAX 전송 시작', { action: data.action });
                    this.showLoader();
                },
                success: (response) => {
                    endPerformance('AJAX 요청: ' + data.action);

                    logGroup('AJAX 성공', () => {
                        debugLog('응답:', response);
                        debugLog('성공 여부:', response.success);
                        logTable(response.data);
                    });

                    this.hideLoader();

                    if (successCallback) {
                        successCallback(response);
                    } else {
                        this.handleAjaxSuccess(response);
                    }
                },
                error: (xhr, status, error) => {
                    endPerformance('AJAX 요청: ' + data.action);

                    logGroup('AJAX 에러', () => {
                        debugLog('상태:', status, 3); // error
                        debugLog('에러:', error, 3);
                        debugLog('응답 텍스트:', xhr.responseText, 3);
                        debugLog('상태 코드:', xhr.status, 3);
                    });

                    this.hideLoader();
                    this.handleAjaxError(xhr, status, error);
                }
            });
        }

        /**
         * AJAX 성공 처리
         *
         * @param {Object} response - 응답 데이터
         */
        handleAjaxSuccess(response) {
            if (response.success) {
                debugLog('데이터 처리 성공', response.data);
                this.showNotice(response.data.message || '성공', 'success');
            } else {
                debugLog('데이터 처리 실패', response.data, 2); // warn
                this.showNotice(response.data.message || '실패', 'error');
            }
        }

        /**
         * AJAX 에러 처리
         *
         * @param {Object} xhr - XMLHttpRequest 객체
         * @param {string} status - 상태
         * @param {string} error - 에러 메시지
         */
        handleAjaxError(xhr, status, error) {
            debugLog('AJAX 에러 처리', { xhr, status, error }, 3);

            let errorMessage = '요청 처리 중 오류가 발생했습니다.';

            if (xhr.status === 0) {
                errorMessage = '네트워크 연결을 확인하세요.';
            } else if (xhr.status === 404) {
                errorMessage = '요청한 리소스를 찾을 수 없습니다.';
            } else if (xhr.status === 500) {
                errorMessage = '서버 내부 오류가 발생했습니다.';
            }

            this.showNotice(errorMessage, 'error');
        }

        /**
         * 상품 렌더링
         *
         * @param {Array} products - 상품 배열
         */
        renderProducts(products) {
            debugLog('상품 렌더링 시작', { count: products.length });

            if (!products || products.length === 0) {
                this.cache.$productList.html('<p>상품이 없습니다.</p>');
                return;
            }

            const html = products.map(product => {
                return `
                    <div class="product-item" data-product-id="${product.id}">
                        <h3>${product.name}</h3>
                        <p>${product.price}</p>
                    </div>
                `;
            }).join('');

            this.cache.$productList.html(html);

            debugLog('상품 렌더링 완료', { productsRendered: products.length });
        }

        /**
         * 로컬 스토리지에 저장
         *
         * @param {string} key - 키
         * @param {*} data - 데이터
         */
        saveToLocalStorage(key, data) {
            try {
                const jsonData = JSON.stringify(data);
                localStorage.setItem(key, jsonData);
                debugLog('로컬 스토리지 저장 성공', { key, size: jsonData.length });
            } catch (e) {
                debugLog('로컬 스토리지 저장 실패', e, 3);
            }
        }

        /**
         * 로컬 스토리지에서 가져오기
         *
         * @param {string} key - 키
         * @return {*} 데이터
         */
        getFromLocalStorage(key) {
            try {
                const jsonData = localStorage.getItem(key);
                if (jsonData) {
                    const data = JSON.parse(jsonData);
                    debugLog('로컬 스토리지 가져오기 성공', { key });
                    return data;
                }
            } catch (e) {
                debugLog('로컬 스토리지 가져오기 실패', e, 3);
            }
            return null;
        }

        /**
         * 로더 표시
         */
        showLoader() {
            debugLog('로더 표시');
            $('body').addClass('loading');
        }

        /**
         * 로더 숨김
         */
        hideLoader() {
            debugLog('로더 숨김');
            $('body').removeClass('loading');
        }

        /**
         * 알림 표시
         *
         * @param {string} message - 메시지
         * @param {string} type - 타입 (success, error, warning, info)
         */
        showNotice(message, type = 'info') {
            debugLog('알림 표시', { message, type });

            // WordPress 관리자 알림
            const $notice = $('<div>')
                .addClass(`notice notice-${type} is-dismissible`)
                .html(`<p>${message}</p>`);

            $('.wrap').prepend($notice);

            // 5초 후 자동 제거
            setTimeout(() => {
                $notice.fadeOut(() => $notice.remove());
            }, 5000);
        }
    }

    // ========================================================================
    // 전역 함수 (디버깅용)
    // ========================================================================

    /**
     * 전역 네임스페이스에 플러그인 객체 노출 (디버깅용)
     */
    window.MyPluginAdmin = MyPluginAdmin;

    /**
     * 플러그인 인스턴스를 전역 변수로 저장
     */
    window.myPluginInstance = null;

    // ========================================================================
    // 플러그인 초기화
    // ========================================================================

    // DOM 로드 완료 후 플러그인 초기화
    $(function() {
        debugLog('jQuery 준비 완료, 플러그인 인스턴스 생성');

        // 플러그인 인스턴스 생성
        window.myPluginInstance = new MyPluginAdmin();

        // Chrome DevTools Console에서 접근 가능:
        // > myPluginInstance
        // > myPluginInstance.settings
        // > myPluginInstance.cache
    });

})(jQuery);

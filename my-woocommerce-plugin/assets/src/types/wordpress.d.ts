/**
 * WordPress 전역 객체 타입 정의
 */

// wp 전역 객체 확장
declare global {
  interface Window {
    wp: typeof import('@wordpress/element') & {
      data: typeof import('@wordpress/data');
      apiFetch: typeof import('@wordpress/api-fetch');
      i18n: typeof import('@wordpress/i18n');
      components: typeof import('@wordpress/components');
      element: typeof import('@wordpress/element');
    };

    // 플러그인 설정 객체
    myWcPluginSettings?: {
      apiUrl: string;
      nonce: string;
      currentUserId: number;
      isAdmin: boolean;
    };
  }
}

export {};

<?php
/**
 * 커스텀 로거 클래스
 *
 * WordPress 디버그 로그와 별도로 플러그인 전용 로그 파일을 생성합니다.
 * 일별 로그 파일 로테이션, 로그 레벨 필터링, 컨텍스트 정보 포함 등의 기능을 제공합니다.
 *
 * @package My_WooCommerce_Plugin
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Class My_WooCommerce_Plugin_Logger
 *
 * 싱글톤 패턴을 사용하는 로거 클래스
 */
class My_WooCommerce_Plugin_Logger {

    /**
     * 싱글톤 인스턴스
     *
     * @var My_WooCommerce_Plugin_Logger|null
     */
    private static $instance = null;

    /**
     * 로그 파일 경로
     *
     * @var string
     */
    private $log_file;

    /**
     * 로그 디렉토리 경로
     *
     * @var string
     */
    private $log_dir;

    /**
     * 최소 로그 레벨 (이 레벨 이상만 기록)
     *
     * @var string
     */
    private $min_level = 'debug';

    /**
     * 로그 레벨 정의 (숫자가 높을수록 심각)
     *
     * @var array
     */
    private $levels = [
        'debug'    => 0,
        'info'     => 1,
        'notice'   => 2,
        'warning'  => 3,
        'error'    => 4,
        'critical' => 5,
    ];

    /**
     * 최대 로그 파일 크기 (바이트)
     *
     * @var int
     */
    private $max_file_size = 10485760; // 10MB

    /**
     * 싱글톤 인스턴스 가져오기
     *
     * @return My_WooCommerce_Plugin_Logger
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 생성자 (private - 싱글톤 패턴)
     */
    private function __construct() {
        $this->log_dir = WP_CONTENT_DIR . '/my-plugin-logs';

        // 로그 디렉토리 생성
        if (!file_exists($this->log_dir)) {
            wp_mkdir_p($this->log_dir);
        }

        // 로그 파일 경로 (일별 로테이션)
        $this->log_file = $this->log_dir . '/plugin-' . date('Y-m-d') . '.log';

        // .htaccess로 로그 파일 보호
        $this->protect_log_directory();

        // 최소 로그 레벨 설정 (환경 변수 또는 wp-config.php에서 설정 가능)
        if (defined('MY_PLUGIN_LOG_LEVEL')) {
            $this->min_level = MY_PLUGIN_LOG_LEVEL;
        }
    }

    /**
     * 로그 디렉토리를 외부 접근으로부터 보호
     *
     * @return void
     */
    private function protect_log_directory() {
        $htaccess_file = $this->log_dir . '/.htaccess';

        if (!file_exists($htaccess_file)) {
            $htaccess_content = "# Deny all requests\nDeny from all\n";
            file_put_contents($htaccess_file, $htaccess_content);
        }

        // index.php 생성 (디렉토리 리스팅 방지)
        $index_file = $this->log_dir . '/index.php';
        if (!file_exists($index_file)) {
            file_put_contents($index_file, "<?php\n// Silence is golden.\n");
        }
    }

    /**
     * 로그 메시지 기록
     *
     * @param string $level   로그 레벨 (debug, info, notice, warning, error, critical)
     * @param string $message 로그 메시지
     * @param array  $context 추가 컨텍스트 정보
     * @return bool 성공 여부
     */
    public function log($level, $message, array $context = []) {
        // 유효하지 않은 로그 레벨
        if (!isset($this->levels[$level])) {
            $level = 'info';
        }

        // 최소 로그 레벨 이하는 기록하지 않음
        if ($this->levels[$level] < $this->levels[$this->min_level]) {
            return false;
        }

        // 로그 메시지 포맷팅
        $formatted_message = $this->format_message($level, $message, $context);

        // 파일 크기 체크 (로테이션)
        $this->check_file_size();

        // 파일에 쓰기
        return $this->write_to_file($formatted_message);
    }

    /**
     * 로그 메시지 포맷팅
     *
     * @param string $level   로그 레벨
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return string 포맷된 메시지
     */
    private function format_message($level, $message, array $context = []) {
        $timestamp = date('Y-m-d H:i:s');
        $level_upper = strtoupper($level);

        // 기본 메시지
        $formatted = "[{$timestamp}] [{$level_upper}] {$message}";

        // 컨텍스트 정보 추가
        if (!empty($context)) {
            $formatted .= ' | Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }

        // 호출 위치 정보 추가 (debug 모드)
        if (defined('WP_DEBUG') && WP_DEBUG && $level === 'debug') {
            $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);
            $caller = isset($backtrace[2]) ? $backtrace[2] : (isset($backtrace[1]) ? $backtrace[1] : []);

            if (!empty($caller)) {
                $file = isset($caller['file']) ? basename($caller['file']) : 'unknown';
                $line = isset($caller['line']) ? $caller['line'] : 'unknown';
                $function = isset($caller['function']) ? $caller['function'] : 'unknown';

                $formatted .= " | Called from: {$file}:{$line} in {$function}()";
            }
        }

        $formatted .= PHP_EOL;

        return $formatted;
    }

    /**
     * 파일에 로그 쓰기
     *
     * @param string $message 로그 메시지
     * @return bool 성공 여부
     */
    private function write_to_file($message) {
        // 파일 쓰기 권한 확인
        if (file_exists($this->log_file) && !is_writable($this->log_file)) {
            error_log('My Plugin Logger: Log file is not writable - ' . $this->log_file);
            return false;
        }

        // 파일에 추가
        $result = file_put_contents($this->log_file, $message, FILE_APPEND | LOCK_EX);

        if ($result === false) {
            error_log('My Plugin Logger: Failed to write to log file - ' . $this->log_file);
            return false;
        }

        // 파일 권한 설정 (최초 생성 시)
        if (!file_exists($this->log_file . '.lock')) {
            @chmod($this->log_file, 0664);
            touch($this->log_file . '.lock');
        }

        return true;
    }

    /**
     * 로그 파일 크기 체크 및 로테이션
     *
     * @return void
     */
    private function check_file_size() {
        if (file_exists($this->log_file) && filesize($this->log_file) > $this->max_file_size) {
            // 백업 파일명 생성
            $backup_file = $this->log_file . '.' . time() . '.bak';

            // 파일 이동
            rename($this->log_file, $backup_file);

            // 새 로그 파일 생성
            touch($this->log_file);
            @chmod($this->log_file, 0664);

            // 오래된 백업 파일 삭제 (최근 5개만 유지)
            $this->clean_old_backups();
        }
    }

    /**
     * 오래된 백업 파일 삭제
     *
     * @param int $keep_count 유지할 백업 파일 수
     * @return void
     */
    private function clean_old_backups($keep_count = 5) {
        $backup_files = glob($this->log_dir . '/plugin-*.log.*.bak');

        if (count($backup_files) > $keep_count) {
            // 파일 수정 시간 기준으로 정렬
            usort($backup_files, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });

            // 오래된 파일부터 삭제
            $delete_count = count($backup_files) - $keep_count;
            for ($i = 0; $i < $delete_count; $i++) {
                @unlink($backup_files[$i]);
            }
        }
    }

    /**
     * 최소 로그 레벨 설정
     *
     * @param string $level 로그 레벨
     * @return void
     */
    public function set_min_level($level) {
        if (isset($this->levels[$level])) {
            $this->min_level = $level;
        }
    }

    /**
     * 최소 로그 레벨 가져오기
     *
     * @return string
     */
    public function get_min_level() {
        return $this->min_level;
    }

    /**
     * 로그 파일 경로 가져오기
     *
     * @return string
     */
    public function get_log_file() {
        return $this->log_file;
    }

    /**
     * 로그 디렉토리 경로 가져오기
     *
     * @return string
     */
    public function get_log_dir() {
        return $this->log_dir;
    }

    /**
     * Debug 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function debug($message, array $context = []) {
        return $this->log('debug', $message, $context);
    }

    /**
     * Info 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function info($message, array $context = []) {
        return $this->log('info', $message, $context);
    }

    /**
     * Notice 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function notice($message, array $context = []) {
        return $this->log('notice', $message, $context);
    }

    /**
     * Warning 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function warning($message, array $context = []) {
        return $this->log('warning', $message, $context);
    }

    /**
     * Error 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function error($message, array $context = []) {
        return $this->log('error', $message, $context);
    }

    /**
     * Critical 레벨 로그
     *
     * @param string $message 로그 메시지
     * @param array  $context 컨텍스트 정보
     * @return bool
     */
    public function critical($message, array $context = []) {
        return $this->log('critical', $message, $context);
    }

    /**
     * 모든 로그 파일 목록 가져오기
     *
     * @return array 로그 파일 경로 배열
     */
    public function get_all_log_files() {
        $log_files = glob($this->log_dir . '/plugin-*.log');
        $backup_files = glob($this->log_dir . '/plugin-*.log.*.bak');

        return array_merge($log_files, $backup_files);
    }

    /**
     * 로그 파일 읽기
     *
     * @param string $file_path 로그 파일 경로 (선택사항, 기본: 오늘 로그)
     * @param int    $lines     읽을 줄 수 (기본: 100, -1 = 전체)
     * @return string|false 로그 내용 또는 실패 시 false
     */
    public function read_log($file_path = null, $lines = 100) {
        if (null === $file_path) {
            $file_path = $this->log_file;
        }

        if (!file_exists($file_path)) {
            return false;
        }

        if ($lines === -1) {
            // 전체 파일 읽기
            return file_get_contents($file_path);
        }

        // 마지막 N줄만 읽기
        $file = new SplFileObject($file_path, 'r');
        $file->seek(PHP_INT_MAX);
        $last_line = $file->key();

        $start_line = max(0, $last_line - $lines);
        $file->seek($start_line);

        $content = '';
        while (!$file->eof()) {
            $content .= $file->fgets();
        }

        return $content;
    }

    /**
     * 로그 검색
     *
     * @param string $search_term 검색어
     * @param string $level       로그 레벨 필터 (선택사항)
     * @param string $file_path   로그 파일 경로 (선택사항)
     * @return array 검색 결과 (라인 번호 => 로그 라인)
     */
    public function search_logs($search_term, $level = null, $file_path = null) {
        if (null === $file_path) {
            $file_path = $this->log_file;
        }

        if (!file_exists($file_path)) {
            return [];
        }

        $results = [];
        $line_number = 0;

        $file = new SplFileObject($file_path, 'r');
        while (!$file->eof()) {
            $line = $file->fgets();
            $line_number++;

            // 검색어 필터
            if (stripos($line, $search_term) === false) {
                continue;
            }

            // 로그 레벨 필터
            if ($level !== null) {
                $level_upper = strtoupper($level);
                if (stripos($line, "[{$level_upper}]") === false) {
                    continue;
                }
            }

            $results[$line_number] = $line;
        }

        return $results;
    }

    /**
     * 로그 파일 삭제
     *
     * @param int $older_than_days 이 일수보다 오래된 로그 파일 삭제
     * @return int 삭제된 파일 수
     */
    public function delete_old_logs($older_than_days = 30) {
        $log_files = $this->get_all_log_files();
        $deleted_count = 0;
        $cutoff_time = time() - ($older_than_days * 24 * 60 * 60);

        foreach ($log_files as $file) {
            if (filemtime($file) < $cutoff_time) {
                if (@unlink($file)) {
                    $deleted_count++;
                }
            }
        }

        return $deleted_count;
    }
}

/**
 * 전역 함수: 로거 인스턴스 가져오기
 *
 * @return My_WooCommerce_Plugin_Logger
 */
function my_plugin_logger() {
    return My_WooCommerce_Plugin_Logger::get_instance();
}

/**
 * 전역 함수: 로그 작성 (간편 헬퍼 함수)
 *
 * @param string $message 로그 메시지
 * @param string $level   로그 레벨 (기본값: info)
 * @param array  $context 컨텍스트 정보
 * @return bool
 */
function my_plugin_log($message, $level = 'info', array $context = []) {
    return my_plugin_logger()->log($level, $message, $context);
}

/**
 * 전역 함수: Debug 로그
 */
function my_plugin_log_debug($message, array $context = []) {
    return my_plugin_logger()->debug($message, $context);
}

/**
 * 전역 함수: Info 로그
 */
function my_plugin_log_info($message, array $context = []) {
    return my_plugin_logger()->info($message, $context);
}

/**
 * 전역 함수: Warning 로그
 */
function my_plugin_log_warning($message, array $context = []) {
    return my_plugin_logger()->warning($message, $context);
}

/**
 * 전역 함수: Error 로그
 */
function my_plugin_log_error($message, array $context = []) {
    return my_plugin_logger()->error($message, $context);
}

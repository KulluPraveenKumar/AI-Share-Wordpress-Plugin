<?php
/**
 * AI Share Frontend Class
 *
 * Handles frontend functionality for the AI Share plugin
 *
 * @package AI_Share
 * @since 1.0.0
 */

declare(strict_types=1);

// Prevent direct access
if (!defined('ABSPATH')) {
    exit('Direct access forbidden.');
}

/**
 * AI Share Frontend Class
 *
 * @since 1.0.0
 */
class AI_Share_Frontend {

    /**
     * Database instance
     *
     * @var AI_Share_Database
     */
    private $database;

    /**
     * Meta box instance
     *
     * @var AI_Share_Meta_Box
     */
    private $meta_box;

    /**
     * Get platform definitions
     *
     * @return array
     */
    private function get_platforms(): array {
        return array(
            'chatgpt' => array(
                'name' => __('ChatGPT', 'ai-share'),
                'url_key' => 'chatgpt_url',
                'default_url' => 'https://chat.openai.com/',
                'icon' => 'chatgpt',
            ),
            'perplexity' => array(
                'name' => __('Perplexity', 'ai-share'),
                'url_key' => 'perplexity_url',
                'default_url' => 'https://www.perplexity.ai/',
                'icon' => 'perplexity',
            ),
            'google_ai' => array(
                'name' => __('Google AI', 'ai-share'),
                'url_key' => 'google_ai_url',
                'default_url' => 'https://www.google.com/search',
                'icon' => 'google_ai',
            ),
            'whatsapp' => array(
                'name' => __('WhatsApp', 'ai-share'),
                'url_key' => 'whatsapp_url',
                'default_url' => 'https://wa.me/',
                'icon' => 'whatsapp',
            ),
            'twitter' => array(
                'name' => __('X (Twitter)', 'ai-share'),
                'url_key' => 'twitter_url',
                'default_url' => 'https://twitter.com/intent/tweet',
                'icon' => 'twitter',
            ),
        );
    }

    /**
     * Get SVG icon for a platform
     *
     * @param string $platform_key Platform key.
     * @return string SVG icon markup.
     */
    private function get_platform_icon(string $platform_key): string {
        // Use PNG images for ChatGPT, Perplexity, WhatsApp, and Twitter
        if ($platform_key === 'chatgpt') {
            $image_path = AI_SHARE_PLUGIN_DIR . 'assets/images/icons8-chatgpt-50.png';
            $image_url = AI_SHARE_PLUGIN_URL . 'assets/images/icons8-chatgpt-50.png';
            
            // Check if PNG file exists
            if (file_exists($image_path)) {
                return sprintf(
                    '<img src="%s" alt="%s" width="20" height="20" aria-hidden="true" style="display: inline-block; vertical-align: middle;" />',
                    esc_url($image_url),
                    esc_attr__('ChatGPT', 'ai-share')
                );
            }
        }
        
        if ($platform_key === 'perplexity') {
            $image_path = AI_SHARE_PLUGIN_DIR . 'assets/images/White on Turquiose.png';
            $image_url = AI_SHARE_PLUGIN_URL . 'assets/images/White on Turquiose.png';
            
            // Check if PNG file exists
            if (file_exists($image_path)) {
                return sprintf(
                    '<img src="%s" alt="%s" width="20" height="20" aria-hidden="true" style="display: inline-block; vertical-align: middle;" />',
                    esc_url($image_url),
                    esc_attr__('Perplexity', 'ai-share')
                );
            }
        }
        
        if ($platform_key === 'whatsapp') {
            $image_path = AI_SHARE_PLUGIN_DIR . 'assets/images/icons8-whatsapp-logo-48.png';
            $image_url = AI_SHARE_PLUGIN_URL . 'assets/images/icons8-whatsapp-logo-48.png';
            
            // Check if PNG file exists
            if (file_exists($image_path)) {
                return sprintf(
                    '<img src="%s" alt="%s" width="20" height="20" aria-hidden="true" style="display: inline-block; vertical-align: middle;" />',
                    esc_url($image_url),
                    esc_attr__('WhatsApp', 'ai-share')
                );
            }
        }
        
        if ($platform_key === 'twitter') {
            $image_path = AI_SHARE_PLUGIN_DIR . 'assets/images/icons8-twitter-60.png';
            $image_url = AI_SHARE_PLUGIN_URL . 'assets/images/icons8-twitter-60.png';
            
            // Check if PNG file exists
            if (file_exists($image_path)) {
                return sprintf(
                    '<img src="%s" alt="%s" width="20" height="20" aria-hidden="true" style="display: inline-block; vertical-align: middle;" />',
                    esc_url($image_url),
                    esc_attr__('X (Twitter)', 'ai-share')
                );
            }
        }
        
        $icons = array(
            // ChatGPT - Fallback SVG (only used if PNG doesn't exist)
            'chatgpt' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>',
            // Perplexity - Fallback SVG (only used if PNG doesn't exist)
            'perplexity' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M9 4v16h2.5v-6h3c2.21 0 4-1.79 4-4s-1.79-4-4-4H9zm2.5 4h3c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-3V8z"/></svg>',
            // Google AI - Full Google G logo with all colors
            'google_ai' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>',
            // WhatsApp - Fallback SVG (only used if PNG doesn't exist)
            'whatsapp' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
            // Twitter/X - Fallback SVG (only used if PNG doesn't exist)
            'twitter' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        );

        return isset($icons[$platform_key]) ? $icons[$platform_key] : '';
    }

    /**
     * Constructor
     */
    public function __construct() {
        $this->database = new AI_Share_Database();
        $this->meta_box = new AI_Share_Meta_Box();
        
        $this->init_hooks();
    }

    /**
     * Initialize hooks
     *
     * @return void
     */
    private function init_hooks(): void {
        // Enqueue frontend assets
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        
        // Register shortcode
        add_shortcode('ai_share', array($this, 'render_share_button_shortcode'));
        
        // AJAX handler for tracking shares
        add_action('wp_ajax_ai_share_track', array($this, 'ajax_track_share'));
        add_action('wp_ajax_nopriv_ai_share_track', array($this, 'ajax_track_share'));
        
        // Add share button to theme hooks
        add_action('wp_footer', array($this, 'add_share_button_scripts'));
        
        // Add floating buttons to footer
        add_action('wp_footer', array($this, 'render_floating_buttons'));
    }

    /**
     * Check if share button should be shown
     *
     * @param int $post_id Post ID.
     * @return bool
     */
    private function should_show_share_button(int $post_id): bool {
        // Check if post type is supported
        $post_type = get_post_type($post_id);
        $supported_types = $this->get_supported_post_types();
        
        if (!in_array($post_type, $supported_types, true)) {
            return false;
        }

        // Check if AI Share is enabled for this post
        if (!$this->meta_box->is_post_enabled($post_id)) {
            return false;
        }

        // Check if content type is enabled globally
        $enable_posts = $this->database->get_setting('enable_posts', '1');
        $enable_pages = $this->database->get_setting('enable_pages', '1');
        $enable_cpts = $this->database->get_setting('enable_cpts', '0');
        
        switch ($post_type) {
            case 'post':
                return (bool) $enable_posts;
            case 'page':
                return (bool) $enable_pages;
            default:
                return (bool) $enable_cpts;
        }
    }

    /**
     * Generate share button HTML for all platforms
     *
     * @param int $post_id Post ID.
     * @return string
     */
    private function generate_share_button(int $post_id): string {
        $button_style = $this->database->get_setting('button_style', 'default');
        $post_url = get_permalink($post_id);
        $platforms = $this->get_platforms();
        
        $buttons_html = '<div class="ai-share-buttons-container ai-share-style-' . esc_attr($button_style) . '" data-post-id="' . $post_id . '">';
        
        foreach ($platforms as $platform_key => $platform) {
            $prompt = $this->get_prompt_for_post($post_id, $platform_key);
            $platform_url = $this->database->get_setting($platform['url_key'], $platform['default_url']);
            
            // Build share URL based on platform
            $share_url = $this->build_share_url($platform_key, $platform_url, $prompt, $post_url, $post_id);
            
            $icon_svg = $this->get_platform_icon($platform_key);
            
            $buttons_html .= sprintf(
                '<div class="ai-share-button ai-share-platform-%s">
                    <a href="%s" target="_blank" rel="noopener noreferrer" class="ai-share-link ai-share-platform-%s" title="%s">
                        <span class="ai-share-icon">%s</span>
                        <span class="ai-share-text">%s</span>
                    </a>
                </div>',
                esc_attr($platform_key),
                esc_url($share_url),
                esc_attr($platform_key),
                sprintf(
                    /* translators: %s: platform name */
                    esc_attr__('Share this content with %s', 'ai-share'),
                    esc_attr($platform['name'])
                ),
                $icon_svg, // SVG is already safe (generated by us)
                esc_html($platform['name'])
            );
        }
        
        $buttons_html .= '</div>';
        
        return $buttons_html;
    }

    /**
     * Build share URL for a platform
     *
     * @param string $platform_key Platform key.
     * @param string $base_url Base URL for the platform.
     * @param string $prompt Prompt text.
     * @param string $post_url Post URL.
     * @param int    $post_id Post ID (optional).
     * @return string
     */
    private function build_share_url(string $platform_key, string $base_url, string $prompt, string $post_url, int $post_id = 0): string {
        $full_text = $prompt . ' ' . $post_url;
        
        switch ($platform_key) {
            case 'chatgpt':
                // ChatGPT uses 'prompt' parameter
                return add_query_arg(
                    array('prompt' => urlencode($full_text)),
                    $base_url
                );
            
            case 'perplexity':
                // Perplexity uses 'q' parameter for queries
                return add_query_arg(
                    array('q' => urlencode($full_text)),
                    $base_url
                );
            
            case 'google_ai':
                // Google AI uses Google Search with specific parameters
                // Format: https://www.google.com/search?udm=50&aep=11&q=[prompt]
                return add_query_arg(
                    array(
                        'udm' => '50',
                        'aep' => '11',
                        'q' => urlencode($full_text),
                    ),
                    $base_url
                );
            
            case 'whatsapp':
                return add_query_arg(
                    array('text' => urlencode($full_text)),
                    $base_url
                );
            
            case 'twitter':
                return add_query_arg(
                    array('text' => urlencode($full_text)),
                    $base_url
                );
            
            default:
                return add_query_arg(
                    array('text' => urlencode($full_text)),
                    $base_url
                );
        }
    }

    /**
     * Get prompt for a specific post and platform
     * Priority: Custom Prompt (Metabox) > Global Prompt (Settings) > Default Prompt
     *
     * @param int    $post_id Post ID.
     * @param string $platform_key Platform key.
     * @return string
     */
    private function get_prompt_for_post(int $post_id, string $platform_key = 'chatgpt'): string {
        // Validate post ID
        if (!$post_id || !get_post($post_id)) {
            $post_id = get_the_ID();
            if (!$post_id) {
                // Fallback to default if no valid post ID
                $default_prompt = 'Please analyze this content and provide insights:';
                if (in_array($platform_key, array('whatsapp', 'twitter'), true)) {
                    $default_prompt = 'Check out this interesting content:';
                }
                return $default_prompt;
            }
        }
        
        $post_type = get_post_type($post_id);
        $content_type = ($post_type === 'page') ? 'pages' : 'posts';
        
        // PRIORITY 1: Check for custom prompt from metabox first
        $custom_prompt = $this->meta_box->get_post_custom_prompt($post_id, $platform_key);
        if (!empty($custom_prompt)) {
            return $custom_prompt;
        }
        
        // PRIORITY 2: Fall back to global prompt for this platform and content type
        $global_prompt_key = $platform_key . '_prompt_' . $content_type;
        $default_prompt = 'Please analyze this content and provide insights:';
        if (in_array($platform_key, array('whatsapp', 'twitter'), true)) {
            $default_prompt = 'Check out this interesting content:';
        }
        
        // PRIORITY 3: For backward compatibility, also check legacy prompt for ChatGPT
        if ($platform_key === 'chatgpt') {
            $legacy_prompt = $this->database->get_setting('prompt', '');
            if (!empty($legacy_prompt)) {
                return $legacy_prompt;
            }
        }
        
        // PRIORITY 4: Return global prompt or default
        return $this->database->get_setting($global_prompt_key, $default_prompt);
    }

    /**
     * Get supported post types
     *
     * @return array
     */
    private function get_supported_post_types(): array {
        $supported_types = array();
        
        // Check global settings
        $enable_posts = $this->database->get_setting('enable_posts', '1');
        $enable_pages = $this->database->get_setting('enable_pages', '1');
        $enable_cpts = $this->database->get_setting('enable_cpts', '0');
        
        // Add posts if enabled
        if ($enable_posts) {
            $supported_types[] = 'post';
        }
        
        // Add pages if enabled
        if ($enable_pages) {
            $supported_types[] = 'page';
        }
        
        // Add custom post types if enabled
        if ($enable_cpts) {
            $custom_post_types = get_post_types(array(
                'public' => true,
                '_builtin' => false,
            ));
            
            $supported_types = array_merge($supported_types, $custom_post_types);
        }
        
        return array_unique($supported_types);
    }

    /**
     * Enqueue frontend assets
     *
     * @return void
     */
    public function enqueue_frontend_assets(): void {
        // Only load on pages where share buttons might appear
        if (!$this->should_load_assets()) {
            return;
        }

        wp_enqueue_style(
            'ai-share-frontend',
            AI_SHARE_PLUGIN_URL . 'assets/css/ai-share-frontend.css',
            array(),
            AI_SHARE_VERSION
        );

        wp_enqueue_script(
            'ai-share-frontend',
            AI_SHARE_PLUGIN_URL . 'assets/js/ai-share-frontend.js',
            array('jquery'),
            AI_SHARE_VERSION,
            true
        );

        wp_localize_script(
            'ai-share-frontend',
            'aiShareFrontend',
            array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('ai_share_frontend_nonce'),
                'analyticsEnabled' => (bool) $this->database->get_setting('enable_analytics', '0'),
                'strings' => array(
                    'sharing' => __('Sharing...', 'ai-share'),
                    'shared' => __('Shared successfully!', 'ai-share'),
                    'error' => __('Error sharing content.', 'ai-share'),
                ),
            )
        );
    }

    /**
     * Check if assets should be loaded
     *
     * @return bool
     */
    private function should_load_assets(): bool {
        // Load assets on singular pages where shortcode might be used
        // Since shortcodes are only rendered when explicitly added, we load on all singular pages
        // to ensure assets are available when the shortcode is present
        // Also check if we're in the loop or on any page where content might be displayed
        if (is_singular()) {
            return true;
        }
        
        // Also load on archive pages and home page where shortcode might be used
        // This ensures assets are available wherever the shortcode is placed
        if (is_home() || is_archive() || is_front_page()) {
            return true;
        }
        
        return false;
    }

    /**
     * Render share button shortcode
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_share_button_shortcode(array $atts = array()): string {
        // Parse attributes
        $atts = shortcode_atts(
            array(
                'post_id' => get_the_ID(),
                'text' => '',
                'style' => '',
            ),
            $atts,
            'ai_share'
        );
        
        $post_id = (int) $atts['post_id'];
        
        // If post_id is 0 or not provided, try to get it from global $post
        if (!$post_id) {
            global $post;
            if (isset($post->ID) && $post->ID) {
                $post_id = (int) $post->ID;
            }
        }
        
        // Check if post exists
        if (!$post_id || !get_post($post_id)) {
            return '';
        }
        
        // When shortcode is explicitly used, we should be more lenient
        // Check if post type is supported globally
        $post_type = get_post_type($post_id);
        $enable_posts = $this->database->get_setting('enable_posts', '1');
        $enable_pages = $this->database->get_setting('enable_pages', '1');
        $enable_cpts = $this->database->get_setting('enable_cpts', '0');
        
        // Check if this post type is enabled globally
        $post_type_enabled = false;
        switch ($post_type) {
            case 'post':
                $post_type_enabled = (bool) $enable_posts;
                break;
            case 'page':
                $post_type_enabled = (bool) $enable_pages;
                break;
            default:
                $post_type_enabled = (bool) $enable_cpts;
                break;
        }
        
        // If post type is not enabled globally, don't show
        if (!$post_type_enabled) {
            return '';
        }
        
        // Override settings if provided in shortcode
        if ($atts['text']) {
            $this->database->set_setting('button_text', $atts['text']);
        }
        
        if ($atts['style']) {
            $this->database->set_setting('button_style', $atts['style']);
        }
        
        // Generate and return button
        // Note: When shortcode is used, we bypass the metabox enabled check
        // since the user explicitly wants to display the buttons
        return $this->generate_share_button($post_id);
    }

    /**
     * AJAX track share
     *
     * @return void
     */
    public function ajax_track_share(): void {
        check_ajax_referer('ai_share_frontend_nonce', 'nonce');
        
        $post_id = (int) ($_POST['post_id'] ?? 0);
        
        if (!$post_id || !get_post($post_id)) {
            wp_send_json_error(__('Invalid post ID.', 'ai-share'));
        }
        
        // Check if analytics is enabled
        if (!$this->database->get_setting('enable_analytics', '0')) {
            wp_send_json_success(__('Share tracked.', 'ai-share'));
        }
        
        // Get user information
        $user_ip = $this->get_user_ip();
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        
        // Record the share
        $result = $this->database->record_share($post_id, $user_ip, $user_agent, $referer);
        
        if ($result) {
            wp_send_json_success(__('Share tracked successfully.', 'ai-share'));
        } else {
            wp_send_json_error(__('Error tracking share.', 'ai-share'));
        }
    }

    /**
     * Get user IP address
     *
     * @return string
     */
    private function get_user_ip(): string {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }

    /**
     * Add share button scripts to footer
     *
     * @return void
     */
    public function add_share_button_scripts(): void {
        // Only add if we're on a page with share buttons
        if (!$this->should_load_assets()) {
            return;
        }
        
        // Note: Share tracking is now handled entirely by the external JavaScript file
        // This prevents duplicate event handlers and double tracking
    }

    /**
     * Render floating buttons in footer
     *
     * @return void
     */
    public function render_floating_buttons(): void {
        // Only render on singular pages
        if (!is_singular()) {
            return;
        }

        $post_id = get_the_ID();
        if (!$post_id) {
            return;
        }

        // Check if floating buttons should be shown
        if (!$this->should_show_share_button($post_id)) {
            return;
        }

        // Get position settings
        $position_side = $this->database->get_setting('floating_position_side', 'right');
        $position_vertical = $this->database->get_setting('floating_position_vertical', 'middle');
        $button_style = $this->database->get_setting('button_style', 'default');

        // Build CSS classes
        $container_classes = array(
            'ai-share-floating-buttons',
            'ai-share-sticky-button',
            'ai-share-style-' . esc_attr($button_style),
            'ai-share-sticky-' . esc_attr($position_side),
            'ai-share-sticky-' . esc_attr($position_vertical),
        );

        // Generate buttons HTML
        $buttons_html = $this->generate_floating_buttons_html($post_id);

        if (!empty($buttons_html)) {
            echo '<div class="' . esc_attr(implode(' ', $container_classes)) . '" data-post-id="' . esc_attr($post_id) . '">';
            echo $buttons_html; // Already escaped in generate_floating_buttons_html
            echo '</div>';
        }
    }

    /**
     * Generate floating buttons HTML
     *
     * @param int $post_id Post ID.
     * @return string
     */
    private function generate_floating_buttons_html(int $post_id): string {
        $post_url = get_permalink($post_id);
        $platforms = $this->get_platforms();
        
        $buttons_html = '';
        
        foreach ($platforms as $platform_key => $platform) {
            $prompt = $this->get_prompt_for_post($post_id, $platform_key);
            $platform_url = $this->database->get_setting($platform['url_key'], $platform['default_url']);
            
            // Build share URL based on platform
            $share_url = $this->build_share_url($platform_key, $platform_url, $prompt, $post_url, $post_id);
            
            $icon_svg = $this->get_platform_icon($platform_key);
            
            $buttons_html .= sprintf(
                '<div class="ai-share-button ai-share-platform-%s">
                    <a href="%s" target="_blank" rel="noopener noreferrer" class="ai-share-link ai-share-platform-%s" title="%s">
                        <span class="ai-share-icon">%s</span>
                        <span class="ai-share-text">%s</span>
                    </a>
                </div>',
                esc_attr($platform_key),
                esc_url($share_url),
                esc_attr($platform_key),
                sprintf(
                    /* translators: %s: platform name */
                    esc_attr__('Share this content with %s', 'ai-share'),
                    esc_attr($platform['name'])
                ),
                $icon_svg, // SVG is already safe (generated by us)
                esc_html($platform['name'])
            );
        }
        
        return $buttons_html;
    }

    /**
     * Get share button for external use
     *
     * @param int $post_id Post ID.
     * @return string
     */
    public function get_share_button(int $post_id): string {
        if (!$this->should_show_share_button($post_id)) {
            return '';
        }
        
        return $this->generate_share_button($post_id);
    }

    /**
     * Get share URL for external use
     *
     * @param int    $post_id Post ID.
     * @param string $platform_key Platform key (default: chatgpt for backward compatibility).
     * @return string
     */
    public function get_share_url(int $post_id, string $platform_key = 'chatgpt'): string {
        $prompt = $this->get_prompt_for_post($post_id, $platform_key);
        $post_url = get_permalink($post_id);
        $platforms = $this->get_platforms();
        $platform = $platforms[$platform_key] ?? $platforms['chatgpt'];
        $base_url = $this->database->get_setting($platform['url_key'], $platform['default_url']);
        
        return $this->build_share_url($platform_key, $base_url, $prompt, $post_url, $post_id);
    }

    /**
     * Check if post has AI Share enabled
     *
     * @param int $post_id Post ID.
     * @return bool
     */
    public function is_post_enabled(int $post_id): bool {
        return $this->should_show_share_button($post_id);
    }

    /**
     * Get share count for a post
     *
     * @param int $post_id Post ID.
     * @return int
     */
    public function get_share_count(int $post_id): int {
        return $this->meta_box->get_post_share_count($post_id);
    }

    /**
     * Get last shared date for a post
     *
     * @param int $post_id Post ID.
     * @return string|null
     */
    public function get_last_shared(int $post_id): ?string {
        return $this->meta_box->get_post_last_shared($post_id);
    }

}

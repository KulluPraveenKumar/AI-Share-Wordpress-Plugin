<?php
/**
 * AI Share Meta Box Class
 *
 * Handles meta box functionality for per-post/page settings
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
 * AI Share Meta Box Class
 *
 * @since 1.0.0
 */
class AI_Share_Meta_Box {

    /**
     * Database instance
     *
     * @var AI_Share_Database
     */
    private $database;

    /**
     * Get platform definitions
     *
     * @return array
     */
    private function get_platforms(): array {
        return array(
            'chatgpt' => __('ChatGPT', 'ai-share'),
            'perplexity' => __('Perplexity', 'ai-share'),
            'google_ai' => __('Google AI', 'ai-share'),
            'whatsapp' => __('WhatsApp', 'ai-share'),
            'twitter' => __('X (Twitter)', 'ai-share'),
        );
    }

    /**
     * Constructor
     */
    public function __construct() {
        $this->database = new AI_Share_Database();
        
        $this->init_hooks();
    }

    /**
     * Initialize hooks
     *
     * @return void
     */
    private function init_hooks(): void {
        // Add meta boxes
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        
        // Save meta box data
        add_action('save_post', array($this, 'save_meta_box_data'));
        
        // Add meta box scripts and styles
        add_action('admin_enqueue_scripts', array($this, 'enqueue_meta_box_assets'));
    }

    /**
     * Add meta boxes
     *
     * @return void
     */
    public function add_meta_boxes(): void {
        // Get supported post types
        $supported_post_types = $this->get_supported_post_types();
        
        foreach ($supported_post_types as $post_type) {
            add_meta_box(
                'ai-share-meta-box',
                __('AI Share Settings', 'ai-share'),
                array($this, 'render_meta_box'),
                $post_type,
                'side',
                'default',
                array('post_type' => $post_type)
            );
        }
    }

    /**
     * Render meta box
     *
     * @param WP_Post $post Post object.
     * @param array   $meta_box Meta box arguments.
     * @return void
     */
    public function render_meta_box(WP_Post $post, array $meta_box): void {
        // Add nonce for security
        wp_nonce_field('ai_share_meta_box', 'ai_share_meta_box_nonce');
        
        // Get current settings
        $settings = $this->database->get_post_settings($post->ID);
        $enabled = $settings ? (bool) $settings['enabled'] : false;
        $custom_prompt = $settings ? $settings['custom_prompt'] : '';
        $share_count = $settings ? (int) $settings['share_count'] : 0;
        
        // Get global settings
        $global_prompt = $this->database->get_setting('prompt', 'Please analyze this content and provide insights:');
        $analytics_enabled = $this->database->get_setting('enable_analytics', '0');
        
        ?>
        <div class="ai-share-meta-box">
            <!-- Enable/Disable Toggle -->
            <div class="ai-share-field">
                <label for="ai_share_enabled">
                    <input 
                        type="checkbox" 
                        id="ai_share_enabled" 
                        name="ai_share_enabled" 
                        value="1" 
                        <?php checked($enabled, true); ?>
                    />
                    <?php 
                    esc_html_e('Enable Floating AI Share buttons for this Page or Post', 'ai-share');
                    ?>
                </label>
            </div>

            <!-- Custom Prompts by Platform -->
            <div class="ai-share-field ai-share-custom-prompts">
                <label><?php esc_html_e('Custom Prompts by Platform (Optional)', 'ai-share'); ?></label>
                <p class="description">
                    <?php esc_html_e('Leave empty to use the global prompts for each platform. These prompts will be used when the [ai_share] shortcode is added to the content.', 'ai-share'); ?>
                </p>
                
                <?php
                $platforms = $this->get_platforms();
                $post_type = get_post_type($post->ID);
                $content_type = ($post_type === 'page') ? 'pages' : 'posts';
                
                foreach ($platforms as $platform_key => $platform_name) :
                    $custom_prompt_key = 'custom_prompt_' . $platform_key;
                    $custom_prompt_value = $settings ? ($settings[$custom_prompt_key] ?? '') : '';
                    $global_prompt_key = $platform_key . '_prompt_' . $content_type;
                    $default_prompt = 'Please analyze this content and provide insights:';
                    if (in_array($platform_key, array('whatsapp', 'twitter'), true)) {
                        $default_prompt = 'Check out this interesting content:';
                    }
                    $global_prompt = $this->database->get_setting($global_prompt_key, $default_prompt);
                ?>
                <div class="ai-share-platform-prompt" style="margin-top: 10px;">
                    <label for="ai_share_<?php echo esc_attr($custom_prompt_key); ?>" style="font-weight: 600;">
                        <?php echo esc_html($platform_name); ?>
                    </label>
                    <textarea 
                        id="ai_share_<?php echo esc_attr($custom_prompt_key); ?>" 
                        name="ai_share_<?php echo esc_attr($custom_prompt_key); ?>" 
                        rows="2" 
                        class="small-text"
                        style="width: 100%; margin-top: 5px;"
                        placeholder="<?php echo esc_attr($global_prompt); ?>"
                    ><?php echo esc_textarea($custom_prompt_value); ?></textarea>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Share Count (if analytics enabled) -->
            <?php if ($analytics_enabled && $share_count > 0) : ?>
                <div class="ai-share-field ai-share-stats">
                    <label><?php esc_html_e('Share Statistics', 'ai-share'); ?></label>
                    <div class="ai-share-stat">
                        <span class="ai-share-stat-label"><?php esc_html_e('Total Shares:', 'ai-share'); ?></span>
                        <span class="ai-share-stat-value"><?php echo esc_html($share_count); ?></span>
                    </div>
                    <?php if ($settings && $settings['last_shared']) : ?>
                        <div class="ai-share-stat">
                            <span class="ai-share-stat-label"><?php esc_html_e('Last Shared:', 'ai-share'); ?></span>
                            <span class="ai-share-stat-value">
                                <?php echo esc_html(date_i18n(get_option('date_format'), strtotime($settings['last_shared']))); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Preview Link -->
            <div class="ai-share-field ai-share-preview" <?php echo !$enabled ? 'style="display: none;"' : ''; ?>>
                <label><?php esc_html_e('Preview', 'ai-share'); ?></label>
                <div class="ai-share-preview-content">
                    <p><?php esc_html_e('Share button will appear on the frontend.', 'ai-share'); ?></p>
                </div>
            </div>

            <!-- Help Text -->
            <div class="ai-share-field ai-share-help">
                <p class="description">
                    <?php 
                    printf(
                        /* translators: %s: settings page link */
                        esc_html__('Configure global settings in %s.', 'ai-share'),
                        '<a href="' . admin_url('admin.php?page=ai-share') . '">' . esc_html__('AI Share Settings', 'ai-share') . '</a>'
                    ); 
                    ?>
                </p>
                <p class="description">
                    <strong><?php esc_html_e('Note:', 'ai-share'); ?></strong> 
                    <?php esc_html_e('AI Share settings will be saved when you update this post/page.', 'ai-share'); ?>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Save meta box data
     *
     * @param int $post_id Post ID.
     * @return void
     */
    public function save_meta_box_data(int $post_id): void {
        // Security checks
        if (!isset($_POST['ai_share_meta_box_nonce']) || !wp_verify_nonce($_POST['ai_share_meta_box_nonce'], 'ai_share_meta_box')) {
            return;
        }

        // Check user permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Check for autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check post type
        if (!in_array(get_post_type($post_id), $this->get_supported_post_types(), true)) {
            return;
        }

        // Get existing settings to preserve values not being updated
        $existing_settings = $this->database->get_post_settings($post_id);
        
        // Prepare settings - start with enabled status
        $settings = array(
            'enabled' => isset($_POST['ai_share_enabled']) ? 1 : 0,
        );
        
        // Handle legacy custom_prompt field
        if (isset($_POST['ai_share_custom_prompt'])) {
            $settings['custom_prompt'] = sanitize_textarea_field($_POST['ai_share_custom_prompt']);
        } elseif ($existing_settings && isset($existing_settings['custom_prompt'])) {
            // Preserve existing value if not in POST
            $settings['custom_prompt'] = $existing_settings['custom_prompt'];
        } else {
            $settings['custom_prompt'] = null;
        }

        // Add platform-specific custom prompts
        $platforms = $this->get_platforms();
        foreach ($platforms as $platform_key => $platform_name) {
            $custom_prompt_key = 'custom_prompt_' . $platform_key;
            $post_key = 'ai_share_' . $custom_prompt_key;
            
            // Textarea fields always send their value in POST (even if empty)
            if (isset($_POST[$post_key])) {
                $prompt_value = sanitize_textarea_field($_POST[$post_key]);
                $trimmed_value = trim($prompt_value);
                // Save the trimmed value (empty strings will be converted to null in database layer)
                // But preserve actual content
                $settings[$custom_prompt_key] = $trimmed_value !== '' ? $trimmed_value : null;
            } else {
                // If field not in POST (shouldn't happen with textareas), preserve existing value
                if ($existing_settings && isset($existing_settings[$custom_prompt_key])) {
                    $settings[$custom_prompt_key] = $existing_settings[$custom_prompt_key];
                } else {
                    $settings[$custom_prompt_key] = null;
                }
            }
        }

        // Save settings
        $this->database->set_post_settings($post_id, $settings);

        // Clear any caches if needed
        if (function_exists('wp_cache_delete')) {
            wp_cache_delete($post_id, 'ai_share_post_settings');
        }
    }

    /**
     * Enqueue meta box assets
     *
     * @param string $hook_suffix Current admin page.
     * @return void
     */
    public function enqueue_meta_box_assets(string $hook_suffix): void {
        // Only load on post edit screens
        if (!in_array($hook_suffix, array('post.php', 'post-new.php'), true)) {
            return;
        }

        // Check if current post type is supported
        $post_type = get_post_type();
        if (!$post_type || !in_array($post_type, $this->get_supported_post_types(), true)) {
            return;
        }

        wp_enqueue_style(
            'ai-share-meta-box',
            AI_SHARE_PLUGIN_URL . 'assets/css/ai-share-meta-box.css',
            array(),
            AI_SHARE_VERSION
        );

        wp_enqueue_script(
            'ai-share-meta-box',
            AI_SHARE_PLUGIN_URL . 'assets/js/ai-share-meta-box.js',
            array('jquery'),
            AI_SHARE_VERSION,
            true
        );

        wp_localize_script(
            'ai-share-meta-box',
            'aiShareMetaBox',
            array(
                'strings' => array(
                    'enabled' => __('Enabled', 'ai-share'),
                    'disabled' => __('Disabled', 'ai-share'),
                ),
            )
        );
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
     * Get post meta box data for external use
     *
     * @param int $post_id Post ID.
     * @return array|null
     */
    public function get_post_meta_box_data(int $post_id): ?array {
        $settings = $this->database->get_post_settings($post_id);
        
        if (!$settings) {
            return null;
        }
        
        return array(
            'enabled' => (bool) $settings['enabled'],
            'custom_prompt' => $settings['custom_prompt'] ?: '',
            'share_count' => (int) $settings['share_count'],
            'last_shared' => $settings['last_shared'] ?: null,
        );
    }

    /**
     * Check if post has AI Share enabled
     *
     * @param int $post_id Post ID.
     * @return bool
     */
    public function is_post_enabled(int $post_id): bool {
        return $this->database->is_post_enabled($post_id);
    }

    /**
     * Get custom prompt for a post
     *
     * @param int    $post_id Post ID.
     * @param string $platform_key Platform key (default: chatgpt for backward compatibility).
     * @return string
     */
    public function get_post_custom_prompt(int $post_id, string $platform_key = 'chatgpt'): string {
        $settings = $this->database->get_post_settings($post_id);
        
        if (!$settings) {
            return '';
        }
        
        // Check for platform-specific custom prompt
        $custom_prompt_key = 'custom_prompt_' . $platform_key;
        if (isset($settings[$custom_prompt_key]) && $settings[$custom_prompt_key] !== null) {
            $prompt_value = is_string($settings[$custom_prompt_key]) ? $settings[$custom_prompt_key] : (string) $settings[$custom_prompt_key];
            $prompt_value = trim($prompt_value);
            if ($prompt_value !== '') {
                return $prompt_value;
            }
        }
        
        // Fall back to legacy custom_prompt for ChatGPT (backward compatibility)
        if ($platform_key === 'chatgpt' && isset($settings['custom_prompt']) && $settings['custom_prompt'] !== null) {
            $legacy_prompt = is_string($settings['custom_prompt']) ? $settings['custom_prompt'] : (string) $settings['custom_prompt'];
            $legacy_prompt = trim($legacy_prompt);
            if ($legacy_prompt !== '') {
                return $legacy_prompt;
            }
        }
        
        return '';
    }

    /**
     * Get share count for a post
     *
     * @param int $post_id Post ID.
     * @return int
     */
    public function get_post_share_count(int $post_id): int {
        $settings = $this->database->get_post_settings($post_id);
        
        if (!$settings) {
            return 0;
        }
        
        return (int) $settings['share_count'];
    }

    /**
     * Get last shared date for a post
     *
     * @param int $post_id Post ID.
     * @return string|null
     */
    public function get_post_last_shared(int $post_id): ?string {
        $settings = $this->database->get_post_settings($post_id);
        
        if (!$settings || !$settings['last_shared']) {
            return null;
        }
        
        return $settings['last_shared'];
    }

    /**
     * Delete post settings
     *
     * @param int $post_id Post ID.
     * @return bool
     */
    public function delete_post_settings(int $post_id): bool {
        return $this->database->delete_post_settings($post_id);
    }

    /**
     * Bulk enable/disable posts
     *
     * @param array $post_ids Array of post IDs.
     * @param bool  $enabled Whether to enable or disable.
     * @return int Number of updated posts.
     */
    public function bulk_update_posts(array $post_ids, bool $enabled): int {
        $updated_count = 0;
        
        foreach ($post_ids as $post_id) {
            $settings = array('enabled' => $enabled ? 1 : 0);
            
            if ($this->database->set_post_settings($post_id, $settings)) {
                $updated_count++;
            }
        }
        
        return $updated_count;
    }

    /**
     * Get posts with AI Share enabled
     *
     * @param string $post_type Post type (optional).
     * @return array
     */
    public function get_enabled_posts(string $post_type = ''): array {
        if ($post_type) {
            return $this->database->get_enabled_posts($post_type);
        }
        
        // Get all enabled posts across all supported types
        $enabled_posts = array();
        $supported_types = $this->get_supported_post_types();
        
        foreach ($supported_types as $type) {
            $posts = $this->database->get_enabled_posts($type);
            $enabled_posts = array_merge($enabled_posts, $posts);
        }
        
        return $enabled_posts;
    }
}

<?php
/**
 * AI Share Settings Class
 *
 * Handles WordPress Settings API integration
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
 * AI Share Settings Class
 *
 * @since 1.0.0
 */
class AI_Share_Settings {

    /**
     * Database instance
     *
     * @var AI_Share_Database
     */
    private $database;

    /**
     * Settings page slug
     *
     * @var string
     */
    private $settings_page = 'ai-share';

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
            ),
            'perplexity' => array(
                'name' => __('Perplexity', 'ai-share'),
                'url_key' => 'perplexity_url',
                'default_url' => 'https://www.perplexity.ai/',
            ),
            'google_ai' => array(
                'name' => __('Google AI', 'ai-share'),
                'url_key' => 'google_ai_url',
                'default_url' => 'https://www.google.com/search',
            ),
            'whatsapp' => array(
                'name' => __('WhatsApp', 'ai-share'),
                'url_key' => 'whatsapp_url',
                'default_url' => 'https://wa.me/',
            ),
            'twitter' => array(
                'name' => __('X (Twitter)', 'ai-share'),
                'url_key' => 'twitter_url',
                'default_url' => 'https://twitter.com/intent/tweet',
            ),
        );
    }

    /**
     * Option group name
     *
     * @var string
     */
    private $option_group = 'ai_share_options';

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
        // Register settings
        add_action('admin_init', array($this, 'register_settings'));
        

        
        // Add settings sections and fields
        add_action('admin_init', array($this, 'add_settings_sections'));
    }

    /**
     * Register settings
     *
     * @return void
     */
    public function register_settings(): void {
        // Register settings group
        register_setting(
            $this->option_group,
            'ai_share_settings',
            array(
                'type' => 'array',
                'description' => 'AI Share plugin settings',
                'sanitize_callback' => array($this, 'sanitize_settings'),
                'default' => array(),
            )
        );
    }

    /**
     * Add settings sections
     *
     * @return void
     */
    public function add_settings_sections(): void {
        // Content Settings Section
        add_settings_section(
            'ai_share_content_section',
            __('Content Settings', 'ai-share'),
            array($this, 'render_content_section_description'),
            $this->settings_page
        );

        // Button Settings Section
        add_settings_section(
            'ai_share_button_section',
            __('Button Settings', 'ai-share'),
            array($this, 'render_button_section_description'),
            $this->settings_page
        );

        // Analytics Settings Section
        add_settings_section(
            'ai_share_analytics_section',
            __('Analytics Settings', 'ai-share'),
            array($this, 'render_analytics_section_description'),
            $this->settings_page
        );

        // Platform-specific sections
        $platforms = $this->get_platforms();
        foreach ($platforms as $platform_key => $platform) {
            add_settings_section(
                'ai_share_' . $platform_key . '_section',
                sprintf(__('%s Settings', 'ai-share'), $platform['name']),
                array($this, 'render_platform_section_description'),
                $this->settings_page,
                array('platform' => $platform_key, 'platform_name' => $platform['name'])
            );
        }

        // Add settings fields
        $this->add_settings_fields();
    }

    /**
     * Add settings fields
     *
     * @return void
     */
    private function add_settings_fields(): void {
        // Content Settings Fields
        add_settings_field(
            'ai_share_enable_posts',
            __('Enable for Posts', 'ai-share'),
            array($this, 'render_enable_posts_field'),
            $this->settings_page,
            'ai_share_content_section'
        );

        add_settings_field(
            'ai_share_enable_pages',
            __('Enable for Pages', 'ai-share'),
            array($this, 'render_enable_pages_field'),
            $this->settings_page,
            'ai_share_content_section'
        );

        add_settings_field(
            'ai_share_enable_cpts',
            __('Enable for Custom Post Types', 'ai-share'),
            array($this, 'render_enable_cpts_field'),
            $this->settings_page,
            'ai_share_content_section'
        );

        // Button Settings Fields
        add_settings_field(
            'ai_share_button_text',
            __('Button Text', 'ai-share'),
            array($this, 'render_button_text_field'),
            $this->settings_page,
            'ai_share_button_section'
        );

        add_settings_field(
            'ai_share_button_style',
            __('Button Style', 'ai-share'),
            array($this, 'render_button_style_field'),
            $this->settings_page,
            'ai_share_button_section'
        );

        add_settings_field(
            'ai_share_floating_position_side',
            __('Floating Button Position - Side', 'ai-share'),
            array($this, 'render_floating_position_side_field'),
            $this->settings_page,
            'ai_share_button_section'
        );

        add_settings_field(
            'ai_share_floating_position_vertical',
            __('Floating Button Position - Vertical', 'ai-share'),
            array($this, 'render_floating_position_vertical_field'),
            $this->settings_page,
            'ai_share_button_section'
        );

        // Analytics Settings Fields
        add_settings_field(
            'ai_share_enable_analytics',
            __('Enable Analytics', 'ai-share'),
            array($this, 'render_enable_analytics_field'),
            $this->settings_page,
            'ai_share_analytics_section'
        );

        add_settings_field(
            'ai_share_retention_period',
            __('Analytics Retention Period', 'ai-share'),
            array($this, 'render_retention_period_field'),
            $this->settings_page,
            'ai_share_analytics_section'
        );

        // Platform-specific fields
        $platforms = $this->get_platforms();
        foreach ($platforms as $platform_key => $platform) {
            // URL field
            add_settings_field(
                'ai_share_' . $platform_key . '_url',
                sprintf(__('%s URL', 'ai-share'), $platform['name']),
                array($this, 'render_platform_url_field'),
                $this->settings_page,
                'ai_share_' . $platform_key . '_section',
                array('platform' => $platform_key, 'platform_name' => $platform['name'], 'url_key' => $platform['url_key'])
            );

            // Prompt for Posts
            add_settings_field(
                'ai_share_' . $platform_key . '_prompt_posts',
                sprintf(__('%s Prompt for Posts', 'ai-share'), $platform['name']),
                array($this, 'render_platform_prompt_field'),
                $this->settings_page,
                'ai_share_' . $platform_key . '_section',
                array('platform' => $platform_key, 'platform_name' => $platform['name'], 'content_type' => 'posts')
            );

            // Prompt for Pages
            add_settings_field(
                'ai_share_' . $platform_key . '_prompt_pages',
                sprintf(__('%s Prompt for Pages', 'ai-share'), $platform['name']),
                array($this, 'render_platform_prompt_field'),
                $this->settings_page,
                'ai_share_' . $platform_key . '_section',
                array('platform' => $platform_key, 'platform_name' => $platform['name'], 'content_type' => 'pages')
            );
        }
    }

    /**
     * Render content section description
     *
     * @return void
     */
    public function render_content_section_description(): void {
        echo '<p>' . esc_html__('Choose which content types should have AI Share enabled.', 'ai-share') . '</p>';
    }

    /**
     * Render button section description
     *
     * @return void
     */
    public function render_button_section_description(): void {
        echo '<p>' . esc_html__('Customize the appearance and behavior of the share button.', 'ai-share') . '</p>';
    }

    /**
     * Render analytics section description
     *
     * @return void
     */
    public function render_analytics_section_description(): void {
        echo '<p>' . esc_html__('Configure analytics and tracking settings.', 'ai-share') . '</p>';
    }

    /**
     * Render platform section description
     *
     * @param array $args Section arguments.
     * @return void
     */
    public function render_platform_section_description(array $args): void {
        $platform_name = isset($args['platform_name']) ? $args['platform_name'] : '';
        printf(
            '<p>%s</p>',
            sprintf(
                /* translators: %s: platform name */
                esc_html__('Configure prompts and settings for %s.', 'ai-share'),
                esc_html($platform_name)
            )
        );
    }

    /**
     * Render prompt field
     *
     * @return void
     */
    public function render_prompt_field(): void {
        $value = $this->database->get_setting('prompt', 'Please analyze this content and provide insights:');
        ?>
        <textarea 
            name="ai_share_prompt" 
            id="ai_share_prompt" 
            rows="3" 
            class="regular-text"
            placeholder="<?php esc_attr_e('Enter the prompt that will be sent to ChatGPT...', 'ai-share'); ?>"
        ><?php echo esc_textarea($value); ?></textarea>
        <p class="description">
            <?php esc_html_e('This prompt will be combined with the post URL when sharing with ChatGPT.', 'ai-share'); ?>
        </p>
        <?php
    }

    /**
     * Render ChatGPT URL field
     *
     * @return void
     */
    public function render_chatgpt_url_field(): void {
        $value = $this->database->get_setting('chatgpt_url', 'https://chat.openai.com/');
        ?>
        <input 
            type="url" 
            name="ai_share_chatgpt_url" 
            id="ai_share_chatgpt_url" 
            value="<?php echo esc_url($value); ?>" 
            class="regular-text"
        />
        <p class="description">
            <?php esc_html_e('The URL where users will be redirected to share content with ChatGPT.', 'ai-share'); ?>
        </p>
        <?php
    }

    /**
     * Render enable posts field
     *
     * @return void
     */
    public function render_enable_posts_field(): void {
        $value = $this->database->get_setting('enable_posts', '1');
        ?>
        <label>
            <input 
                type="checkbox" 
                name="ai_share_enable_posts" 
                value="1" 
                <?php checked($value, '1'); ?>
            />
            <?php esc_html_e('Enable AI Share for posts', 'ai-share'); ?>
        </label>
        <?php
    }

    /**
     * Render enable pages field
     *
     * @return void
     */
    public function render_enable_pages_field(): void {
        $value = $this->database->get_setting('enable_pages', '1');
        ?>
        <label>
            <input 
                type="checkbox" 
                name="ai_share_enable_pages" 
                value="1" 
                <?php checked($value, '1'); ?>
            />
            <?php esc_html_e('Enable AI Share for pages', 'ai-share'); ?>
        </label>
        <?php
    }

    /**
     * Render enable CPTs field
     *
     * @return void
     */
    public function render_enable_cpts_field(): void {
        $value = $this->database->get_setting('enable_cpts', '0');
        ?>
        <label>
            <input 
                type="checkbox" 
                name="ai_share_enable_cpts" 
                value="1" 
                <?php checked($value, '1'); ?>
            />
            <?php esc_html_e('Enable AI Share for custom post types', 'ai-share'); ?>
        </label>
        <?php
    }



    /**
     * Render button text field
     *
     * @return void
     */
    public function render_button_text_field(): void {
        $value = $this->database->get_setting('button_text', 'Share with AI');
        ?>
        <input 
            type="text" 
            name="ai_share_button_text" 
            id="ai_share_button_text" 
            value="<?php echo esc_attr($value); ?>" 
            class="regular-text"
        />
        <?php
    }

    /**
     * Render button style field
     *
     * @return void
     */
    public function render_button_style_field(): void {
        $value = $this->database->get_setting('button_style', 'default');
        ?>
        <select name="ai_share_button_style" id="ai_share_button_style">
            <option value="default" <?php selected($value, 'default'); ?>>
                <?php esc_html_e('Default', 'ai-share'); ?>
            </option>
            <option value="minimal" <?php selected($value, 'minimal'); ?>>
                <?php esc_html_e('Minimal', 'ai-share'); ?>
            </option>
            <option value="rounded" <?php selected($value, 'rounded'); ?>>
                <?php esc_html_e('Rounded', 'ai-share'); ?>
            </option>
        </select>
        <?php
    }

    /**
     * Render floating position side field
     *
     * @return void
     */
    public function render_floating_position_side_field(): void {
        $value = $this->database->get_setting('floating_position_side', 'right');
        ?>
        <select name="ai_share_floating_position_side" id="ai_share_floating_position_side">
            <option value="left" <?php selected($value, 'left'); ?>>
                <?php esc_html_e('Left', 'ai-share'); ?>
            </option>
            <option value="right" <?php selected($value, 'right'); ?>>
                <?php esc_html_e('Right', 'ai-share'); ?>
            </option>
        </select>
        <p class="description">
            <?php esc_html_e('Choose which side of the page the floating buttons should appear on.', 'ai-share'); ?>
        </p>
        <?php
    }

    /**
     * Render floating position vertical field
     *
     * @return void
     */
    public function render_floating_position_vertical_field(): void {
        $value = $this->database->get_setting('floating_position_vertical', 'middle');
        ?>
        <select name="ai_share_floating_position_vertical" id="ai_share_floating_position_vertical">
            <option value="top" <?php selected($value, 'top'); ?>>
                <?php esc_html_e('Top', 'ai-share'); ?>
            </option>
            <option value="middle" <?php selected($value, 'middle'); ?>>
                <?php esc_html_e('Middle', 'ai-share'); ?>
            </option>
            <option value="bottom" <?php selected($value, 'bottom'); ?>>
                <?php esc_html_e('Bottom', 'ai-share'); ?>
            </option>
        </select>
        <p class="description">
            <?php esc_html_e('Choose the vertical position of the floating buttons on the page.', 'ai-share'); ?>
        </p>
        <?php
    }



    /**
     * Render enable analytics field
     *
     * @return void
     */
    public function render_enable_analytics_field(): void {
        $value = $this->database->get_setting('enable_analytics', '0');
        ?>
        <label>
            <input 
                type="checkbox" 
                name="ai_share_enable_analytics" 
                value="1" 
                <?php checked($value, '1'); ?>
            />
            <?php esc_html_e('Track share interactions', 'ai-share'); ?>
        </label>
        <p class="description">
            <?php esc_html_e('When enabled, the plugin will track when users share content with ChatGPT.', 'ai-share'); ?>
        </p>
        <?php
    }

    /**
     * Render retention period field
     *
     * @return void
     */
    public function render_retention_period_field(): void {
        $value = $this->database->get_setting('retention_period', '30');
        ?>
        <input 
            type="number" 
            name="ai_share_retention_period" 
            id="ai_share_retention_period" 
            value="<?php echo esc_attr($value); ?>" 
            min="1" 
            max="3650" 
            class="small-text"
        />
        <span><?php esc_html_e('days', 'ai-share'); ?></span>
        <p class="description">
            <?php esc_html_e('Analytics data older than this number of days will be automatically deleted. Set to 0 to disable automatic cleanup.', 'ai-share'); ?>
        </p>
        <p class="description">
            <?php esc_html_e('Recommended: 90 days for most sites, 365 days for long-term analysis.', 'ai-share'); ?>
        </p>
        <?php
    }

    /**
     * Render platform URL field
     *
     * @param array $args Field arguments.
     * @return void
     */
    public function render_platform_url_field(array $args): void {
        $platform_key = $args['platform'] ?? '';
        $platform_name = $args['platform_name'] ?? '';
        $url_key = $args['url_key'] ?? '';
        $default_url = $this->get_platforms()[$platform_key]['default_url'] ?? '';
        
        $value = $this->database->get_setting($url_key, $default_url);
        ?>
        <input 
            type="url" 
            name="ai_share_<?php echo esc_attr($url_key); ?>" 
            id="ai_share_<?php echo esc_attr($url_key); ?>" 
            value="<?php echo esc_url($value); ?>" 
            class="regular-text"
        />
        <p class="description">
            <?php 
            printf(
                /* translators: %s: platform name */
                esc_html__('The URL where users will be redirected to share content with %s.', 'ai-share'),
                esc_html($platform_name)
            ); 
            ?>
        </p>
        <?php
    }

    /**
     * Render platform prompt field
     *
     * @param array $args Field arguments.
     * @return void
     */
    public function render_platform_prompt_field(array $args): void {
        $platform_key = $args['platform'] ?? '';
        $platform_name = $args['platform_name'] ?? '';
        $content_type = $args['content_type'] ?? 'posts';
        
        $setting_key = $platform_key . '_prompt_' . $content_type;
        $default_prompt = 'Please analyze this content and provide insights:';
        if ($platform_key === 'whatsapp' || $platform_key === 'twitter') {
            $default_prompt = 'Check out this interesting content:';
        }
        
        $value = $this->database->get_setting($setting_key, $default_prompt);
        ?>
        <textarea 
            name="ai_share_<?php echo esc_attr($setting_key); ?>" 
            id="ai_share_<?php echo esc_attr($setting_key); ?>" 
            rows="3" 
            class="regular-text"
            placeholder="<?php echo esc_attr($default_prompt); ?>"
        ><?php echo esc_textarea($value); ?></textarea>
        <p class="description">
            <?php 
            printf(
                /* translators: %1$s: platform name, %2$s: content type */
                esc_html__('This prompt will be combined with the post/page URL when sharing with %1$s for %2$s.', 'ai-share'),
                esc_html($platform_name),
                esc_html($content_type)
            ); 
            ?>
        </p>
        <?php
    }

    /**
     * Sanitize settings
     *
     * @param array $input Input data.
     * @return array
     */
    public function sanitize_settings(array $input): array {
        $sanitized = array();

        // Sanitize legacy prompt (for backward compatibility)
        if (isset($input['ai_share_prompt'])) {
            $sanitized['prompt'] = sanitize_textarea_field($input['ai_share_prompt']);
        }

        // Sanitize platform URLs and prompts
        $platforms = $this->get_platforms();
        foreach ($platforms as $platform_key => $platform) {
            // Sanitize URL
            $url_key = $platform['url_key'];
            if (isset($input['ai_share_' . $url_key])) {
                $sanitized[$url_key] = esc_url_raw($input['ai_share_' . $url_key]);
            }

            // Sanitize prompts for posts and pages
            foreach (array('posts', 'pages') as $content_type) {
                $prompt_key = $platform_key . '_prompt_' . $content_type;
                if (isset($input['ai_share_' . $prompt_key])) {
                    $sanitized[$prompt_key] = sanitize_textarea_field($input['ai_share_' . $prompt_key]);
                }
            }
        }

        // Sanitize content type settings
        $sanitized['enable_posts'] = isset($input['ai_share_enable_posts']) ? '1' : '0';
        $sanitized['enable_pages'] = isset($input['ai_share_enable_pages']) ? '1' : '0';
        $sanitized['enable_cpts'] = isset($input['ai_share_enable_cpts']) ? '1' : '0';

        // Sanitize button settings
        if (isset($input['ai_share_button_text'])) {
            $sanitized['button_text'] = sanitize_text_field($input['ai_share_button_text']);
        }

        if (isset($input['ai_share_button_style'])) {
            $style = sanitize_text_field($input['ai_share_button_style']);
            $allowed_styles = array('default', 'minimal', 'rounded');
            $sanitized['button_style'] = in_array($style, $allowed_styles, true) ? $style : 'default';
        }

        // Sanitize floating position settings
        if (isset($input['ai_share_floating_position_side'])) {
            $side = sanitize_text_field($input['ai_share_floating_position_side']);
            $allowed_sides = array('left', 'right');
            $sanitized['floating_position_side'] = in_array($side, $allowed_sides, true) ? $side : 'right';
        }

        if (isset($input['ai_share_floating_position_vertical'])) {
            $vertical = sanitize_text_field($input['ai_share_floating_position_vertical']);
            $allowed_verticals = array('top', 'middle', 'bottom');
            $sanitized['floating_position_vertical'] = in_array($vertical, $allowed_verticals, true) ? $vertical : 'middle';
        }

        // Sanitize analytics settings
        $sanitized['enable_analytics'] = isset($input['ai_share_enable_analytics']) ? '1' : '0';

        // Sanitize retention period
        if (isset($input['ai_share_retention_period'])) {
            $retention = intval($input['ai_share_retention_period']);
            // Allow 0 (disabled) or between 1 and 3650 days (10 years max)
            if ($retention === 0 || ($retention >= 1 && $retention <= 3650)) {
                $sanitized['retention_period'] = $retention;
            } else {
                $sanitized['retention_period'] = 90; // Default fallback
            }
        }

        return $sanitized;
    }

    /**
     * Reschedule analytics cleanup when retention period changes
     *
     * @param array $old_settings Previous settings.
     * @param array $new_settings New settings.
     * @return void
     */
    public function reschedule_cleanup_if_needed(array $old_settings, array $new_settings): void {
        $old_retention = isset($old_settings['retention_period']) ? intval($old_settings['retention_period']) : 90;
        $new_retention = isset($new_settings['retention_period']) ? intval($new_settings['retention_period']) : 90;

        // If retention period changed, reschedule the cleanup
        if ($old_retention !== $new_retention) {
            // Clear existing schedule
            wp_clear_scheduled_hook('ai_share_cleanup_analytics');

            // Schedule new cleanup if retention period > 0
            if ($new_retention > 0) {
                if (!wp_next_scheduled('ai_share_cleanup_analytics')) {
                    wp_schedule_event(time(), 'daily', 'ai_share_cleanup_analytics');
                }
            }
        }
    }



    /**
     * Get setting value
     *
     * @param string $key Setting key.
     * @param mixed  $default Default value.
     * @return mixed
     */
    public function get_setting(string $key, $default = null) {
        return $this->database->get_setting($key, $default);
    }

    /**
     * Set setting value
     *
     * @param string $key Setting key.
     * @param mixed  $value Setting value.
     * @return bool
     */
    public function set_setting(string $key, $value): bool {
        return $this->database->set_setting($key, $value);
    }

    /**
     * Get all settings
     *
     * @return array
     */
    public function get_all_settings(): array {
        return $this->database->get_all_settings();
    }

    /**
     * Reset settings to defaults
     *
     * @return bool
     */
    public function reset_settings(): bool {
        $default_settings = array(
            'prompt' => 'Please analyze this content and provide insights:',
            'chatgpt_url' => 'https://chat.openai.com/',
            'enable_posts' => '1',
            'enable_pages' => '1',
            'enable_cpts' => '0',
            'button_position' => 'below',
            'button_text' => 'Share with AI',
            'button_style' => 'default',
            'floating_position_side' => 'right',
            'floating_position_vertical' => 'middle',
            'enable_analytics' => '0',
            'retention_period' => '30',
        );

        foreach ($default_settings as $key => $value) {
            $this->database->set_setting($key, $value);
        }

        return true;
    }

    /**
     * Export settings
     *
     * @return array
     */
    public function export_settings(): array {
        $settings = $this->database->get_all_settings();
        
        return array(
            'version' => AI_SHARE_VERSION,
            'export_date' => current_time('mysql'),
            'settings' => $settings,
        );
    }

    /**
     * Import settings
     *
     * @param array $data Import data.
     * @return bool
     */
    public function import_settings(array $data): bool {
        if (!isset($data['settings']) || !is_array($data['settings'])) {
            return false;
        }

        foreach ($data['settings'] as $key => $value) {
            $this->database->set_setting($key, $value);
        }

        return true;
    }

    /**
     * Validate settings
     *
     * @param array $settings Settings to validate.
     * @return array Array of validation errors.
     */
    public function validate_settings(array $settings): array {
        $errors = array();

        // Validate prompt
        if (empty($settings['prompt'])) {
            $errors[] = __('ChatGPT prompt cannot be empty.', 'ai-share');
        }

        // Validate ChatGPT URL
        if (!empty($settings['chatgpt_url']) && !filter_var($settings['chatgpt_url'], FILTER_VALIDATE_URL)) {
            $errors[] = __('ChatGPT URL must be a valid URL.', 'ai-share');
        }

        // Validate button position
        $allowed_positions = array('above', 'below', 'both');
        if (!empty($settings['button_position']) && !in_array($settings['button_position'], $allowed_positions, true)) {
            $errors[] = __('Invalid button position.', 'ai-share');
        }

        // Validate button style
        $allowed_styles = array('default', 'minimal', 'rounded');
        if (!empty($settings['button_style']) && !in_array($settings['button_style'], $allowed_styles, true)) {
            $errors[] = __('Invalid button style.', 'ai-share');
        }

        return $errors;
    }
}

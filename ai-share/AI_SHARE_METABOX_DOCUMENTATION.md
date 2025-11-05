# AI Share Settings Metabox - Documentation

## Overview

The **AI Share Settings** metabox is a WordPress admin interface that appears in the sidebar when editing individual pages or posts. It allows you to control AI Share functionality on a per-content basis, including enabling/disabling share buttons and customizing prompts for each platform.

## Location

- **Where**: WordPress Admin → Edit Post/Page → Right Sidebar
- **Metabox Title**: "AI Share Settings"
- **Appears On**: 
  - Posts (if enabled globally)
  - Pages (if enabled globally)
  - Custom Post Types (if enabled globally)

## Features

### 1. Enable/Disable Toggle

**Checkbox**: "Enable AI Share for this [post/page]"

- **Purpose**: Master switch to enable or disable AI Share buttons for this specific content
- **Behavior**:
  - ✅ **Checked**: Share buttons will appear when the `[ai_share]` shortcode is added to this content
  - ❌ **Unchecked**: Share buttons will NOT appear, even if the shortcode is present
- **Default**: Unchecked (disabled)

### 2. Custom Prompts by Platform

**Section**: "Custom Prompts by Platform (Optional)"

This section appears only when "Enable AI Share" is checked. It provides individual textarea fields for each supported platform:

#### Supported Platforms:
1. **ChatGPT** - Custom prompt for ChatGPT sharing
2. **Perplexity** - Custom prompt for Perplexity AI
3. **Google AI** - Custom prompt for Google AI/Search
4. **WhatsApp** - Custom prompt for WhatsApp sharing
5. **X (Twitter)** - Custom prompt for Twitter/X sharing

#### How It Works:

- **Empty Field**: If you leave a platform's prompt field empty, the plugin will use the **global prompt** configured in **AI Share Settings** (Admin → AI Share Settings)
- **Custom Prompt**: If you enter text in a platform's field, that custom prompt will override the global prompt for that specific platform on this content
- **Placeholder Text**: Each textarea shows the current global prompt as placeholder text to help you understand what will be used if left empty

#### Example:
```
Global ChatGPT Prompt (in Settings): "Please analyze this content and provide insights:"
Custom Prompt for this page: "Summarize this article in 3 bullet points:"
Result: This page will use "Summarize this article in 3 bullet points:" when shared to ChatGPT
```

### 3. Share Statistics (Conditional)

**Section**: "Share Statistics"

This section only appears if:
- Analytics is enabled globally (AI Share Settings → Analytics)
- The post/page has been shared at least once

**Displays**:
- **Total Shares**: Number of times this content has been shared
- **Last Shared**: Date when this content was last shared (formatted according to WordPress date format)

### 4. Preview Section

**Section**: "Preview"

- Provides a note that the share button will appear on the frontend
- Only visible when AI Share is enabled for this content

### 5. Help Text

**Section**: Help information

- Link to global settings page: "Configure global settings in AI Share Settings"
- Note: "AI Share settings will be saved when you update this post/page."

## How It Works Technically

### Data Flow

1. **Saving Data**:
   - When you click "Update" or "Publish" on a post/page, the metabox data is saved
   - Data is stored in the custom database table `wp_ai_share_posts`
   - Each post/page has its own row with:
     - `enabled` (0 or 1)
     - `custom_prompt_chatgpt`, `custom_prompt_perplexity`, etc.
     - `share_count`, `last_shared` (if analytics enabled)

2. **Retrieving Data**:
   - When the frontend shortcode `[ai_share]` is rendered, it checks:
     1. Is AI Share enabled for this post? (metabox checkbox)
     2. Does this post type have sharing enabled globally?
     3. If yes, retrieve custom prompts from the database
     4. For each platform, use custom prompt if set, otherwise use global prompt

3. **Prompt Priority**:
   ```
   Custom Prompt (Metabox) → Global Prompt (Settings) → Default Prompt
   ```

### Security Features

- **Nonce Verification**: Prevents CSRF attacks
- **Permission Checks**: Only users with `edit_post` capability can save
- **Data Sanitization**: All text inputs are sanitized using `sanitize_textarea_field()`
- **Autosave Protection**: Settings are not saved during WordPress autosave

## Usage Examples

### Example 1: Enable with Default Prompts

1. Check "Enable AI Share for this post"
2. Leave all platform prompt fields empty
3. Click "Update"
4. Result: Share buttons use global prompts from Settings

### Example 2: Enable with Custom ChatGPT Prompt

1. Check "Enable AI Share for this post"
2. Enter "Explain this in simple terms:" in the ChatGPT field
3. Leave other fields empty
4. Click "Update"
5. Result: ChatGPT uses custom prompt, others use global prompts

### Example 3: Different Prompts for Different Platforms

1. Check "Enable AI Share for this page"
2. ChatGPT: "Analyze the technical aspects:"
3. Perplexity: "Find related research papers:"
4. WhatsApp: "Share this with your friends!"
5. Leave others empty
6. Click "Update"
7. Result: Each platform uses its specific prompt

## Frontend Integration

The metabox settings control what appears when the shortcode is used:

```php
[ai_share]  // Basic shortcode
[ai_share post_id="123"]  // Specify different post
[ai_share text="Custom Button Text"]  // Override button text
```

**Important**: The shortcode will only display buttons if:
- AI Share is enabled in the metabox for that post/page
- The post type is enabled globally (Settings → Enable Posts/Pages/CPTs)

## Database Schema

The metabox saves data to `wp_ai_share_posts` table:

```sql
custom_prompt_chatgpt      TEXT NULL
custom_prompt_perplexity   TEXT NULL
custom_prompt_google_ai    TEXT NULL
custom_prompt_whatsapp     TEXT NULL
custom_prompt_twitter      TEXT NULL
enabled                    TINYINT(1) DEFAULT 0
```

## Troubleshooting

### Buttons Not Appearing

1. ✅ Check "Enable AI Share" is checked in metabox
2. ✅ Verify post type is enabled globally (Settings)
3. ✅ Ensure `[ai_share]` shortcode is added to content
4. ✅ Check that you've clicked "Update" to save changes

### Custom Prompts Not Working

1. ✅ Make sure you've entered text in the platform's textarea
2. ✅ Verify you've clicked "Update" to save
3. ✅ Check that the post type matches (page vs post)
4. ✅ Clear any caching plugins
5. ✅ Check database to verify data was saved

### Fields Not Showing

1. ✅ Check "Enable AI Share" checkbox - fields are hidden until enabled
2. ✅ Verify post type is supported (check global settings)
3. ✅ Check user permissions (must have `edit_post` capability)

## Related Files

- **Class**: `ai-share/includes/class-ai-share-meta-box.php`
- **Database**: `ai-share/includes/class-ai-share-database.php`
- **Frontend**: `ai-share/includes/class-ai-share-frontend.php`
- **CSS**: `ai-share/assets/css/ai-share-meta-box.css`
- **JavaScript**: `ai-share/assets/js/ai-share-meta-box.js`


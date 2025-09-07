# WC Welcome Message

A simple WooCommerce plugin that shows custom welcome messages based on URL query parameters.

## Features
- Displays a message for **new users** (`?new_user=1`).
- Displays a message for **returning users** (`?welcome=1`).
- Messages are **translatable** and can be customized via filters.

## Installation
1. Download or clone this repository into your `wp-content/plugins/` folder.
2. Activate **WC Welcome Message** from the WordPress admin panel.
3. Use query parameters in your store URLs, for example:
   - `https://yourstore.com/shop?new_user=1`
   - `https://yourstore.com/shop?welcome=1`

## Filters
- `wcwm_new_user_message` → customize the new user message.
- `wcwm_returning_user_message` → customize the returning user message.

## Translations
Text domain: `wc-welcome-message`  
Place translation files in `/languages/`.

## License
GPL v2 or later

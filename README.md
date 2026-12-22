# Opening Hours Block

A WordPress block that shows a business's weekly opening hours and whether it is open right now.

## Features

- Set hours for each day in the block sidebar
- "Open now" or "Closed now", using the site's timezone
- Handles hours that run past midnight, such as 18:00 to 02:00
- Rendered in PHP, so the status is worked out when the page is generated
- No build step

## Install

1. Copy the `opening-hours-block` folder into `wp-content/plugins/`.
2. Activate **Opening Hours Block** under Plugins.
3. Set the site's timezone under Settings > General.
4. Add the **Opening Hours** block to a page.

Needs WordPress 6.5 and PHP 7.4 or later. Tested on WordPress 7.2 with PHP 8.3.

## Tests

```bash
php tests/test-schedule.php
```

## Known limitation

If a full-page cache is on, "Open now" can be out of date until the cache refreshes.

## Credits

The first version was built with help from Claude, an AI coding assistant.

# Local Resources Setup

This directory contains local assets for the HR System project, replacing CDN-loaded resources.

## Structure
- `/css` - CSS stylesheets including Bootstrap
- `/js` - JavaScript files including Bootstrap bundle
- `/fonts` - Font stylesheets and webfonts

## Complete Setup Instructions

For a complete local setup without any CDN dependencies, follow these steps:

### Bootstrap Setup
1. Download Bootstrap v5.3.0-alpha1 from https://getbootstrap.com/
2. Replace the content in `css/bootstrap.min.css` with the actual minified CSS file
3. Replace the content in `js/bootstrap.bundle.min.js` with the actual minified JS bundle

### Fonts Setup
For a complete local setup of fonts:

#### Figtree Font
1. Download the Figtree font files from https://fonts.bunny.net (or Google Fonts)
2. Place the font files (woff2, woff) in the `/fonts/figtree` directory
3. Update `fonts/figtree.css` to use local @font-face declarations

#### Tajawal Font 
1. Download the Tajawal font files from https://fonts.googleapis.com
2. Place the font files (woff2, woff) in the `/fonts/tajawal` directory
3. Update `fonts/tajawal.css` to use local @font-face declarations

## Current Status
Currently, the CSS files are just importing from CDNs as a transitional solution. For a truly offline setup, follow the complete setup instructions above. 
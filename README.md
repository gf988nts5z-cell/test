# Cloud Drive - Modern PHP File Manager

A secure, modern file manager with GD thumbnail support, built entirely in PHP.

## Features

- 🔐 **Secure Authentication** - Password protected access
- 🖼️ **GD Thumbnail Generation** - Automatic image thumbnails
- 📁 **File Operations** - Upload, download, rename, delete, copy, move
- 🎨 **Modern UI** - Light/Dark themes, responsive design
- 🔍 **Search** - Real-time file searching
- 📋 **Clipboard** - Copy/Cut/Paste operations
- 🗂️ **Multiple Views** - Grid and List view modes
- 🚀 **Fast & Efficient** - Cached thumbnails, lazy loading

## Requirements

- PHP 7.4 or higher
- GD Library extension
- Modern web browser

## Installation

1. **Upload files** to your web server
2. **Set permissions** (if needed):
   ```bash
   chmod 755 index.php
   chmod 755 css/ js/ core/ modules/ views/
   chmod 777 .thumb_cache/  # For thumbnail cache
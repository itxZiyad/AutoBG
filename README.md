# AI Background Remover

A powerful Laravel 11 web application that removes image backgrounds using AI with automatic API fallback functionality.

## ✨ Features

- **No Login Required** - Start removing backgrounds immediately
- **Triple API System** - 2 Pixian.ai keys + 1 remove.bg key = 150 free images/month
- **Smart Fallback** - Automatically switches between 3 API keys when credits run out
- **🎨 Background Customization** - Add solid colors, gradients, or professional backgrounds
- **30+ Background Options** - Transparent, solid colors, gradients, and professional presets
- **Real-time Preview** - See background changes instantly with canvas technology
- **Beautiful UI** - Modern, responsive design with TailwindCSS
- **Drag & Drop** - Easy file upload with drag-and-drop support
- **Real-time Processing** - AJAX-based with loading indicators
- **Instant Download** - Download processed images immediately
- **Credit Management** - Smart caching to track API availability across all keys

## 🚀 Quick Start

### Prerequisites

- PHP 8.2 or higher
- Composer
- SQLite (included with PHP)

### Installation

1. **Clone or use this repository**

2. **API Keys are Already Configured!**
   
   ✅ The `.env` file has been automatically updated with:
   - 2 Pixian.ai API keys (100 free images/month)
   - 1 remove.bg API key (50 free images/month)
   - **Total: 150 free images/month**

3. **Run the application** (already running!)
   
   The server is already running at: http://127.0.0.1:8000
   
   If you need to restart:
   ```bash
   php artisan serve
   ```

4. **Open your browser**
   ```
   http://localhost:8000
   ```

## 🔑 API Keys (Pre-Configured!)

### ✅ Pixian.ai Key 1
- **Status:** Active and configured
- **Credits:** 50 images/month
- **Priority:** 1st (Primary)

### ✅ Pixian.ai Key 2
- **Status:** Active and configured
- **Credits:** 50 images/month
- **Priority:** 2nd (Automatic fallback)

### ✅ remove.bg
- **Status:** Active and configured
- **Credits:** 50 images/month
- **Priority:** 3rd (Final fallback)

**Total Free Credits: 150 images/month** 🎉

## 📖 How It Works

1. **User uploads an image** via drag-drop or file selector
2. **System tries Pixian.ai Key 1** (Primary)
   - If successful → Returns processed image
   - If fails/no credits → Continues to next
3. **System tries Pixian.ai Key 2** (Secondary)
   - If successful → Returns processed image with notification
   - If fails/no credits → Continues to next
4. **System tries remove.bg** (Tertiary)
   - If successful → Returns processed image with notification
   - If fails → Shows error message
5. **User downloads the result** with transparent background

## 🎯 Triple API Fallback Logic

The system intelligently manages API usage across 3 keys:

- **1st Priority:** Pixian.ai Key 1 (tried first)
- **2nd Priority:** Pixian.ai Key 2 (automatic switch when Key 1 exhausted)
- **3rd Priority:** remove.bg (automatic switch when both Pixian keys exhausted)
- **Caching:** Remembers which APIs are available (24-hour cache)
- **Error Detection:** Identifies quota/credit errors (402, 429, 403)
- **Auto-recovery:** Resets availability after 24 hours
- **Smart Distribution:** Spreads usage across all 3 services automatically

## 🛠️ Technical Stack

- **Backend:** Laravel 11
- **Frontend:** Blade Templates
- **Styling:** TailwindCSS (CDN)
- **Interactivity:** Alpine.js (CDN)
- **APIs:** 2x Pixian.ai + 1x remove.bg (Triple redundancy)
- **Database:** SQLite (for caching)
- **HTTP Client:** Laravel HTTP Client (Guzzle)
- **API Keys:** Pre-configured and ready to use

## 📁 Project Structure

```
app/Http/Controllers/
  └── ImageController.php    # Main controller with API logic
  
routes/
  └── web.php                 # Application routes
  
resources/views/
  └── background-remover.blade.php  # Main UI
  
storage/app/public/uploads/
  ├── original/               # Original uploaded images
  └── processed/              # Processed images
  
config/
  └── services.php            # API configuration
```

## 🎨 Usage

1. Open the application in your browser
2. Drag and drop an image or click "Choose Image"
3. Supported formats: JPG, PNG (max 10MB)
4. Click "Remove Background"
5. Wait for AI processing (a few seconds)
6. **NEW!** Customize the background:
   - Choose **Transparent** (default)
   - Select **Solid Color** (10 presets + custom picker)
   - Pick a **Gradient** (8 beautiful options)
   - Use **Professional** backgrounds (8 business-ready options)
7. See real-time preview with your chosen background
8. Download the final image with custom background
9. Upload another or close

## ⚙️ Configuration

All API settings are in `config/services.php`:

```php
'pixian' => [
    'url' => env('PIXIAN_API_URL'),
    'key' => env('PIXIAN_API_KEY'),
],

'removebg' => [
    'url' => env('REMOVEBG_API_URL'),
    'key' => env('REMOVEBG_API_KEY'),
],
```

## 🔒 Security

- CSRF protection enabled
- File validation (type, size)
- Secure file storage
- No authentication required (public tool)
- API keys stored in `.env` (gitignored)

## 📝 Notes

- **Storage:** Uploaded images are stored in `storage/app/public/uploads/`
- **Caching:** API status cached for 24 hours
- **Processing Time:** Usually 2-10 seconds per image
- **Free Tier:** 150 images/month total (50 per API key)
- **API Keys:** Already configured - no setup needed!
- **Fallback:** Automatic switching between 3 API keys
- **Monthly Reset:** Clear cache on 1st of month: `php artisan cache:clear`

## 🚀 Deployment

### Deploy to Render.com (Free!)

This project is ready for free deployment on Render.com!

**Quick Start:**
1. Read `QUICK-START.md` for 5-minute deployment
2. Or see `DEPLOYMENT-GUIDE.md` for detailed instructions

**What's Included:**
- ✅ `render.yaml` - Render configuration
- ✅ `build.sh` - Automated build script
- ✅ `Procfile` - Start command
- ✅ `.env.production` - Production environment template

**Free Tier Features:**
- 750 hours/month (24/7 uptime)
- Automatic HTTPS/SSL
- Auto-deploy from GitHub
- Custom domain support

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

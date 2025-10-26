# 🚀 Setup Instructions for AI Background Remover

## Step-by-Step Setup Guide

### 1. Environment Configuration

First, you need to create your `.env` file:

```bash
copy .env.example .env
```

### 2. Get Your API Keys

#### For Pixian.ai (Optional - works without key initially)
1. Visit https://pixian.ai/
2. Create a free account
3. You get 50 free credits per month
4. API key is optional for basic usage

#### For remove.bg (Required)
1. Visit https://www.remove.bg/api
2. Click "Get API Key"
3. Sign up with your email
4. Verify your email
5. Get your API key from the dashboard
6. You get 50 free credits per month

### 3. Update .env File

Open your `.env` file and update these lines:

```env
# Background Removal API Configuration
PIXIAN_API_URL=https://api.pixian.ai/api/v2/remove-background
PIXIAN_API_KEY=
REMOVEBG_API_URL=https://api.remove.bg/v1.0/removebg
REMOVEBG_API_KEY=your_actual_removebg_key_here
```

**Important:** Replace `your_actual_removebg_key_here` with your real remove.bg API key!

### 4. Run the Application

```bash
php artisan serve
```

### 5. Open in Browser

Navigate to: http://localhost:8000

### 6. Test the Application

1. Upload a test image (JPG or PNG, max 10MB)
2. Click "Remove Background"
3. Wait for processing
4. Download the result!

## 🔧 Troubleshooting

### "API key not configured" error
- Make sure you added your remove.bg API key to `.env`
- Restart the server after updating `.env`

### "Both services unavailable" error
- Check your API keys are correct
- Verify you haven't exceeded free tier limits
- Check your internet connection

### Upload not working
- Ensure `storage/app/public` is linked to `public/storage`
- Run: `php artisan storage:link`
- Check folder permissions

### Images not displaying
- Make sure storage link is created
- Verify upload directories exist:
  - `storage/app/public/uploads/original`
  - `storage/app/public/uploads/processed`

## 📊 API Usage Tracking

The app automatically tracks which API is working:

- **Cache Duration:** 24 hours
- **Error Codes Detected:** 402 (Payment Required), 429 (Too Many Requests), 403 (Forbidden)
- **Auto-Recovery:** After 24 hours, the system will retry failed APIs

## 🎯 Free Tier Limits

- **Pixian.ai:** 50 images/month
- **remove.bg:** 50 images/month
- **Total Free:** Up to 100 images/month with fallback

## ✅ Quick Checklist

- [ ] Created `.env` file
- [ ] Added remove.bg API key
- [ ] Storage link created (`php artisan storage:link`)
- [ ] Upload directories exist
- [ ] Server is running (`php artisan serve`)
- [ ] Tested with a sample image

## 🆘 Need Help?

If you encounter issues:

1. Check the Laravel logs: `storage/logs/laravel.log`
2. Verify API keys are valid
3. Test API keys directly on provider websites
4. Ensure you have credits available
5. Check file upload permissions

## 🎉 You're Ready!

Once setup is complete, you can start removing backgrounds immediately. No login or registration required for users!

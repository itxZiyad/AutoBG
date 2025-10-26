# 🚀 Render.com Deployment Guide

## ✅ Pre-Deployment Checklist (Already Done!)

- [x] `render.yaml` - Render configuration file
- [x] `build.sh` - Build script for deployment
- [x] `Procfile` - Process file for running the app
- [x] `.env.production` - Production environment template
- [x] `.gitignore` - Updated to exclude sensitive files

---

## 📋 Step-by-Step Deployment Process

### Step 1: Generate Application Key

Run this command in your terminal to generate a new APP_KEY:

```bash
php artisan key:generate --show
```

**Copy the output** (it will look like: `base64:xxxxxxxxxxxxxxxxxxxxx`)

---

### Step 2: Push to GitHub

1. **Initialize Git** (if not already done):
   ```bash
   git init
   git add .
   git commit -m "Initial commit - Background Remover App"
   ```

2. **Create a new repository on GitHub**:
   - Go to https://github.com/new
   - Name it: `background-remover` (or any name you prefer)
   - Don't initialize with README (we already have files)
   - Click "Create repository"

3. **Push your code**:
   ```bash
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/background-remover.git
   git push -u origin main
   ```

---

### Step 3: Sign Up on Render.com

1. Go to https://render.com
2. Click **"Get Started for Free"**
3. Sign up with your **GitHub account** (recommended)
4. Authorize Render to access your repositories

---

### Step 4: Create New Web Service

1. Click **"New +"** button → Select **"Web Service"**

2. **Connect Repository**:
   - Find and select your `background-remover` repository
   - Click **"Connect"**

3. **Configure Service**:
   - **Name**: `background-remover` (or your preferred name)
   - **Region**: Choose closest to you (e.g., Singapore, Frankfurt, Oregon)
   - **Branch**: `main`
   - **Runtime**: `PHP`
   - **Build Command**: 
     ```bash
     bash build.sh
     ```
   - **Start Command**: 
     ```bash
     php artisan serve --host=0.0.0.0 --port=$PORT
     ```
   - **Plan**: Select **"Free"** (0$/month)

---

### Step 5: Add Environment Variables

Click **"Advanced"** → **"Add Environment Variable"**

Add these variables one by one:

| Key | Value |
|-----|-------|
| `APP_NAME` | `Background Remover` |
| `APP_ENV` | `production` |
| `APP_KEY` | Paste the key from Step 1 |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-app-name.onrender.com` (update after deployment) |
| `DB_CONNECTION` | `sqlite` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `LOG_LEVEL` | `error` |
| `FILESYSTEM_DISK` | `public` |
| `PIXIAN_API_URL` | `https://api.pixian.ai/api/v2/remove-background` |
| `PIXIAN_API_ID_1` | `pxrwe5vjdkjdewl` |
| `PIXIAN_API_SECRET_1` | `mssumic09r93vf24h3o322p83i0ublposr66go7fp3vak11surcj` |
| `PIXIAN_API_ID_2` | `pxwxbvigee28enk` |
| `PIXIAN_API_SECRET_2` | `s80etu3oh7tmue0s5mppcngv4s2sk5m2hi9kht4t9iak0s9b5hb1` |
| `REMOVEBG_API_URL` | `https://api.remove.bg/v1.0/removebg` |
| `REMOVEBG_API_KEY` | `TWPxiqYPzu3wSSUo8Q9Z6VGD` |

---

### Step 6: Deploy!

1. Click **"Create Web Service"**
2. Wait for the build to complete (5-10 minutes)
3. Once deployed, you'll get a URL like: `https://background-remover-xxxx.onrender.com`

---

## 🔄 Post-Deployment Steps

### Update APP_URL

1. Copy your Render URL
2. Go to **"Environment"** tab in Render dashboard
3. Update `APP_URL` to your actual Render URL
4. Click **"Save Changes"** (this will trigger a redeploy)

---

## 🎉 Your App is Live!

Visit your Render URL to see your background remover app in action!

---

## 🐛 Troubleshooting

### If deployment fails:

1. **Check Logs**:
   - Go to "Logs" tab in Render dashboard
   - Look for error messages

2. **Common Issues**:
   - **Missing APP_KEY**: Make sure you added the APP_KEY from Step 1
   - **Permission errors**: The build.sh script handles this
   - **Database errors**: SQLite is created automatically

3. **Redeploy**:
   - Go to "Manual Deploy" → Click "Deploy latest commit"

---

## 📊 Free Tier Limits

- ✅ 750 hours/month (more than enough for 24/7 uptime)
- ✅ Automatic HTTPS/SSL
- ✅ Custom domains supported
- ✅ Automatic deploys from GitHub
- ⚠️ App sleeps after 15 min of inactivity (wakes up in ~30 seconds)
- ⚠️ 512 MB RAM
- ⚠️ 0.1 CPU

---

## 🔄 Future Updates

To update your app:

1. Make changes locally
2. Commit and push to GitHub:
   ```bash
   git add .
   git commit -m "Your update message"
   git push
   ```
3. Render will automatically deploy the changes!

---

## 🎨 Optional: Add Custom Domain

1. Go to "Settings" tab in Render
2. Scroll to "Custom Domain"
3. Add your domain
4. Update DNS records as instructed

---

## 📞 Need Help?

- Render Docs: https://render.com/docs
- Render Community: https://community.render.com
- Laravel Docs: https://laravel.com/docs

---

**Good luck with your deployment! 🚀**

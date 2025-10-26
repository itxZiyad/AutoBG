# 🚀 Quick Start - Deploy to Render.com in 5 Minutes

## ✅ All Files Ready!

I've created all necessary files for deployment:
- ✅ `render.yaml` - Render configuration
- ✅ `build.sh` - Build script
- ✅ `Procfile` - Start command
- ✅ `.env.production` - Production environment template
- ✅ `DEPLOYMENT-GUIDE.md` - Detailed guide

---

## 🎯 Quick Deployment Steps

### 1️⃣ Generate APP_KEY (Required!)

Open terminal in your project folder and run:

```bash
php artisan key:generate --show
```

**COPY THE OUTPUT** - You'll need this in Step 4!

---

### 2️⃣ Push to GitHub

```bash
# Initialize git (if not done)
git init

# Add all files
git add .

# Commit
git commit -m "Ready for deployment"

# Create main branch
git branch -M main

# Add your GitHub repo (replace YOUR_USERNAME)
git remote add origin https://github.com/YOUR_USERNAME/background-remover.git

# Push
git push -u origin main
```

**Don't have a GitHub repo yet?**
1. Go to https://github.com/new
2. Name it: `background-remover`
3. Click "Create repository"
4. Then run the commands above

---

### 3️⃣ Create Render Account

1. Go to https://render.com
2. Click "Get Started for Free"
3. Sign up with GitHub
4. Authorize Render

---

### 4️⃣ Deploy on Render

1. Click **"New +"** → **"Web Service"**

2. **Select your repository**: `background-remover`

3. **Configure**:
   - Name: `background-remover`
   - Region: Choose closest to you
   - Branch: `main`
   - Runtime: `PHP`
   - Build Command: `bash build.sh`
   - Start Command: `php artisan serve --host=0.0.0.0 --port=$PORT`
   - Plan: **Free**

4. **Add Environment Variables** (Click "Advanced"):
   
   **Essential Variables** (Add these):
   ```
   APP_NAME = Background Remover
   APP_ENV = production
   APP_KEY = [PASTE YOUR KEY FROM STEP 1]
   APP_DEBUG = false
   APP_URL = https://your-app-name.onrender.com
   DB_CONNECTION = sqlite
   SESSION_DRIVER = database
   CACHE_STORE = database
   FILESYSTEM_DISK = public
   ```

   **API Keys** (Copy from .env.production file):
   ```
   PIXIAN_API_URL = https://api.pixian.ai/api/v2/remove-background
   PIXIAN_API_ID_1 = pxrwe5vjdkjdewl
   PIXIAN_API_SECRET_1 = mssumic09r93vf24h3o322p83i0ublposr66go7fp3vak11surcj
   PIXIAN_API_ID_2 = pxwxbvigee28enk
   PIXIAN_API_SECRET_2 = s80etu3oh7tmue0s5mppcngv4s2sk5m2hi9kht4t9iak0s9b5hb1
   REMOVEBG_API_URL = https://api.remove.bg/v1.0/removebg
   REMOVEBG_API_KEY = TWPxiqYPzu3wSSUo8Q9Z6VGD
   ```

5. Click **"Create Web Service"**

6. Wait 5-10 minutes for deployment

7. **Update APP_URL**:
   - After deployment, copy your Render URL
   - Go to "Environment" tab
   - Update `APP_URL` with your actual URL
   - Save (will redeploy)

---

## 🎉 Done!

Your app will be live at: `https://your-app-name.onrender.com`

---

## 🔄 To Update Later

```bash
git add .
git commit -m "Your changes"
git push
```

Render will auto-deploy!

---

## ⚠️ Important Notes

- **Free tier**: App sleeps after 15 min inactivity (wakes in ~30 sec)
- **Storage**: Files uploaded will be lost on redeploy (use Cloudflare R2 for permanent storage)
- **Database**: SQLite is created fresh on each deploy (consider PostgreSQL for production)

---

## 🆘 Need Help?

Check `DEPLOYMENT-GUIDE.md` for detailed instructions!

---

**Ready? Start with Step 1! 🚀**

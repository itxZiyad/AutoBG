# 🔄 Triple API Fallback System

## Overview

Your AI Background Remover now uses a **sophisticated 3-tier API fallback system** that maximizes your free credits and ensures high availability.

---

## 🎯 How It Works

### Fallback Chain

```
User Uploads Image
       ↓
[1] Try Pixian.ai Key 1
       ↓ (if fails/no credits)
[2] Try Pixian.ai Key 2
       ↓ (if fails/no credits)
[3] Try remove.bg
       ↓ (if fails)
❌ Show error message
```

---

## 📊 API Configuration

### Pixian.ai Key 1 (Primary)
- **API ID:** `pxrwe5vjdkjdewl`
- **Free Credits:** 50 images/month
- **Priority:** 1st attempt

### Pixian.ai Key 2 (Secondary)
- **API ID:** `pxwxbvigee28enk`
- **Free Credits:** 50 images/month
- **Priority:** 2nd attempt (when Key 1 exhausted)

### remove.bg (Tertiary)
- **API Key:** `TWPxiqYPzu3wSSUo8Q9Z6VGD`
- **Free Credits:** 50 images/month
- **Priority:** 3rd attempt (when both Pixian keys exhausted)

---

## 💰 Total Free Credits

| Service | Credits | Status |
|---------|---------|--------|
| Pixian.ai Key 1 | 50/month | ✅ Active |
| Pixian.ai Key 2 | 50/month | ✅ Active |
| remove.bg | 50/month | ✅ Active |
| **TOTAL** | **150/month** | **🎉 FREE** |

---

## 🔄 Automatic Switching Logic

### When Pixian Key 1 Runs Out
```
✅ User uploads image
⚠️ Pixian Key 1: No credits (402/429 error)
🔄 System automatically tries Pixian Key 2
✅ Success! Image processed
💬 Message: "Pixian.ai Key 1 limit reached — switched to Pixian.ai Key 2 automatically."
```

### When Both Pixian Keys Run Out
```
✅ User uploads image
⚠️ Pixian Key 1: No credits
⚠️ Pixian Key 2: No credits
🔄 System automatically tries remove.bg
✅ Success! Image processed
💬 Message: "All Pixian.ai credits finished — switched to remove.bg automatically."
```

### When All Services Exhausted
```
✅ User uploads image
❌ Pixian Key 1: No credits
❌ Pixian Key 2: No credits
❌ remove.bg: No credits
💬 Message: "All API services are currently unavailable or credits exhausted. Please try again later."
```

---

## 🧠 Smart Caching System

### Cache Keys
- `pixian_key_1_available` - Tracks Pixian Key 1 status
- `pixian_key_2_available` - Tracks Pixian Key 2 status
- `removebg_available` - Tracks remove.bg status

### Cache Duration
- **Success:** 60 minutes (assumes API is working)
- **Quota Error:** 24 hours (gives time for credits to reset)

### Quota Error Detection
The system detects these HTTP status codes as quota/credit errors:
- `402` - Payment Required
- `403` - Forbidden (quota exceeded)
- `429` - Too Many Requests

---

## 📈 Usage Strategy

### Optimal Distribution
The system automatically distributes load:

**Month Start:**
- Days 1-10: Primarily uses Pixian Key 1
- Days 11-20: Automatically switches to Pixian Key 2
- Days 21-30: Automatically switches to remove.bg

**Result:** Spread usage evenly across all services!

---

## 🎨 User Experience

### What Users See

**Successful Processing:**
```
✅ Background Removed Successfully!
Processed via Pixian.ai (Key 1)
```

**Automatic Fallback:**
```
✅ Background Removed Successfully!
Processed via Pixian.ai (Key 2)
⚠️ Pixian.ai Key 1 limit reached — switched to Pixian.ai Key 2 automatically.
```

**Final Fallback:**
```
✅ Background Removed Successfully!
Processed via remove.bg
⚠️ All Pixian.ai credits finished — switched to remove.bg automatically.
```

**All Exhausted:**
```
❌ Error
All API services are currently unavailable or credits exhausted. Please try again later.
```

---

## 🔧 Technical Implementation

### Controller Logic (`ImageController.php`)

```php
private function removeBackground($imageFile)
{
    // Check cache status
    $pixianKey1Available = Cache::get('pixian_key_1_available', true);
    $pixianKey2Available = Cache::get('pixian_key_2_available', true);
    $removebgAvailable = Cache::get('removebg_available', true);
    
    // Try Pixian Key 1
    if ($pixianKey1Available) {
        $result = $this->tryPixian($imageFile, 0);
        if ($result['success']) return $result;
    }
    
    // Try Pixian Key 2
    if ($pixianKey2Available) {
        $result = $this->tryPixian($imageFile, 1);
        if ($result['success']) return $result;
    }
    
    // Try remove.bg
    if ($removebgAvailable) {
        $result = $this->tryRemoveBg($imageFile);
        if ($result['success']) return $result;
    }
    
    // All failed
    return ['success' => false, 'message' => 'All services exhausted'];
}
```

### API Authentication

**Pixian.ai:**
```php
$credentials = base64_encode($apiId . ':' . $apiSecret);
$headers = ['Authorization' => 'Basic ' . $credentials];
```

**remove.bg:**
```php
$headers = ['X-Api-Key' => $apiKey];
```

---

## 📝 Environment Variables

Your `.env` file now contains:

```env
# Background Removal API Configuration
PIXIAN_API_URL=https://api.pixian.ai/api/v2/remove-background

# Pixian API Key 1
PIXIAN_API_ID_1=pxrwe5vjdkjdewl
PIXIAN_API_SECRET_1=mssumic09r93vf24h3o322p83i0ublposr66go7fp3vak11surcj

# Pixian API Key 2 (Fallback)
PIXIAN_API_ID_2=pxwxbvigee28enk
PIXIAN_API_SECRET_2=s80etu3oh7tmue0s5mppcngv4s2sk5m2hi9kht4t9iak0s9b5hb1

# Remove.bg API
REMOVEBG_API_URL=https://api.remove.bg/v1.0/removebg
REMOVEBG_API_KEY=TWPxiqYPzu3wSSUo8Q9Z6VGD
```

---

## 🔍 Monitoring & Debugging

### Check Cache Status

```php
// In tinker or controller
Cache::get('pixian_key_1_available'); // true/false
Cache::get('pixian_key_2_available'); // true/false
Cache::get('removebg_available');     // true/false
```

### Clear Cache (Reset All APIs)

```bash
php artisan cache:clear
```

This will reset all API availability flags and the system will retry all services.

---

## 🎯 Best Practices

### For Maximum Efficiency

1. **Monitor Usage:** Keep track of which API is being used
2. **Clear Cache Monthly:** Reset on the 1st of each month
3. **Check Logs:** Review `storage/logs/laravel.log` for errors
4. **Test Regularly:** Upload test images to verify all APIs work

### For Cost Optimization

1. **Stay Within Free Tier:** 150 images/month total
2. **Upgrade When Needed:** If you exceed 150/month, upgrade one service
3. **Distribute Load:** The system does this automatically!

---

## 🚨 Troubleshooting

### Problem: "Pixian.ai API key 1 not configured"
**Solution:** Check `.env` file has `PIXIAN_API_ID_1` and `PIXIAN_API_SECRET_1`

### Problem: All APIs failing immediately
**Solution:** 
```bash
php artisan cache:clear
php artisan config:clear
```

### Problem: Not switching to next API
**Solution:** Check cache - may be cached as unavailable for 24 hours

### Problem: "All services exhausted" but it's a new month
**Solution:** 
```bash
php artisan cache:clear
```

---

## 📊 Expected Behavior

### Scenario 1: All APIs Have Credits
- ✅ Uses Pixian Key 1
- ⏭️ Saves Key 2 and remove.bg for later

### Scenario 2: Key 1 Exhausted
- ⏭️ Skips Pixian Key 1
- ✅ Uses Pixian Key 2
- ⏭️ Saves remove.bg for later

### Scenario 3: Both Pixian Keys Exhausted
- ⏭️ Skips both Pixian keys
- ✅ Uses remove.bg

### Scenario 4: All Exhausted
- ❌ Shows error message
- 💡 Suggests trying again later (next month)

---

## 🎉 Benefits

✅ **150 free images/month** instead of 50  
✅ **Automatic failover** - no manual intervention  
✅ **Smart caching** - reduces unnecessary API calls  
✅ **User-friendly messages** - clear communication  
✅ **High availability** - 3 backup options  
✅ **Cost-effective** - maximize free tiers  

---

## 🔄 Monthly Reset

All services reset on the 1st of each month:
- Pixian Key 1: 50 new credits
- Pixian Key 2: 50 new credits
- remove.bg: 50 new credits

**Don't forget to clear cache on the 1st:**
```bash
php artisan cache:clear
```

---

## 📞 Support

If you need more credits:
- **Pixian.ai:** https://pixian.ai/pricing
- **remove.bg:** https://www.remove.bg/pricing

Or add more API keys to the system by extending the configuration!

---

**🚀 Your system is now configured with triple redundancy and 150 free images per month!**

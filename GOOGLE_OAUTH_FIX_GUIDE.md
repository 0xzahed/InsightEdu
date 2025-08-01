# 🔧 Google OAuth Redirect URI Mismatch - Fix Guide

## ❌ Current Error
```
Error 400: redirect_uri_mismatch
```

## 🛠️ Solution Steps

### Step 1: Google Cloud Console Setup

1. **Go to Google Cloud Console**:
   - Visit: https://console.cloud.google.com/
   - Select your project: `insightedu-467717`

2. **Navigate to APIs & Services > Credentials**:
   - Click on your OAuth 2.0 Client ID: `927340627536-p75u22ldvqd6pi1vnds04pfh1sud1p77.apps.googleusercontent.com`

3. **Update Authorized Redirect URIs**:
   Add these exact URIs (remove any others if needed):
   ```
   http://127.0.0.1:8000/oauth/callback
   http://localhost:8000/oauth/callback
   http://127.0.0.1:8000/google/callback
   http://localhost:8000/google/callback
   ```

4. **Save Changes**:
   - Click "Save" button
   - Wait a few minutes for changes to propagate

### Step 2: Test the Setup

1. **Start Laravel Server**:
   ```bash
   php artisan serve
   ```

2. **Visit Refresh Token Generator**:
   ```
   http://127.0.0.1:8000/oauth/refresh-token
   ```

3. **Click "Authorize Google Drive Access"**
   - Should work without redirect_uri_mismatch error

### Step 3: Alternative URLs (if needed)

If you're using a different port or domain, update these files:

**In `.env` file:**
```env
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/oauth/callback
```

**Common redirect URIs to add in Google Console:**
- `http://127.0.0.1:8000/oauth/callback`
- `http://localhost:8000/oauth/callback`
- `http://127.0.0.1:8080/oauth/callback` (if using port 8080)
- `https://yourdomain.com/oauth/callback` (for production)

## 🎯 Current Configuration

**Your OAuth Client Details:**
- Client ID: `927340627536-p75u22ldvqd6pi1vnds04pfh1sud1p77.apps.googleusercontent.com`
- Project ID: `insightedu-467717`
- Current Redirect URI: `http://127.0.0.1:8000/oauth/callback`

## ✅ Verification

After updating Google Console:

1. Clear browser cache/cookies for accounts.google.com
2. Try the authorization again
3. You should see the Google permission screen instead of the error

## 🔄 Alternative: Quick Test Route

If you want to test immediately, I can create a simple test route:

```php
Route::get('/test-google-auth', function() {
    $client = new \Google\Client();
    $client->setClientId(config('services.google.client_id'));
    $client->setClientSecret(config('services.google.client_secret'));
    $client->setRedirectUri('http://127.0.0.1:8000/oauth/callback');
    $client->setAccessType('offline');
    $client->setApprovalPrompt('force');
    $client->addScope('https://www.googleapis.com/auth/drive');
    
    return redirect($client->createAuthUrl());
});
```

## 🆘 Still Having Issues?

1. **Double-check the exact URI** in Google Console matches exactly
2. **Try incognito/private browsing** to avoid cached auth issues
3. **Wait 5-10 minutes** after updating Google Console settings
4. **Contact me** if the issue persists

The redirect URI must match **exactly** - including protocol (http/https), domain, port, and path.

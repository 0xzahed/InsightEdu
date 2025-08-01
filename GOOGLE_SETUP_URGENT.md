# 🚨 URGENT: Google OAuth Setup Required

## Current Problem
- Error 400: redirect_uri_mismatch
- Google Cloud Console এ redirect URI properly configured নেই

## 🔧 SOLUTION STEPS (Must Do Now):

### Step 1: Go to Google Cloud Console
1. Open: https://console.cloud.google.com/
2. Login with your Google account (0xzahed@gmail.com)
3. Select project: "insightedu-467717"

### Step 2: Navigate to OAuth Settings
1. Click "APIs & Services" → "Credentials"
2. Find your OAuth 2.0 Client ID: "927340627536-p75u22ldvqd6pi1vnds04pfh1sud1p77.apps.googleusercontent.com"
3. Click on it to edit

### Step 3: Add Redirect URIs
In the "Authorized redirect URIs" section, ADD these exact URIs:

```
http://127.0.0.1:8000/oauth/callback
http://localhost:8000/oauth/callback
http://127.0.0.1:8000/google/callback
http://localhost:8000/google/callback
```

### Step 4: Save & Wait
1. Click "SAVE" button
2. Wait 5-10 minutes for Google to propagate changes

## 🎯 What Your Google Console Should Look Like:

**OAuth 2.0 Client IDs section should have:**
- Client ID: 927340627536-p75u22ldvqd6pi1vnds04pfh1sud1p77.apps.googleusercontent.com
- Client Secret: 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
- Authorized redirect URIs: 
  - http://127.0.0.1:8000/oauth/callback ✅
  - http://localhost:8000/oauth/callback ✅

## ⚠️ IMPORTANT NOTES:

1. **Exact Match Required**: The URI must match EXACTLY (case-sensitive)
2. **No Trailing Slash**: Don't add "/" at the end
3. **Protocol Matters**: Use "http" not "https" for localhost
4. **Port Number**: Must include :8000

## 🧪 After Setup - Test:

1. Start Laravel: `php artisan serve`
2. Visit: http://127.0.0.1:8000/oauth/refresh-token
3. Click "Authorize" - should work now!

## 🆘 Still Not Working?

1. Clear browser cache for accounts.google.com
2. Try incognito/private browsing
3. Wait longer (up to 15 minutes) for Google changes
4. Double-check the exact spelling in Google Console

---

**বলার মূল কথা:** Google Cloud Console এ redirect URI add না করলে এই error fix হবে না। এটা Google এর security feature।

## Google OAuth "invalid_grant" Error Fix

আপনার Google OAuth এ `invalid_grant` error হচ্ছে। এটি fix করার জন্য:

### 🔧 Google Cloud Console এ যা করতে হবে:

1. **Google Cloud Console** এ যান: https://console.cloud.google.com/
2. **APIs & Services** → **Credentials** এ যান
3. আপনার OAuth 2.0 Client ID এ click করুন
4. **Reset** অথবা **Download JSON** করুন

### 📝 নতুন OAuth Client তৈরি করুন:

1. **Create Credentials** → **OAuth 2.0 Client IDs**
2. **Application type**: Web application
3. **Name**: InsightEdu Course Management
4. **Authorized JavaScript origins**:
   ```
   http://127.0.0.1:8000
   http://localhost:8000
   ```
5. **Authorized redirect URIs**:
   ```
   http://127.0.0.1:8000/google/callback
   http://localhost:8000/google/callback
   ```

### 🔄 .env File Update:

নতুন credentials দিয়ে আপনার `.env` file update করুন:

```env
GOOGLE_CLIENT_ID=your-new-client-id
GOOGLE_CLIENT_SECRET=your-new-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/google/callback
```

### 🚀 Test করার আগে:

1. Browser cache clear করুন
2. Google account থেকে পুরানো app permission revoke করুন:
   - https://myaccount.google.com/permissions এ যান
   - InsightEdu app remove করুন
3. Fresh session এ test করুন

### ⚡ Troubleshooting:

যদি এখনও সমস্যা হয়:

1. **Time Sync Check**: আপনার computer এর time Google server এর সাথে sync আছে কিনা check করুন
2. **Different Browser**: অন্য browser বা incognito mode এ try করুন
3. **Clear Sessions**: `php artisan session:clear` run করুন

এই steps follow করলে Google OAuth সফলভাবে কাজ করবে!

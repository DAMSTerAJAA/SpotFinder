package com.presidentuniversity.madfinal.data.local;

import android.content.Context;
import android.content.SharedPreferences;
import android.util.Log;

import androidx.security.crypto.EncryptedSharedPreferences;
import androidx.security.crypto.MasterKey;

/**
 * Menyimpan token Sanctum dan identitas pengguna secara terenkripsi
 * (EncryptedSharedPreferences). Bila keystore perangkat bermasalah,
 * fallback ke SharedPreferences mode private agar aplikasi tidak crash.
 */
public final class TokenManager {

    private static final String TAG = "TokenManager";
    private static final String FILE = "spotfinder_secure_prefs";
    private static final String KEY_TOKEN = "auth_token";
    private static final String KEY_NAME = "user_name";
    private static final String KEY_EMAIL = "user_email";
    private static final String KEY_USER_ID = "user_id";

    private static TokenManager instance;

    private final SharedPreferences prefs;

    private TokenManager(Context context) {
        this.prefs = open(context);
    }

    public static synchronized TokenManager getInstance() {
        if (instance == null) {
            throw new IllegalStateException("TokenManager belum diinisialisasi");
        }
        return instance;
    }

    public static synchronized void init(Context context) {
        if (instance == null) {
            instance = new TokenManager(context.getApplicationContext());
        }
    }

    private SharedPreferences open(Context context) {
        try {
            MasterKey masterKey = new MasterKey.Builder(context)
                    .setKeyScheme(MasterKey.KeyScheme.AES256_GCM)
                    .build();

            return EncryptedSharedPreferences.create(
                    context,
                    FILE,
                    masterKey,
                    EncryptedSharedPreferences.PrefKeyEncryptionScheme.AES256_SIV,
                    EncryptedSharedPreferences.PrefValueEncryptionScheme.AES256_GCM
            );
        } catch (Exception e) {
            Log.w(TAG, "EncryptedSharedPreferences tidak tersedia, memakai prefs privat", e);
            return context.getSharedPreferences(FILE, Context.MODE_PRIVATE);
        }
    }

    public void saveSession(String token, int userId, String name, String email) {
        prefs.edit()
                .putString(KEY_TOKEN, token)
                .putInt(KEY_USER_ID, userId)
                .putString(KEY_NAME, name)
                .putString(KEY_EMAIL, email)
                .apply();
    }

    public String getToken() {
        return prefs.getString(KEY_TOKEN, null);
    }

    public boolean isLoggedIn() {
        String token = getToken();
        return token != null && !token.isEmpty();
    }

    public String getUserName() {
        return prefs.getString(KEY_NAME, null);
    }

    public String getUserEmail() {
        return prefs.getString(KEY_EMAIL, null);
    }

    public int getUserId() {
        return prefs.getInt(KEY_USER_ID, 0);
    }

    public void clear() {
        prefs.edit().clear().apply();
    }
}

package com.presidentuniversity.madfinal.ui.splash;

import android.content.Intent;
import android.content.pm.PackageManager;
import android.os.Build;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.databinding.ActivitySplashBinding;
import com.presidentuniversity.madfinal.ui.main.MainActivity;

/**
 * Splash singkat sekaligus meminta izin ACCESS_LOCAL_NETWORK bila diperlukan.
 *
 * Android 17 (API 37) memblokir koneksi ke alamat jaringan lokal (RFC1918), termasuk
 * 10.0.2.2 (alias host untuk emulator) dan IP LAN mesin. Tanpa izin ini backend lokal
 * tidak terjangkau dan OkHttp gagal dengan SocketTimeoutException setelah 20 detik.
 */
public class SplashActivity extends AppCompatActivity {

    private static final String PERM_ACCESS_LOCAL_NETWORK = "android.permission.ACCESS_LOCAL_NETWORK";
    private static final int REQ_LOCAL_NETWORK = 1001;
    private static final int MIN_SDK_LOCAL_NETWORK = 37; // Android 17
    private static final long SPLASH_DELAY_MS = 700;

    private final Handler handler = new Handler(Looper.getMainLooper());

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        ActivitySplashBinding binding = ActivitySplashBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        binding.progress.setVisibility(android.view.View.VISIBLE);

        // Splash singkat; login tidak wajib untuk menjelajahi tempat.
        handler.postDelayed(this::continueAfterSplash, SPLASH_DELAY_MS);
    }

    private void continueAfterSplash() {
        if (isFinishing()) {
            return;
        }
        if (needsLocalNetworkPermission()) {
            requestPermissions(new String[]{PERM_ACCESS_LOCAL_NETWORK}, REQ_LOCAL_NETWORK);
            return;
        }
        openMain();
    }

    private boolean needsLocalNetworkPermission() {
        if (Build.VERSION.SDK_INT < MIN_SDK_LOCAL_NETWORK) {
            return false; // di bawah Android 17 akses jaringan lokal ikut izin INTERNET
        }
        return ContextCompat.checkSelfPermission(this, PERM_ACCESS_LOCAL_NETWORK)
                != PackageManager.PERMISSION_GRANTED;
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions,
                                           @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);
        if (requestCode == REQ_LOCAL_NETWORK) {
            // Lanjut apa pun hasilnya. Bila ditolak, backend lokal tidak terjangkau:
            // aplikasi akan menampilkan pesan "Tidak dapat terhubung ke server".
            openMain();
        }
    }

    private void openMain() {
        if (isFinishing()) {
            return;
        }
        TokenManager.getInstance(); // memastikan storage siap
        startActivity(new Intent(this, MainActivity.class));
        finish();
    }

    @Override
    protected void onDestroy() {
        handler.removeCallbacksAndMessages(null);
        super.onDestroy();
    }
}

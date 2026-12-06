package com.presidentuniversity.madfinal;

import android.app.Application;

import com.presidentuniversity.madfinal.data.local.TokenManager;

public class SpotFinderApp extends Application {
    @Override
    public void onCreate() {
        super.onCreate();
        TokenManager.init(this);
    }
}

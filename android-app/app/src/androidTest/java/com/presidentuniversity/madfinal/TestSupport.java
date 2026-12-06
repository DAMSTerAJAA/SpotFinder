package com.presidentuniversity.madfinal;

import android.content.Context;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.ApiResponse;
import com.presidentuniversity.madfinal.data.model.AuthPayload;
import com.presidentuniversity.madfinal.data.model.Review;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

import retrofit2.Response;

/** Helper instrumentation: login lewat API (bukan UI) untuk menyiapkan state test. */
public final class TestSupport {

    public static final String EMAIL = "rani@example.test";
    public static final String PASSWORD = "password123";

    private TestSupport() {
    }

    public static void initTokenManager(Context context) {
        TokenManager.init(context);
        TokenManager.getInstance().clear();
    }

    public static String loginViaApi(String email, String password) throws Exception {
        Map<String, Object> body = new HashMap<>();
        body.put("email", email);
        body.put("password", password);
        body.put("device_name", "android-test");

        Response<ApiResponse<AuthPayload>> response = ApiClient.get().login(body).execute();
        if (!response.isSuccessful() || response.body() == null || response.body().data == null) {
            throw new IllegalStateException("Login API gagal: HTTP " + response.code());
        }

        AuthPayload payload = response.body().data;
        TokenManager.getInstance().saveSession(payload.token, payload.user.id, payload.user.name, payload.user.email);
        return payload.token;
    }

    /** Pastikan pengguna tidak punya review di tempat tersebut agar submit tidak kena 422 duplikat. */
    public static void deleteOwnReviewIfAny(String placeSlug) throws Exception {
        Response<ApiResponse<List<Review>>> response = ApiClient.get().placeReviews(placeSlug, 1).execute();
        if (!response.isSuccessful() || response.body() == null || response.body().data == null) {
            return;
        }
        for (Review review : response.body().data) {
            if (review.isMine) {
                ApiClient.get().deleteReview(review.id).execute();
            }
        }
    }
}

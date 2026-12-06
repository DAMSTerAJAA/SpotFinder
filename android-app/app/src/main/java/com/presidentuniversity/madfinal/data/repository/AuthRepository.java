package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.ApiResponse;
import com.presidentuniversity.madfinal.data.model.AuthPayload;
import com.presidentuniversity.madfinal.data.model.MePayload;

import java.util.HashMap;
import java.util.Map;

import retrofit2.Call;

public class AuthRepository extends BaseRepository {

    private final TokenManager tokenManager;

    public AuthRepository(TokenManager tokenManager) {
        this.tokenManager = tokenManager;
    }

    public void login(String email, String password, ResultCallback<AuthPayload> callback) {
        Map<String, Object> body = new HashMap<>();
        body.put("email", email);
        body.put("password", password);
        body.put("device_name", "android");

        enqueue(ApiClient.get().login(body), callback);
    }

    public void register(String name, String email, String password, String confirmation,
                         ResultCallback<AuthPayload> callback) {
        Map<String, Object> body = new HashMap<>();
        body.put("name", name);
        body.put("email", email);
        body.put("password", password);
        body.put("password_confirmation", confirmation);
        body.put("device_name", "android");

        enqueue(ApiClient.get().register(body), callback);
    }

    public void saveSession(AuthPayload payload) {
        tokenManager.saveSession(
                payload.token,
                payload.user.id,
                payload.user.name,
                payload.user.email
        );
    }

    public void logout(ResultCallback<Object> callback) {
        Call<ApiResponse<Object>> call = ApiClient.get().logout();
        if (callback != null) {
            enqueue(call, callback);
        } else {
            call.enqueue(new ApiCallback<>(new ResultCallback<Object>() {
                @Override
                public void onSuccess(Object data, com.presidentuniversity.madfinal.data.model.Meta meta, String message) {
                }

                @Override
                public void onError(String message, java.util.Map<String, java.util.List<String>> fieldErrors) {
                }
            }));
        }
        tokenManager.clear();
    }

    public void me(ResultCallback<MePayload> callback) {
        enqueue(ApiClient.get().me(), callback);
    }

    public boolean isLoggedIn() {
        return tokenManager.isLoggedIn();
    }

    public TokenManager getTokenManager() {
        return tokenManager;
    }
}

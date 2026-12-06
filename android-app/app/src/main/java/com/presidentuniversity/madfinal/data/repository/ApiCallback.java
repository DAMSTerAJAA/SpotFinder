package com.presidentuniversity.madfinal.data.repository;

import com.google.gson.Gson;
import com.presidentuniversity.madfinal.data.model.ApiResponse;

import java.io.IOException;
import java.util.Collections;
import java.util.List;
import java.util.Map;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

/** Menerjemahkan respons HTTP (termasuk error 4xx/5xx) menjadi callback UI. */
public class ApiCallback<T> implements Callback<ApiResponse<T>> {

    private final ResultCallback<T> delegate;
    private final Gson gson = new Gson();

    public ApiCallback(ResultCallback<T> delegate) {
        this.delegate = delegate;
    }

    @Override
    public void onResponse(Call<ApiResponse<T>> call, Response<ApiResponse<T>> response) {
        ApiResponse<T> body = response.body();

        if (response.isSuccessful() && body != null) {
            delegate.onSuccess(body.data, body.meta, body.message);
            return;
        }

        String message = null;
        Map<String, List<String>> errors = Collections.emptyMap();

        if (response.errorBody() != null) {
            try {
                String raw = response.errorBody().string();
                ApiResponse<Object> parsed = gson.fromJson(raw, ApiResponse.class);
                if (parsed != null) {
                    message = parsed.message;
                    if (parsed.errors != null) {
                        errors = parsed.errors;
                    }
                }
            } catch (IOException | RuntimeException ignored) {
                // Biarkan pesan default dipakai.
            }
        }

        if (message == null || message.isEmpty()) {
            message = "Permintaan gagal (HTTP " + response.code() + ")";
        }

        delegate.onError(message, errors);
    }

    @Override
    public void onFailure(Call<ApiResponse<T>> call, Throwable t) {
        delegate.onError("Tidak dapat terhubung ke server. Pastikan backend berjalan.", Collections.emptyMap());
    }
}

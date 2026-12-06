package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.model.ApiResponse;

import retrofit2.Call;

public abstract class BaseRepository {

    protected <T> void enqueue(Call<ApiResponse<T>> call, ResultCallback<T> callback) {
        call.enqueue(new ApiCallback<>(callback));
    }
}

package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.model.Meta;

import java.util.List;
import java.util.Map;

/** Callback sederhana agar UI tidak pernah menyentuh objek Retrofit langsung. */
public interface ResultCallback<T> {
    void onSuccess(T data, Meta meta, String message);

    void onError(String message, Map<String, List<String>> fieldErrors);
}

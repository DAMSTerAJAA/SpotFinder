package com.presidentuniversity.madfinal.ui.common;

import java.util.Collections;
import java.util.List;
import java.util.Map;

/** Status tampilan yang konsisten untuk loading / empty / error / success. */
public class UiState<T> {

    public enum Status { LOADING, SUCCESS, EMPTY, ERROR }

    public final Status status;
    public final T data;
    public final String message;
    public final Map<String, List<String>> fieldErrors;

    private UiState(Status status, T data, String message, Map<String, List<String>> fieldErrors) {
        this.status = status;
        this.data = data;
        this.message = message;
        this.fieldErrors = fieldErrors;
    }

    public static <T> UiState<T> loading() {
        return new UiState<>(Status.LOADING, null, null, Collections.emptyMap());
    }

    public static <T> UiState<T> success(T data) {
        return new UiState<>(Status.SUCCESS, data, null, Collections.emptyMap());
    }

    public static <T> UiState<T> empty(String message) {
        return new UiState<>(Status.EMPTY, null, message, Collections.emptyMap());
    }

    public static <T> UiState<T> error(String message) {
        return new UiState<>(Status.ERROR, null, message, Collections.emptyMap());
    }

    public static <T> UiState<T> error(String message, Map<String, List<String>> fieldErrors) {
        return new UiState<>(Status.ERROR, null, message, fieldErrors);
    }
}

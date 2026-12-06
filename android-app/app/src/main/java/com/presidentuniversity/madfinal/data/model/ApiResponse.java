package com.presidentuniversity.madfinal.data.model;

import java.util.List;
import java.util.Map;

/** Amplop respons standar API: {success, message, data, meta, errors}. */
public class ApiResponse<T> {
    public boolean success;
    public String message;
    public T data;
    public Meta meta;
    public Map<String, List<String>> errors;

    public String firstError() {
        if (errors == null || errors.isEmpty()) {
            return null;
        }
        for (List<String> values : errors.values()) {
            if (values != null && !values.isEmpty()) {
                return values.get(0);
            }
        }
        return null;
    }
}

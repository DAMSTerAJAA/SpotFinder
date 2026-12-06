package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;

import java.util.HashMap;
import java.util.Map;

public class ReportRepository extends BaseRepository {

    public void report(int reviewId, String reason, String details, ResultCallback<Object> callback) {
        Map<String, Object> body = new HashMap<>();
        body.put("reason", reason);
        body.put("details", details);
        enqueue(ApiClient.get().reportReview(reviewId, body), callback);
    }
}

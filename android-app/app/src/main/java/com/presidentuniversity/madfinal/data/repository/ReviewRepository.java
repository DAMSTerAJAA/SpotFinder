package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.model.ReviewPhoto;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

import okhttp3.MediaType;
import okhttp3.MultipartBody;
import okhttp3.RequestBody;

public class ReviewRepository extends BaseRepository {

    /**
     * @param ratings      map key aspek ("wifi") -> skor 1..5
     * @param photo        null bila review tanpa foto; dikirim sebagai multipart bila ada
     */
    public void create(String placeSlug, Map<String, Integer> ratings, String comment,
                       List<String> pros, List<String> cons, ReviewPhoto photo,
                       String visitTime, Boolean wouldReturn, ResultCallback<Review> callback) {
        if (photo == null) {
            enqueue(ApiClient.get().createReview(placeSlug,
                    payload(ratings, comment, pros, cons, visitTime, wouldReturn)), callback);
            return;
        }
        enqueue(ApiClient.get().createReviewWithPhoto(placeSlug,
                parts(ratings, comment, pros, cons, visitTime, wouldReturn), photoPart(photo)), callback);
    }

    public void update(int reviewId, Map<String, Integer> ratings, String comment,
                       List<String> pros, List<String> cons, ReviewPhoto photo,
                       String visitTime, Boolean wouldReturn, ResultCallback<Review> callback) {
        if (photo == null) {
            enqueue(ApiClient.get().updateReview(reviewId,
                    payload(ratings, comment, pros, cons, visitTime, wouldReturn)), callback);
            return;
        }
        Map<String, RequestBody> parts = parts(ratings, comment, pros, cons, visitTime, wouldReturn);
        parts.put("_method", text("PUT")); // PHP tidak mem-parse multipart pada PUT
        enqueue(ApiClient.get().updateReviewWithPhoto(reviewId, parts, photoPart(photo)), callback);
    }

    public void delete(int reviewId, ResultCallback<Object> callback) {
        enqueue(ApiClient.get().deleteReview(reviewId), callback);
    }

    public void mine(int page, ResultCallback<List<Review>> callback) {
        enqueue(ApiClient.get().myReviews(page), callback);
    }

    private Map<String, Object> payload(Map<String, Integer> ratings, String comment,
                                        List<String> pros, List<String> cons,
                                        String visitTime, Boolean wouldReturn) {
        Map<String, Object> body = new HashMap<>();
        body.put("ratings", ratings);
        body.put("comment", comment);
        body.put("pros", pros == null ? new ArrayList<String>() : pros);
        body.put("cons", cons == null ? new ArrayList<String>() : cons);
        if (visitTime != null && !visitTime.isEmpty()) {
            body.put("visit_time", visitTime);
        }
        if (wouldReturn != null) {
            body.put("would_return", wouldReturn);
        }
        return body;
    }

    /** Nama part mengikuti aturan validasi Laravel: ratings[wifi], pros[0], dst. */
    private Map<String, RequestBody> parts(Map<String, Integer> ratings, String comment,
                                           List<String> pros, List<String> cons,
                                           String visitTime, Boolean wouldReturn) {
        Map<String, RequestBody> map = new LinkedHashMap<>();

        if (visitTime != null && !visitTime.isEmpty()) {
            map.put("visit_time", text(visitTime));
        }
        if (wouldReturn != null) {
            map.put("would_return", text(wouldReturn ? "1" : "0"));
        }

        for (Map.Entry<String, Integer> entry : ratings.entrySet()) {
            map.put("ratings[" + entry.getKey() + "]", text(String.valueOf(entry.getValue())));
        }
        if (comment != null && !comment.isEmpty()) {
            map.put("comment", text(comment));
        }
        if (pros != null) {
            for (int i = 0; i < pros.size(); i++) {
                map.put("pros[" + i + "]", text(pros.get(i)));
            }
        }
        if (cons != null) {
            for (int i = 0; i < cons.size(); i++) {
                map.put("cons[" + i + "]", text(cons.get(i)));
            }
        }
        return map;
    }

    private MultipartBody.Part photoPart(ReviewPhoto photo) {
        MediaType type = MediaType.parse(photo.mimeType);
        RequestBody body = RequestBody.create(type, photo.bytes);
        return MultipartBody.Part.createFormData("photo", photo.fileName, body);
    }

    private static RequestBody text(String value) {
        return RequestBody.create(MediaType.parse("text/plain; charset=utf-8"), value);
    }
}

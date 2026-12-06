package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.model.PlaceDetail;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.data.model.Review;

import java.util.List;

public class PlaceRepository extends BaseRepository {

    public void list(String query, String category, Integer priceMax, String sort,
                     List<String> facilities, int page, ResultCallback<List<PlaceSummary>> callback) {
        enqueue(ApiClient.get().places(query, category, priceMax, sort, facilities, page, 10), callback);
    }

    public void detail(String slug, ResultCallback<PlaceDetail> callback) {
        enqueue(ApiClient.get().place(slug), callback);
    }

    public void reviews(String slug, int page, ResultCallback<List<Review>> callback) {
        enqueue(ApiClient.get().placeReviews(slug, page), callback);
    }
}

package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;

import java.util.List;

public class FavoriteRepository extends BaseRepository {

    public void list(int page, ResultCallback<List<PlaceSummary>> callback) {
        enqueue(ApiClient.get().favorites(page), callback);
    }

    public void add(String slug, ResultCallback<Object> callback) {
        enqueue(ApiClient.get().addFavorite(slug), callback);
    }

    public void remove(String slug, ResultCallback<Object> callback) {
        enqueue(ApiClient.get().removeFavorite(slug), callback);
    }
}

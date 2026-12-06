package com.presidentuniversity.madfinal.data.repository;

import com.presidentuniversity.madfinal.data.api.ApiClient;
import com.presidentuniversity.madfinal.data.model.Category;
import com.presidentuniversity.madfinal.data.model.FacilityItem;
import com.presidentuniversity.madfinal.data.model.RatingAspectMeta;

import java.util.List;

public class MetaRepository extends BaseRepository {

    public void categories(ResultCallback<List<Category>> callback) {
        enqueue(ApiClient.get().categories(), callback);
    }

    public void facilities(ResultCallback<List<FacilityItem>> callback) {
        enqueue(ApiClient.get().facilities(), callback);
    }

    public void aspects(ResultCallback<List<RatingAspectMeta>> callback) {
        enqueue(ApiClient.get().ratingAspects(), callback);
    }
}

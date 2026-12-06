package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.PlaceDetail;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.repository.FavoriteRepository;
import com.presidentuniversity.madfinal.data.repository.PlaceRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;

import java.util.List;
import java.util.Map;

public class PlaceDetailViewModel extends AndroidViewModel {

    private final PlaceRepository placeRepository = new PlaceRepository();
    private final FavoriteRepository favoriteRepository = new FavoriteRepository();

    private final MutableLiveData<PlaceDetail> place = new MutableLiveData<>();
    private final MutableLiveData<List<Review>> reviews = new MutableLiveData<>();
    private final MutableLiveData<Boolean> loading = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<String> message = new MutableLiveData<>();

    private String slug;

    public PlaceDetailViewModel(@NonNull Application application) {
        super(application);
    }

    public LiveData<PlaceDetail> getPlace() {
        return place;
    }

    public LiveData<List<Review>> getReviews() {
        return reviews;
    }

    public LiveData<Boolean> getLoading() {
        return loading;
    }

    public LiveData<String> getError() {
        return error;
    }

    public LiveData<String> getMessage() {
        return message;
    }

    public void load(String slug) {
        this.slug = slug;
        loading.setValue(true);
        error.setValue(null);

        placeRepository.detail(slug, new ResultCallback<PlaceDetail>() {
            @Override
            public void onSuccess(PlaceDetail data, Meta meta, String m) {
                place.setValue(data);
                loading.setValue(false);
            }

            @Override
            public void onError(String m, Map<String, List<String>> fieldErrors) {
                loading.setValue(false);
                error.setValue(m);
            }
        });

        placeRepository.reviews(slug, 1, new ResultCallback<List<Review>>() {
            @Override
            public void onSuccess(List<Review> data, Meta meta, String m) {
                reviews.setValue(data);
            }

            @Override
            public void onError(String m, Map<String, List<String>> fieldErrors) {
                // Daftar review gagal dimuat tidak menghalangi detail tempat.
            }
        });
    }

    public void toggleFavorite() {
        PlaceDetail current = place.getValue();
        if (current == null || slug == null) {
            return;
        }

        ResultCallback<Object> callback = new ResultCallback<Object>() {
            @Override
            public void onSuccess(Object data, Meta meta, String m) {
                current.isFavorite = !current.isFavorite;
                place.setValue(current);
                message.setValue(m);
            }

            @Override
            public void onError(String m, Map<String, List<String>> fieldErrors) {
                message.setValue(m);
            }
        };

        if (current.isFavorite) {
            favoriteRepository.remove(slug, callback);
        } else {
            favoriteRepository.add(slug, callback);
        }
    }
}

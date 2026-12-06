package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.data.repository.FavoriteRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;

import java.util.List;
import java.util.Map;

public class FavoritesViewModel extends AndroidViewModel {

    private final FavoriteRepository repository = new FavoriteRepository();

    private final MutableLiveData<List<PlaceSummary>> places = new MutableLiveData<>();
    private final MutableLiveData<Boolean> loading = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<Boolean> empty = new MutableLiveData<>(false);

    public FavoritesViewModel(@NonNull Application application) {
        super(application);
    }

    public LiveData<List<PlaceSummary>> getPlaces() {
        return places;
    }

    public LiveData<Boolean> getLoading() {
        return loading;
    }

    public LiveData<String> getError() {
        return error;
    }

    public LiveData<Boolean> getEmpty() {
        return empty;
    }

    public void load() {
        loading.setValue(true);
        error.setValue(null);

        repository.list(1, new ResultCallback<List<PlaceSummary>>() {
            @Override
            public void onSuccess(List<PlaceSummary> data, Meta meta, String message) {
                loading.setValue(false);
                places.setValue(data);
                empty.setValue(data == null || data.isEmpty());
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                loading.setValue(false);
                error.setValue(message);
            }
        });
    }
}

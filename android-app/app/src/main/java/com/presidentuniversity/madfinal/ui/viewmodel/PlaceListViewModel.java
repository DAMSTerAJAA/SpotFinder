package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.data.repository.PlaceRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;

import java.util.ArrayList;
import java.util.List;
import java.util.Map;

public class PlaceListViewModel extends AndroidViewModel {

    private final PlaceRepository repository = new PlaceRepository();
    private final MutableLiveData<List<PlaceSummary>> places = new MutableLiveData<>(new ArrayList<>());
    private final MutableLiveData<Boolean> loading = new MutableLiveData<>(false);
    private final MutableLiveData<Boolean> loadingMore = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<Boolean> empty = new MutableLiveData<>(false);

    private int page = 1;
    private boolean lastPage = true;
    private String query;
    private String category;
    private String sort;
    private Integer priceMax;
    private List<String> facilities = new ArrayList<>();

    public PlaceListViewModel(@NonNull Application application) {
        super(application);
    }

    public LiveData<List<PlaceSummary>> getPlaces() {
        return places;
    }

    public LiveData<Boolean> getLoading() {
        return loading;
    }

    public LiveData<Boolean> getLoadingMore() {
        return loadingMore;
    }

    public LiveData<String> getError() {
        return error;
    }

    public LiveData<Boolean> getEmpty() {
        return empty;
    }

    public void setFilters(String query, String category, Integer priceMax, String sort, List<String> facilities) {
        this.query = query;
        this.category = category;
        this.priceMax = priceMax;
        this.sort = sort;
        this.facilities = facilities == null ? new ArrayList<>() : new ArrayList<>(facilities);
        refresh();
    }

    public void refresh() {
        page = 1;
        lastPage = true;
        loading.setValue(true);
        error.setValue(null);
        empty.setValue(false);

        repository.list(query, category, priceMax, sort, facilities, page, new ResultCallback<List<PlaceSummary>>() {
            @Override
            public void onSuccess(List<PlaceSummary> data, Meta meta, String message) {
                loading.setValue(false);
                places.setValue(data == null ? new ArrayList<>() : data);
                lastPage = meta == null || meta.lastPage <= page;
                empty.setValue(data == null || data.isEmpty());
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                loading.setValue(false);
                if ("Silakan login terlebih dahulu.".equals(message)) {
                    TokenManager.getInstance().clear();
                }
                error.setValue(message);
            }
        });
    }

    public void loadMore() {
        if (lastPage || Boolean.TRUE.equals(loadingMore.getValue()) || Boolean.TRUE.equals(loading.getValue())) {
            return;
        }

        int nextPage = page + 1;
        loadingMore.setValue(true);

        repository.list(query, category, priceMax, sort, facilities, nextPage, new ResultCallback<List<PlaceSummary>>() {
            @Override
            public void onSuccess(List<PlaceSummary> data, Meta meta, String message) {
                loadingMore.setValue(false);
                if (data == null || data.isEmpty()) {
                    lastPage = true;
                    return;
                }
                List<PlaceSummary> current = places.getValue();
                if (current == null) {
                    current = new ArrayList<>();
                }
                current.addAll(data);
                page = nextPage;
                lastPage = meta == null || meta.lastPage <= nextPage;
                places.setValue(current);
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                loadingMore.setValue(false);
            }
        });
    }

    public boolean hasMore() {
        return !lastPage;
    }
}

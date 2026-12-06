package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;
import com.presidentuniversity.madfinal.data.repository.ReviewRepository;

import java.util.List;
import java.util.Map;

public class MyReviewsViewModel extends AndroidViewModel {

    private final ReviewRepository repository = new ReviewRepository();

    private final MutableLiveData<List<Review>> reviews = new MutableLiveData<>();
    private final MutableLiveData<Boolean> loading = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<String> message = new MutableLiveData<>();

    public MyReviewsViewModel(@NonNull Application application) {
        super(application);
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

    public void load() {
        loading.setValue(true);
        error.setValue(null);

        repository.mine(1, new ResultCallback<List<Review>>() {
            @Override
            public void onSuccess(List<Review> data, Meta meta, String m) {
                loading.setValue(false);
                reviews.setValue(data);
            }

            @Override
            public void onError(String m, Map<String, List<String>> fieldErrors) {
                loading.setValue(false);
                error.setValue(m);
            }
        });
    }

    public void delete(int reviewId) {
        repository.delete(reviewId, new ResultCallback<Object>() {
            @Override
            public void onSuccess(Object data, Meta meta, String m) {
                message.setValue(m);
                load();
            }

            @Override
            public void onError(String m, Map<String, List<String>> fieldErrors) {
                message.setValue(m);
            }
        });
    }
}

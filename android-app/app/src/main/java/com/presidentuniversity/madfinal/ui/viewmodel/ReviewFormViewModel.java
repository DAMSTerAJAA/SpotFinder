package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.RatingAspectMeta;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.model.ReviewPhoto;
import com.presidentuniversity.madfinal.data.repository.MetaRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;
import com.presidentuniversity.madfinal.data.repository.ReviewRepository;

import java.util.List;
import java.util.Map;

public class ReviewFormViewModel extends AndroidViewModel {

    private final MetaRepository metaRepository = new MetaRepository();
    private final ReviewRepository reviewRepository = new ReviewRepository();

    private final MutableLiveData<List<RatingAspectMeta>> aspects = new MutableLiveData<>();
    private final MutableLiveData<Boolean> submitting = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<Review> submitted = new MutableLiveData<>();

    public ReviewFormViewModel(@NonNull Application application) {
        super(application);
    }

    public LiveData<List<RatingAspectMeta>> getAspects() {
        return aspects;
    }

    public LiveData<Boolean> getSubmitting() {
        return submitting;
    }

    public LiveData<String> getError() {
        return error;
    }

    public LiveData<Review> getSubmitted() {
        return submitted;
    }

    public void loadAspects() {
        if (aspects.getValue() != null && !aspects.getValue().isEmpty()) {
            return;
        }

        metaRepository.aspects(new ResultCallback<List<RatingAspectMeta>>() {
            @Override
            public void onSuccess(List<RatingAspectMeta> data, Meta meta, String message) {
                aspects.setValue(data);
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                error.setValue(message);
            }
        });
    }

    public void submit(int reviewId, String placeSlug, Map<String, Integer> ratings,
                       String comment, List<String> pros, List<String> cons, ReviewPhoto photo,
                       String visitTime, Boolean wouldReturn) {
        submitting.setValue(true);
        error.setValue(null);

        ResultCallback<Review> callback = new ResultCallback<Review>() {
            @Override
            public void onSuccess(Review data, Meta meta, String message) {
                submitting.setValue(false);
                submitted.setValue(data);
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                submitting.setValue(false);
                error.setValue(message);
            }
        };

        if (reviewId > 0) {
            reviewRepository.update(reviewId, ratings, comment, pros, cons, photo, visitTime, wouldReturn, callback);
        } else {
            reviewRepository.create(placeSlug, ratings, comment, pros, cons, photo, visitTime, wouldReturn, callback);
        }
    }
}

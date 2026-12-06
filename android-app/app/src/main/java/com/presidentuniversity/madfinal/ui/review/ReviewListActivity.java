package com.presidentuniversity.madfinal.ui.review;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.LinearLayoutManager;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.repository.PlaceRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;
import com.presidentuniversity.madfinal.databinding.ActivityReviewListBinding;
import com.presidentuniversity.madfinal.ui.adapter.ReviewAdapter;
import com.presidentuniversity.madfinal.ui.auth.LoginActivity;
import com.presidentuniversity.madfinal.ui.common.ReportDialog;

import java.util.ArrayList;
import java.util.List;
import java.util.Map;

public class ReviewListActivity extends AppCompatActivity {

    public static final String EXTRA_SLUG = "slug";
    public static final String EXTRA_PLACE_NAME = "place_name";

    private ActivityReviewListBinding binding;
    private ReviewAdapter adapter;
    private String slug;
    private String placeName;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityReviewListBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        slug = getIntent().getStringExtra(EXTRA_SLUG);
        placeName = getIntent().getStringExtra(EXTRA_PLACE_NAME);

        binding.toolbar.setTitle(placeName != null ? "Review · " + placeName : "Review");
        binding.toolbar.setNavigationOnClickListener(v -> finish());

        adapter = new ReviewAdapter(new ReviewAdapter.Listener() {
            @Override
            public void onEdit(Review review) {
                openForm(review);
            }

            @Override
            public void onDelete(Review review) {
                delete(review.id);
            }

            @Override
            public void onReport(Review review) {
                if (!TokenManager.getInstance().isLoggedIn()) {
                    startActivity(new Intent(ReviewListActivity.this, LoginActivity.class));
                    return;
                }
                ReportDialog.show(ReviewListActivity.this, review);
            }
        }, false);

        binding.recyclerReviews.setLayoutManager(new LinearLayoutManager(this));
        binding.recyclerReviews.setAdapter(adapter);

        binding.buttonRetry.setOnClickListener(v -> load());

        load();
    }

    private void load() {
        binding.progress.setVisibility(View.VISIBLE);
        binding.errorView.setVisibility(View.GONE);
        binding.textEmpty.setVisibility(View.GONE);

        new PlaceRepository().reviews(slug, 1, new ResultCallback<List<Review>>() {
            @Override
            public void onSuccess(List<Review> data, Meta meta, String message) {
                binding.progress.setVisibility(View.GONE);
                adapter.setItems(data);
                binding.textEmpty.setVisibility(data == null || data.isEmpty() ? View.VISIBLE : View.GONE);
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                binding.progress.setVisibility(View.GONE);
                binding.textError.setText(message);
                binding.errorView.setVisibility(View.VISIBLE);
            }
        });
    }

    private void openForm(Review review) {
        Intent intent = new Intent(this, ReviewFormActivity.class);
        intent.putExtra(ReviewFormActivity.EXTRA_PLACE_SLUG, slug);
        intent.putExtra(ReviewFormActivity.EXTRA_PLACE_NAME, placeName);
        if (review != null) {
            intent.putExtra(ReviewFormActivity.EXTRA_REVIEW_ID, review.id);
            intent.putExtra(ReviewFormActivity.EXTRA_COMMENT, review.comment);
            intent.putStringArrayListExtra(ReviewFormActivity.EXTRA_PROS, new ArrayList<>(review.pros == null ? new ArrayList<>() : review.pros));
            intent.putStringArrayListExtra(ReviewFormActivity.EXTRA_CONS, new ArrayList<>(review.cons == null ? new ArrayList<>() : review.cons));
            java.util.HashMap<String, Integer> scores = new java.util.HashMap<>();
            if (review.ratings != null) {
                for (com.presidentuniversity.madfinal.data.model.ReviewRating rating : review.ratings) {
                    scores.put(rating.key, rating.score);
                }
            }
            intent.putExtra(ReviewFormActivity.EXTRA_RATINGS, scores);
        }
        startActivity(intent);
    }

    private void delete(int reviewId) {
        new com.presidentuniversity.madfinal.data.repository.ReviewRepository().delete(reviewId,
                new ResultCallback<Object>() {
                    @Override
                    public void onSuccess(Object data, Meta meta, String message) {
                        android.widget.Toast.makeText(ReviewListActivity.this, message, android.widget.Toast.LENGTH_SHORT).show();
                        load();
                    }

                    @Override
                    public void onError(String message, Map<String, List<String>> fieldErrors) {
                        android.widget.Toast.makeText(ReviewListActivity.this, message, android.widget.Toast.LENGTH_LONG).show();
                    }
                });
    }

    @Override
    protected void onResume() {
        super.onResume();
        load();
    }
}

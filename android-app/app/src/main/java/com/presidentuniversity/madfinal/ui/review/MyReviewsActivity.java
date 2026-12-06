package com.presidentuniversity.madfinal.ui.review;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;

import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.databinding.ActivityMyReviewsBinding;
import com.presidentuniversity.madfinal.ui.adapter.ReviewAdapter;
import com.presidentuniversity.madfinal.ui.viewmodel.MyReviewsViewModel;

import java.util.ArrayList;

public class MyReviewsActivity extends AppCompatActivity {

    private ActivityMyReviewsBinding binding;
    private MyReviewsViewModel viewModel;
    private ReviewAdapter adapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityMyReviewsBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        binding.toolbar.setNavigationOnClickListener(v -> finish());

        viewModel = new ViewModelProvider(this).get(MyReviewsViewModel.class);

        adapter = new ReviewAdapter(new ReviewAdapter.Listener() {
            @Override
            public void onEdit(Review review) {
                Intent intent = new Intent(MyReviewsActivity.this, ReviewFormActivity.class);
                intent.putExtra(ReviewFormActivity.EXTRA_PLACE_SLUG, slugOf(review));
                intent.putExtra(ReviewFormActivity.EXTRA_PLACE_NAME, review.placeName);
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
                startActivity(intent);
            }

            @Override
            public void onDelete(Review review) {
                viewModel.delete(review.id);
            }

            @Override
            public void onReport(Review review) {
                // Review milik sendiri tidak perlu dilaporkan.
            }
        }, true);

        binding.recyclerReviews.setLayoutManager(new LinearLayoutManager(this));
        binding.recyclerReviews.setAdapter(adapter);

        viewModel.getLoading().observe(this, loading ->
                binding.progress.setVisibility(Boolean.TRUE.equals(loading) ? View.VISIBLE : View.GONE));

        viewModel.getReviews().observe(this, reviews -> {
            adapter.setItems(reviews);
            binding.textEmpty.setVisibility(reviews == null || reviews.isEmpty() ? View.VISIBLE : View.GONE);
        });

        viewModel.getError().observe(this, message -> {
            if (message == null) {
                binding.errorView.setVisibility(View.GONE);
                return;
            }
            binding.textError.setText(message);
            binding.errorView.setVisibility(View.VISIBLE);
        });

        viewModel.getMessage().observe(this, message -> {
            if (message != null) {
                android.widget.Toast.makeText(this, message, android.widget.Toast.LENGTH_SHORT).show();
            }
        });

        viewModel.load();
    }

    private String slugOf(Review review) {
        // place_name tersedia; slug diambil dari endpoint detail tidak diperlukan karena
        // update review memakai id review, bukan slug tempat.
        return "";
    }

    @Override
    protected void onResume() {
        super.onResume();
        viewModel.load();
    }
}

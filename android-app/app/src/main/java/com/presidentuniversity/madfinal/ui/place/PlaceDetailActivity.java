package com.presidentuniversity.madfinal.ui.place;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;

import com.google.android.material.chip.Chip;
import com.google.android.material.dialog.MaterialAlertDialogBuilder;
import com.presidentuniversity.madfinal.R;
import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.AspectScore;
import com.presidentuniversity.madfinal.data.model.FacilityItem;
import com.presidentuniversity.madfinal.data.model.PlaceDetail;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.databinding.ActivityPlaceDetailBinding;
import com.presidentuniversity.madfinal.databinding.ItemAspectBinding;
import com.presidentuniversity.madfinal.ui.adapter.ReviewAdapter;
import com.presidentuniversity.madfinal.ui.auth.LoginActivity;
import com.presidentuniversity.madfinal.ui.common.ReportDialog;
import com.presidentuniversity.madfinal.ui.review.ReviewFormActivity;
import com.presidentuniversity.madfinal.ui.review.ReviewListActivity;
import com.presidentuniversity.madfinal.ui.viewmodel.PlaceDetailViewModel;
import com.presidentuniversity.madfinal.util.Formatter;

import java.util.ArrayList;
import java.util.List;

public class PlaceDetailActivity extends AppCompatActivity {

    public static final String EXTRA_SLUG = "extra_slug";

    private static final int REQUEST_LOGIN = 51;

    private ActivityPlaceDetailBinding binding;
    private PlaceDetailViewModel viewModel;
    private ReviewAdapter reviewAdapter;

    private PlaceDetail place;
    private List<Review> reviews = new ArrayList<>();

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityPlaceDetailBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        binding.toolbar.setNavigationOnClickListener(v -> finish());

        reviewAdapter = new ReviewAdapter(new ReviewAdapter.Listener() {
            @Override
            public void onEdit(Review review) {
                openReviewForm(review);
            }

            @Override
            public void onDelete(Review review) {
                confirmDelete(review);
            }

            @Override
            public void onReport(Review review) {
                ReportDialog.show(PlaceDetailActivity.this, review);
            }
        }, false);

        viewModel = new ViewModelProvider(this).get(PlaceDetailViewModel.class);

        String slug = getIntent().getStringExtra(EXTRA_SLUG);
        if (slug == null) {
            finish();
            return;
        }

        binding.buttonRetry.setOnClickListener(v -> viewModel.load(slug));
        binding.linkAllReviews.setOnClickListener(v -> openReviewList());
        binding.buttonWriteReview.setOnClickListener(v -> startWriteReview());
        binding.buttonReport.setOnClickListener(v -> reportFirstReview());
        binding.buttonFavorite.setOnClickListener(v -> toggleFavorite());

        observe();
        viewModel.load(slug);
    }

    private void observe() {
        viewModel.getLoading().observe(this, loading -> {
            binding.progress.setVisibility(Boolean.TRUE.equals(loading) ? View.VISIBLE : View.GONE);
            if (Boolean.TRUE.equals(loading)) {
                binding.errorView.setVisibility(View.GONE);
            }
        });

        viewModel.getError().observe(this, message -> {
            if (message == null) {
                binding.errorView.setVisibility(View.GONE);
                return;
            }
            binding.textError.setText(message);
            binding.errorView.setVisibility(View.VISIBLE);
            binding.scrollContent.setVisibility(View.GONE);
        });

        viewModel.getPlace().observe(this, data -> {
            if (data == null) {
                return;
            }
            place = data;
            binding.scrollContent.setVisibility(View.VISIBLE);
            render(data);
        });

        viewModel.getReviews().observe(this, data -> {
            reviews = data == null ? new ArrayList<>() : data;
            reviewAdapter.setItems(reviews.subList(0, Math.min(3, reviews.size())));
            updateWriteButton();
        });

        viewModel.getMessage().observe(this, message -> {
            if (message != null) {
                android.widget.Toast.makeText(this, message, android.widget.Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void render(PlaceDetail data) {
        binding.textName.setText(data.name);
        binding.textCategoryArea.setText((data.category != null ? data.category.name : "Tanpa kategori")
                + (data.area != null ? " · " + data.area : ""));
        binding.textRating.setText(Formatter.rating(data.ratingAverage, data.reviewsCount));

        String price = Formatter.priceRange(data.priceMin, data.priceMax);
        binding.textPrice.setText(price != null ? price : getString(R.string.price_unknown));
        binding.textAddress.setText(data.address);
        binding.textDescription.setText(data.description != null ? data.description : "");

        renderFacilities(data.facilities);
        renderAspects(data.aspectScores);
        renderSummary(data);
        renderFavorite(data.isFavorite);

        binding.containerReviews.removeAllViews();
        androidx.recyclerview.widget.RecyclerView preview = new androidx.recyclerview.widget.RecyclerView(this);
        preview.setLayoutManager(new LinearLayoutManager(this));
        preview.setAdapter(reviewAdapter);
        preview.setNestedScrollingEnabled(false);
        binding.containerReviews.addView(preview);

        updateWriteButton();
    }

    private void renderFacilities(List<FacilityItem> facilities) {
        binding.chipGroupFacilities.removeAllViews();
        if (facilities == null || facilities.isEmpty()) {
            addChip("Belum ada data fasilitas", false);
            return;
        }

        for (FacilityItem facility : facilities) {
            String label = facility.name;
            boolean known = true;
            if (facility.isUnknown()) {
                label = label + " (belum diketahui)";
                known = false;
            } else if (!facility.isAvailable()) {
                label = label + " (tidak tersedia)";
                known = false;
            }
            addChip(label, known);
        }
    }

    private void addChip(String label, boolean active) {
        Chip chip = new Chip(this);
        chip.setText(label);
        chip.setCheckable(false);
        chip.setClickable(false);
        chip.setAlpha(active ? 1f : 0.65f);
        binding.chipGroupFacilities.addView(chip);
    }

    private void renderAspects(List<AspectScore> aspects) {
        binding.containerAspects.removeAllViews();
        if (aspects == null || aspects.isEmpty()) {
            return;
        }

        for (AspectScore aspect : aspects) {
            ItemAspectBinding row = ItemAspectBinding.inflate(LayoutInflater.from(this),
                    binding.containerAspects, false);
            row.textAspectName.setText(aspect.name);

            if (aspect.hasScore()) {
                row.textAspectScore.setText(String.format(java.util.Locale.US, "%.1f / 5", aspect.score));
                row.barAspect.setProgress(Math.round(aspect.score.floatValue()));
            } else {
                row.textAspectScore.setText(getString(R.string.rating_unavailable));
                row.barAspect.setProgress(0);
                row.barAspect.setAlpha(0.35f);
            }

            binding.containerAspects.addView(row.getRoot());
        }
    }

    private void renderSummary(PlaceDetail data) {
        List<String> pros = data.summary == null || data.summary.pros == null ? new ArrayList<>() : data.summary.pros;
        List<String> cons = data.summary == null || data.summary.cons == null ? new ArrayList<>() : data.summary.cons;

        binding.textPros.setText(pros.isEmpty() ? "Belum ada kelebihan yang dilaporkan." : "+ " + String.join("\n+ ", pros));
        binding.textCons.setText(cons.isEmpty() ? "Belum ada kekurangan yang dilaporkan." : "− " + String.join("\n− ", cons));
    }

    private void renderFavorite(boolean favorite) {
        binding.buttonFavorite.setText(favorite ? "Tersimpan di favorit" : getString(R.string.favorite));
        binding.buttonFavorite.setEnabled(true);
    }

    private void toggleFavorite() {
        if (!TokenManager.getInstance().isLoggedIn()) {
            startActivityForResult(new Intent(this, LoginActivity.class), REQUEST_LOGIN);
            return;
        }
        viewModel.toggleFavorite();
    }

    private Review ownReview() {
        for (Review review : reviews) {
            if (review.isMine) {
                return review;
            }
        }
        return null;
    }

    private void updateWriteButton() {
        binding.buttonWriteReview.setText(ownReview() != null ? getString(R.string.edit_review) : getString(R.string.write_review));
    }

    private void startWriteReview() {
        if (!TokenManager.getInstance().isLoggedIn()) {
            startActivityForResult(new Intent(this, LoginActivity.class), REQUEST_LOGIN);
            return;
        }

        Review mine = ownReview();
        if (mine != null) {
            openReviewForm(mine);
        } else {
            openReviewForm(null);
        }
    }

    private void openReviewForm(Review review) {
        if (place == null) {
            return;
        }
        Intent intent = new Intent(this, ReviewFormActivity.class);
        intent.putExtra(ReviewFormActivity.EXTRA_PLACE_SLUG, place.slug);
        intent.putExtra(ReviewFormActivity.EXTRA_PLACE_NAME, place.name);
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
            intent.putExtra(ReviewFormActivity.EXTRA_PHOTO_URL, review.photoUrl);
            intent.putExtra(ReviewFormActivity.EXTRA_VISIT_TIME, review.visitTime);
            intent.putExtra(ReviewFormActivity.EXTRA_WOULD_RETURN, Boolean.TRUE.equals(review.wouldReturn));
        }
        startActivityForResult(intent, 52);
    }

    private void confirmDelete(Review review) {
        new MaterialAlertDialogBuilder(this)
                .setTitle("Hapus review?")
                .setMessage("Review yang dihapus tidak lagi dihitung dalam rating tempat.")
                .setNegativeButton("Batal", null)
                .setPositiveButton("Hapus", (dialog, which) -> deleteReview(review.id))
                .show();
    }

    private void deleteReview(int reviewId) {
        new com.presidentuniversity.madfinal.data.repository.ReviewRepository().delete(reviewId,
                new com.presidentuniversity.madfinal.data.repository.ResultCallback<Object>() {
                    @Override
                    public void onSuccess(Object data, com.presidentuniversity.madfinal.data.model.Meta meta, String message) {
                        android.widget.Toast.makeText(PlaceDetailActivity.this, message, android.widget.Toast.LENGTH_SHORT).show();
                        viewModel.load(place.slug);
                    }

                    @Override
                    public void onError(String message, java.util.Map<String, java.util.List<String>> fieldErrors) {
                        android.widget.Toast.makeText(PlaceDetailActivity.this, message, android.widget.Toast.LENGTH_LONG).show();
                    }
                });
    }

    private void reportFirstReview() {
        if (reviews.isEmpty()) {
            android.widget.Toast.makeText(this, "Belum ada review untuk dilaporkan.", android.widget.Toast.LENGTH_SHORT).show();
            return;
        }
        if (!TokenManager.getInstance().isLoggedIn()) {
            startActivityForResult(new Intent(this, LoginActivity.class), REQUEST_LOGIN);
            return;
        }
        ReportDialog.show(this, reviews.get(0));
    }

    private void openReviewList() {
        if (place == null) {
            return;
        }
        Intent intent = new Intent(this, ReviewListActivity.class);
        intent.putExtra(ReviewListActivity.EXTRA_SLUG, place.slug);
        intent.putExtra(ReviewListActivity.EXTRA_PLACE_NAME, place.name);
        startActivity(intent);
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if ((requestCode == REQUEST_LOGIN || requestCode == 52) && place != null) {
            viewModel.load(place.slug);
        }
    }
}

package com.presidentuniversity.madfinal.ui.adapter;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.model.ReviewRating;
import com.presidentuniversity.madfinal.databinding.ItemReviewBinding;
import com.presidentuniversity.madfinal.util.Formatter;
import com.presidentuniversity.madfinal.util.ImageLoader;

import java.util.ArrayList;
import java.util.List;

public class ReviewAdapter extends RecyclerView.Adapter<ReviewAdapter.ReviewViewHolder> {

    public interface Listener {
        void onEdit(Review review);

        void onDelete(Review review);

        void onReport(Review review);
    }

    private final List<Review> items = new ArrayList<>();
    private final Listener listener;
    private final boolean showPlaceName;

    public ReviewAdapter(Listener listener, boolean showPlaceName) {
        this.listener = listener;
        this.showPlaceName = showPlaceName;
    }

    public void setItems(List<Review> reviews) {
        items.clear();
        if (reviews != null) {
            items.addAll(reviews);
        }
        notifyDataSetChanged();
    }

    @NonNull
    @Override
    public ReviewViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemReviewBinding binding = ItemReviewBinding.inflate(
                LayoutInflater.from(parent.getContext()), parent, false);
        return new ReviewViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(@NonNull ReviewViewHolder holder, int position) {
        holder.bind(items.get(position), listener, showPlaceName);
    }

    @Override
    public int getItemCount() {
        return items.size();
    }

    static class ReviewViewHolder extends RecyclerView.ViewHolder {

        private final ItemReviewBinding binding;

        ReviewViewHolder(ItemReviewBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        void bind(Review review, Listener listener, boolean showPlaceName) {
            binding.textUser.setText(review.user != null ? review.user.name : "Pengguna");

            String date = Formatter.shortDate(review.createdAt);
            if (review.updatedAt != null && review.createdAt != null && !review.updatedAt.equals(review.createdAt)) {
                date = date + " · diperbarui";
            }
            binding.textDate.setText(date);

            binding.textRating.setText(review.ratingAverage != null
                    ? String.format(java.util.Locale.US, "★ %.2f", review.ratingAverage)
                    : "—");

            binding.textComment.setText(review.comment != null && !review.comment.isEmpty()
                    ? review.comment : "Tanpa komentar.");

            if (review.photoUrl != null && !review.photoUrl.isEmpty()) {
                binding.imagePhoto.setVisibility(View.VISIBLE);
                ImageLoader.load(binding.imagePhoto, review.photoUrl);
            } else {
                binding.imagePhoto.setVisibility(View.GONE);
                binding.imagePhoto.setTag(null);
                binding.imagePhoto.setImageDrawable(null);
            }

            binding.textAspects.setText(summaryWithVisit(review));

            boolean hasPros = review.pros != null && !review.pros.isEmpty();
            binding.textPros.setVisibility(hasPros ? View.VISIBLE : View.GONE);
            if (hasPros) {
                binding.textPros.setText("+ " + String.join("\n+ ", review.pros));
            }

            boolean hasCons = review.cons != null && !review.cons.isEmpty();
            binding.textCons.setVisibility(hasCons ? View.VISIBLE : View.GONE);
            if (hasCons) {
                binding.textCons.setText("− " + String.join("\n− ", review.cons));
            }

            binding.textPlaceName.setVisibility(showPlaceName ? View.VISIBLE : View.GONE);
            if (showPlaceName) {
                binding.textPlaceName.setText(review.placeName);
            }

            boolean mine = review.isMine;
            binding.actionRow.setVisibility(mine ? View.VISIBLE : View.GONE);
            binding.buttonEdit.setOnClickListener(v -> listener.onEdit(review));
            binding.buttonDelete.setOnClickListener(v -> listener.onDelete(review));

            binding.getRoot().setOnLongClickListener(v -> {
                if (!mine) {
                    listener.onReport(review);
                }
                return true;
            });
        }

        private String summaryWithVisit(Review review) {
            StringBuilder text = new StringBuilder(aspectSummary(review.ratings));

            if (review.visitTime != null && !review.visitTime.isEmpty()) {
                if (text.length() > 0) {
                    text.append(" · ");
                }
                text.append("Kunjungan ").append(review.visitTime);
            }
            if (Boolean.TRUE.equals(review.wouldReturn)) {
                if (text.length() > 0) {
                    text.append(" · ");
                }
                text.append("akan datang lagi");
            }
            return text.toString();
        }

        private String aspectSummary(List<ReviewRating> ratings) {
            if (ratings == null || ratings.isEmpty()) {
                return "";
            }
            StringBuilder builder = new StringBuilder();
            for (int i = 0; i < ratings.size(); i++) {
                ReviewRating rating = ratings.get(i);
                if (i > 0) {
                    builder.append(" · ");
                }
                builder.append(rating.name).append(' ').append(rating.score);
            }
            return builder.toString();
        }
    }
}

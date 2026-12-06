package com.presidentuniversity.madfinal.ui.adapter;

import android.view.LayoutInflater;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.presidentuniversity.madfinal.data.model.FacilityItem;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.databinding.ItemPlaceBinding;
import com.presidentuniversity.madfinal.util.Formatter;

import java.util.ArrayList;
import java.util.List;

public class PlaceAdapter extends RecyclerView.Adapter<PlaceAdapter.PlaceViewHolder> {

    public interface OnPlaceClick {
        void onClick(PlaceSummary place);
    }

    private final List<PlaceSummary> items = new ArrayList<>();
    private final OnPlaceClick listener;

    public PlaceAdapter(OnPlaceClick listener) {
        this.listener = listener;
    }

    public void setItems(List<PlaceSummary> places) {
        items.clear();
        if (places != null) {
            items.addAll(places);
        }
        notifyDataSetChanged();
    }

    @NonNull
    @Override
    public PlaceViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemPlaceBinding binding = ItemPlaceBinding.inflate(
                LayoutInflater.from(parent.getContext()), parent, false);
        return new PlaceViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(@NonNull PlaceViewHolder holder, int position) {
        holder.bind(items.get(position), listener);
    }

    @Override
    public int getItemCount() {
        return items.size();
    }

    static class PlaceViewHolder extends RecyclerView.ViewHolder {

        private final ItemPlaceBinding binding;

        PlaceViewHolder(ItemPlaceBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        void bind(PlaceSummary place, OnPlaceClick listener) {
            binding.textName.setText(place.name);
            binding.textCategory.setText(place.category != null ? place.category.name : "Tanpa kategori");
            binding.textRating.setText(Formatter.rating(place.ratingAverage, place.reviewsCount));

            String price = Formatter.priceRange(place.priceMin, place.priceMax);
            binding.textPrice.setText(price != null ? price : "Harga belum tersedia");

            binding.textFacilities.setText(facilitySummary(place.facilities));
            binding.textAddress.setText(place.area != null && !place.area.isEmpty()
                    ? place.area + " · " + place.address
                    : place.address);

            binding.getRoot().setOnClickListener(v -> listener.onClick(place));
        }

        private String facilitySummary(List<FacilityItem> facilities) {
            if (facilities == null || facilities.isEmpty()) {
                return "Fasilitas belum diketahui";
            }
            StringBuilder builder = new StringBuilder();
            for (int i = 0; i < facilities.size(); i++) {
                if (i > 0) {
                    builder.append(" · ");
                }
                builder.append(facilities.get(i).name);
            }
            return builder.toString();
        }
    }
}

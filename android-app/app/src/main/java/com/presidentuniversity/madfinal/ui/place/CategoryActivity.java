package com.presidentuniversity.madfinal.ui.place;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.databinding.ActivityCategoryBinding;
import com.presidentuniversity.madfinal.ui.adapter.PlaceAdapter;
import com.presidentuniversity.madfinal.ui.viewmodel.PlaceListViewModel;

import java.util.ArrayList;

public class CategoryActivity extends AppCompatActivity {

    public static final String EXTRA_CATEGORY_SLUG = "category_slug";
    public static final String EXTRA_CATEGORY_NAME = "category_name";

    private ActivityCategoryBinding binding;
    private PlaceListViewModel viewModel;
    private PlaceAdapter adapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityCategoryBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        String slug = getIntent().getStringExtra(EXTRA_CATEGORY_SLUG);
        String name = getIntent().getStringExtra(EXTRA_CATEGORY_NAME);

        binding.toolbar.setTitle(name != null ? name : "Kategori");
        binding.toolbar.setNavigationOnClickListener(v -> finish());

        viewModel = new ViewModelProvider(this).get(PlaceListViewModel.class);

        adapter = new PlaceAdapter(place -> {
            Intent intent = new Intent(this, PlaceDetailActivity.class);
            intent.putExtra(PlaceDetailActivity.EXTRA_SLUG, place.slug);
            startActivity(intent);
        });

        binding.recyclerPlaces.setLayoutManager(new LinearLayoutManager(this));
        binding.recyclerPlaces.setAdapter(adapter);

        binding.recyclerPlaces.addOnScrollListener(new RecyclerView.OnScrollListener() {
            @Override
            public void onScrolled(@NonNull RecyclerView recyclerView, int dx, int dy) {
                if (dy <= 0) {
                    return;
                }
                LinearLayoutManager manager = (LinearLayoutManager) recyclerView.getLayoutManager();
                if (manager != null && manager.findLastVisibleItemPosition() >= adapter.getItemCount() - 3) {
                    viewModel.loadMore();
                }
            }
        });

        binding.buttonRetry.setOnClickListener(v ->
                viewModel.setFilters(null, slug, null, null, new ArrayList<>()));

        viewModel.getPlaces().observe(this, places -> adapter.setItems(places));
        viewModel.getLoading().observe(this, loading ->
                binding.progress.setVisibility(Boolean.TRUE.equals(loading) ? View.VISIBLE : View.GONE));
        viewModel.getEmpty().observe(this, empty ->
                binding.textEmpty.setVisibility(Boolean.TRUE.equals(empty) ? View.VISIBLE : View.GONE));
        viewModel.getError().observe(this, message -> {
            if (message == null) {
                binding.errorView.setVisibility(View.GONE);
                return;
            }
            binding.textError.setText(message);
            binding.errorView.setVisibility(View.VISIBLE);
        });

        viewModel.setFilters(null, slug, null, null, new ArrayList<>());
    }
}

package com.presidentuniversity.madfinal.ui.main;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.view.inputmethod.EditorInfo;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.google.android.material.chip.Chip;
import com.google.android.material.chip.ChipGroup;
import com.google.android.material.dialog.MaterialAlertDialogBuilder;
import com.google.android.material.slider.Slider;
import com.presidentuniversity.madfinal.R;
import com.presidentuniversity.madfinal.data.model.FacilityItem;
import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.data.repository.MetaRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;
import com.presidentuniversity.madfinal.databinding.DialogFiltersBinding;
import com.presidentuniversity.madfinal.databinding.FragmentExploreBinding;
import com.presidentuniversity.madfinal.ui.adapter.PlaceAdapter;
import com.presidentuniversity.madfinal.ui.place.PlaceDetailActivity;
import com.presidentuniversity.madfinal.ui.viewmodel.PlaceListViewModel;
import com.presidentuniversity.madfinal.util.Formatter;

import java.util.ArrayList;
import java.util.LinkedHashSet;
import java.util.List;
import java.util.Map;
import java.util.Set;

public class ExploreFragment extends Fragment {

    private FragmentExploreBinding binding;
    private PlaceListViewModel viewModel;
    private PlaceAdapter adapter;

    private final Set<String> selectedFacilities = new LinkedHashSet<>();
    private Integer priceMax;
    private String sort;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        binding = FragmentExploreBinding.inflate(inflater, container, false);
        return binding.getRoot();
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        viewModel = new ViewModelProvider(this).get(PlaceListViewModel.class);

        adapter = new PlaceAdapter(this::openDetail);
        binding.recyclerPlaces.setLayoutManager(new LinearLayoutManager(requireContext()));
        binding.recyclerPlaces.setAdapter(adapter);

        binding.recyclerPlaces.addOnScrollListener(new RecyclerView.OnScrollListener() {
            @Override
            public void onScrolled(@NonNull RecyclerView recyclerView, int dx, int dy) {
                if (dy <= 0) {
                    return;
                }
                LinearLayoutManager layoutManager = (LinearLayoutManager) recyclerView.getLayoutManager();
                if (layoutManager != null && layoutManager.findLastVisibleItemPosition() >= adapter.getItemCount() - 3) {
                    viewModel.loadMore();
                }
            }
        });

        binding.searchInput.setOnEditorActionListener((v, actionId, event) -> {
            if (actionId == EditorInfo.IME_ACTION_SEARCH) {
                applyQuery(binding.searchInput.getText() == null ? "" : binding.searchInput.getText().toString());
                return true;
            }
            return false;
        });

        binding.buttonFilter.setOnClickListener(v -> showFilters());
        binding.buttonRetry.setOnClickListener(v -> search());

        observe();
        search();
    }

    public void applyQuery(String query) {
        if (binding == null) {
            return;
        }
        binding.searchInput.setText(query);
        binding.searchInput.setSelection(binding.searchInput.getText() == null ? 0 : binding.searchInput.getText().length());
        search();
    }

    private void search() {
        String query = binding.searchInput.getText() == null ? null : binding.searchInput.getText().toString().trim();
        viewModel.setFilters(query == null || query.isEmpty() ? null : query, null, priceMax, sort,
                new ArrayList<>(selectedFacilities));
    }

    private void showFilters() {
        DialogFiltersBinding dialogBinding = DialogFiltersBinding.inflate(getLayoutInflater());

        if (priceMax == null) {
            dialogBinding.priceSlider.setValue(100000f);
        } else {
            dialogBinding.priceSlider.setValue(Math.max(5000f, priceMax));
        }
        dialogBinding.textPriceValue.setText(priceLabel((int) dialogBinding.priceSlider.getValue()));

        dialogBinding.priceSlider.addOnChangeListener((slider, value, fromUser) ->
                dialogBinding.textPriceValue.setText(priceLabel((int) value)));

        dialogBinding.chipSortRating.setChecked(!"price_asc".equals(sort));
        dialogBinding.chipSortPrice.setChecked("price_asc".equals(sort));

        new MetaRepository().facilities(new ResultCallback<List<FacilityItem>>() {
            @Override
            public void onSuccess(List<FacilityItem> data, Meta meta, String message) {
                if (dialogBinding.chipGroupFacilities.getChildCount() > 0) {
                    return;
                }
                if (data == null) {
                    return;
                }
                for (FacilityItem facility : data) {
                    Chip chip = new Chip(requireContext());
                    chip.setText(facility.name);
                    chip.setCheckable(true);
                    chip.setTag(facility.slug);
                    chip.setChecked(selectedFacilities.contains(facility.slug));
                    dialogBinding.chipGroupFacilities.addView(chip);
                }
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                // Filter fasilitas tetap bisa dipakai dengan daftar kosong.
            }
        });

        new MaterialAlertDialogBuilder(requireContext())
                .setView(dialogBinding.getRoot())
                .setNegativeButton("Batal", null)
                .setPositiveButton("Terapkan", (dialog, which) -> {
                    selectedFacilities.clear();
                    ChipGroup group = dialogBinding.chipGroupFacilities;
                    for (int i = 0; i < group.getChildCount(); i++) {
                        Chip chip = (Chip) group.getChildAt(i);
                        if (chip.isChecked()) {
                            selectedFacilities.add(String.valueOf(chip.getTag()));
                        }
                    }

                    int value = (int) dialogBinding.priceSlider.getValue();
                    priceMax = value >= 100000 ? null : value;
                    sort = dialogBinding.chipSortPrice.isChecked() ? "price_asc" : null;

                    updateFilterSummary();
                    search();
                })
                .show();
    }

    private String priceLabel(int value) {
        if (value >= 100000) {
            return "Tanpa batas";
        }
        return "Maks " + Formatter.priceRange(value, null);
    }

    private void updateFilterSummary() {
        List<String> parts = new ArrayList<>();
        if (priceMax != null) {
            parts.add("Harga maks " + Formatter.priceRange(priceMax, null));
        }
        if (!selectedFacilities.isEmpty()) {
            parts.add(selectedFacilities.size() + " fasilitas dipilih");
        }
        if ("price_asc".equals(sort)) {
            parts.add("Urut harga terendah");
        }

        if (parts.isEmpty()) {
            binding.textFilterSummary.setVisibility(View.GONE);
        } else {
            binding.textFilterSummary.setText(String.join(" · ", parts));
            binding.textFilterSummary.setVisibility(View.VISIBLE);
        }
    }

    private void observe() {
        viewModel.getPlaces().observe(getViewLifecycleOwner(), places -> adapter.setItems(places));

        viewModel.getLoading().observe(getViewLifecycleOwner(), loading ->
                binding.progress.setVisibility(Boolean.TRUE.equals(loading) ? View.VISIBLE : View.GONE));

        viewModel.getEmpty().observe(getViewLifecycleOwner(), empty ->
                binding.emptyView.setVisibility(Boolean.TRUE.equals(empty) ? View.VISIBLE : View.GONE));

        viewModel.getError().observe(getViewLifecycleOwner(), message -> {
            if (message == null) {
                binding.errorView.setVisibility(View.GONE);
                return;
            }
            binding.textError.setText(message);
            binding.errorView.setVisibility(View.VISIBLE);
        });
    }

    private void openDetail(PlaceSummary place) {
        Intent intent = new Intent(requireContext(), PlaceDetailActivity.class);
        intent.putExtra(PlaceDetailActivity.EXTRA_SLUG, place.slug);
        startActivity(intent);
    }

    @Override
    public void onDestroyView() {
        super.onDestroyView();
        binding = null;
    }
}

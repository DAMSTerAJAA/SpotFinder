package com.presidentuniversity.madfinal.ui.main;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.view.inputmethod.EditorInfo;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.databinding.FragmentHomeBinding;
import com.presidentuniversity.madfinal.ui.adapter.PlaceAdapter;
import com.presidentuniversity.madfinal.ui.place.PlaceDetailActivity;
import com.presidentuniversity.madfinal.ui.viewmodel.PlaceListViewModel;

import java.util.ArrayList;
import java.util.List;

public class HomeFragment extends Fragment {

    private FragmentHomeBinding binding;
    private PlaceListViewModel viewModel;
    private PlaceAdapter adapter;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        binding = FragmentHomeBinding.inflate(inflater, container, false);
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
                if (layoutManager == null) {
                    return;
                }
                int last = layoutManager.findLastVisibleItemPosition();
                if (last >= adapter.getItemCount() - 3) {
                    viewModel.loadMore();
                }
            }
        });

        binding.swipeRefresh.setOnRefreshListener(viewModel::refresh);
        binding.buttonRetry.setOnClickListener(v -> viewModel.refresh());

        binding.chipWifi.setOnCheckedChangeListener((buttonView, checked) -> applyQuickFilters());
        binding.chipAffordable.setOnCheckedChangeListener((buttonView, checked) -> applyQuickFilters());
        binding.chipSocket.setOnCheckedChangeListener((buttonView, checked) -> applyQuickFilters());

        binding.searchInput.setOnEditorActionListener((v, actionId, event) -> {
            if (actionId == EditorInfo.IME_ACTION_SEARCH) {
                String query = binding.searchInput.getText() == null ? "" : binding.searchInput.getText().toString().trim();
                if (requireActivity() instanceof MainActivity) {
                    ((MainActivity) requireActivity()).openExploreWithQuery(query);
                }
                return true;
            }
            return false;
        });

        observe();
        viewModel.refresh();
    }

    private void applyQuickFilters() {
        List<String> facilities = new ArrayList<>();
        if (binding.chipWifi.isChecked()) {
            facilities.add("wifi");
        }
        if (binding.chipSocket.isChecked()) {
            facilities.add("stop-kontak");
        }
        Integer priceMax = binding.chipAffordable.isChecked() ? 20000 : null;

        viewModel.setFilters(null, null, priceMax, null, facilities);
    }

    private void observe() {
        viewModel.getPlaces().observe(getViewLifecycleOwner(), places -> {
            adapter.setItems(places);
            binding.swipeRefresh.setRefreshing(false);
        });

        viewModel.getLoading().observe(getViewLifecycleOwner(), loading -> {
            binding.progress.setVisibility(Boolean.TRUE.equals(loading) ? View.VISIBLE : View.GONE);
            if (Boolean.TRUE.equals(loading)) {
                binding.emptyView.setVisibility(View.GONE);
                binding.errorView.setVisibility(View.GONE);
            }
        });

        viewModel.getEmpty().observe(getViewLifecycleOwner(), empty -> {
            binding.emptyView.setVisibility(Boolean.TRUE.equals(empty) ? View.VISIBLE : View.GONE);
        });

        viewModel.getError().observe(getViewLifecycleOwner(), message -> {
            if (message == null) {
                binding.errorView.setVisibility(View.GONE);
                return;
            }
            binding.textError.setText(message);
            binding.errorView.setVisibility(View.VISIBLE);
            binding.swipeRefresh.setRefreshing(false);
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

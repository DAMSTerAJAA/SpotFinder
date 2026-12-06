package com.presidentuniversity.madfinal.ui.main;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.lifecycle.ViewModelProvider;
import androidx.recyclerview.widget.LinearLayoutManager;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.PlaceSummary;
import com.presidentuniversity.madfinal.databinding.FragmentFavoritesBinding;
import com.presidentuniversity.madfinal.ui.adapter.PlaceAdapter;
import com.presidentuniversity.madfinal.ui.auth.LoginActivity;
import com.presidentuniversity.madfinal.ui.place.PlaceDetailActivity;
import com.presidentuniversity.madfinal.ui.viewmodel.FavoritesViewModel;

public class FavoritesFragment extends Fragment {

    private static final int REQUEST_LOGIN = 41;

    private FragmentFavoritesBinding binding;
    private FavoritesViewModel viewModel;
    private PlaceAdapter adapter;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        binding = FragmentFavoritesBinding.inflate(inflater, container, false);
        return binding.getRoot();
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        viewModel = new ViewModelProvider(this).get(FavoritesViewModel.class);

        adapter = new PlaceAdapter(this::openDetail);
        binding.recyclerPlaces.setLayoutManager(new LinearLayoutManager(requireContext()));
        binding.recyclerPlaces.setAdapter(adapter);

        binding.buttonLogin.setOnClickListener(v ->
                startActivityForResult(new Intent(requireContext(), LoginActivity.class), REQUEST_LOGIN));
        binding.buttonRetry.setOnClickListener(v -> renderAuthenticated());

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

        renderAuthenticated();
    }

    @Override
    public void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode == REQUEST_LOGIN) {
            renderAuthenticated();
        }
    }

    @Override
    public void onResume() {
        super.onResume();
        if (binding != null) {
            renderAuthenticated();
        }
    }

    private void renderAuthenticated() {
        boolean loggedIn = TokenManager.getInstance().isLoggedIn();
        binding.guestView.setVisibility(loggedIn ? View.GONE : View.VISIBLE);
        binding.recyclerPlaces.setVisibility(loggedIn ? View.VISIBLE : View.GONE);
        binding.errorView.setVisibility(View.GONE);

        if (loggedIn) {
            viewModel.load();
        } else {
            binding.emptyView.setVisibility(View.GONE);
        }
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

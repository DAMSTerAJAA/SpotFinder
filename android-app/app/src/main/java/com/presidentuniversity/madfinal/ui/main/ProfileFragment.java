package com.presidentuniversity.madfinal.ui.main;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.MePayload;
import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.repository.AuthRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;
import com.presidentuniversity.madfinal.databinding.FragmentProfileBinding;
import com.presidentuniversity.madfinal.ui.auth.LoginActivity;
import com.presidentuniversity.madfinal.ui.auth.RegisterActivity;
import com.presidentuniversity.madfinal.ui.review.MyReviewsActivity;

import java.util.List;
import java.util.Map;

public class ProfileFragment extends Fragment {

    private static final int REQUEST_AUTH = 42;

    private FragmentProfileBinding binding;
    private AuthRepository authRepository;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        binding = FragmentProfileBinding.inflate(inflater, container, false);
        return binding.getRoot();
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        authRepository = new AuthRepository(TokenManager.getInstance());

        binding.buttonLogin.setOnClickListener(v ->
                startActivityForResult(new Intent(requireContext(), LoginActivity.class), REQUEST_AUTH));
        binding.buttonRegister.setOnClickListener(v ->
                startActivityForResult(new Intent(requireContext(), RegisterActivity.class), REQUEST_AUTH));
        binding.buttonMyReviews.setOnClickListener(v ->
                startActivity(new Intent(requireContext(), MyReviewsActivity.class)));
        binding.buttonLogout.setOnClickListener(v -> {
            authRepository.logout(null);
            render();
        });

        render();
    }

    @Override
    public void onResume() {
        super.onResume();
        if (binding != null) {
            render();
        }
    }

    private void render() {
        boolean loggedIn = TokenManager.getInstance().isLoggedIn();

        binding.buttonLogin.setVisibility(loggedIn ? View.GONE : View.VISIBLE);
        binding.buttonRegister.setVisibility(loggedIn ? View.GONE : View.VISIBLE);
        binding.buttonLogout.setVisibility(loggedIn ? View.VISIBLE : View.GONE);
        binding.buttonMyReviews.setVisibility(loggedIn ? View.VISIBLE : View.GONE);
        binding.statsRow.setVisibility(loggedIn ? View.VISIBLE : View.GONE);

        if (!loggedIn) {
            binding.textName.setText("Tamu");
            binding.textEmail.setText("Masuk untuk menulis review dan menyimpan favorit.");
            return;
        }

        binding.textName.setText(TokenManager.getInstance().getUserName());
        binding.textEmail.setText(TokenManager.getInstance().getUserEmail());

        authRepository.me(new ResultCallback<MePayload>() {
            @Override
            public void onSuccess(MePayload data, Meta meta, String message) {
                if (binding == null || data == null) {
                    return;
                }
                binding.textName.setText(data.user.name);
                binding.textEmail.setText(data.user.email);
                if (data.stats != null) {
                    binding.textReviewCount.setText(String.valueOf(data.stats.reviews));
                    binding.textFavoriteCount.setText(String.valueOf(data.stats.favorites));
                }
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                if ("Silakan login terlebih dahulu.".equals(message)) {
                    TokenManager.getInstance().clear();
                    if (binding != null) {
                        render();
                    }
                }
            }
        });
    }

    @Override
    public void onDestroyView() {
        super.onDestroyView();
        binding = null;
    }
}

package com.presidentuniversity.madfinal.ui.auth;

import android.content.Intent;
import android.os.Bundle;
import android.text.TextUtils;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;

import com.presidentuniversity.madfinal.databinding.ActivityLoginBinding;
import com.presidentuniversity.madfinal.ui.viewmodel.AuthViewModel;

import java.util.List;
import java.util.Map;

public class LoginActivity extends AppCompatActivity {

    private ActivityLoginBinding binding;
    private AuthViewModel viewModel;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityLoginBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        viewModel = new ViewModelProvider(this).get(AuthViewModel.class);

        binding.buttonLogin.setOnClickListener(v -> submit());
        binding.linkRegister.setOnClickListener(v -> {
            startActivity(new Intent(this, RegisterActivity.class));
        });

        viewModel.getLoading().observe(this, loading -> {
            binding.progress.setVisibility(loading ? View.VISIBLE : View.GONE);
            binding.buttonLogin.setEnabled(!loading);
        });

        viewModel.getError().observe(this, message -> {
            if (message != null) {
                binding.textError.setText(message);
                binding.textError.setVisibility(View.VISIBLE);
            }
        });

        viewModel.getFieldErrors().observe(this, this::showFieldErrors);

        viewModel.getAuthenticated().observe(this, done -> {
            if (Boolean.TRUE.equals(done)) {
                setResult(RESULT_OK);
                finish();
            }
        });
    }

    private void showFieldErrors(Map<String, List<String>> errors) {
        if (errors == null) {
            return;
        }
        if (errors.containsKey("email")) {
            binding.layoutEmail.setError(first(errors.get("email")));
        }
        if (errors.containsKey("password")) {
            binding.layoutPassword.setError(first(errors.get("password")));
        }
    }

    private String first(List<String> values) {
        return values == null || values.isEmpty() ? null : values.get(0);
    }

    private void submit() {
        binding.layoutEmail.setError(null);
        binding.layoutPassword.setError(null);
        binding.textError.setVisibility(View.GONE);

        String email = text(binding.inputEmail.getText());
        String password = text(binding.inputPassword.getText());

        if (TextUtils.isEmpty(email) || !email.contains("@")) {
            binding.layoutEmail.setError("Masukkan email yang valid.");
            return;
        }
        if (password.length() < 8) {
            binding.layoutPassword.setError("Password minimal 8 karakter.");
            return;
        }

        viewModel.login(email, password);
    }

    private String text(CharSequence value) {
        return value == null ? "" : value.toString().trim();
    }
}

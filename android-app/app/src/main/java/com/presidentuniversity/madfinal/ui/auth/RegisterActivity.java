package com.presidentuniversity.madfinal.ui.auth;

import android.os.Bundle;
import android.text.TextUtils;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;

import com.presidentuniversity.madfinal.databinding.ActivityRegisterBinding;
import com.presidentuniversity.madfinal.ui.viewmodel.AuthViewModel;

import java.util.List;
import java.util.Map;

public class RegisterActivity extends AppCompatActivity {

    private ActivityRegisterBinding binding;
    private AuthViewModel viewModel;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityRegisterBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        viewModel = new ViewModelProvider(this).get(AuthViewModel.class);

        binding.buttonRegister.setOnClickListener(v -> submit());
        binding.linkLogin.setOnClickListener(v -> finish());

        viewModel.getLoading().observe(this, loading -> {
            binding.progress.setVisibility(loading ? View.VISIBLE : View.GONE);
            binding.buttonRegister.setEnabled(!loading);
        });

        viewModel.getError().observe(this, message -> {
            if (message != null) {
                binding.textError.setText(message);
                binding.textError.setVisibility(View.VISIBLE);
            }
        });

        viewModel.getFieldErrors().observe(this, errors -> {
            if (errors == null) {
                return;
            }
            show(binding.inputName, "name", errors);
        });

        viewModel.getAuthenticated().observe(this, done -> {
            if (Boolean.TRUE.equals(done)) {
                setResult(RESULT_OK);
                finish();
            }
        });
    }

    private void show(com.google.android.material.textfield.TextInputEditText field, String key,
                      Map<String, List<String>> errors) {
        if (!errors.containsKey(key)) {
            return;
        }
        List<String> values = errors.get(key);
        String message = values == null || values.isEmpty() ? null : values.get(0);
        if (message != null) {
            binding.textError.setText(message);
            binding.textError.setVisibility(View.VISIBLE);
        }
    }

    private void submit() {
        binding.textError.setVisibility(View.GONE);

        String name = text(binding.inputName.getText());
        String email = text(binding.inputEmail.getText());
        String password = text(binding.inputPassword.getText());
        String confirmation = text(binding.inputPasswordConfirmation.getText());

        if (name.length() < 2) {
            binding.textError.setText("Nama minimal 2 karakter.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }
        if (!email.contains("@")) {
            binding.textError.setText("Masukkan email yang valid.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }
        if (password.length() < 8) {
            binding.textError.setText("Password minimal 8 karakter.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }
        if (!password.equals(confirmation)) {
            binding.textError.setText("Konfirmasi password tidak cocok.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }

        viewModel.register(name, email, password, confirmation);
    }

    private String text(CharSequence value) {
        return value == null ? "" : value.toString().trim();
    }
}

package com.presidentuniversity.madfinal.ui.main;

import android.os.Bundle;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.fragment.app.Fragment;

import com.presidentuniversity.madfinal.R;
import com.presidentuniversity.madfinal.databinding.ActivityMainBinding;

public class MainActivity extends AppCompatActivity {

    private ActivityMainBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityMainBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        binding.bottomNav.setOnItemSelectedListener(item -> {
            int id = item.getItemId();
            if (id == R.id.nav_home) {
                show(new HomeFragment());
            } else if (id == R.id.nav_explore) {
                show(new ExploreFragment());
            } else if (id == R.id.nav_favorites) {
                show(new FavoritesFragment());
            } else if (id == R.id.nav_profile) {
                show(new ProfileFragment());
            }
            return true;
        });

        if (savedInstanceState == null) {
            binding.bottomNav.setSelectedItemId(R.id.nav_home);
        }
    }

    private void show(@NonNull Fragment fragment) {
        getSupportFragmentManager()
                .beginTransaction()
                .replace(R.id.fragmentContainer, fragment)
                .commit();
    }

    /** Dipanggil dari Home saat pengguna menekan enter pada search bar. */
    public void openExploreWithQuery(String query) {
        binding.bottomNav.setSelectedItemId(R.id.nav_explore);
        getSupportFragmentManager().executePendingTransactions();

        Fragment current = getSupportFragmentManager().findFragmentById(R.id.fragmentContainer);
        if (current instanceof ExploreFragment) {
            ((ExploreFragment) current).applyQuery(query);
        }
    }
}

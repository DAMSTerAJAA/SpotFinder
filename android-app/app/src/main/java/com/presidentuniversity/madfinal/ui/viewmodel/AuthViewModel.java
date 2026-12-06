package com.presidentuniversity.madfinal.ui.viewmodel;

import android.app.Application;

import androidx.annotation.NonNull;
import androidx.lifecycle.AndroidViewModel;
import androidx.lifecycle.LiveData;
import androidx.lifecycle.MutableLiveData;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.data.model.AuthPayload;
import com.presidentuniversity.madfinal.data.model.Meta;
import com.presidentuniversity.madfinal.data.repository.AuthRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;

import java.util.List;
import java.util.Map;

public class AuthViewModel extends AndroidViewModel {

    private final AuthRepository repository;

    private final MutableLiveData<Boolean> loading = new MutableLiveData<>(false);
    private final MutableLiveData<String> error = new MutableLiveData<>();
    private final MutableLiveData<Map<String, List<String>>> fieldErrors = new MutableLiveData<>();
    private final MutableLiveData<Boolean> authenticated = new MutableLiveData<>(false);

    public AuthViewModel(@NonNull Application application) {
        super(application);
        repository = new AuthRepository(TokenManager.getInstance());
    }

    public LiveData<Boolean> getLoading() {
        return loading;
    }

    public LiveData<String> getError() {
        return error;
    }

    public LiveData<Map<String, List<String>>> getFieldErrors() {
        return fieldErrors;
    }

    public LiveData<Boolean> getAuthenticated() {
        return authenticated;
    }

    public void login(String email, String password) {
        loading.setValue(true);
        error.setValue(null);

        repository.login(email, password, new ResultCallback<AuthPayload>() {
            @Override
            public void onSuccess(AuthPayload data, Meta meta, String message) {
                repository.saveSession(data);
                loading.setValue(false);
                authenticated.setValue(true);
            }

            @Override
            public void onError(String message, Map<String, List<String>> errors) {
                loading.setValue(false);
                fieldErrors.setValue(errors);
                error.setValue(message);
            }
        });
    }

    public void register(String name, String email, String password, String confirmation) {
        loading.setValue(true);
        error.setValue(null);

        repository.register(name, email, password, confirmation, new ResultCallback<AuthPayload>() {
            @Override
            public void onSuccess(AuthPayload data, Meta meta, String message) {
                repository.saveSession(data);
                loading.setValue(false);
                authenticated.setValue(true);
            }

            @Override
            public void onError(String message, Map<String, List<String>> errors) {
                loading.setValue(false);
                fieldErrors.setValue(errors);
                error.setValue(message);
            }
        });
    }
}

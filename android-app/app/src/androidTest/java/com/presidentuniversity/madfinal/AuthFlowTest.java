package com.presidentuniversity.madfinal;

import static androidx.test.espresso.Espresso.onView;
import static androidx.test.espresso.action.ViewActions.click;
import static androidx.test.espresso.action.ViewActions.closeSoftKeyboard;
import static androidx.test.espresso.action.ViewActions.replaceText;
import static androidx.test.espresso.assertion.ViewAssertions.matches;
import static androidx.test.espresso.matcher.ViewMatchers.withId;
import static androidx.test.espresso.matcher.ViewMatchers.withText;
import static org.junit.Assert.assertTrue;

import androidx.test.core.app.ActivityScenario;
import androidx.test.core.app.ApplicationProvider;
import androidx.test.ext.junit.runners.AndroidJUnit4;

import com.presidentuniversity.madfinal.data.local.TokenManager;
import com.presidentuniversity.madfinal.ui.auth.LoginActivity;
import com.presidentuniversity.madfinal.ui.main.MainActivity;

import org.junit.Before;
import org.junit.Test;
import org.junit.runner.RunWith;

/**
 * Verifikasi UI nyata: login lewat form → token tersimpan → Profil menampilkan nama.
 * Inilah bukti alur login yang tidak bisa direkam lewat `adb input text`.
 */
@RunWith(AndroidJUnit4.class)
public class AuthFlowTest {

    @Before
    public void resetSession() {
        TestSupport.initTokenManager(ApplicationProvider.getApplicationContext());
    }

    @Test
    public void loginThroughUiStoresSessionAndProfileShowsName() throws Exception {
        ActivityScenario<LoginActivity> login = ActivityScenario.launch(LoginActivity.class);

        onView(withId(R.id.inputEmail)).perform(replaceText(TestSupport.EMAIL), closeSoftKeyboard());
        onView(withId(R.id.inputPassword)).perform(replaceText(TestSupport.PASSWORD), closeSoftKeyboard());
        onView(withId(R.id.buttonLogin)).perform(click());

        assertTrue("Token tidak tersimpan setelah login UI",
                waitUntil(() -> TokenManager.getInstance().isLoggedIn(), 45));

        login.close();

        ActivityScenario<MainActivity> main = ActivityScenario.launch(MainActivity.class);
        onView(withId(R.id.nav_profile)).perform(click());

        assertTrue("Nama pengguna tidak muncul di Profil",
                waitUntil(() -> {
                    try {
                        onView(withId(R.id.textName)).check(matches(withText("Rani")));
                        return true;
                    } catch (Throwable ignored) {
                        return false;
                    }
                }, 30));

        main.close();
    }

    private boolean waitUntil(Condition condition, int timeoutSeconds) throws Exception {
        long deadline = System.currentTimeMillis() + timeoutSeconds * 1000L;
        while (System.currentTimeMillis() < deadline) {
            if (condition.isTrue()) {
                return true;
            }
            Thread.sleep(500);
        }
        return false;
    }

    private interface Condition {
        boolean isTrue();
    }
}

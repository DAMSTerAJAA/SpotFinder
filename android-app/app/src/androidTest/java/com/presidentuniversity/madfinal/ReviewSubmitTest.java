package com.presidentuniversity.madfinal;

import static androidx.test.espresso.Espresso.onView;
import static androidx.test.espresso.action.ViewActions.click;
import static androidx.test.espresso.action.ViewActions.closeSoftKeyboard;
import static androidx.test.espresso.action.ViewActions.replaceText;
import static androidx.test.espresso.matcher.ViewMatchers.isDisplayed;
import static androidx.test.espresso.matcher.ViewMatchers.withId;
import static androidx.test.espresso.matcher.ViewMatchers.withTagValue;
import static org.hamcrest.Matchers.equalTo;
import static org.junit.Assert.assertTrue;

import android.content.Intent;
import android.view.View;
import android.widget.RatingBar;

import androidx.test.core.app.ActivityScenario;
import androidx.test.core.app.ApplicationProvider;
import androidx.test.espresso.UiController;
import androidx.test.espresso.ViewAction;
import androidx.test.ext.junit.runners.AndroidJUnit4;

import com.presidentuniversity.madfinal.ui.review.ReviewFormActivity;

import org.hamcrest.Matcher;
import org.junit.Before;
import org.junit.Test;
import org.junit.runner.RunWith;

/**
 * Verifikasi UI nyata: isi form review (rating aspek + komentar) lalu submit,
 * dan pastikan form menutup (artinya server menerima review).
 * Menggantikan percobaan `adb input text` yang tidak stabil di emulator lambat.
 */
@RunWith(AndroidJUnit4.class)
public class ReviewSubmitTest {

    private static final String SLUG = "teras-kopi";

    @Before
    public void prepare() throws Exception {
        TestSupport.initTokenManager(ApplicationProvider.getApplicationContext());
        TestSupport.loginViaApi(TestSupport.EMAIL, TestSupport.PASSWORD);
        TestSupport.deleteOwnReviewIfAny(SLUG);
    }

    @Test
    public void submitReviewThroughFormClosesTheForm() throws Exception {
        Intent intent = new Intent(ApplicationProvider.getApplicationContext(), ReviewFormActivity.class)
                .putExtra(ReviewFormActivity.EXTRA_PLACE_SLUG, SLUG)
                .putExtra(ReviewFormActivity.EXTRA_PLACE_NAME, "Teras Kopi")
                .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);

        ActivityScenario<ReviewFormActivity> scenario = ActivityScenario.launch(intent);

        // Tunggu form membangun bar rating dari /meta/aspects.
        // Dicek langsung dari view tree (tanpa Espresso) agar tidak bergantung pada event injection.
        assertTrue("Bar rating tidak muncul (meta aspek gagal dimuat)",
                waitUntil(() -> {
                    final boolean[] ready = {false};
                    scenario.onActivity(activity -> {
                        android.view.ViewGroup container = activity.findViewById(R.id.containerRatings);
                        ready[0] = container != null && container.getChildCount() > 0;
                    });
                    return ready[0];
                }, 60));

        onView(withTagValue(equalTo((Object) "aspect-wifi"))).perform(setRating(5f));
        onView(withId(R.id.inputComment))
                .perform(replaceText("WiFi kencang dan tempatnya nyaman untuk kerja sore."), closeSoftKeyboard());
        onView(withId(R.id.buttonSubmit)).perform(click());

        boolean closed = waitUntil(() -> scenario.getState() == androidx.lifecycle.Lifecycle.State.DESTROYED, 45);
        assertTrue("Form tidak menutup setelah submit — cek pesan error di layar", closed);
    }

    /** RatingBar tidak punya action bawaan Espresso; set langsung di UI thread. */
    private static ViewAction setRating(float value) {
        return new ViewAction() {
            @Override
            public Matcher<View> getConstraints() {
                return isDisplayed();
            }

            @Override
            public String getDescription() {
                return "set rating to " + value;
            }

            @Override
            public void perform(UiController uiController, View view) {
                uiController.loopMainThreadUntilIdle();
                ((RatingBar) view).setRating(value);
                uiController.loopMainThreadForAtLeast(100);
            }
        };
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

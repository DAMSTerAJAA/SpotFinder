package com.presidentuniversity.madfinal.ui.review;

import android.net.Uri;
import android.os.Bundle;
import android.text.TextUtils;
import android.view.LayoutInflater;
import android.view.View;
import android.widget.LinearLayout;
import android.widget.RatingBar;
import android.widget.TextView;

import androidx.activity.result.ActivityResultLauncher;
import androidx.activity.result.contract.ActivityResultContracts;
import androidx.appcompat.app.AppCompatActivity;
import androidx.lifecycle.ViewModelProvider;

import com.presidentuniversity.madfinal.R;
import com.presidentuniversity.madfinal.data.model.RatingAspectMeta;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.model.ReviewPhoto;
import com.presidentuniversity.madfinal.databinding.ActivityReviewFormBinding;
import com.presidentuniversity.madfinal.databinding.ItemRatingInputBinding;
import com.presidentuniversity.madfinal.ui.viewmodel.ReviewFormViewModel;
import com.presidentuniversity.madfinal.util.ImageLoader;

import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Locale;
import java.util.Map;

public class ReviewFormActivity extends AppCompatActivity {

    public static final String EXTRA_PLACE_SLUG = "place_slug";
    public static final String EXTRA_PLACE_NAME = "place_name";
    public static final String EXTRA_REVIEW_ID = "review_id";
    public static final String EXTRA_COMMENT = "comment";
    public static final String EXTRA_PROS = "pros";
    public static final String EXTRA_CONS = "cons";
    public static final String EXTRA_RATINGS = "ratings";
    public static final String EXTRA_PHOTO_URL = "photo_url";
    public static final String EXTRA_VISIT_TIME = "visit_time";
    public static final String EXTRA_WOULD_RETURN = "would_return";

    /** Indeks Spinner → nilai yang dikirim ke API (indeks 0 = tidak dicatat). */
    private static final String[] VISIT_TIME_KEYS = {"", "pagi", "siang", "sore", "malam"};

    /** Batas ukuran foto: 1 MB (sama dengan aturan validasi backend `max:1024`). */
    private static final int MAX_PHOTO_BYTES = 1024 * 1024;

    private ActivityReviewFormBinding binding;
    private ReviewFormViewModel viewModel;

    private final Map<String, RatingBar> ratingBars = new HashMap<>();
    private final Map<String, TextView> ratingLabels = new HashMap<>();

    private final ActivityResultLauncher<String> photoPicker =
            registerForActivityResult(new ActivityResultContracts.GetContent(), this::onPhotoPicked);

    /** Foto baru yang dipilih pengguna (null = tidak mengganti/menambah foto). */
    private byte[] pickedPhotoBytes;
    private String pickedPhotoName;
    private String pickedPhotoMime;

    private int reviewId;
    private String placeSlug;
    private Map<String, Integer> prefill = new HashMap<>();

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityReviewFormBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        reviewId = getIntent().getIntExtra(EXTRA_REVIEW_ID, 0);
        placeSlug = getIntent().getStringExtra(EXTRA_PLACE_SLUG);
        String placeName = getIntent().getStringExtra(EXTRA_PLACE_NAME);

        Object raw = getIntent().getSerializableExtra(EXTRA_RATINGS);
        if (raw instanceof HashMap) {
            //noinspection unchecked
            prefill = (HashMap<String, Integer>) raw;
        }

        binding.toolbar.setTitle(reviewId > 0 ? getString(R.string.edit_review) : getString(R.string.write_review));
        binding.toolbar.setNavigationOnClickListener(v -> finish());
        binding.textPlaceName.setText(placeName != null ? placeName : "");
        binding.buttonSubmit.setText(reviewId > 0 ? getString(R.string.save_changes) : getString(R.string.submit_review));

        binding.inputComment.setText(getIntent().getStringExtra(EXTRA_COMMENT));
        binding.inputPros.setText(join(getIntent().getStringArrayListExtra(EXTRA_PROS)));
        binding.inputCons.setText(join(getIntent().getStringArrayListExtra(EXTRA_CONS)));

        viewModel = new ViewModelProvider(this).get(ReviewFormViewModel.class);

        viewModel.getAspects().observe(this, this::buildRatingRows);
        viewModel.getSubmitting().observe(this, submitting -> {
            binding.progress.setVisibility(Boolean.TRUE.equals(submitting) ? View.VISIBLE : View.GONE);
            binding.buttonSubmit.setEnabled(!Boolean.TRUE.equals(submitting));
        });
        viewModel.getError().observe(this, message -> {
            if (message != null) {
                binding.textError.setText(message);
                binding.textError.setVisibility(View.VISIBLE);
            }
        });
        viewModel.getSubmitted().observe(this, review -> onSubmitted(review));

        binding.buttonSubmit.setOnClickListener(v -> submit());
        binding.buttonPickPhoto.setOnClickListener(v -> photoPicker.launch("image/*"));

        String existingPhoto = getIntent().getStringExtra(EXTRA_PHOTO_URL);
        if (existingPhoto != null && !existingPhoto.isEmpty()) {
            binding.imagePhotoPreview.setVisibility(View.VISIBLE);
            ImageLoader.load(binding.imagePhotoPreview, existingPhoto);
            binding.textPhotoInfo.setText("Foto saat ini. Pilih foto baru untuk menggantinya.");
        }

        prefillVisitFields();

        viewModel.loadAspects();
    }

    /** Isi Spinner & CheckBox dari review yang sedang diubah (bila ada). */
    private void prefillVisitFields() {
        String visitTime = getIntent().getStringExtra(EXTRA_VISIT_TIME);
        int index = 0;
        for (int i = 1; i < VISIT_TIME_KEYS.length; i++) {
            if (VISIT_TIME_KEYS[i].equals(visitTime)) {
                index = i;
                break;
            }
        }
        binding.spinnerVisitTime.setSelection(index);
        binding.checkWouldReturn.setChecked(getIntent().getBooleanExtra(EXTRA_WOULD_RETURN, false));
    }

    /**
     * Membaca foto yang dipilih dan menolak bila lebih dari 1 MB.
     * Backend tetap memvalidasi ulang (`max:1024`) sebagai lapisan kedua.
     */
    private void onPhotoPicked(Uri uri) {
        if (uri == null) {
            return;
        }

        // Ukuran menurut metadata lebih dulu: pesan jadi akurat dan file besar tidak dibaca.
        long declaredSize = declaredSize(uri);
        if (declaredSize > MAX_PHOTO_BYTES) {
            clearPickedPhoto();
            showPhotoError(String.format(Locale.US,
                    "Ukuran foto %.1f MB, melebihi batas 1 MB.", declaredSize / 1048576.0));
            return;
        }

        byte[] data;
        try {
            data = readBytes(uri);
        } catch (Exception exception) {
            showPhotoError("Foto tidak dapat dibaca. Coba pilih gambar lain.");
            return;
        }

        if (data == null || data.length == 0) {
            showPhotoError("Foto tidak dapat dibaca. Coba pilih gambar lain.");
            return;
        }

        if (data.length > MAX_PHOTO_BYTES) {
            clearPickedPhoto();
            showPhotoError(String.format(Locale.US,
                    "Ukuran foto %.1f MB, melebihi batas 1 MB.", data.length / 1048576.0));
            return;
        }

        pickedPhotoBytes = data;
        pickedPhotoName = resolveFileName(uri);
        pickedPhotoMime = resolveMimeType(uri);

        binding.imagePhotoPreview.setVisibility(View.VISIBLE);
        binding.imagePhotoPreview.setImageURI(uri);
        binding.textPhotoInfo.setText(String.format(Locale.US, "%s • %.0f KB",
                pickedPhotoName, data.length / 1024.0));
        binding.textError.setVisibility(View.GONE);
    }

    private void clearPickedPhoto() {
        pickedPhotoBytes = null;
        pickedPhotoName = null;
        pickedPhotoMime = null;
        binding.imagePhotoPreview.setVisibility(View.GONE);
        binding.textPhotoInfo.setText("JPG, PNG, atau WEBP — maksimal 1 MB.");
    }

    /** Ukuran file menurut ContentResolver; -1 bila tidak dilaporkan. */
    private long declaredSize(Uri uri) {
        try (android.database.Cursor cursor = getContentResolver()
                .query(uri, new String[]{android.provider.OpenableColumns.SIZE}, null, null, null)) {
            if (cursor != null && cursor.moveToFirst()) {
                int index = cursor.getColumnIndex(android.provider.OpenableColumns.SIZE);
                if (index >= 0 && !cursor.isNull(index)) {
                    return cursor.getLong(index);
                }
            }
        } catch (Exception ignored) {
            // Sebagian penyedia konten tidak melaporkan kolom SIZE.
        }
        return -1;
    }

    private byte[] readBytes(Uri uri) throws Exception {
        try (InputStream input = getContentResolver().openInputStream(uri);
             ByteArrayOutputStream output = new ByteArrayOutputStream()) {
            if (input == null) {
                return null;
            }
            byte[] buffer = new byte[8192];
            int read;
            int total = 0;
            while ((read = input.read(buffer)) > 0) {
                total += read;
                output.write(buffer, 0, read);
                if (total > MAX_PHOTO_BYTES) {
                    // Berhenti lebih awal: tidak perlu membaca file besar seluruhnya.
                    break;
                }
            }
            return output.toByteArray();
        }
    }

    private String resolveFileName(Uri uri) {
        String last = uri.getLastPathSegment();
        String name = last == null ? "review" : last.substring(last.lastIndexOf('/') + 1);
        if (!name.contains(".")) {
            name = name + ".jpg";
        }
        return name;
    }

    private String resolveMimeType(Uri uri) {
        String type = getContentResolver().getType(uri);
        return type != null && type.startsWith("image/") ? type : "image/jpeg";
    }

    private void showPhotoError(String message) {
        binding.textError.setText(message);
        binding.textError.setVisibility(View.VISIBLE);
    }

    private String join(List<String> values) {
        return values == null ? "" : TextUtils.join("\n", values);
    }

    private void buildRatingRows(List<RatingAspectMeta> aspects) {
        if (aspects == null || binding.containerRatings.getChildCount() > 0) {
            return;
        }

        for (RatingAspectMeta aspect : aspects) {
            ItemRatingInputBinding row = ItemRatingInputBinding.inflate(LayoutInflater.from(this),
                    binding.containerRatings, false);
            row.textAspectName.setText(aspect.name);
            // tag dipakai instrumentation test untuk memilih bar aspek tertentu
            row.ratingBar.setTag("aspect-" + aspect.key);

            Integer score = prefill.get(aspect.key);
            if (score != null) {
                row.ratingBar.setRating(score);
                row.textAspectValue.setText(String.format(Locale.US, "%d / 5", score));
            }

            row.ratingBar.setOnRatingBarChangeListener((bar, rating, fromUser) -> {
                if (rating > 0) {
                    row.textAspectValue.setText(String.format(Locale.US, "%d / 5", (int) rating));
                } else {
                    row.textAspectValue.setText("Belum dinilai");
                }
            });

            ratingBars.put(aspect.key, row.ratingBar);
            ratingLabels.put(aspect.key, row.textAspectValue);
            binding.containerRatings.addView(row.getRoot());
        }
    }

    private void submit() {
        binding.textError.setVisibility(View.GONE);

        Map<String, Integer> ratings = new HashMap<>();
        for (Map.Entry<String, RatingBar> entry : ratingBars.entrySet()) {
            int value = (int) entry.getValue().getRating();
            if (value > 0) {
                ratings.put(entry.getKey(), value);
            }
        }

        if (ratings.isEmpty()) {
            binding.textError.setText("Pilih minimal satu aspek untuk dinilai.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }

        String comment = binding.inputComment.getText() == null ? "" : binding.inputComment.getText().toString().trim();
        if (!comment.isEmpty() && comment.length() < 10) {
            binding.textError.setText("Komentar minimal 10 karakter bila diisi.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }

        List<String> pros = splitLines(binding.inputPros.getText());
        List<String> cons = splitLines(binding.inputCons.getText());

        if (pros.size() > 5 || cons.size() > 5) {
            binding.textError.setText("Maksimal 5 poin kelebihan dan 5 poin kekurangan.");
            binding.textError.setVisibility(View.VISIBLE);
            return;
        }

        ReviewPhoto photo = pickedPhotoBytes == null ? null
                : new ReviewPhoto(pickedPhotoBytes, pickedPhotoName, pickedPhotoMime);

        int visitIndex = binding.spinnerVisitTime.getSelectedItemPosition();
        String visitTime = (visitIndex > 0 && visitIndex < VISIT_TIME_KEYS.length)
                ? VISIT_TIME_KEYS[visitIndex] : null;
        boolean wouldReturn = binding.checkWouldReturn.isChecked();

        viewModel.submit(reviewId, placeSlug, ratings, comment.isEmpty() ? null : comment,
                pros, cons, photo, visitTime, wouldReturn);
    }

    private List<String> splitLines(CharSequence value) {
        List<String> result = new ArrayList<>();
        if (value == null) {
            return result;
        }
        for (String line : value.toString().split("\n")) {
            String trimmed = line.trim();
            if (!trimmed.isEmpty()) {
                result.add(trimmed);
            }
        }
        return result;
    }

    private void onSubmitted(Review review) {
        android.widget.Toast.makeText(this,
                reviewId > 0 ? "Review berhasil diperbarui." : "Review berhasil dipublikasikan.",
                android.widget.Toast.LENGTH_LONG).show();
        setResult(RESULT_OK);
        finish();
    }

    @Override
    protected void onDestroy() {
        super.onDestroy();
        ratingBars.clear();
        ratingLabels.clear();
        binding = null;
    }
}

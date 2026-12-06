package com.presidentuniversity.madfinal.ui.common;

import android.content.Context;

import androidx.appcompat.app.AlertDialog;

import com.presidentuniversity.madfinal.R;
import com.presidentuniversity.madfinal.data.model.Review;
import com.presidentuniversity.madfinal.data.repository.ReportRepository;
import com.presidentuniversity.madfinal.data.repository.ResultCallback;

import java.util.List;
import java.util.Map;

/** Dialog pelaporan review (spam / pelecehan / di luar topik / data pribadi). */
public final class ReportDialog {

    private static final String[] LABELS = {"Spam atau promosi", "Pelecehan / ujaran kebencian", "Di luar topik", "Memuat data pribadi", "Lainnya"};
    private static final String[] REASONS = {"spam", "abuse", "off_topic", "personal_info", "other"};

    private ReportDialog() {
    }

    public static void show(Context context, Review review) {
        new AlertDialog.Builder(context)
                .setTitle("Laporkan review")
                .setItems(LABELS, (dialog, which) -> submit(context, review, REASONS[which]))
                .setNegativeButton("Batal", null)
                .show();
    }

    private static void submit(Context context, Review review, String reason) {
        new ReportRepository().report(review.id, reason, null, new ResultCallback<Object>() {
            @Override
            public void onSuccess(Object data, com.presidentuniversity.madfinal.data.model.Meta meta, String message) {
                toast(context, message != null ? message : "Laporan diterima.");
            }

            @Override
            public void onError(String message, Map<String, List<String>> fieldErrors) {
                toast(context, message);
            }
        });
    }

    private static void toast(Context context, String message) {
        android.widget.Toast.makeText(context, message, android.widget.Toast.LENGTH_LONG).show();
    }
}

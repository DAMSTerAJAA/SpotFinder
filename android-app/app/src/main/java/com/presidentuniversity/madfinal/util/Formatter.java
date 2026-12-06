package com.presidentuniversity.madfinal.util;

import java.text.NumberFormat;
import java.text.ParseException;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.Locale;
import java.util.TimeZone;

public final class Formatter {

    private static final Locale ID = new Locale("id", "ID");

    private Formatter() {
    }

    public static String priceRange(Integer min, Integer max) {
        if (min == null) {
            return null;
        }
        NumberFormat format = NumberFormat.getIntegerInstance(ID);
        String low = format.format(min);
        if (max == null || max.equals(min)) {
            return "Rp" + low;
        }
        return "Rp" + low + " – Rp" + format.format(max);
    }

    public static String rating(Double rating, int count) {
        if (rating == null) {
            return "Belum ada rating";
        }
        return String.format(ID, "%.2f", rating) + " · " + count + " review";
    }

    public static String shortDate(String iso) {
        if (iso == null) {
            return "";
        }
        // Server mengirim ISO-8601 UTC, mis. 2026-12-04T20:22:40+00:00.
        String normalized = iso.replace("+00:00", "Z");
        SimpleDateFormat input = new SimpleDateFormat("yyyy-MM-dd'T'HH:mm:ss'Z'", Locale.US);
        input.setTimeZone(TimeZone.getTimeZone("UTC"));
        try {
            Date date = input.parse(normalized.length() > 20 ? normalized.substring(0, 20) : normalized);
            if (date == null) {
                return iso;
            }
            SimpleDateFormat output = new SimpleDateFormat("d MMM yyyy", ID);
            return output.format(date);
        } catch (ParseException e) {
            return iso;
        }
    }
}

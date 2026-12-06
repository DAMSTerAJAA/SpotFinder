package com.presidentuniversity.madfinal.util;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNull;

import org.junit.Test;

/**
 * Unit test JVM murni (tanpa emulator) untuk aturan tampilan yang rawan salah:
 * rating kosong tidak boleh menjadi "0", dan harga kosong tidak boleh menjadi "Rp0".
 */
public class FormatterTest {

    @Test
    public void priceRangeFormatsRupiah() {
        assertEquals("Rp15.000 – Rp35.000", Formatter.priceRange(15000, 35000));
    }

    @Test
    public void priceRangeFallsBackToSingleValue() {
        assertEquals("Rp15.000", Formatter.priceRange(15000, null));
        assertEquals("Rp15.000", Formatter.priceRange(15000, 15000));
    }

    @Test
    public void priceRangeReturnsNullWhenUnknown() {
        assertNull(Formatter.priceRange(null, null));
    }

    @Test
    public void ratingWithoutReviewsIsNotZero() {
        assertEquals("Belum ada rating", Formatter.rating(null, 0));
    }

    @Test
    public void ratingShowsTwoDecimalsAndCount() {
        assertEquals("4,17 · 3 review", Formatter.rating(4.17, 3));
    }

    @Test
    public void shortDateHandlesIsoWithTimezone() {
        // Format server: 2026-12-04T20:22:40+00:00 -> tanggal lokal (Asia/Jakarta) 5 Des 2026.
        String formatted = Formatter.shortDate("2026-12-04T20:22:40+00:00");
        assertEquals("5 Des 2026", formatted);
    }
}

package com.presidentuniversity.madfinal.data.model;

/**
 * Foto yang siap dikirim ke backend (sudah dibaca dari content URI).
 *
 * Disimpan sebagai byte[] karena isinya dibatasi 1 MB, sehingga aman
 * dikirim sekaligus sebagai multipart tanpa file sementara.
 */
public class ReviewPhoto {

    public final byte[] bytes;
    public final String fileName;
    public final String mimeType;

    public ReviewPhoto(byte[] bytes, String fileName, String mimeType) {
        this.bytes = bytes;
        this.fileName = fileName != null ? fileName : "review.jpg";
        this.mimeType = mimeType != null ? mimeType : "image/jpeg";
    }

    public int sizeBytes() {
        return bytes == null ? 0 : bytes.length;
    }
}

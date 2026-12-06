package com.presidentuniversity.madfinal.data.model;

import com.google.gson.annotations.SerializedName;

public class AspectScore {
    public String key;
    public String name;
    /** null berarti belum ada penilaian — bukan 0. */
    public Double score;
    @SerializedName("ratings_count") public int ratingsCount;

    public boolean hasScore() {
        return score != null && ratingsCount > 0;
    }
}

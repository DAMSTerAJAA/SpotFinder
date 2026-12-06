package com.presidentuniversity.madfinal.data.model;

import com.google.gson.annotations.SerializedName;

public class Meta {
    public int page;
    @SerializedName("per_page") public int perPage;
    public int total;
    @SerializedName("last_page") public int lastPage;

    public boolean hasMore() {
        return page < lastPage;
    }
}

package com.presidentuniversity.madfinal.data.model;

import com.google.gson.annotations.SerializedName;

import java.util.List;

public class PlaceDetail {
    public int id;
    public String name;
    public String slug;
    public Category category;
    public String description;
    public String address;
    public String area;
    @SerializedName("price_min") public Integer priceMin;
    @SerializedName("price_max") public Integer priceMax;
    @SerializedName("opening_hours") public String openingHours;
    @SerializedName("rating_average") public Double ratingAverage;
    @SerializedName("reviews_count") public int reviewsCount;
    @SerializedName("image_url") public String imageUrl;
    public List<FacilityItem> facilities;
    @SerializedName("aspect_scores") public List<AspectScore> aspectScores;
    public ReviewSummary summary;
    @SerializedName("is_favorite") public boolean isFavorite;
}

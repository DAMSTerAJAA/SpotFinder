package com.presidentuniversity.madfinal.data.model;

import com.google.gson.annotations.SerializedName;

import java.util.List;

public class Review {
    public int id;
    @SerializedName("place_id") public int placeId;
    @SerializedName("place_name") public String placeName;
    public User user;
    @SerializedName("rating_average") public Double ratingAverage;
    public List<ReviewRating> ratings;
    public List<String> pros;
    public List<String> cons;
    public String comment;
    public String status;
    @SerializedName("photo_url") public String photoUrl;
    @SerializedName("photo_size") public Integer photoSize;
    @SerializedName("visit_time") public String visitTime;
    @SerializedName("would_return") public Boolean wouldReturn;
    @SerializedName("is_mine") public boolean isMine;
    @SerializedName("created_at") public String createdAt;
    @SerializedName("updated_at") public String updatedAt;
}

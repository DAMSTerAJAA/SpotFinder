package com.presidentuniversity.madfinal.data.model;

import com.google.gson.annotations.SerializedName;

public class User {
    public int id;
    public String name;
    public String email;
    public String role;
    @SerializedName("is_blocked") public boolean isBlocked;
}

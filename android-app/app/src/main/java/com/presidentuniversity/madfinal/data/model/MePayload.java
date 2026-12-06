package com.presidentuniversity.madfinal.data.model;

public class MePayload {
    public User user;
    public Stats stats;

    public static class Stats {
        public int reviews;
        public int favorites;
    }
}

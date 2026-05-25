package com.example.model;

import com.google.gson.annotations.SerializedName;

public class Banner {
    @SerializedName("id")
    private int id;
    
    @SerializedName("banner_image_url")
    private String bannerImageUrl;
    
    @SerializedName("target_movie_id")
    private int targetMovieId;

    public Banner(int id, String bannerImageUrl, int targetMovieId) {
        this.id = id;
        this.bannerImageUrl = bannerImageUrl;
        this.targetMovieId = targetMovieId;
    }

    public int getId() { return id; }
    public String getBannerImageUrl() { return bannerImageUrl; }
    public int getTargetMovieId() { return targetMovieId; }
}

package com.example.model;

import com.google.gson.annotations.SerializedName;

public class Movie {
    @SerializedName("id")
    private int id;
    
    @SerializedName("title")
    private String title;
    
    @SerializedName("poster_url")
    private String posterUrl;
    
    @SerializedName("description")
    private String description;
    
    @SerializedName("rating")
    private double rating;
    
    @SerializedName("release_year")
    private int releaseYear;
    
    @SerializedName("category_id")
    private int categoryId;
    
    @SerializedName("watch_link")
    private String watchLink;
    
    @SerializedName("category_name")
    private String categoryName;

    // Constructor
    public Movie(int id, String title, String posterUrl, String description, double rating, int releaseYear, int categoryId, String watchLink, String categoryName) {
        this.id = id;
        this.title = title;
        this.posterUrl = posterUrl;
        this.description = description;
        this.rating = rating;
        this.releaseYear = releaseYear;
        this.categoryId = categoryId;
        this.watchLink = watchLink;
        this.categoryName = categoryName;
    }

    // Getters and Setters
    public int getId() { return id; }
    public String getTitle() { return title; }
    public String getPosterUrl() { return posterUrl; }
    public String getDescription() { return description; }
    public double getRating() { return rating; }
    public int getReleaseYear() { return releaseYear; }
    public int getCategoryId() { return categoryId; }
    public String getWatchLink() { return watchLink; }
    public String getCategoryName() { return categoryName; }
}

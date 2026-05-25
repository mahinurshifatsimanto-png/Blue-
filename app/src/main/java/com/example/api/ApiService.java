package com.example.api;

import com.example.model.Banner;
import com.example.model.Category;
import com.example.model.Movie;

import java.util.List;

import retrofit2.Call;
import retrofit2.http.GET;
import retrofit2.http.Query;

public interface ApiService {
    @GET("api/movies.php")
    Call<List<Movie>> getMovies();

    @GET("api/movies.php")
    Call<List<Movie>> getMoviesByCategory(@Query("cat") int catId);

    @GET("api/movies.php")
    Call<Movie> getMovieById(@Query("id") int movieId);

    @GET("api/categories.php")
    Call<List<Category>> getCategories();

    @GET("api/banners.php")
    Call<List<Banner>> getBanners();

    @GET("api/search.php")
    Call<List<Movie>> searchMovies(@Query("q") String query);
}

package com.example;

import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.bumptech.glide.Glide;
import com.example.model.Movie;
import com.example.api.ApiClient;
import com.example.api.ApiService;

import java.util.ArrayList;
import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class MovieDetailActivity extends AppCompatActivity {

    private ImageView detailPoster, btnBackArrow;
    private TextView toolbarTitle, movieYear, movieGenre, movieTitle, movieRating, movieDescription;
    private Button btnWatchNow;
    
    private ApiService apiService;
    private String watchLink = "";

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_movie_detail);

        apiService = ApiClient.getService();

        detailPoster = findViewById(R.id.detail_movie_poster);
        btnBackArrow = findViewById(R.id.btn_back_arrow_detail);
        toolbarTitle = findViewById(R.id.detail_toolbar_title);
        movieYear = findViewById(R.id.detail_movie_year);
        movieGenre = findViewById(R.id.detail_movie_genre);
        movieTitle = findViewById(R.id.detail_movie_title);
        movieRating = findViewById(R.id.detail_movie_rating);
        movieDescription = findViewById(R.id.detail_movie_description);
        btnWatchNow = findViewById(R.id.btn_watch_now);

        btnBackArrow.setOnClickListener(v -> finish());

        int movieId = getIntent().getIntExtra("MOVIE_ID", 1);
        loadMovieDetails(movieId);
    }

    private void loadMovieDetails(int id) {
        apiService.getMovieById(id).enqueue(new Callback<Movie>() {
            @Override
            public void onResponse(Call<Movie> call, Response<Movie> response) {
                if (response.isSuccessful() && response.body() != null) {
                    bindMovie(response.body());
                } else {
                    loadFallbackDetails(id);
                }
            }

            @Override
            public void onFailure(Call<Movie> call, Throwable t) {
                loadFallbackDetails(id);
            }
        });
    }

    private void bindMovie(Movie movie) {
        if (movie == null) return;
        
        toolbarTitle.setText(movie.getTitle());
        movieTitle.setText(movie.getTitle());
        movieYear.setText(String.valueOf(movie.getReleaseYear()));
        movieGenre.setText(movie.getCategoryName() != null ? movie.getCategoryName() : "Cinema Feature");
        movieRating.setText(String.format("%.1f / 10", movie.getRating()));
        movieDescription.setText(movie.getDescription());
        
        watchLink = movie.getWatchLink();

        Glide.with(this)
                .load(movie.getPosterUrl())
                .placeholder(android.R.drawable.gallery_thumb)
                .error(android.R.drawable.ic_dialog_alert)
                .into(detailPoster);

        btnWatchNow.setOnClickListener(v -> {
            if (watchLink != null && !watchLink.isEmpty()) {
                try {
                    Intent browseIntent = new Intent(Intent.ACTION_VIEW, Uri.parse(watchLink));
                    startActivity(browseIntent);
                } catch (Exception e) {
                    Toast.makeText(this, "Unable to load links, check your redirect apps.", Toast.LENGTH_SHORT).show();
                }
            } else {
                Toast.makeText(this, "Watch Link is not available for this index point.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void loadFallbackDetails(int id) {
        List<Movie> localList = getLocalMovies();
        Movie matched = null;
        for (Movie m : localList) {
            if (m.getId() == id) {
                matched = m;
                break;
            }
        }
        if (matched != null) {
            bindMovie(matched);
        } else {
            Toast.makeText(this, "Film record not found.", Toast.LENGTH_SHORT).show();
            finish();
        }
    }

    private List<Movie> getLocalMovies() {
        List<Movie> list = new ArrayList<>();
        list.add(new Movie(1, "Interstellar", "https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=500&q=80", "A team of explorers travel through a wormhole in space in an attempt to ensure humanity's survival under devastating earth conditions.", 8.7, 2014, 2, "https://www.youtube.com/watch?v=zSWdZVtXT7E", "Sci-Fi & Fantasy"));
        list.add(new Movie(2, "The Dark Knight", "https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?w=500&q=80", "When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.", 9.0, 2008, 1, "https://www.youtube.com/watch?v=EXeTwQWrcwY", "Action & Thriller"));
        list.add(new Movie(3, "Inception", "https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500&q=80", "A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.", 8.8, 2010, 2, "https://www.youtube.com/watch?v=YoHD9XEInc0", "Sci-Fi & Fantasy"));
        list.add(new Movie(4, "The Matrix", "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=500&q=80", "When a beautiful stranger leads computer hacker Neo to a forbidding underworld, he discovers the shocking truth--the life he knows is the elaborate deception of an evil cyber-intelligence.", 8.7, 1999, 2, "https://www.youtube.com/watch?v=vKQi3bBA1y8", "Sci-Fi & Fantasy"));
        list.add(new Movie(5, "Spirited Away", "https://images.unsplash.com/photo-1578632767115-351597cf2477?w=500&q=80", "During her family's move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches, and spirits, and where humans are changed into beasts.", 8.6, 2001, 3, "https://www.youtube.com/watch?v=ByXuk9QqQkk", "Drama & Romance"));
        list.add(new Movie(6, "Superbad", "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=500&q=80", "Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-fueled party goes awry.", 7.6, 2007, 4, "https://www.youtube.com/watch?v=4eaZ_ade6_E", "Comedy"));
        return list;
    }
}

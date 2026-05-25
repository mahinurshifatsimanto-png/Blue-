package com.example;

import android.os.Bundle;
import android.view.View;
import android.view.WindowManager;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.GridLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.example.adapter.CategoryAdapter;
import com.example.adapter.MovieAdapter;
import com.example.model.Category;
import com.example.model.Movie;
import com.example.api.ApiClient;
import com.example.api.ApiService;

import java.util.ArrayList;
import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class CategoryActivity extends AppCompatActivity {

    private ImageView btnBackArrow;
    private TextView toolbarTitle;
    private RecyclerView categoriesGrid, moviesGrid;
    private LinearLayout containerEmpty;
    
    private ApiService apiService;
    private boolean isViewingMovies = false;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_category);

        apiService = ApiClient.getService();

        btnBackArrow = findViewById(R.id.btn_back_arrow_cat);
        toolbarTitle = findViewById(R.id.cat_title);
        categoriesGrid = findViewById(R.id.categories_recycler_grid);
        moviesGrid = findViewById(R.id.movies_filtered_recycler_grid);
        containerEmpty = findViewById(R.id.container_empty_cat);

        // Grid Layout managers (Categories 1 column is clean, movies 2 columns is perfect)
        categoriesGrid.setLayoutManager(new GridLayoutManager(this, 1));
        moviesGrid.setLayoutManager(new GridLayoutManager(this, 2));

        btnBackArrow.setOnClickListener(v -> handleBackNavigation());

        loadAllCategories();
    }

    private void loadAllCategories() {
        apiService.getCategories().enqueue(new Callback<List<Category>>() {
            @Override
            public void onResponse(Call<List<Category>> call, Response<List<Category>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    bindCategories(response.body());
                } else {
                    loadFallbackCategories();
                }
            }

            @Override
            public void onFailure(Call<List<Category>> call, Throwable t) {
                loadFallbackCategories();
            }
        });
    }

    private void bindCategories(List<Category> categories) {
        toolbarTitle.setText("Browse Genres");
        categoriesGrid.setVisibility(View.VISIBLE);
        moviesGrid.setVisibility(View.GONE);
        containerEmpty.setVisibility(View.GONE);
        isViewingMovies = false;

        CategoryAdapter adapter = new CategoryAdapter(this, categories, targetCat -> {
            loadMoviesForCategory(targetCat);
        });
        categoriesGrid.setAdapter(adapter);
    }

    private void loadFallbackCategories() {
        List<Category> fallback = new ArrayList<>();
        fallback.add(new Category(1, "Action & Thriller"));
        fallback.add(new Category(2, "Sci-Fi & Fantasy"));
        fallback.add(new Category(3, "Drama & Romance"));
        fallback.add(new Category(4, "Comedy"));
        bindCategories(fallback);
    }

    private void loadMoviesForCategory(Category category) {
        toolbarTitle.setText(category.getCategoryName());
        categoriesGrid.setVisibility(View.GONE);
        isViewingMovies = true;

        apiService.getMoviesByCategory(category.getId()).enqueue(new Callback<List<Movie>>() {
            @Override
            public void onResponse(Call<List<Movie>> call, Response<List<Movie>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    displayFilteredMovies(response.body());
                } else {
                    loadFallbackMoviesByCategory(category.getId());
                }
            }

            @Override
            public void onFailure(Call<List<Movie>> call, Throwable t) {
                loadFallbackMoviesByCategory(category.getId());
            }
        });
    }

    private void displayFilteredMovies(List<Movie> movies) {
        containerEmpty.setVisibility(View.GONE);
        moviesGrid.setVisibility(View.VISIBLE);
        moviesGrid.setAdapter(new MovieAdapter(this, movies));
    }

    private void loadFallbackMoviesByCategory(int categoryId) {
        List<Movie> localList = getLocalMovies();
        List<Movie> filtered = new ArrayList<>();
        for (Movie m : localList) {
            if (m.getCategoryId() == categoryId) {
                filtered.add(m);
            }
        }

        if (!filtered.isEmpty()) {
            displayFilteredMovies(filtered);
        } else {
            moviesGrid.setVisibility(View.GONE);
            containerEmpty.setVisibility(View.VISIBLE);
        }
    }

    private void handleBackNavigation() {
        if (isViewingMovies) {
            // Reset state to global browse
            loadAllCategories();
        } else {
            finish();
        }
    }

    @Override
    public void onBackPressed() {
        if (isViewingMovies) {
            loadAllCategories();
        } else {
            super.onBackPressed();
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

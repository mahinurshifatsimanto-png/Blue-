package com.example;

import android.content.Intent;
import android.graphics.Typeface;
import android.os.Bundle;
import android.view.ViewGroup;
import android.view.WindowManager;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;
import androidx.viewpager2.widget.ViewPager2;

import com.example.model.Banner;
import com.example.model.Category;
import com.example.model.Movie;
import com.example.api.ApiClient;
import com.example.api.ApiService;
import com.example.adapter.BannerAdapter;
import com.example.adapter.MovieAdapter;
import com.google.android.material.bottomnavigation.BottomNavigationView;

import java.util.ArrayList;
import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class MainActivity extends AppCompatActivity {

    private ViewPager2 bannerViewPager;
    private LinearLayout categoriesContainer;
    private BottomNavigationView bottomNav;
    private ImageView btnSearchIcon;
    private ApiService apiService;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE to avoid screenshots/recordings
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_main);

        apiService = ApiClient.getService();

        bannerViewPager = findViewById(R.id.banner_viewpager);
        categoriesContainer = findViewById(R.id.categories_vertical_container);
        bottomNav = findViewById(R.id.bottom_navigation);
        btnSearchIcon = findViewById(R.id.btn_search_icon);

        // Pre-select home tab in bottom nav
        bottomNav.setSelectedItemId(R.id.nav_home);

        // Header search shortcut
        btnSearchIcon.setOnClickListener(v -> {
            startActivity(new Intent(MainActivity.this, SearchActivity.class));
        });

        // Bottom nav triggers
        bottomNav.setOnItemSelectedListener(item -> {
            int itemId = item.getItemId();
            if (itemId == R.id.nav_search) {
                startActivity(new Intent(MainActivity.this, SearchActivity.class));
                return true;
            } else if (itemId == R.id.nav_categories) {
                startActivity(new Intent(MainActivity.this, CategoryActivity.class));
                return true;
            } else if (itemId == R.id.nav_profile) {
                startActivity(new Intent(MainActivity.this, ProfileActivity.class));
                return true;
            }
            return true;
        });

        loadBanners();
        loadHomeFeed();
    }

    private void loadBanners() {
        apiService.getBanners().enqueue(new Callback<List<Banner>>() {
            @Override
            public void onResponse(Call<List<Banner>> call, Response<List<Banner>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    BannerAdapter adapter = new BannerAdapter(MainActivity.this, response.body());
                    bannerViewPager.setAdapter(adapter);
                } else {
                    loadFallbackBanners();
                }
            }

            @Override
            public void onFailure(Call<List<Banner>> call, Throwable t) {
                loadFallbackBanners();
            }
        });
    }

    private void loadFallbackBanners() {
        // Fallback for immediate elegant runtime if backend not yet running offline.
        List<Banner> fallbacks = new ArrayList<>();
        fallbacks.add(new Banner(1, "https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=1080&q=80", 3));
        fallbacks.add(new Banner(2, "https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=1080&q=80", 1));
        fallbacks.add(new Banner(3, "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=1080&q=80", 4));
        BannerAdapter adapter = new BannerAdapter(MainActivity.this, fallbacks);
        bannerViewPager.setAdapter(adapter);
    }

    private void loadHomeFeed() {
        apiService.getCategories().enqueue(new Callback<List<Category>>() {
            @Override
            public void onResponse(Call<List<Category>> call, Response<List<Category>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    categoriesContainer.removeAllViews();
                    for (Category category : response.body()) {
                        createCategorySection(category);
                    }
                } else {
                    loadFallbackFeed();
                }
            }

            @Override
            public void onFailure(Call<List<Category>> call, Throwable t) {
                loadFallbackFeed();
            }
        });
    }

    private void createCategorySection(Category category) {
        // 1. Programmatically inflate the title text with deep Red-Pink styling
        TextView titleView = new TextView(this);
        titleView.setText(category.getCategoryName());
        titleView.setTextSize(17);
        titleView.setTypeface(null, Typeface.BOLD);
        titleView.setTextColor(ContextCompat.getColor(this, R.color.primary));
        LinearLayout.LayoutParams titleParams = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT
        );
        titleParams.setMargins(40, 36, 40, 8);
        titleView.setLayoutParams(titleParams);
        categoriesContainer.addView(titleView);

        // 2. Programmatically inflate a horizontal RecyclerView with linear adapter flow
        RecyclerView itemRecycler = new RecyclerView(this);
        itemRecycler.setLayoutParams(new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT
        ));
        itemRecycler.setLayoutManager(new LinearLayoutManager(this, RecyclerView.HORIZONTAL, false));
        categoriesContainer.addView(itemRecycler);

        // 3. Request movies within this category
        apiService.getMoviesByCategory(category.getId()).enqueue(new Callback<List<Movie>>() {
            @Override
            public void onResponse(Call<List<Movie>> call, Response<List<Movie>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    itemRecycler.setAdapter(new MovieAdapter(MainActivity.this, response.body()));
                } else {
                    // Fallback filtering
                    loadFallbackCategoryMovies(category.getId(), itemRecycler);
                }
            }

            @Override
            public void onFailure(Call<List<Movie>> call, Throwable t) {
                loadFallbackCategoryMovies(category.getId(), itemRecycler);
            }
        });
    }

    private void loadFallbackCategoryMovies(int categoryId, RecyclerView recyclerView) {
        List<Movie> localMovies = getLocalMovies();
        List<Movie> filtered = new ArrayList<>();
        for (Movie m : localMovies) {
            if (m.getCategoryId() == categoryId) {
                filtered.add(m);
            }
        }
        if (!filtered.isEmpty()) {
            recyclerView.setAdapter(new MovieAdapter(MainActivity.this, filtered));
        }
    }

    private void loadFallbackFeed() {
        categoriesContainer.removeAllViews();
        List<Category> defaultCategories = new ArrayList<>();
        defaultCategories.add(new Category(1, "Action & Thriller"));
        defaultCategories.add(new Category(2, "Sci-Fi & Fantasy"));
        defaultCategories.add(new Category(3, "Drama & Romance"));
        defaultCategories.add(new Category(4, "Comedy"));

        for (Category cat : defaultCategories) {
            createCategorySection(cat);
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

    @Override
    protected void onResume() {
        super.onResume();
        // Keep correct active indicator selections relative to back stack transitions
        bottomNav.setSelectedItemId(R.id.nav_home);
    }
}

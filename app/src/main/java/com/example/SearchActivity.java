package com.example;

import android.os.Bundle;
import android.text.Editable;
import android.text.TextWatcher;
import android.view.View;
import android.view.WindowManager;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.GridLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.example.adapter.MovieAdapter;
import com.example.api.ApiClient;
import com.example.api.ApiService;
import com.example.model.Movie;

import java.util.ArrayList;
import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class SearchActivity extends AppCompatActivity {

    private ImageView btnBackArrow, btnClearSearch;
    private EditText etSearchInput;
    private RecyclerView resultsRecycler;
    private LinearLayout containerEmpty;
    private TextView placeholderTitle, placeholderSubtitle;
    private ImageView placeholderIcon;

    private ApiService apiService;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_search);

        apiService = ApiClient.getService();

        btnBackArrow = findViewById(R.id.btn_back_arrow_search);
        btnClearSearch = findViewById(R.id.btn_clear_search);
        etSearchInput = findViewById(R.id.et_search_input);
        resultsRecycler = findViewById(R.id.search_results_recycler);
        containerEmpty = findViewById(R.id.container_empty_search);
        placeholderIcon = findViewById(R.id.search_placeholder_icon);
        placeholderTitle = findViewById(R.id.search_placeholder_title);
        placeholderSubtitle = findViewById(R.id.search_placeholder_subtitle);

        btnBackArrow.setOnClickListener(v -> finish());
        btnClearSearch.setOnClickListener(v -> etSearchInput.setText(""));

        // Setup 2-column poster grid for results
        resultsRecycler.setLayoutManager(new GridLayoutManager(this, 2));

        etSearchInput.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {}

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {
                String query = s.toString().trim();
                if (!query.isEmpty()) {
                    btnClearSearch.setVisibility(View.VISIBLE);
                    performSearch(query);
                } else {
                    btnClearSearch.setVisibility(View.GONE);
                    showEmptyPlaceholder("Explore Movies", "Type above to search keywords in blue watch.", false);
                }
            }

            @Override
            public void afterTextChanged(Editable s) {}
        });
    }

    private void performSearch(String query) {
        apiService.searchMovies(query).enqueue(new Callback<List<Movie>>() {
            @Override
            public void onResponse(Call<List<Movie>> call, Response<List<Movie>> response) {
                if (response.isSuccessful() && response.body() != null && !response.body().isEmpty()) {
                    displayResults(response.body());
                } else {
                    performFallbackSearch(query);
                }
            }

            @Override
            public void onFailure(Call<List<Movie>> call, Throwable t) {
                performFallbackSearch(query);
            }
        });
    }

    private void displayResults(List<Movie> movies) {
        containerEmpty.setVisibility(View.GONE);
        resultsRecycler.setVisibility(View.VISIBLE);
        
        MovieAdapter adapter = new MovieAdapter(this, movies);
        resultsRecycler.setAdapter(adapter);
    }

    private void performFallbackSearch(String query) {
        List<Movie> localList = getLocalMovies();
        List<Movie> matched = new ArrayList<>();
        for (Movie m : localList) {
            if (m.getTitle().toLowerCase().contains(query.toLowerCase()) || 
                m.getDescription().toLowerCase().contains(query.toLowerCase())) {
                matched.add(m);
            }
        }

        if (!matched.isEmpty()) {
            displayResults(matched);
        } else {
            showEmptyPlaceholder("No Results Found", "We couldn't find matching movies for \"" + query + "\"", true);
        }
    }

    private void showEmptyPlaceholder(String title, String subtitle, boolean isError) {
        resultsRecycler.setVisibility(View.GONE);
        containerEmpty.setVisibility(View.VISIBLE);
        
        placeholderTitle.setText(title);
        placeholderSubtitle.setText(subtitle);
        
        if (isError) {
            placeholderIcon.setImageResource(android.R.drawable.ic_dialog_alert);
        } else {
            placeholderIcon.setImageResource(android.R.drawable.ic_menu_search);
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

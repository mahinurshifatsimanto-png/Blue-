package com.example.adapter;

import android.content.Context;
import android.content.Intent;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.example.R;
import com.example.MovieDetailActivity;
import com.example.model.Movie;

import java.util.List;

public class MovieAdapter extends RecyclerView.Adapter<MovieAdapter.MovieViewHolder> {

    private final Context context;
    private final List<Movie> movieList;

    public MovieAdapter(Context context, List<Movie> movieList) {
        this.context = context;
        this.movieList = movieList;
    }

    @NonNull
    @Override
    public MovieViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_movie_poster, parent, false);
        return new MovieViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull MovieViewHolder holder, int position) {
        Movie movie = movieList.get(position);
        holder.titleText.setText(movie.getTitle());
        holder.yearText.setText(String.valueOf(movie.getReleaseYear()));
        holder.badgeRating.setText(String.format("%.1f", movie.getRating()));

        // Use Glide with simple placeholders
        Glide.with(context)
                .load(movie.getPosterUrl())
                .placeholder(android.R.drawable.gallery_thumb)
                .error(android.R.drawable.ic_dialog_info)
                .into(holder.posterImg);

        // Click launches detail screen
        holder.itemView.setOnClickListener(v -> {
            Intent intent = new Intent(context, MovieDetailActivity.class);
            intent.putExtra("MOVIE_ID", movie.getId());
            context.startActivity(intent);
        });
    }

    @Override
    public int getItemCount() {
        return movieList.size();
    }

    public static class MovieViewHolder extends RecyclerView.ViewHolder {
        ImageView posterImg;
        TextView titleText, yearText, badgeRating;

        public MovieViewHolder(@NonNull View itemView) {
            super(itemView);
            posterImg = itemView.findViewById(R.id.movie_poster_img);
            titleText = itemView.findViewById(R.id.movie_title_text);
            yearText = itemView.findViewById(R.id.movie_year_text);
            badgeRating = itemView.findViewById(R.id.movie_badge_rating);
        }
    }
}

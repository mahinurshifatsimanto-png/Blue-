package com.example.adapter;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.example.R;
import com.example.model.Category;

import java.util.List;

public class CategoryAdapter extends RecyclerView.Adapter<CategoryAdapter.CategoryViewHolder> {

    public interface OnCategoryClickListener {
        void onCategoryClick(Category category);
    }

    private final Context context;
    private final List<Category> categoryList;
    private final OnCategoryClickListener listener;

    public CategoryAdapter(Context context, List<Category> categoryList, OnCategoryClickListener listener) {
        this.context = context;
        this.categoryList = categoryList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public CategoryViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_category, parent, false);
        return new CategoryViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull CategoryViewHolder holder, int position) {
        Category category = categoryList.get(position);
        holder.titleText.setText(category.getCategoryName());

        // Decorative different icon mappings depending on index or title names
        if (category.getCategoryName().toLowerCase().contains("action")) {
            holder.decoIcon.setImageResource(android.R.drawable.ic_media_play);
        } else if (category.getCategoryName().toLowerCase().contains("sci-fi") || category.getCategoryName().toLowerCase().contains("fantasy")) {
            holder.decoIcon.setImageResource(android.R.drawable.btn_star_big_on);
        } else if (category.getCategoryName().toLowerCase().contains("drama") || category.getCategoryName().toLowerCase().contains("romance")) {
            holder.decoIcon.setImageResource(android.R.drawable.btn_star_big_off);
        } else {
            holder.decoIcon.setImageResource(android.R.drawable.ic_menu_slideshow);
        }

        holder.itemView.setOnClickListener(v -> {
            if (listener != null) {
                listener.onCategoryClick(category);
            }
        });
    }

    @Override
    public int getItemCount() {
        return categoryList.size();
    }

    public static class CategoryViewHolder extends RecyclerView.ViewHolder {
        ImageView decoIcon;
        TextView titleText;

        public CategoryViewHolder(@NonNull View itemView) {
            super(itemView);
            decoIcon = itemView.findViewById(R.id.category_decor_icon);
            titleText = itemView.findViewById(R.id.category_label_title);
        }
    }
}

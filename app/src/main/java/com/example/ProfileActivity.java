package com.example;

import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

public class ProfileActivity extends AppCompatActivity {

    private ImageView btnBackArrow;
    private TextView tvName, tvEmail;
    private Button btnLogout;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_profile);

        btnBackArrow = findViewById(R.id.btn_back_arrow_profile);
        tvName = findViewById(R.id.tv_profile_name);
        tvEmail = findViewById(R.id.tv_profile_email);
        btnLogout = findViewById(R.id.btn_logout);

        btnBackArrow.setOnClickListener(v -> finish());

        // Read SharedPreferences session variables
        SharedPreferences pref = getSharedPreferences("blue_watch_pref", MODE_PRIVATE);
        String name = pref.getString("USER_NAME", "Cinema Streamer");
        String email = pref.getString("USER_EMAIL", "example@bluewatch.com");

        tvName.setText(name);
        tvEmail.setText(email);

        btnLogout.setOnClickListener(v -> {
            // Nullify session data
            SharedPreferences.Editor editor = getSharedPreferences("blue_watch_pref", MODE_PRIVATE).edit();
            editor.putBoolean("IS_LOGGED_IN", false);
            editor.putString("USER_EMAIL", "");
            editor.putString("USER_NAME", "");
            editor.apply();

            Toast.makeText(this, "Logged out successfully!", Toast.LENGTH_SHORT).show();
            
            // Back to Login with clear task flags
            Intent intent = new Intent(ProfileActivity.this, LoginActivity.class);
            intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
            startActivity(intent);
            finish();
        });
    }
}

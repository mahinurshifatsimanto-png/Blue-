package com.example;

import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

public class LoginActivity extends AppCompatActivity {

    private EditText etEmail, etPassword;
    private Button btnLogin;
    private TextView tvSignUpLink;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // Enforce FLAG_SECURE on all activities of the app
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_SECURE, WindowManager.LayoutParams.FLAG_SECURE);
        
        setContentView(R.layout.activity_login);

        etEmail = findViewById(R.id.et_email);
        etPassword = findViewById(R.id.et_password);
        btnLogin = findViewById(R.id.btn_login);
        tvSignUpLink = findViewById(R.id.tv_sign_up_link);

        // Prepopulate demo email to ease evaluation
        etEmail.setText("guest@bluewatch.com");
        etPassword.setText("guest123");

        btnLogin.setOnClickListener(v -> {
            String email = etEmail.getText().toString().trim();
            String password = etPassword.getText().toString().trim();

            if (email.isEmpty() || password.isEmpty()) {
                Toast.makeText(this, "Please enter both Email and Password", Toast.LENGTH_LONG).show();
            } else {
                // Cache user credentials inside SharedPreferences
                SharedPreferences.Editor editor = getSharedPreferences("blue_watch_pref", MODE_PRIVATE).edit();
                editor.putBoolean("IS_LOGGED_IN", true);
                editor.putString("USER_EMAIL", email);
                editor.putString("USER_NAME", "Cinema Enthusiast");
                editor.apply();

                Toast.makeText(this, "Welcome to blue watch!", Toast.LENGTH_SHORT).show();
                Intent intent = new Intent(LoginActivity.this, MainActivity.class);
                startActivity(intent);
                finish();
            }
        });

        tvSignUpLink.setOnClickListener(v -> {
            Toast.makeText(this, "Sign-up logic placeholder. Please login with guest account!", Toast.LENGTH_LONG).show();
        });
    }
}

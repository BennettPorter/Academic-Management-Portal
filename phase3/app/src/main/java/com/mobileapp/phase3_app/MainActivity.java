package com.mobileapp.phase3_app;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.LinearLayout;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.fragment.app.Fragment;
import androidx.fragment.app.FragmentTransaction;

import java.io.BufferedReader;
import java.io.Console;
import java.io.FileReader;
import java.io.IOException;
import java.io.InputStreamReader;
import java.net.HttpURLConnection;
import java.net.URL;

public class MainActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });


        android.widget.Button loginButton = findViewById(R.id.login_button);
        android.widget.Button forgetButton = findViewById(R.id.forgot_button);
        android.widget.Button changeButton = findViewById(R.id.change_button);
        android.widget.EditText idText = findViewById(R.id.enter_text_id);
        android.widget.EditText passText = findViewById(R.id.enter_text_password);
        loginButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String id = idText.getText().toString();
                String password = passText.getText().toString();
                java.io.InputStream is = getResources().openRawResource(R.raw.dbii_user_data);
                InputStreamReader isr = new InputStreamReader(is);
                BufferedReader br = new BufferedReader(isr, 8192);

                try {
                    String test;
                    while (true) {
                        test = br.readLine();
                        // readLine() returns null if no more lines in the file
                        if (test == null)
                            break;
                        String[] temp = test.split(" ");
                        if (temp[1].equals(id) && temp[2].equals(password)) {
                            Intent i = new Intent(MainActivity.this, StudentActivity.class);
                            i.putExtra("id",id);
                            startActivity(i);
                        }

                    }
                    isr.close();
                    is.close();
                    br.close();
                } catch (IOException e) {
                    e.printStackTrace();
                }
            }
        });
        /*
        new Thread(() -> {
            try {

                URL url = new URL("http://10.0.2.2/getClassrooms.php");

                HttpURLConnection conn =
                        (HttpURLConnection) url.openConnection();

                conn.setRequestMethod("GET");

                BufferedReader reader =
                        new BufferedReader(
                                new InputStreamReader(conn.getInputStream()));

                String line;
                StringBuilder result = new StringBuilder();

                while ((line = reader.readLine()) != null) {
                    result.append(line);
                }

                reader.close();

                Log.d("PHP_RESULT", result.toString());

            } catch (Exception e) {
                Log.d("ERROR", e.toString());
            }
        }).start();
        */
    }
}
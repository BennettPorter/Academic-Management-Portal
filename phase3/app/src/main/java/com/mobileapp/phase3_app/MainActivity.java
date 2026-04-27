package com.mobileapp.phase3_app;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import java.io.BufferedReader;
import java.io.File;
import java.io.FileOutputStream;
import java.io.FileReader;
import java.io.FileWriter;
import java.io.IOException;
import java.io.InputStream;
import java.io.InputStreamReader;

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

        File file = new File(getFilesDir(), "dbii_user_data.txt");

        if (!file.exists()) {
            try {
                InputStream is = getResources().openRawResource(R.raw.dbii_user_data);
                FileOutputStream fos = new FileOutputStream(file);

                byte[] buffer = new byte[1024];
                int length;

                while ((length = is.read(buffer)) > 0) {
                    fos.write(buffer, 0, length);
                }

                fos.close();
                is.close();
            } catch (IOException e) {
                e.printStackTrace();
            }
        }

        android.widget.Button loginButton = findViewById(R.id.login_button);
        android.widget.Button forgotButton = findViewById(R.id.forgot_button);
        android.widget.Button changeButton = findViewById(R.id.change_button);
        android.widget.EditText idText = findViewById(R.id.enter_text_id);
        android.widget.EditText passText = findViewById(R.id.enter_text_password);
        android.widget.EditText forgotEmail = findViewById(R.id.forgot_text_email);
        android.widget.EditText changeId = findViewById(R.id.change_password_id);
        android.widget.EditText changeEmail = findViewById(R.id.change_password_email);
        android.widget.EditText changePass = findViewById(R.id.change_password_new_password);
        android.widget.TextView results = findViewById(R.id.results);

        loginButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String id = idText.getText().toString().trim();
                String password = passText.getText().toString().trim();

                if (id.isEmpty() || password.isEmpty()) {
                    results.setText("Input a valid ID and Password");
                    return;
                }

                File file = new File(getFilesDir(), "dbii_user_data.txt");
                boolean admin = false;
                boolean instructor = false;
                boolean student = false;

                try {
                    BufferedReader br = new BufferedReader(new FileReader(file));
                    String test;

                    label:
                    while ((test = br.readLine()) != null) {
                        String[] temp = test.trim().split("\\s+");
                        if (temp.length >= 3) {
                            if(temp[1].equals(id) && temp[2].equals(password)) {
                                switch (temp[1].substring(0, 1)) {
                                    case "A":
                                        admin = true;
                                        break label;
                                    case "I":
                                        instructor = true;
                                        break label;
                                    case "S":
                                        student = true;
                                        break label;
                                }
                            }
                        }
                    }
                    br.close();
                } catch (IOException e) {
                    e.printStackTrace();
                }

                if (student) {
                    Intent i = new Intent(MainActivity.this, StudentActivity.class);
                    i.putExtra("id",id);
                    startActivity(i);
                } else if (admin) {
                    results.setText("Welcome, Admin");
                } else if (instructor) {
                    results.setText("Welcome, Instructor");
                } else {
                    results.setText("Invalid ID or Password");
                }
            }
        });

        forgotButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String email = forgotEmail.getText().toString().trim();

                if (email.isEmpty()) {
                    results.setText("Input a valid Email");
                    return;
                }

                File file = new File(getFilesDir(), "dbii_user_data.txt");
                boolean found = false;
                String retrieveId = "";
                String retrievePass = "";

                try {
                    BufferedReader br = new BufferedReader(new FileReader(file));
                    String test;

                    while ((test = br.readLine()) != null) {
                        String[] temp = test.trim().split("\\s+");
                        if (temp.length >= 3) {
                            if(temp[0].equalsIgnoreCase(email)) {
                                retrieveId = temp[1];
                                retrievePass = temp[2];
                                found = true;
                                break;
                            }
                        }
                    }
                    br.close();
                } catch (IOException e) {
                    e.printStackTrace();
                }

                if (found) {
                    results.setText("ID: " + retrieveId + "\nPassword: " + retrievePass);
                } else {
                    results.setText("Invalid Email");
                }
            }
        });

        changeButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String id = changeId.getText().toString().trim();
                String email = changeEmail.getText().toString().trim();
                String pass = changePass.getText().toString().trim();

                if (id.isEmpty() || email.isEmpty() || pass.isEmpty()) {
                    results.setText("Input a valid ID, Email, and New Password");
                    return;
                }

                File file = new File(getFilesDir(), "dbii_user_data.txt");
                StringBuilder updatedData = new StringBuilder();
                boolean found = false;

                try {
                    BufferedReader br = new BufferedReader(new FileReader(file));
                    String test;

                    while ((test = br.readLine()) != null) {
                        String[] temp = test.trim().split("\\s+");
                        if (temp.length >= 3) {
                            if (temp[0].equals(email) && temp[1].equals(id)) {
                                updatedData.append(temp[0])
                                        .append(" ")
                                        .append(temp[1])
                                        .append(" ")
                                        .append(pass)
                                        .append("\n");
                                found = true;
                            } else {
                                updatedData.append(test).append("\n");
                            }
                        }
                    }
                    br.close();
                    FileWriter fw = new FileWriter(file, false);
                    fw.write(updatedData.toString());
                    fw.close();
                } catch (IOException e){
                    e.printStackTrace();
                }

                if (found) {
                    results.setText("Password successfully changed");
                } else {
                    results.setText("Invalid ID or Email");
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
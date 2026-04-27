package com.mobileapp.phase3_app;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.TableLayout;
import android.widget.TableRow;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import java.io.BufferedReader;
import java.io.BufferedWriter;
import java.io.IOException;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.io.OutputStreamWriter;
import java.net.HttpURLConnection;
import java.net.URL;
import java.net.URLEncoder;
import java.util.regex.Pattern;

public class StudentActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_student);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        android.widget.TextView welcome = findViewById(R.id.studentWelcome);
        Bundle extras = getIntent().getExtras();
        String id;
        if (extras != null) {
            id = extras.getString("id");
            String newText = welcome.getText() + " " + id;
            welcome.setText(newText);
        } else {
            id = "";
        }
        android.widget.Button back = findViewById(R.id.backButton);
        back.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent i = new Intent(StudentActivity.this, MainActivity.class);
                startActivity(i);
            }
        });
        TableLayout ll = (TableLayout) findViewById(R.id.tableLayout);
        android.widget.TextView results = findViewById(R.id.results);
        new Thread(() -> {
            try {

                URL url = new URL("http://10.0.2.2/classes.php");

                HttpURLConnection conn =
                        (HttpURLConnection) url.openConnection();

                conn.setRequestMethod("GET");

                BufferedReader reader =
                        new BufferedReader(
                                new InputStreamReader(conn.getInputStream()));

                String line;
                while ((line = reader.readLine()) != null) {
                    String [] true_lines = line.split(Pattern.quote("}"));
                    for (int i = 0; i < true_lines.length; i++) {
                        String [] temp_list = true_lines[i].split("\"");
                        android.widget.TableRow row= new TableRow(this);
                        TableRow.LayoutParams lp = new TableRow.LayoutParams(TableRow.LayoutParams.WRAP_CONTENT);
                        row.setLayoutParams(lp);
                        android.widget.TextView course_id = new android.widget.TextView(this);
                        course_id.setText(temp_list[3] + " ");
                        android.widget.TextView section_id = new android.widget.TextView(this);
                        section_id.setText(temp_list[7] + " ");
                        android.widget.TextView semester = new android.widget.TextView(this);
                        semester.setText(temp_list[11] + " ");
                        android.widget.TextView year = new android.widget.TextView(this);
                        year.setText(temp_list[15] + " ");
                        android.widget.TextView building = new android.widget.TextView(this);
                        building.setText(temp_list[19] + " ");
                        android.widget.TextView room = new android.widget.TextView(this);
                        room.setText(temp_list[23] + " ");
                        android.widget.TextView time_slot = new android.widget.TextView(this);
                        time_slot.setText(temp_list[27] + " ");
                        android.widget.TextView capacity = new android.widget.TextView(this);
                        capacity.setText(temp_list[31] + " ");
                        android.widget.Button registerButton = new android.widget.Button(this);
                        registerButton.setText(getResources().getString(R.string.registerButton));
                        registerButton.setOnClickListener(new View.OnClickListener() {
                            @Override
                            public void onClick(View v) {
                                new Thread(() -> {
                                    try {

                                        URL url = new URL("http://10.0.2.2/register.php");

                                        HttpURLConnection conn =
                                                (HttpURLConnection) url.openConnection();

                                        conn.setRequestMethod("POST");

                                        OutputStream os = conn.getOutputStream();
                                        BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                                        writer.write("course_id=" + URLEncoder.encode(temp_list[3], "UTF-8") + "&section_id=" + URLEncoder.encode(temp_list[7], "UTF-8")  + "&semester=" + URLEncoder.encode(temp_list[11], "UTF-8")
                                                + "&year=" + URLEncoder.encode(temp_list[15], "UTF-8")  + "&student_id=" + URLEncoder.encode(id, "UTF-8"));
                                        writer.flush();
                                        writer.close();
                                        os.close();

                                        BufferedReader reader =
                                                new BufferedReader(
                                                        new InputStreamReader(conn.getInputStream()));

                                        String line;
                                        StringBuilder result = new StringBuilder();

                                        while ((line = reader.readLine()) != null) {
                                            result.append(line);
                                        }

                                        reader.close();

                                        Log.v("result", result.toString());
                                        results.setText(result.toString());

                                    } catch (Exception e) {
                                        Log.d("ERROR", e.toString());
                                    }
                                }).start();
                            }
                        });
                        row.addView(course_id);
                        row.addView(section_id);
                        row.addView(semester);
                        row.addView(year);
                        row.addView(building);
                        row.addView(room);
                        row.addView(time_slot);
                        row.addView(capacity);
                        row.addView(registerButton);
                        final int v = i;
                        runOnUiThread(() -> {
                            ll.addView(row,v);
                        });
                    }
                }

                reader.close();


            } catch (Exception e) {
                Log.d("ERROR", e.toString());
            }
        }).start();
    }
}
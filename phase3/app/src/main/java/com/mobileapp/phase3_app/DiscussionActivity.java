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
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.io.OutputStreamWriter;
import java.net.HttpURLConnection;
import java.net.URL;
import java.net.URLEncoder;
import java.util.regex.Pattern;

public class DiscussionActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_discussion);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        Bundle extras = getIntent().getExtras();
        String id;
        if (extras != null) {
            id = extras.getString("id");
        } else {
            id = "";
        }
        android.widget.Button back = findViewById(R.id.backButton);
        back.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent i = new Intent(DiscussionActivity.this, StudentActivity.class);
                i.putExtra("id",id);
                startActivity(i);
            }
        });
        //Your discussion board
        TableLayout yourBigTable = findViewById(R.id.yourMasterTable);
        android.widget.TextView results = findViewById(R.id.results);
        new Thread(() -> {
            try {

                URL url = new URL("http://10.0.2.2/yourDiscussion.php");

                HttpURLConnection conn =
                        (HttpURLConnection) url.openConnection();

                conn.setRequestMethod("POST");

                OutputStream os = conn.getOutputStream();
                BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                writer.write("student_id=" + URLEncoder.encode(id, "UTF-8"));
                writer.flush();
                writer.close();
                os.close();

                BufferedReader reader =
                        new BufferedReader(
                                new InputStreamReader(conn.getInputStream()));

                String line;
                while ((line = reader.readLine()) != null) {
                    String [] true_lines = line.replaceAll("[\"\",\\[\\]]", "").split(Pattern.quote("|"));
                    for (int i = 0; i < true_lines.length/2 + 1; i++) {
                        android.widget.TableRow row= new TableRow(this);
                        TableRow.LayoutParams lp = new TableRow.LayoutParams(TableRow.LayoutParams.WRAP_CONTENT);
                        row.setLayoutParams(lp);
                        android.widget.TextView course_info = new android.widget.TextView(this);
                        course_info.setText(true_lines[i * 2 +1].replace('^', ' '));
                        String [] course_info_array = true_lines[i * 2 +1].split(Pattern.quote("^"));
                        course_info.setTextSize(5);
                        android.widget.TableLayout subTable = new android.widget.TableLayout(this); //The subtable
                        String [] sub_lines = true_lines[2 * i+2].split("~");
                        for (int j = 0; j < sub_lines.length/2 + 1; j++) {
                            android.widget.TableRow sub_row = new TableRow(this);
                            sub_row.setLayoutParams(lp);
                            android.widget.TextView student = new android.widget.TextView(this);
                            student.setText(sub_lines[j * 2]);
                            student.setTextSize(5);
                            android.widget.TextView content = new android.widget.TextView(this);
                            content.setText(sub_lines[j * 2 + 1]);
                            content.setTextSize(5);
                            content.setSingleLine(false);
                            content.setHorizontallyScrolling(false);
                            android.widget.EditText reply = new android.widget.EditText(this);
                            android.widget.Button replyButton = new android.widget.Button(this);
                            replyButton.setText(getResources().getString(R.string.reply)); // reply button
                            replyButton.setOnClickListener(new View.OnClickListener() {
                                @Override
                                public void onClick(View v) {
                                    new Thread(() -> {
                                        try {

                                            URL url = new URL("http://10.0.2.2/reply.php");

                                            HttpURLConnection conn =
                                                    (HttpURLConnection) url.openConnection();

                                            conn.setRequestMethod("POST");

                                            OutputStream os = conn.getOutputStream();
                                            BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                                            writer.write("course_id=" + URLEncoder.encode(course_info_array[0], "UTF-8") + "&section_id=" + URLEncoder.encode(course_info_array[1], "UTF-8")  + "&semester=" + URLEncoder.encode(course_info_array[2], "UTF-8")
                                                    + "&year=" + URLEncoder.encode(course_info_array[3], "UTF-8") + "&reply_id=" + URLEncoder.encode(student.getText().toString(), "UTF-8") + "&content=" + URLEncoder.encode(reply.getText().toString(), "UTF-8") + "&student_id=" + URLEncoder.encode(id, "UTF-8"));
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

                                            Log.d("REPLY_RESULT", result.toString());
                                            results.setText(result.toString());

                                        } catch (Exception e) {
                                            Log.d("ERROR", e.toString());
                                        }
                                    }).start();
                                }
                            });
                            sub_row.addView(student);
                            sub_row.addView(content);
                            sub_row.addView(reply);
                            sub_row.addView(replyButton);
                            final int v = j;
                            runOnUiThread(() -> {
                                subTable.addView(sub_row,v);
                            });
                            android.widget.EditText post = new android.widget.EditText(this);
                            android.widget.Button postButton = new android.widget.Button(this);
                            postButton.setText(getResources().getString(R.string.post));// post button
                            postButton.setTextSize(5);
                            postButton.setOnClickListener(new View.OnClickListener() {
                                @Override
                                public void onClick(View v) {
                                    new Thread(() -> {
                                        try {

                                            URL url = new URL("http://10.0.2.2/post.php");

                                            HttpURLConnection conn =
                                                    (HttpURLConnection) url.openConnection();

                                            conn.setRequestMethod("POST");

                                            OutputStream os = conn.getOutputStream();
                                            BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                                            writer.write("course_id=" + URLEncoder.encode(course_info_array[0], "UTF-8") + "&section_id=" + URLEncoder.encode(course_info_array[1], "UTF-8")  + "&semester=" + URLEncoder.encode(course_info_array[2], "UTF-8")
                                                    + "&year=" + URLEncoder.encode(course_info_array[3], "UTF-8") + "&content=" + URLEncoder.encode(post.getText().toString(), "UTF-8") + "&student_id=" + URLEncoder.encode(id, "UTF-8"));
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

                                            Log.d("POST_RESULT", result.toString());
                                            results.setText(result.toString());

                                        } catch (Exception e) {
                                            Log.d("ERROR", e.toString());
                                        }
                                    }).start();
                                }
                            });
                            row.addView(course_info);
                            row.addView(subTable);
                            row.addView(post);
                            row.addView(postButton);
                            final int x = i;
                            runOnUiThread(() -> {
                                yourBigTable.addView(row,x);
                            });
                        }
                    }
                }


                reader.close();


            } catch (Exception e) {
                Log.d("ERROR", e.toString());
            }
        }).start();

        //Grader
        TableLayout graderTable = findViewById(R.id.graderTable);
        new Thread(() -> {
            try {

                URL url = new URL("http://10.0.2.2/graderDiscussion.php");

                HttpURLConnection conn =
                        (HttpURLConnection) url.openConnection();

                conn.setRequestMethod("POST");

                OutputStream os = conn.getOutputStream();
                BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                writer.write("student_id=" + URLEncoder.encode(id, "UTF-8"));
                writer.flush();
                writer.close();
                os.close();

                BufferedReader reader =
                        new BufferedReader(
                                new InputStreamReader(conn.getInputStream()));

                String line;

                while ((line = reader.readLine()) != null) {
                    String [] true_lines = line.replaceAll("[\"\",\\[\\]]", "").split(Pattern.quote("|"));
                    for (int i = 0; i < true_lines.length/2 + 1; i++) {
                        android.widget.TableRow row= new TableRow(this);
                        TableRow.LayoutParams lp = new TableRow.LayoutParams(TableRow.LayoutParams.WRAP_CONTENT);
                        row.setLayoutParams(lp);
                        android.widget.TextView course_info = new android.widget.TextView(this);
                        course_info.setText(true_lines[i * 2 +1].replace('^', ' '));
                        String [] course_info_array = true_lines[i * 2 +1].split(Pattern.quote("^"));
                        course_info.setTextSize(5);
                        android.widget.TableLayout subTable = new android.widget.TableLayout(this); //The subtable
                        String [] sub_lines = true_lines[2 * i+2].split("~");
                        for (int j = 0; j < sub_lines.length/2 + 1; j++) {
                            android.widget.TableRow sub_row = new TableRow(this);
                            sub_row.setLayoutParams(lp);
                            android.widget.TextView student = new android.widget.TextView(this);
                            student.setText(sub_lines[j * 2]);
                            student.setTextSize(5);
                            android.widget.TextView content = new android.widget.TextView(this);
                            content.setText(sub_lines[j * 2 + 1]);
                            content.setTextSize(5);
                            content.setSingleLine(false);
                            content.setHorizontallyScrolling(false);
                            android.widget.Button deleteButton = new android.widget.Button(this);
                            deleteButton.setText(getResources().getString(R.string.delete)); // reply button
                            deleteButton.setOnClickListener(new View.OnClickListener() {
                                @Override
                                public void onClick(View v) {
                                    new Thread(() -> {
                                        try {

                                            URL url = new URL("http://10.0.2.2/delete.php");

                                            HttpURLConnection conn =
                                                    (HttpURLConnection) url.openConnection();

                                            conn.setRequestMethod("POST");

                                            OutputStream os = conn.getOutputStream();
                                            BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                                            writer.write("course_id=" + URLEncoder.encode(course_info_array[0], "UTF-8") + "&section_id=" + URLEncoder.encode(course_info_array[1], "UTF-8")  + "&semester=" + URLEncoder.encode(course_info_array[2], "UTF-8")
                                                    + "&year=" + URLEncoder.encode(course_info_array[3], "UTF-8") + "&content=" + URLEncoder.encode(content.getText().toString(), "UTF-8") + "&student_id=" + URLEncoder.encode(student.getText().toString(), "UTF-8"));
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

                                            Log.d("DELETE_RESULT", result.toString());
                                            results.setText(result.toString());

                                        } catch (Exception e) {
                                            Log.d("ERROR", e.toString());
                                        }
                                    }).start();
                                }
                            });
                            sub_row.addView(student);
                            sub_row.addView(content);
                            sub_row.addView(deleteButton);
                            final int v = j;
                            runOnUiThread(() -> {
                                subTable.addView(sub_row,v);
                            });
                            row.addView(course_info);
                            row.addView(subTable);
                            final int x = i;
                            runOnUiThread(() -> {
                                graderTable.addView(row,x);
                            });
                        }
                    }
                }
                reader.close();



            } catch (Exception e) {
                Log.d("ERROR", e.toString());
            }
        }).start();

        //TA
        TableLayout taTable = findViewById(R.id.taTable);
        new Thread(() -> {
            try {

                URL url = new URL("http://10.0.2.2/taDiscussion.php");

                HttpURLConnection conn =
                        (HttpURLConnection) url.openConnection();

                conn.setRequestMethod("POST");

                OutputStream os = conn.getOutputStream();
                BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                writer.write("student_id=" + URLEncoder.encode(id, "UTF-8"));
                writer.flush();
                writer.close();
                os.close();

                BufferedReader reader =
                        new BufferedReader(
                                new InputStreamReader(conn.getInputStream()));

                String line;

                while ((line = reader.readLine()) != null) {
                    String [] true_lines = line.replaceAll("[\"\",\\[\\]]", "").split(Pattern.quote("|"));
                    for (int i = 0; i < true_lines.length/2 + 1; i++) {
                        android.widget.TableRow row= new TableRow(this);
                        TableRow.LayoutParams lp = new TableRow.LayoutParams(TableRow.LayoutParams.WRAP_CONTENT);
                        row.setLayoutParams(lp);
                        android.widget.TextView course_info = new android.widget.TextView(this);
                        course_info.setText(true_lines[i * 2 +1].replace('^', ' '));
                        String [] course_info_array = true_lines[i * 2 +1].split(Pattern.quote("^"));
                        course_info.setTextSize(5);
                        android.widget.TableLayout subTable = new android.widget.TableLayout(this); //The subtable
                        String [] sub_lines = true_lines[2 * i+2].split("~");
                        for (int j = 0; j < sub_lines.length/2 + 1; j++) {
                            android.widget.TableRow sub_row = new TableRow(this);
                            sub_row.setLayoutParams(lp);
                            android.widget.TextView student = new android.widget.TextView(this);
                            student.setText(sub_lines[j * 2]);
                            student.setTextSize(5);
                            android.widget.TextView content = new android.widget.TextView(this);
                            content.setText(sub_lines[j * 2 + 1]);
                            content.setTextSize(5);
                            content.setSingleLine(false);
                            content.setHorizontallyScrolling(false);
                            android.widget.Button deleteButton = new android.widget.Button(this);
                            deleteButton.setText(getResources().getString(R.string.delete)); // reply button
                            deleteButton.setOnClickListener(new View.OnClickListener() {
                                @Override
                                public void onClick(View v) {
                                    new Thread(() -> {
                                        try {

                                            URL url = new URL("http://10.0.2.2/delete.php");

                                            HttpURLConnection conn =
                                                    (HttpURLConnection) url.openConnection();

                                            conn.setRequestMethod("POST");

                                            OutputStream os = conn.getOutputStream();
                                            BufferedWriter writer = new BufferedWriter(new OutputStreamWriter(os, "UTF-8"));
                                            writer.write("course_id=" + URLEncoder.encode(course_info_array[0], "UTF-8") + "&section_id=" + URLEncoder.encode(course_info_array[1], "UTF-8")  + "&semester=" + URLEncoder.encode(course_info_array[2], "UTF-8")
                                                    + "&year=" + URLEncoder.encode(course_info_array[3], "UTF-8") + "&content=" + URLEncoder.encode(content.getText().toString(), "UTF-8") + "&student_id=" + URLEncoder.encode(student.getText().toString(), "UTF-8"));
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

                                            Log.d("DELETE_RESULT", result.toString());
                                            results.setText(result.toString());

                                        } catch (Exception e) {
                                            Log.d("ERROR", e.toString());
                                        }
                                    }).start();
                                }
                            });
                            sub_row.addView(student);
                            sub_row.addView(content);
                            sub_row.addView(deleteButton);
                            final int v = j;
                            runOnUiThread(() -> {
                                subTable.addView(sub_row,v);
                            });
                            row.addView(course_info);
                            row.addView(subTable);
                            final int x = i;
                            runOnUiThread(() -> {
                                taTable.addView(row,x);
                            });
                        }
                    }
                }
                reader.close();



            } catch (Exception e) {
                Log.d("ERROR", e.toString());
            }
        }).start();
    }
}
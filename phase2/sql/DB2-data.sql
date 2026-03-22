USE DB2;

-- --------------------------------------------------
-- 1) classroom
-- --------------------------------------------------
INSERT INTO classroom (building, room_number, capacity) VALUES
('Dandeneau', '101', 30),
('Dandeneau', '102', 40),
('Ball', '201', 35),
('Ball', '202', 45),
('Olsen', '301', 50),
('Olsen', '302', 60),
('Southwick', '110', 25),
('Southwick', '210', 55),
('North', '120', 70),
('North', '220', 80);

-- --------------------------------------------------
-- 2) department
-- --------------------------------------------------
INSERT INTO department (dept_name, building, budget) VALUES
('CompSci', 'Dandeneau', 250000000),
('Math', 'Ball', 180000000),
('Physics', 'Olsen', 210000000),
('Biology', 'Southwick', 195000000),
('Chemistry', 'Southwick', 205000000),
('History', 'North', 120000000),
('English', 'North', 115000000),
('Economics', 'Ball', 175000000),
('Psychology', 'Olsen', 160000000),
('Art', 'Dandeneau', 95000000);

-- --------------------------------------------------
-- 3) time_slot
-- --------------------------------------------------
INSERT INTO time_slot (time_slot_id, day, start_hour, start_min, end_hour, end_min) VALUES
('TS01', 'M', 8, 0, 9, 15),
('TS02', 'T', 9, 30, 10, 45),
('TS03', 'W', 11, 0, 12, 15),
('TS04', 'R', 12, 30, 13, 45),
('TS05', 'F', 14, 0, 15, 15),
('TS06', 'M', 15, 30, 16, 45),
('TS07', 'T', 17, 0, 18, 15),
('TS08', 'W', 18, 30, 19, 45),
('TS09', 'R', 10, 0, 11, 15),
('TS10', 'F', 13, 0, 14, 15);

-- --------------------------------------------------
-- 4) course
-- --------------------------------------------------
INSERT INTO course (course_id, title, dept_name, credits) VALUES
('CS101', 'Intro to Programming', 'CompSci', 3),
('CS201', 'Data Structures', 'CompSci', 4),
('CS301', 'Database Systems', 'CompSci', 3),
('MATH201', 'Calculus I', 'Math', 4),
('MATH305', 'Linear Algebra', 'Math', 3),
('PHYS101', 'General Physics', 'Physics', 4),
('BIOL110', 'Intro Biology', 'Biology', 3),
('CHEM120', 'Organic Chemistry', 'Chemistry', 4),
('HIST210', 'World History', 'History', 3),
('ECON101', 'Microeconomics', 'Economics', 3);

-- --------------------------------------------------
-- 5) instructor
-- --------------------------------------------------
INSERT INTO instructor (instructor_id, name, dept_name, salary) VALUES
('I0000001', 'Alice Brown', 'CompSci', 8500000),
('I0000002', 'Brian Smith', 'Math', 7800000),
('I0000003', 'Carol Davis', 'Physics', 8100000),
('I0000004', 'David Wilson', 'Biology', 7600000),
('I0000005', 'Emma Taylor', 'Chemistry', 8300000),
('I0000006', 'Frank Moore', 'History', 7200000),
('I0000007', 'Grace Thomas', 'Economics', 7900000),
('I0000008', 'Henry White', 'Psychology', 7400000),
('I0000009', 'Irene Hall', 'English', 7100000),
('I0000010', 'Jack Young', 'Art', 7000000);

-- --------------------------------------------------
-- 6) student
-- --------------------------------------------------
INSERT INTO student (student_id, name, dept_name, total_credit) VALUES
('S0000001', 'Liam Carter', 'CompSci', 15),
('S0000002', 'Olivia Reed', 'Math', 30),
('S0000003', 'Noah Bennett', 'Physics', 45),
('S0000004', 'Emma Brooks', 'Biology', 60),
('S0000005', 'Mason Price', 'Chemistry', 12),
('S0000006', 'Sophia Kelly', 'History', 24),
('S0000007', 'James Ward', 'Economics', 36),
('S0000008', 'Ava Cox', 'Psychology', 48),
('S0000009', 'Ethan Diaz', 'English', 18),
('S0000010', 'Isabella Ross', 'CompSci', 27);

-- --------------------------------------------------
-- 7) section
-- --------------------------------------------------
INSERT INTO section (
    course_id, section_id, semester, year, building, room_number, time_slot_id, capacity
) VALUES
('CS101',   '001', 'Fall',   2025, 'Dandeneau', '101', 'TS01', 30),
('CS201',   '001', 'Spring', 2026, 'Dandeneau', '102', 'TS02', 35),
('CS301',   '001', 'Fall',   2025, 'Ball',      '201', 'TS03', 25),
('MATH201', '001', 'Spring', 2026, 'Ball',      '202', 'TS04', 40),
('MATH305', '001', 'Fall',   2025, 'Olsen',     '301', 'TS05', 30),
('PHYS101', '001', 'Spring', 2026, 'Olsen',     '302', 'TS06', 45),
('BIOL110', '001', 'Fall',   2025, 'Southwick', '110', 'TS07', 28),
('CHEM120', '001', 'Spring', 2026, 'Southwick', '210', 'TS08', 32),
('HIST210', '001', 'Fall',   2025, 'North',     '120', 'TS09', 50),
('ECON101', '001', 'Spring', 2026, 'North',     '220', 'TS10', 55);

-- --------------------------------------------------
-- 8) teaches
-- --------------------------------------------------
INSERT INTO teaches (instructor_id, course_id, section_id, semester, year) VALUES
('I0000001', 'CS101',   '001', 'Fall',   2025),
('I0000001', 'CS201',   '001', 'Spring', 2026),
('I0000001', 'CS301',   '001', 'Fall',   2025),
('I0000002', 'MATH201', '001', 'Spring', 2026),
('I0000002', 'MATH305', '001', 'Fall',   2025),
('I0000003', 'PHYS101', '001', 'Spring', 2026),
('I0000004', 'BIOL110', '001', 'Fall',   2025),
('I0000005', 'CHEM120', '001', 'Spring', 2026),
('I0000006', 'HIST210', '001', 'Fall',   2025),
('I0000007', 'ECON101', '001', 'Spring', 2026);

-- --------------------------------------------------
-- 9) takes
-- --------------------------------------------------
INSERT INTO takes (student_id, course_id, section_id, semester, year, grade) VALUES
('S0000001', 'CS101',   '001', 'Fall',   2025, 'A'),
('S0000002', 'CS201',   '001', 'Spring', 2026, 'B'),
('S0000003', 'CS301',   '001', 'Fall',   2025, 'A'),
('S0000004', 'MATH201', '001', 'Spring', 2026, 'B'),
('S0000005', 'MATH305', '001', 'Fall',   2025, 'C'),
('S0000006', 'PHYS101', '001', 'Spring', 2026, 'B'),
('S0000007', 'BIOL110', '001', 'Fall',   2025, 'A'),
('S0000008', 'CHEM120', '001', 'Spring', 2026, 'B'),
('S0000009', 'HIST210', '001', 'Fall',   2025, 'A'),
('S0000010', 'ECON101', '001', 'Spring', 2026, 'A');

-- --------------------------------------------------
-- 10) advising
-- --------------------------------------------------
INSERT INTO advising (student_id, instructor_id) VALUES
('S0000001', 'I0000001'),
('S0000002', 'I0000002'),
('S0000003', 'I0000003'),
('S0000004', 'I0000004'),
('S0000005', 'I0000005'),
('S0000006', 'I0000006'),
('S0000007', 'I0000007'),
('S0000008', 'I0000008'),
('S0000009', 'I0000009'),
('S0000010', 'I0000001');

-- --------------------------------------------------
-- 11) prereq
-- --------------------------------------------------
INSERT INTO prereq (course_id, prereq_id) VALUES
('CS201',   'CS101'),
('CS301',   'CS201'),
('MATH305', 'MATH201'),
('PHYS101', 'MATH201'),
('CHEM120', 'BIOL110'),
('ECON101', 'MATH201'),
('CS301',   'MATH305'),
('BIOL110', 'CHEM120'),
('HIST210', 'ECON101'),
('CS201',   'MATH201');

-- --------------------------------------------------
-- 12) teacher_assistant
-- --------------------------------------------------
INSERT INTO teacher_assistant (student_id, course_id, section_id, semester, year) VALUES
('S0000001', 'CS201',   '001', 'Spring', 2026),
('S0000002', 'MATH201', '001', 'Spring', 2026),
('S0000003', 'PHYS101', '001', 'Spring', 2026),
('S0000004', 'BIOL110', '001', 'Fall',   2025),
('S0000005', 'CHEM120', '001', 'Spring', 2026),
('S0000006', 'HIST210', '001', 'Fall',   2025),
('S0000007', 'ECON101', '001', 'Spring', 2026),
('S0000008', 'CS101',   '001', 'Fall',   2025),
('S0000009', 'MATH305', '001', 'Fall',   2025),
('S0000010', 'CS301',   '001', 'Fall',   2025);

-- --------------------------------------------------
-- 13) grader
-- --------------------------------------------------
INSERT INTO grader (student_id, course_id, section_id, semester, year) VALUES
('S0000001', 'CS101',   '001', 'Fall',   2025),
('S0000002', 'CS201',   '001', 'Spring', 2026),
('S0000003', 'CS301',   '001', 'Fall',   2025),
('S0000004', 'MATH201', '001', 'Spring', 2026),
('S0000005', 'MATH305', '001', 'Fall',   2025),
('S0000006', 'PHYS101', '001', 'Spring', 2026),
('S0000007', 'BIOL110', '001', 'Fall',   2025),
('S0000008', 'CHEM120', '001', 'Spring', 2026),
('S0000009', 'HIST210', '001', 'Fall',   2025),
('S0000010', 'ECON101', '001', 'Spring', 2026);

-- --------------------------------------------------
-- 14) undergraduate
-- --------------------------------------------------
INSERT INTO undergraduate (student_id, class_year, major_dept_name) VALUES
('S0000001', 1, 'CompSci'),
('S0000002', 2, 'Math'),
('S0000003', 3, 'Physics'),
('S0000004', 4, 'Biology'),
('S0000005', 1, 'Chemistry'),
('S0000006', 2, 'History'),
('S0000007', 3, 'Economics'),
('S0000008', 4, 'Psychology'),
('S0000009', 2, 'English'),
('S0000010', 3, 'CompSci');

-- --------------------------------------------------
-- 15) master
-- --------------------------------------------------
INSERT INTO master (student_id) VALUES
('S0000001'),
('S0000002'),
('S0000003'),
('S0000004'),
('S0000005'),
('S0000006'),
('S0000007'),
('S0000008'),
('S0000009'),
('S0000010');

-- --------------------------------------------------
-- 16) phd
-- --------------------------------------------------
INSERT INTO phd (student_id, dissertation_title, qualifier_passed) VALUES
('S0000001', 'Efficient Query Optimization in Distributed Databases', TRUE),
('S0000002', 'Applications of Topology in Modern Algebra', FALSE),
('S0000003', 'Quantum Models for Undergraduate Physics Education', TRUE),
('S0000004', 'Genetic Markers in Freshwater Microorganisms', FALSE),
('S0000005', 'Reaction Pathways in Carbon Based Compounds', TRUE),
('S0000006', 'Narratives of Migration in Atlantic History', TRUE),
('S0000007', 'Behavioral Signals in Consumer Microeconomics', FALSE),
('S0000008', 'Cognitive Models of Attention and Memory', TRUE),
('S0000009', 'Linguistic Shifts in Digital Literature', FALSE),
('S0000010', 'Scalable Transaction Processing for Campus Systems', TRUE);

-- --------------------------------------------------
-- 17) discussion
-- --------------------------------------------------
INSERT INTO discussion (student_id, course_id, section_id, semester, year, content) VALUES
('S0000001', 'CS101',   '001', 'Fall',   2025, 'Can someone explain how loops differ from recursion in this week''s lecture?'),
('S0000002', 'CS201',   '001', 'Spring', 2026, 'I found the linked list lab useful, but I am still confused about tail pointers.'),
('S0000003', 'CS301',   '001', 'Fall',   2025, 'Is normalization to 3NF enough for the midterm examples?'),
('S0000004', 'MATH201', '001', 'Spring', 2026, 'Does anyone have a good way to study derivatives and limits together?'),
('S0000005', 'MATH305', '001', 'Fall',   2025, 'The matrix proof from class was interesting. Could we review eigenvectors again?'),
('S0000006', 'PHYS101', '001', 'Spring', 2026, 'I am getting different answers for the projectile motion homework.'),
('S0000007', 'BIOL110', '001', 'Fall',   2025, 'The microscope lab was great. Are we responsible for cell labeling on the quiz?'),
('S0000008', 'CHEM120', '001', 'Spring', 2026, 'Can we get another example of reaction mechanisms before the exam?'),
('S0000009', 'HIST210', '001', 'Fall',   2025, 'The reading on trade routes was longer than expected but very helpful.'),
('S0000010', 'ECON101', '001', 'Spring', 2026, 'Could someone explain the difference between a shift in demand and movement along the curve?');

-- --------------------------------------------------
-- 18) course_evaluation
-- --------------------------------------------------
INSERT INTO course_evaluation (
    student_id, course_id, section_id, semester, year, rating, comment
) VALUES
('S0000001', 'CS101',   '001', 'Fall',   2025, 5, 'Excellent introduction to programming.'),
('S0000002', 'CS201',   '001', 'Spring', 2026, 4, 'Good course with challenging assignments.'),
('S0000003', 'CS301',   '001', 'Fall',   2025, 5, 'Very clear explanations of relational design.'),
('S0000004', 'MATH201', '001', 'Spring', 2026, 4, 'Strong lectures and helpful examples.'),
('S0000005', 'MATH305', '001', 'Fall',   2025, 3, 'Interesting material but moved a bit fast.'),
('S0000006', 'PHYS101', '001', 'Spring', 2026, 4, 'Labs were useful and engaging.'),
('S0000007', 'BIOL110', '001', 'Fall',   2025, 5, 'Instructor made the material easy to follow.'),
('S0000008', 'CHEM120', '001', 'Spring', 2026, 3, 'Content was valuable but difficult.'),
('S0000009', 'HIST210', '001', 'Fall',   2025, 4, 'Great discussions and readings.'),
('S0000010', 'ECON101', '001', 'Spring', 2026, 5, 'Very practical and well organized.');
DROP DATABASE IF EXISTS DB2;
CREATE DATABASE DB2;
USE DB2;

-- The `classroom` table stores classrooms in the system.
CREATE TABLE classroom (
    building VARCHAR(15)
    COMMENT 'The building where the classroom is.',

    room_number VARCHAR(7)
    COMMENT 'The room number of the classroom.',

    capacity NUMERIC(4, 0) NOT NULL
    COMMENT 'The number of students the classroom can hold.',

    PRIMARY KEY (building, room_number)
);

-- The `department` table stores departments in the system.
CREATE TABLE department (
    dept_name VARCHAR(20)
    COMMENT 'The name of the department.',

    building VARCHAR(15)
    COMMENT 'The building where the department is in.',

    budget BIGINT
    COMMENT 'The budget of the department in U.S. cents.'
    CHECK (budget >= 0),

    PRIMARY KEY (dept_name)
);

-- The `course` table stores courses the system provides.
CREATE TABLE course (
    course_id VARCHAR(8)
    COMMENT 'The ID of the course.',

    title VARCHAR(50)
    COMMENT 'The title of the course.',

    dept_name VARCHAR(20)
    COMMENT 'The name of the department managing the course.',

    credits NUMERIC(2, 0)
    COMMENT 'The number of credits student can earn after taking the course.'
    CHECK (credits > 0),

    PRIMARY KEY (course_id),
    FOREIGN KEY (dept_name) REFERENCES department (dept_name)
    ON DELETE SET NULL
);

-- The `instructor` table stores instructors in the system.
CREATE TABLE instructor (
    instructor_id VARCHAR(8)
    COMMENT 'The ID of the instructor.',

    name VARCHAR(20) NOT NULL
    COMMENT 'The name of the instructor.',

    dept_name VARCHAR(20)
    COMMENT 'The department where the instructor works.',

    salary BIGINT
    COMMENT 'The instructor salary in U.S. cents.'
    CHECK (salary > 2900000),

    PRIMARY KEY (instructor_id),
    FOREIGN KEY (dept_name) REFERENCES department (dept_name)
    ON DELETE SET NULL
);

-- The `section` table stores specific course offerings by term.
CREATE TABLE section (
    course_id VARCHAR(8)
    COMMENT 'The course ID this section belongs to.',

    section_id VARCHAR(8)
    COMMENT 'The section identifier.',

    semester VARCHAR(6)
    COMMENT 'The semester when this section is offered.'
    CHECK (semester IN ('Fall', 'Winter', 'Spring', 'Summer')),

    year NUMERIC(4, 0)
    COMMENT 'The year when this section is offered.'
    CHECK (year > 1701 AND year < 2100),

    building VARCHAR(15)
    COMMENT 'The building where this section meets.',

    room_number VARCHAR(7)
    COMMENT 'The room number where this section meets.',

    time_slot_id VARCHAR(4)
    COMMENT 'The time slot identifier for this section.',

    capacity NUMERIC(4, 0) NOT NULL
    COMMENT 'The maximum number of students that can enroll in this section.',

    PRIMARY KEY (course_id, section_id, semester, year),
    FOREIGN KEY (course_id) REFERENCES course (course_id)
    ON DELETE CASCADE,
    FOREIGN KEY (building, room_number) REFERENCES classroom (
        building, room_number
    )
    ON DELETE SET NULL
);

-- The `teaches` table maps instructors to sections they teach.
CREATE TABLE teaches (
    instructor_id VARCHAR(8)
    COMMENT 'The instructor ID.',

    course_id VARCHAR(8)
    COMMENT 'The course ID being taught.',

    section_id VARCHAR(8)
    COMMENT 'The section ID being taught.',

    semester VARCHAR(6)
    COMMENT 'The semester of the taught section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the taught section.',

    PRIMARY KEY (instructor_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year)
    ON DELETE CASCADE,
    FOREIGN KEY (instructor_id) REFERENCES instructor (instructor_id)
    ON DELETE CASCADE
);

-- The `student` table stores students in the system.
CREATE TABLE student (
    student_id VARCHAR(8)
    COMMENT 'The ID of the student.',

    name VARCHAR(20) NOT NULL
    COMMENT 'The name of the student.',

    dept_name VARCHAR(20)
    COMMENT 'The department where the student is enrolled.',

    total_credit NUMERIC(3, 0)
    COMMENT 'The total credits earned by the student.'
    CHECK (total_credit >= 0),

    PRIMARY KEY (student_id),
    FOREIGN KEY (dept_name) REFERENCES department (dept_name)
    ON DELETE SET NULL
);

-- The `takes` table maps students to sections they take.
CREATE TABLE takes (
    student_id VARCHAR(8)
    COMMENT 'The student ID.',

    course_id VARCHAR(8)
    COMMENT 'The course ID being taken.',

    section_id VARCHAR(8)
    COMMENT 'The section ID being taken.',

    semester VARCHAR(6)
    COMMENT 'The semester of the taken section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the taken section.',

    grade VARCHAR(2)
    COMMENT 'The grade earned by the student for the section.',

    PRIMARY KEY (student_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year)
    ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `advising` table stores advising relationships for students.
CREATE TABLE advising (
    student_id VARCHAR(8)
    COMMENT 'The student ID of the advisee.',

    instructor_id VARCHAR(8)
    COMMENT 'The instructor ID of the advisor.',

    PRIMARY KEY (student_id),
    FOREIGN KEY (instructor_id) REFERENCES instructor (instructor_id)
    ON DELETE SET NULL,
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `time_slot` table stores possible class time slots.
CREATE TABLE time_slot (
    time_slot_id VARCHAR(4)
    COMMENT 'The ID of the time slot.',

    day VARCHAR(1)
    COMMENT 'The day code for the time slot.',

    start_hour NUMERIC(2)
    COMMENT 'Start hour in 24-hour format.'
    CHECK (start_hour >= 0 AND start_hour < 24),

    start_min NUMERIC(2)
    COMMENT 'Start minute.'
    CHECK (start_min >= 0 AND start_min < 60),

    end_hour NUMERIC(2)
    COMMENT 'End hour in 24-hour format.'
    CHECK (end_hour >= 0 AND end_hour < 24),

    end_min NUMERIC(2)
    COMMENT 'End minute.'
    CHECK (end_min >= 0 AND end_min < 60),

    PRIMARY KEY (time_slot_id)
);

ALTER TABLE section
ADD FOREIGN KEY (time_slot_id) REFERENCES time_slot (time_slot_id)
ON DELETE SET NULL;

-- The `prereq` table stores course prerequisite relationships.
CREATE TABLE prereq (
    course_id VARCHAR(8)
    COMMENT 'The course ID that has a prerequisite.',

    prereq_id VARCHAR(8)
    COMMENT 'The prerequisite course ID.',

    PRIMARY KEY (course_id, prereq_id),
    FOREIGN KEY (course_id) REFERENCES course (course_id)
    ON DELETE CASCADE,
    FOREIGN KEY (prereq_id) REFERENCES course (course_id)
);

-- The `teacher_assistant` table maps students to sections they assist as teacher assistants.
CREATE TABLE teacher_assistant (
    student_id VARCHAR(8)
    COMMENT 'The student ID of the teacher assistant.',

    course_id VARCHAR(8)
    COMMENT 'The course ID being assisted.',

    section_id VARCHAR(8)
    COMMENT 'The section ID being assisted.',

    semester VARCHAR(6)
    COMMENT 'The semester of the assisted section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the assisted section.',

    PRIMARY KEY (student_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year)
    ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `grader` table maps students to sections they assist as graders.
CREATE TABLE grader (
    student_id VARCHAR(8)
    COMMENT 'The student ID of the grader.',

    course_id VARCHAR(8)
    COMMENT 'The course ID being graded.',

    section_id VARCHAR(8)
    COMMENT 'The section ID being graded.',

    semester VARCHAR(6)
    COMMENT 'The semester of the graded section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the graded section.',

    PRIMARY KEY (student_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year)
    ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `undergraduate` table stores undergraduate-specific student attributes.
CREATE TABLE undergraduate (
    student_id VARCHAR(8)
    COMMENT 'The ID of the undergraduate student.',

    class_year NUMERIC(1, 0)
    COMMENT 'The undergraduate class year (1 to 4).'
    CHECK (class_year IN (1, 2, 3, 4)),

    major_dept_name VARCHAR(20)
    COMMENT 'The major department name of the undergraduate student.',

    PRIMARY KEY (student_id),
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE,
    FOREIGN KEY (major_dept_name) REFERENCES department (dept_name)
    ON DELETE SET NULL
);

-- The `master` table stores master-student-specific attributes.
CREATE TABLE master (
    student_id VARCHAR(8)
    COMMENT 'The ID of the master student.',

    PRIMARY KEY (student_id),
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `phd` table stores PhD-student-specific attributes.
CREATE TABLE phd (
    student_id VARCHAR(8)
    COMMENT 'The ID of the PhD student.',

    dissertation_title VARCHAR(150)
    COMMENT 'The dissertation title of the PhD student.',

    qualifier_passed BOOLEAN
    COMMENT 'Whether the PhD student has passed the qualifying exam.'
    DEFAULT FALSE,

    PRIMARY KEY (student_id),
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `discussion` table stores discussions posted by students for specific sections.
CREATE TABLE discussion (
    student_id VARCHAR(8)
    COMMENT 'The ID of the student who posts the discussion.',

    course_id VARCHAR(8)
    COMMENT 'The course ID associated with the discussion.',

    section_id VARCHAR(8)
    COMMENT 'The section ID associated with the discussion.',

    semester VARCHAR(6)
    COMMENT 'The semester of the section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the section.',

    content TEXT
    COMMENT 'The content of the discussion.',

    PRIMARY KEY (student_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year)
    ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

-- The `course_evaluation` table stores course evaluation entries created by students.
CREATE TABLE course_evaluation (
    student_id VARCHAR(8)
    COMMENT 'The ID of the student who evaluates the course.',

    course_id VARCHAR(8)
    COMMENT 'The course ID associated with the evaluation.',

    section_id VARCHAR(8)
    COMMENT 'The section ID associated with the evaluation.',

    semester VARCHAR(6)
    COMMENT 'The semester of the section.',

    year NUMERIC(4, 0)
    COMMENT 'The year of the section.',

    rating NUMERIC(1, 0)
    COMMENT 'Student rating to the course from 1 to 5.'
    CHECK (rating >= 1 AND rating <= 5),

    comment TEXT DEFAULT ''
    COMMENT 'Student comment on the course.',

    PRIMARY KEY (student_id, course_id, section_id, semester, year),
    FOREIGN KEY (course_id, section_id, semester, year)
    REFERENCES section (course_id, section_id, semester, year),
    FOREIGN KEY (student_id) REFERENCES student (student_id)
    ON DELETE CASCADE
);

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
('S0000001', 'Liam Carter', 'CompSci', 24),
('S0000002', 'Olivia Reed', 'Math', 48),
('S0000003', 'Noah Bennett', 'Physics', 72),
('S0000004', 'Emma Brooks', 'Biology', 96),
('S0000005', 'Mason Price', 'Chemistry', 18),
('S0000006', 'Sophia Kelly', 'History', 54),
('S0000007', 'James Ward', 'Economics', 81),
('S0000008', 'Ava Cox', 'Psychology', 102),
('S0000009', 'Ethan Diaz', 'English', 39),
('S0000010', 'Isabella Ross', 'CompSci', 87),
('S0000011', 'Benjamin Lee', 'CompSci', 12),
('S0000012', 'Mia Turner', 'Math', 18),
('S0000013', 'Lucas Perry', 'Physics', 24),
('S0000014', 'Charlotte Hughes', 'Biology', 21),
('S0000015', 'Amelia Foster', 'Chemistry', 27),
('S0000016', 'Elijah Powell', 'History', 15),
('S0000017', 'Harper Coleman', 'Economics', 30),
('S0000018', 'Daniel Simmons', 'Psychology', 24),
('S0000019', 'Scarlett Bryant', 'English', 18),
('S0000020', 'Henry Griffin', 'CompSci', 30),
('S0000021', 'Zoe Patterson', 'CompSci', 18),
('S0000022', 'Matthew Jenkins', 'Math', 24),
('S0000023', 'Lily Sanders', 'Physics', 30),
('S0000024', 'Andrew Long', 'Biology', 21),
('S0000025', 'Ella Barnes', 'Chemistry', 33),
('S0000026', 'Joseph Henderson', 'History', 27),
('S0000027', 'Grace Myers', 'Economics', 36),
('S0000028', 'Samuel Fisher', 'Psychology', 24),
('S0000029', 'Victoria Gibson', 'English', 18),
('S0000030', 'Jack Ellis', 'CompSci', 42);

-- --------------------------------------------------
-- 7) section
-- --------------------------------------------------
INSERT INTO section (
    course_id, section_id, semester, year, building, room_number, time_slot_id, capacity
) VALUES
('CS101',   '001', 'Fall',   2025, 'Dandeneau', '101', 'TS01', 1),
('CS201',   '001', 'Spring', 2026, 'Dandeneau', '102', 'TS02', 1),
('CS301',   '001', 'Fall',   2025, 'Ball',      '201', 'TS03', 1),
('MATH201', '001', 'Spring', 2026, 'Ball',      '202', 'TS04', 1),
('MATH305', '001', 'Fall',   2025, 'Olsen',     '301', 'TS05', 1),
('PHYS101', '001', 'Spring', 2026, 'Olsen',     '302', 'TS06', 1),
('BIOL110', '001', 'Fall',   2025, 'Southwick', '110', 'TS07', 1),
('CHEM120', '001', 'Spring', 2026, 'Southwick', '210', 'TS08', 1),
('HIST210', '001', 'Fall',   2025, 'North',     '120', 'TS09', 1),
('ECON101', '001', 'Spring', 2026, 'North',     '220', 'TS10', 1);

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
('S0000002', 'CS201',   '001', 'Spring', 2026, 'C'),
('S0000003', 'CS301',   '001', 'Fall',   2025, 'B'),
('S0000004', 'MATH201', '001', 'Spring', 2026, 'F'),
('S0000005', 'MATH305', '001', 'Fall',   2025, 'B'),
('S0000006', 'PHYS101', '001', 'Spring', 2026, 'D'),
('S0000007', 'BIOL110', '001', 'Fall',   2025, 'A'),
('S0000008', 'CHEM120', '001', 'Spring', 2026, 'C'),
('S0000009', 'HIST210', '001', 'Fall',   2025, 'B'),
('S0000010', 'ECON101', '001', 'Spring', 2026, 'A'),
('S0000011', 'CS101',   '001', 'Fall',   2025, 'D'),
('S0000012', 'CS201',   '001', 'Spring', 2026, 'B'),
('S0000013', 'CS301',   '001', 'Fall',   2025, 'A'),
('S0000014', 'MATH201', '001', 'Spring', 2026, 'C'),
('S0000015', 'MATH305', '001', 'Fall',   2025, 'F'),
('S0000016', 'PHYS101', '001', 'Spring', 2026, 'B'),
('S0000017', 'BIOL110', '001', 'Fall',   2025, 'C'),
('S0000018', 'CHEM120', '001', 'Spring', 2026, 'A'),
('S0000019', 'HIST210', '001', 'Fall',   2025, 'D'),
('S0000020', 'ECON101', '001', 'Spring', 2026, 'B'),
('S0000021', 'CS101',   '001', 'Fall',   2025, 'C'),
('S0000022', 'CS201',   '001', 'Spring', 2026, 'A'),
('S0000023', 'CS301',   '001', 'Fall',   2025, 'D'),
('S0000024', 'MATH201', '001', 'Spring', 2026, 'B'),
('S0000025', 'MATH305', '001', 'Fall',   2025, 'A'),
('S0000026', 'PHYS101', '001', 'Spring', 2026, 'F'),
('S0000027', 'BIOL110', '001', 'Fall',   2025, 'B'),
('S0000028', 'CHEM120', '001', 'Spring', 2026, 'D'),
('S0000029', 'HIST210', '001', 'Fall',   2025, 'C'),
('S0000030', 'ECON101', '001', 'Spring', 2026, 'A');

-- --------------------------------------------------
-- 10) advising
-- --------------------------------------------------
INSERT INTO advising (student_id, instructor_id) VALUES

-- CompSci
('S0000001', 'I0000001'),
('S0000010', 'I0000001'),
('S0000011', 'I0000001'),
('S0000020', 'I0000001'),
('S0000021', 'I0000001'),
('S0000030', 'I0000001'),

-- Math
('S0000002', 'I0000002'),
('S0000012', 'I0000002'),
('S0000022', 'I0000002'),

-- Physics
('S0000003', 'I0000003'),
('S0000013', 'I0000003'),
('S0000023', 'I0000003'),

-- Biology
('S0000004', 'I0000004'),
('S0000014', 'I0000004'),
('S0000024', 'I0000004'),

-- Chemistry
('S0000005', 'I0000005'),
('S0000015', 'I0000005'),
('S0000025', 'I0000005'),

-- History
('S0000006', 'I0000006'),
('S0000016', 'I0000006'),
('S0000026', 'I0000006'),

-- Economics
('S0000007', 'I0000007'),
('S0000017', 'I0000007'),
('S0000027', 'I0000007'),

-- Psychology
('S0000008', 'I0000008'),
('S0000018', 'I0000008'),
('S0000028', 'I0000008'),

-- English
('S0000009', 'I0000009'),
('S0000019', 'I0000009'),
('S0000029', 'I0000009');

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
('S0000021', 'CS201',   '001', 'Spring', 2026),
('S0000022', 'MATH201', '001', 'Spring', 2026),
('S0000023', 'PHYS101', '001', 'Spring', 2026),
('S0000024', 'BIOL110', '001', 'Fall',   2025),
('S0000025', 'CHEM120', '001', 'Spring', 2026),
('S0000026', 'HIST210', '001', 'Fall',   2025),
('S0000027', 'ECON101', '001', 'Spring', 2026),
('S0000028', 'CS101',   '001', 'Fall',   2025),
('S0000029', 'MATH305', '001', 'Fall',   2025),
('S0000030', 'CS301',   '001', 'Fall',   2025);

-- --------------------------------------------------
-- 13) grader
-- --------------------------------------------------
INSERT INTO grader (student_id, course_id, section_id, semester, year) VALUES
('S0000001', 'CS101',   '001', 'Fall',   2025),
('S0000003', 'CS301',   '001', 'Fall',   2025),
('S0000005', 'MATH305', '001', 'Fall',   2025),
('S0000007', 'BIOL110', '001', 'Fall',   2025),
('S0000009', 'HIST210', '001', 'Fall',   2025),
('S0000010', 'ECON101', '001', 'Spring', 2026),
('S0000012', 'CS201',   '001', 'Spring', 2026),
('S0000013', 'CS301',   '001', 'Fall',   2025),
('S0000016', 'PHYS101', '001', 'Spring', 2026),
('S0000018', 'CHEM120', '001', 'Spring', 2026);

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
('S0000011'),
('S0000012'),
('S0000013'),
('S0000014'),
('S0000015'),
('S0000016'),
('S0000017'),
('S0000018'),
('S0000019'),
('S0000020');

-- --------------------------------------------------
-- 16) phd
-- --------------------------------------------------
INSERT INTO phd (student_id, dissertation_title, qualifier_passed) VALUES
('S0000021', 'Efficient Query Optimization in Distributed Databases', TRUE),
('S0000022', 'Applications of Topology in Modern Algebra', FALSE),
('S0000023', 'Quantum Models for Undergraduate Physics Education', TRUE),
('S0000024', 'Genetic Markers in Freshwater Microorganisms', FALSE),
('S0000025', 'Reaction Pathways in Carbon Based Compounds', TRUE),
('S0000026', 'Narratives of Migration in Atlantic History', TRUE),
('S0000027', 'Behavioral Signals in Consumer Microeconomics', FALSE),
('S0000028', 'Cognitive Models of Attention and Memory', TRUE),
('S0000029', 'Linguistic Shifts in Digital Literature', FALSE),
('S0000030', 'Scalable Transaction Processing for Campus Systems', TRUE);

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

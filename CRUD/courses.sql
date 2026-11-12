USE websyscrud;

INSERT INTO Course (name, description, course_code, status)
SELECT 'BSIT', 'Bachelor of Science in Information Technology', 'BSIT', 'on'
WHERE NOT EXISTS (SELECT 1 FROM Course WHERE course_code = 'BSIT');

INSERT INTO Course (name, description, course_code, status)
SELECT 'BSCE', 'Bachelor of Science in Civil Engineering', 'BSCE', 'on'
WHERE NOT EXISTS (SELECT 1 FROM Course WHERE course_code = 'BSCE');

INSERT INTO Course (name, description, course_code, status)
SELECT 'BSCOE', 'Bachelor of Science in Computer Engineering', 'BSCOE', 'on'
WHERE NOT EXISTS (SELECT 1 FROM Course WHERE course_code = 'BSCOE');

INSERT INTO Course (name, description, course_code, status)
SELECT 'BSMATH', 'Bachelor of Science in Mathematics', 'BSMATH', 'on'
WHERE NOT EXISTS (SELECT 1 FROM Course WHERE course_code = 'BSMATH');

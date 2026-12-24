-- =====================================================
-- Week 3 Workshop - LearnHub Student Learning Resource Platform
-- File: schema.sql  (CREATE TABLE and INSERT queries)
-- How to run: phpMyAdmin > click YOUR OWN database > SQL tab > paste > Go
-- =====================================================

-- Tables:
--   Levels         (LevelID PK, LevelName)
--   ResourceTypes  (TypeID PK, TypeName)
--   Courses        (CourseID PK, Title, Description, ImageURL, ImageAlt, LevelID FK, LengthWeeks)
--   Resources      (ResourceID PK, CourseID FK, TypeID FK, Title, ResourceURL)
--   ImportantDates (DateID PK, CourseID FK (can be NULL), EventTitle, EventDate)


-- =====================================================
-- CREATE TABLES
-- =====================================================

CREATE TABLE Levels (
    LevelID   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE ResourceTypes (
    TypeID   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TypeName VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Courses (
    CourseID    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Title       VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    ImageURL    VARCHAR(255) NOT NULL,
    ImageAlt    VARCHAR(150) NOT NULL,
    LevelID     INT UNSIGNED NOT NULL,
    LengthWeeks TINYINT UNSIGNED NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES Levels(LevelID)
) ENGINE=InnoDB;

CREATE TABLE Resources (
    ResourceID  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CourseID    INT UNSIGNED NOT NULL,
    TypeID      INT UNSIGNED NOT NULL,
    Title       VARCHAR(150) NOT NULL,
    ResourceURL VARCHAR(255) NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID),
    FOREIGN KEY (TypeID) REFERENCES ResourceTypes(TypeID)
) ENGINE=InnoDB;

CREATE TABLE ImportantDates (
    DateID     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CourseID   INT UNSIGNED NULL,
    EventTitle VARCHAR(100) NOT NULL,
    EventDate  DATE NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
) ENGINE=InnoDB;


-- =====================================================
-- INSERT SAMPLE DATA
-- =====================================================

INSERT INTO Levels (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

INSERT INTO ResourceTypes (TypeID, TypeName) VALUES
(1, 'Note'),
(2, 'Practice Paper'),
(3, 'Video'),
(4, 'Audio');

-- PHP Essentials (course 4) has NO resources.
-- It is used to show the difference between INNER JOIN and LEFT JOIN.
INSERT INTO Courses (CourseID, Title, Description, ImageURL, ImageAlt, LevelID, LengthWeeks) VALUES
(1, 'Web Development Basics', 'Learn HTML, CSS and JavaScript.',  'https://picsum.photos/id/0/400/250',   'Laptop with code on screen',      1, 6),
(2, 'Databases',              'Learn SQL and database design.',    'https://picsum.photos/id/180/400/250', 'Notebook and computer on a desk', 2, 5),
(3, 'Digital Media',          'Learn photos, video and design.',   'https://picsum.photos/id/160/400/250', 'Camera and books on a table',     1, 4),
(4, 'PHP Essentials',         'Build dynamic web pages with PHP.', 'https://picsum.photos/id/119/400/250', 'Computer keyboard and screen',    2, 4);

INSERT INTO Resources (ResourceID, CourseID, TypeID, Title, ResourceURL) VALUES
(1, 1, 1, 'HTML basics notes',        '#notes'),
(2, 1, 2, 'Web development quiz',     '#notes'),
(3, 1, 3, 'Introduction to HTML',     'https://www.w3schools.com/html/mov_bbb.mp4'),
(4, 2, 1, 'SQL cheat sheet',          '#notes'),
(5, 2, 2, 'SQL practice questions',   '#notes'),
(6, 3, 1, 'Design principles notes',  '#notes'),
(7, 3, 2, 'Colour theory worksheet',  '#notes'),
(8, 3, 4, 'Design podcast',           'https://www.w3schools.com/html/horse.mp3');

-- "Exams start" has no course (CourseID is NULL).
INSERT INTO ImportantDates (DateID, CourseID, EventTitle, EventDate) VALUES
(1, 1,    'HTML quiz',       '2026-12-05'),
(2, 2,    'Database report', '2026-12-10'),
(3, NULL, 'Exams start',     '2026-12-20');

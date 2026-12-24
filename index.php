<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// 1. Read search, filter and page from the URL
$search = trim($_GET['q'] ?? '');
$filter = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
if ($filter === false || $filter < 1) {
    $filter = '';
}
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3; // change to 10 when you have more courses

// 2. Build the WHERE part
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c INNER JOIN Levels l ON c.LevelID = l.LevelID';

// The same columns are used for every list of courses
$columns = "c.CourseID, c.Title AS title, c.Description AS description,
            c.ImageURL AS imageurl, c.ImageFile AS imagefile, c.ImageAlt AS alt,
            l.LevelName AS level, CONCAT(c.LengthWeeks, ' weeks') AS length";

// 3. Count the records and work out the pages
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// 4. Get the courses for this page
$sql = 'SELECT ' . $columns . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// 5. All courses (for the Week 2 sections) and levels (for the filter)
$allCourses = $pdo->query('SELECT ' . $columns . $fromSql . ' ORDER BY c.CourseID')->fetchAll();
$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName')->fetchAll();

// 6. Week 2 functions now use the database data
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

// Prints a list of course cards
function renderCourses($courses)
{
    if (!$courses) {
        echo '<p>No records found.</p>';
        return;
    }
    foreach ($courses as $course) {
        echo '<article class="card">';
        if (!empty($course['imagefile'])) {
            echo '<img src="uploads/' . rawurlencode($course['imagefile']) . '" alt="' . htmlspecialchars($course['alt']) . '">';
        } elseif (!empty($course['imageurl'])) {
            echo '<img src="' . htmlspecialchars($course['imageurl']) . '" alt="' . htmlspecialchars($course['alt']) . '">';
        }
        echo '<h3>' . htmlspecialchars($course['title']) . '</h3>';
        echo '<p>' . htmlspecialchars($course['description'] ?? '') . '</p>';
        echo '<span class="tag">' . htmlspecialchars($course['level']) . ' - ' . htmlspecialchars($course['length']) . '</span>';
        echo '<p class="actions">';
        echo '<a href="edit.php?id=' . (int) $course['CourseID'] . '">Edit</a>';
        echo '<a href="delete.php?id=' . (int) $course['CourseID'] . '">Delete</a>';
        echo '</p>';
        echo '</article>';
    }
}

$pageTitle = 'LearnHub - Courses';
require __DIR__ . '/header.php';
?>

        <section id="courses">
            <h2>Courses</h2>

            <form method="get" action="index.php" class="search-form">
                <input type="search" name="q" placeholder="Search by title"
                       value="<?= htmlspecialchars($search) ?>">

                <select name="filter">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"
                            <?= (string) $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <p><?= $totalRecords ?> course(s) found</p>

            <div class="cards">
                <?php renderCourses($rows); ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams);

                        if ($i === $page) {
                            echo '<span class="current">' . $i . '</span> ';
                        } else {
                            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                        }
                    }
                    ?>
                </div>
            <?php endif; ?>
        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>
            <div class="cards">
                <?php renderCourses($beginnerCourses); ?>
            </div>
        </section>

        <section id="glance">
            <h2>Course at a glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
        </section>

<?php require __DIR__ . '/footer.php'; ?>

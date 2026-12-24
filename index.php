<?php
require 'session_config.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';

// Search, level filter and page number come from the address
$search  = trim($_GET['q'] ?? '');
$levelId = (int) ($_GET['level'] ?? 0);
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($levelId > 0) {
    $where[] = 'c.LevelID = :level';
    $params['level'] = $levelId;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c LEFT JOIN Levels l ON l.LevelID = c.LevelID';

// Count the matches to work out the number of pages
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);

// Load one page of courses
$stmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImageURL, c.ImageAlt,
            c.ImageFile, c.LengthWeeks, l.LevelName'
    . $fromSql . $whereSql .
    ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset'
);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName')->fetchAll();

// All courses, for the Beginner and At a glance sections
$rows = $pdo->query('SELECT c.Title, c.LengthWeeks, l.LevelName' . $fromSql . ' ORDER BY c.Title')->fetchAll();
$allCourses = array_map(
    fn($row) => [
        'title'  => $row['Title'],
        'level'  => $row['LevelName'] ?? '',
        'length' => formatDuration((int) $row['LengthWeeks']),
    ],
    $rows
);
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');

$pageTitle = 'LearnHub';
require __DIR__ . '/header.php';
?>

        <section id="home" class="welcome-panel">
            <h2>Welcome to LearnHub</h2>
            <p>Find courses, study notes, practice questions, and learning media in one place.</p>
            <a class="welcome-link" href="#courses">Browse courses</a>
        </section>

        <section id="courses">
            <h2>Courses</h2>

            <form method="get" class="search-form">
                <input type="search" name="q" placeholder="Search courses" aria-label="Search courses"
                       value="<?= htmlspecialchars($search) ?>">
                <select name="level" aria-label="Level">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"
                            <?= $levelId === (int) $level['LevelID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <?php if (!$courses): ?>
                <p>No courses found.</p>
            <?php endif; ?>

            <div class="cards">
                <?php foreach ($courses as $course): ?>
                    <article class="card">
                        <?php if (!empty($course['ImageFile'])): ?>
                            <img src="uploads/<?= rawurlencode($course['ImageFile']) ?>"
                                 alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
                        <?php elseif (!empty($course['ImageURL'])): ?>
                            <img src="<?= htmlspecialchars($course['ImageURL']) ?>"
                                 alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($course['Title']) ?></h3>
                        <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                        <p>
                            <span class="tag"><?= htmlspecialchars($course['LevelName'] ?? 'No level') ?></span>
                            <?= formatDuration((int) $course['LengthWeeks']) ?>
                        </p>
                        <p class="actions">
                            <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="index.php?<?= htmlspecialchars(http_build_query(['q' => $search, 'level' => $levelId ?: '', 'page' => $i])) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>
            <ul>
                <?php foreach (getCourseSummaries($beginnerCourses) as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section id="glance">
            <h2>Courses at a glance</h2>
            <ul>
                <?php foreach (getCourseSummaries($allCourses) as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Total study time: <?= formatDuration(getTotalWeeks($allCourses)) ?></p>
        </section>

        <section id="notes">
            <h2>Study Notes</h2>
            <div class="cards resource-cards">
                <article class="card">
                    <h3>Algebra Summary</h3>
                    <details>
                        <summary>Open notes</summary>
                        <p>To solve a linear equation, use the same operation on both sides until the variable is by itself. Check your result by substituting it into the original equation.</p>
                    </details>
                </article>
                <article class="card">
                    <h3>Laws of Motion</h3>
                    <details>
                        <summary>Open notes</summary>
                        <p>Newton's second law connects force, mass, and acceleration: force equals mass multiplied by acceleration. Forces occur in equal and opposite pairs on different objects.</p>
                    </details>
                </article>
                <article class="card">
                    <h3>Essay Writing</h3>
                    <details>
                        <summary>Open notes</summary>
                        <p>Plan a clear introduction, group supporting points into body paragraphs, and finish with a conclusion that answers the prompt.</p>
                    </details>
                </article>
            </div>
        </section>

        <section id="practice">
            <h2>Practice Papers</h2>
            <div class="cards resource-cards">
                <article class="card">
                    <h3>Algebra Practice</h3>
                    <p>Solve: 3x + 4 = 19.</p>
                    <details>
                        <summary>Show answer</summary>
                        <p>x = 5. Subtract 4 from both sides, then divide by 3.</p>
                    </details>
                </article>
                <article class="card">
                    <h3>Science Practice</h3>
                    <p>A 2 kg object accelerates at 3 m/s². Find the force.</p>
                    <details>
                        <summary>Show answer</summary>
                        <p>F = ma = 2 × 3 = 6 N.</p>
                    </details>
                </article>
                <article class="card">
                    <h3>Essay Practice</h3>
                    <p>Write a short response explaining one way to build a useful study habit.</p>
                    <details>
                        <summary>Check your plan</summary>
                        <p>State your main idea, give one practical example, and explain how it helps learning.</p>
                    </details>
                </article>
            </div>
        </section>

        <section id="media">
            <h2>Video and Audio</h2>
            <div class="media-grid">
                <article class="media-card">
                    <h3>Study Video</h3>
                    <video controls preload="metadata" aria-label="Study demonstration video">
                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                        Your browser cannot play this video.
                    </video>
                    <p>Sample video lesson.</p>
                </article>
                <article class="media-card">
                    <h3>Audio Lesson</h3>
                    <label for="audio-lesson-file">Choose an audio lesson from your device</label>
                    <input id="audio-lesson-file" type="file" accept="audio/*">
                    <audio id="audio-lesson-player" controls hidden></audio>
                    <p>The selected audio plays in this browser and is not uploaded.</p>
                </article>
            </div>
        </section>

<script>
(() => {
    const picker = document.getElementById('audio-lesson-file');
    const player = document.getElementById('audio-lesson-player');
    let currentUrl = null;

    picker.addEventListener('change', () => {
        if (currentUrl) URL.revokeObjectURL(currentUrl);
        const file = picker.files && picker.files[0];
        if (!file) {
            player.removeAttribute('src');
            player.hidden = true;
            return;
        }
        currentUrl = URL.createObjectURL(file);
        player.src = currentUrl;
        player.hidden = false;
        player.load();
    });

    window.addEventListener('beforeunload', () => {
        if (currentUrl) URL.revokeObjectURL(currentUrl);
    });
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>

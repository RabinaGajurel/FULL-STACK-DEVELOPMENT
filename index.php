
<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Level, Duration, CourseImage'
     . $fromSql . $whereSql
     . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll();

$totalStmt = $pdo->prepare(
    'SELECT COALESCE(SUM(Duration), 0)' . $fromSql . $whereSql
);

$totalStmt->execute($params);
$totalWeeks = (int) $totalStmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-bottom: 25px;
        }

        .search-form input,
        .search-form select {
            padding: 10px;
            border: 1px solid #dba5b7;
            border-radius: 6px;
        }

        .search-form button {
            background: #b83d70;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-form a {
            color: #b83d70;
        }

        .pagination {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pagination a {
            padding: 8px 14px;
            background: #fce4ec;
            color: #b83d70;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination a.active {
            background: #b83d70;
            color: white;
        }

        .course-actions {
            margin-top: 12px;
        }

        .course-actions a {
            margin-right: 15px;
            color: #b83d70;

        }
        #courses > .search-form,
#courses > p,
#courses > .pagination {
    grid-column: 1 / -1;
}

.search-form {
    justify-content: center;
}

.pagination {
    justify-content: center;
}
    </style>
</head>

<body>

    <header>
        <h1>Welcome to StudyHub</h1>
        <p>Student Learning Resource Platform</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#gallery">Gallery</a>
        <a href="#media">Media</a>
        <a href="#about">About Us</a>
        <a href="add.php">Add Course</a>
    </nav>

    <main>

        <!-- Courses Section -->
        <section id="courses">
            <h2>Our Courses</h2>

            <!-- Search and Filter -->
            <form method="get" action="index.php" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search courses"
                    value="<?= htmlspecialchars($search) ?>">

                <select name="filter">

                    <option value="">All Levels</option>

                    <option value="Beginner"
                        <?= $filter === 'Beginner' ? 'selected' : '' ?>>
                        Beginner
                    </option>

                    <option value="Intermediate"
                        <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
                        Intermediate
                    </option>

                    <option value="Advanced"
                        <?= $filter === 'Advanced' ? 'selected' : '' ?>>
                        Advanced
                    </option>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <p>
                Total courses found: <?= $totalRecords ?>
            </p>

            <?php if (!$rows): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $row): ?>

                <article>

                    <?php if (!empty($row['CourseImage'])): ?>

                        <img
                            src="uploads/<?= rawurlencode($row['CourseImage']) ?>"
                            alt="<?= htmlspecialchars($row['CourseName']) ?>">

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($row['CourseName']) ?>
                    </h3>

                    <p>
                        Level: <?= htmlspecialchars($row['Level']) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars((string)$row['Duration']) ?>
                        weeks
                    </p>

                    <div class="course-actions">

                        <a href="edit.php?id=<?= (int)$row['CourseID'] ?>">
                            Edit
                        </a>

                        <a href="delete.php?id=<?= (int)$row['CourseID'] ?>">
                            Delete
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

            <!-- Pagination -->
            <div class="pagination">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php
                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }

                    $url = 'index.php?' . http_build_query($linkParams);
                    ?>

                    <a
                        href="<?= htmlspecialchars($url) ?>"
                        class="<?= $i === $page ? 'active' : '' ?>">

                        <?= $i ?>

                    </a>

                <?php endfor; ?>

            </div>

            <p>
                Page <?= $page ?> of <?= $totalPages ?>
            </p>

        </section>

        <!-- Course at a Glance -->
        <section>
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($rows as $row): ?>

                    <li>
                        <?= htmlspecialchars($row['CourseName']) ?>
                        (<?= htmlspecialchars((string)$row['Duration']) ?> weeks)
                    </li>

                <?php endforeach; ?>
            </ul>

        </section>

        <!-- Beginner Courses -->
        <section>
            <h2>Beginner Courses</h2>

            <?php foreach ($rows as $row): ?>

                <?php if ($row['Level'] === 'Beginner'): ?>

                    <article>

                        <h3>
                            <?= htmlspecialchars($row['CourseName']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($row['Level']) ?>
                        </p>

                        <p>
                            Duration:
                            <?= htmlspecialchars((string)$row['Duration']) ?>
                            weeks
                        </p>

                        <a href="edit.php?id=<?= (int)$row['CourseID'] ?>">
                            Edit
                        </a>

                        <a href="delete.php?id=<?= (int)$row['CourseID'] ?>">
                            Delete
                        </a>

                    </article>

                <?php endif; ?>

            <?php endforeach; ?>

        </section>

        <!-- Total Study Time -->
        <section>
            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
            </p>

        </section>

        <!-- Resources Section -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <p>Explore these websites to improve your skills.</p>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/" target="_blank">
                        W3Schools
                    </a>
                    - Learn HTML and CSS.
                </li>

                <li>
                    <a href="https://www.freecodecamp.org/" target="_blank">
                        freeCodeCamp
                    </a>
                    - Practise coding.
                </li>

                <li>
                    <a href="https://www.coursera.org/" target="_blank">
                        Coursera
                    </a>
                    - Explore online courses.
                </li>
            </ul>

        </section>

        <!-- Gallery Section -->
        <section id="gallery">

            <h2>Learning Environment</h2>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f"
                    alt="Students studying together">

                <figcaption>
                    Students learning together
                </figcaption>
            </figure>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                    alt="Student learning using a laptop">

                <figcaption>
                    Learning through technology
                </figcaption>
            </figure>

        </section>

        <!-- Media Section -->
        <section id="media">

            <h2>HTML and CSS Learning Video</h2>

            <p>
                Learn the basics of HTML and CSS with this
                beginner-friendly tutorial.
            </p>

            <iframe
                width="560"
                height="315"
                src="https://www.youtube.com/embed/1L2YiWdaUDM"
                title="HTML and CSS for Absolute Beginners"
                allowfullscreen>
            </iframe>

        </section>

        <!-- Home Section -->
        <section id="home">

            <h2>Start Your Learning Journey</h2>

            <p>
                Welcome to StudyHub! This platform provides
                students with useful learning materials,
                educational resources and tutorials.
            </p>

            <a href="#courses">Explore Courses</a>
            <a href="add.php">Add Course</a>

        </section>

        <!-- About Section -->
        <section id="about">

            <h2>About Us</h2>

            <p>
                StudyHub is a student learning platform that
                provides educational courses and useful
                learning resources.
            </p>

        </section>

        <!-- Study Tips -->
        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Study a little every day.</li>
                <li>Take notes while learning.</li>
                <li>Practise what you learn.</li>
                <li>Take regular breaks.</li>
            </ul>

        </aside>

    </main>

    <footer>
        <p>© 2026 StudyHub. All Rights Reserved.</p>
        <p>Made for Students, Made for Learning.</p>
    </footer>

</body>
</html>

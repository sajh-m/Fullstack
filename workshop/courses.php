<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$perPage = 6;    
if (isset($_GET['focus']) && !isset($_GET['page'])) {
    $focusId = filter_var($_GET['focus'], FILTER_VALIDATE_INT);
    if ($focusId !== false && $focusId > 0) {
        $stmt = $pdo->prepare('SELECT course_id FROM courses WHERE course_id = :id');
        $stmt->execute(['id' => $focusId]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_id <= :id');
            $stmt->execute(['id' => $focusId]);
            $position = (int) $stmt->fetchColumn();
            $focusPage = max(1, (int) ceil($position / $perPage));
            header('Location: courses.php?page=' . $focusPage . '#course-' . $focusId);
            exit;
        }
    }
}

$levelNames = $pdo->query(
    'SELECT DISTINCT l.level_name
     FROM levels l INNER JOIN courses c ON c.level_id = l.level_id
     ORDER BY l.level_id'
)->fetchAll(PDO::FETCH_COLUMN);

$search = trim($_GET['q'] ?? '');
$level  = $_GET['level'] ?? '';
if (!in_array($level, $levelNames, true)) {
    $level = '';
}
$pageNumber = max(1, (int) ($_GET['page'] ?? 1));

$where  = [];
$params = [];
if ($level !== '') {
    $where[] = 'l.level_name = :level';
    $params['level'] = $level;
}
if ($search !== '') {
    $like = '%' . addcslashes($search, '%_\\') . '%';
    $where[] = '(c.title LIKE :q1 OR c.description LIKE :q2)';
    $params['q1'] = $like;
    $params['q2'] = $like;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses c INNER JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

$pageNumber = min($pageNumber, $totalPages);
$offset = ($pageNumber - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.alt_text, c.link,
               c.length_weeks, c.modules, c.thumbnail_file, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$sum = $pdo->prepare('SELECT COALESCE(SUM(c.length_weeks), 0)' . $fromSql . $whereSql);
$sum->execute($params);
$matchingWeeks = (int) $sum->fetchColumn();
$allWeeks      = (int) $pdo->query('SELECT COALESCE(SUM(length_weeks), 0) FROM courses')->fetchColumn();
$totalCourses  = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();

function pageUrl($n, $search, $level) {
    $linkParams = ['page' => $n];
    if ($search !== '') $linkParams['q'] = $search;
    if ($level !== '')  $linkParams['level'] = $level;
    return 'courses.php?' . http_build_query($linkParams);
}

echo $blade->run('courses', [
    'page' => 'courses',
    'search' => $search,
    'level' => $level,
    'levelNames' => $levelNames,
    'courses' => $courses,
    'totalRecords' => $totalRecords,
    'totalPages' => $totalPages,
    'pageNumber' => $pageNumber,
    'matchingWeeks' => $matchingWeeks,
    'allWeeks' => $allWeeks,
    'totalCourses' => $totalCourses,
]);

<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/Database.php';

use App\Config\Database;

$books = [];
$dbError = null;

try {
    $pdo = Database::connect();
    $stmt = $pdo->query(
        'SELECT b.isbn, b.title, b.author, b.publication_year, b.available_copies, b.total_copies, c.name AS category
         FROM books b
         INNER JOIN categories c ON c.id = b.category_id
         ORDER BY b.title ASC'
    );
    $books = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Base MySQL non connectée (mode démonstration). Importez database/schema.sql et database/seed.sql.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBiblio — Gestion de Bibliothèque (SEM5 DevOps)</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; padding: 32px; }
        .card { max-width: 960px; margin: 0 auto; background: #fff; border-radius: 10px; padding: 28px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08); }
        h1 { margin: 0 0 8px; font-size: 1.7rem; }
        .meta { color: #64748b; margin-bottom: 24px; }
        .alert { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="card">
        <h1>EduBiblio — Catalogue de la Bibliothèque</h1>
        <p class="meta">Mini-projet SEM5 : Scrum (Jira) · GitLab CI/CD · PHPUnit · SonarQube</p>

        <?php if ($dbError !== null): ?>
            <div class="alert"><?= htmlspecialchars($dbError) ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$book['isbn']) ?></td>
                        <td><?= htmlspecialchars((string)$book['title']) ?></td>
                        <td><?= htmlspecialchars((string)$book['author']) ?></td>
                        <td><?= htmlspecialchars((string)$book['category']) ?></td>
                        <td>
                            <span class="badge">
                                <?= (int)$book['available_copies'] ?> / <?= (int)$book['total_copies'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

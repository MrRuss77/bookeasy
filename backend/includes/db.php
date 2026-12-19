<?php
/**
 * Book Easy – database connection (BACKEND)
 *
 * db() returns ONE shared PDO connection for the whole page request.
 *
 * Safety settings:
 *   - ERRMODE_EXCEPTION: a failed query throws an error instead of failing silently.
 *   - EMULATE_PREPARES false: MySQL itself prepares the statements, so values are
 *     always sent separately from the SQL and can never change the query
 *     (this is what stops SQL injection).
 *   - utf8mb4: every language and emoji is stored correctly.
 *
 * ALWAYS use prepared statements with ? placeholders for values, e.g.
 *   $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
 *   $stmt->execute([$email]);
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $configFile = __DIR__ . '/../config/database.php';
        if (!is_file($configFile)) {
            showDatabaseError('backend/config/database.php is missing. Copy database.example.php and fill it in.');
        }
        require_once $configFile;

        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $error) {
            // The real reason goes to the server's error log, never to the visitor
            // (it could reveal the database name, user or server address)
            showDatabaseError($error->getMessage());
        }
    }

    return $pdo;
}

/**
 * Run a query with values and return the statement, e.g.
 *   dbQuery('SELECT * FROM users WHERE user_id = ?', [$id])->fetch();
 */
function dbQuery(string $sql, array $values = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($values);
    return $stmt;
}

/** Log the technical problem and show a friendly page instead. */
function showDatabaseError(string $technicalMessage): void
{
    error_log('Book Easy database error: ' . $technicalMessage);
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Book Easy – temporarily unavailable</title></head>'
        . '<body style="font-family:system-ui,sans-serif;max-width:560px;margin:80px auto;padding:0 20px;color:#0F172A">'
        . '<h1 style="color:#0B2545">We\'ll be right back</h1>'
        . '<p>Book Easy cannot reach its database at the moment. Please try again in a few minutes.</p>'
        . '<p style="color:#64748B">If you run this site: check that MySQL is started in the XAMPP Control Panel.</p>'
        . '</body></html>';
    exit;
}

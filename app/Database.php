<?php
/**
 * Thin PDO wrapper. All queries go through prepared statements.
 */

declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

        try {
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                exit('<h2>Database connection failed</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>'
                   . '<p>Check <code>config/config.php</code> and make sure you imported <code>database.sql</code>.</p>');
            }
            error_log('DB connect failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Service temporarily unavailable.');
        }

        return self::$pdo;
    }

    /** Run a statement and return the PDOStatement. */
    public static function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** All matching rows. */
    public static function all(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    /** First matching row, or null. */
    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    /** Single scalar value. */
    public static function value(string $sql, array $params = [])
    {
        $v = self::run($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    /** INSERT from an associative array; returns the new id. */
    public static function insert(string $table, array $data): int
    {
        $cols  = array_keys($data);
        $marks = array_map(static fn ($c) => ':' . $c, $cols);
        $sql   = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $table,
            implode('`,`', $cols),
            implode(',', $marks)
        );
        self::run($sql, $data);
        return (int) self::pdo()->lastInsertId();
    }

    /** UPDATE from an associative array by primary key. */
    public static function update(string $table, array $data, int $id, string $pk = 'id'): void
    {
        $sets = [];
        foreach (array_keys($data) as $c) {
            $sets[] = "`$c` = :$c";
        }
        $data['__pk'] = $id;
        $sql = sprintf('UPDATE `%s` SET %s WHERE `%s` = :__pk', $table, implode(', ', $sets), $pk);
        self::run($sql, $data);
    }

    public static function delete(string $table, int $id, string $pk = 'id'): void
    {
        self::run(sprintf('DELETE FROM `%s` WHERE `%s` = ?', $table, $pk), [$id]);
    }
}

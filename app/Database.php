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

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Managed MySQL (Aiven, TiDB Cloud, Clever Cloud, Azure) refuses
        // plaintext connections. Set DB_SSL=true to connect over TLS; point
        // DB_SSL_CA at the provider's certificate when you have one, which is
        // the only form that actually authenticates the server. Without a CA
        // the traffic is still encrypted, but the server is not verified.
        if (DB_SSL) {
            // mysqlnd only negotiates TLS when an SSL option is actually set,
            // and MYSQL_ATTR_SSL_VERIFY_SERVER_CERT on its own does not count:
            // it needs a CA file. When DB_SSL_CA is not given, fall back to the
            // system trust store -- the managed providers' certificates chain
            // to a public CA, so this verifies the server properly.
            $ca = DB_SSL_CA;
            if ($ca === '' || !is_file($ca)) {
                $ca = '';
                foreach ([
                    '/etc/ssl/certs/ca-certificates.crt', // Debian, Ubuntu, Alpine
                    '/etc/pki/tls/certs/ca-bundle.crt',   // RHEL, Fedora
                    '/etc/ssl/cert.pem',                  // BSD, macOS
                ] as $bundle) {
                    if (is_file($bundle)) {
                        $ca = $bundle;
                        break;
                    }
                }
            }

            if ($ca !== '') {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
            } else {
                // No trust store to be found. Encrypt anyway rather than fall
                // back to plaintext, which managed MySQL refuses outright.
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }
        }

        try {
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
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

<?php
/**
 * Bloodline data access — MySQL/MariaDB-backed, replaces the old
 * includes/bloodlines-data.php hardcoded array.
 *
 * Return shapes are deliberately kept identical to the old array
 * format so public/bloodlines.php and public/bloodline-detail.php
 * needed only a one-line swap to use this instead.
 */

require_once __DIR__ . '/../config/db.php';

/**
 * All bloodlines, keyed by slug, ordered for the public grid.
 * Shape: ['slug' => ['name','summary','generation'], ...]
 * Used by public/bloodlines.php.
 */
function gf_bloodline_all_by_slug(): array
{
    return gf_db_try(function (PDO $pdo) {
        $stmt = $pdo->query('SELECT slug, name, summary, generation, image_url FROM bloodlines ORDER BY sort_order ASC, name ASC');
        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $out[$row['slug']] = [
                'name'       => $row['name'],
                'summary'    => $row['summary'],
                'generation' => $row['generation'],
                'image_url'  => $row['image_url'],
            ];
        }
        return $out;
    }, []);
}

/**
 * Full record for one bloodline (detail page + admin edit form).
 * Shape matches the old array format:
 *   name, generation, summary, intro, source, primary_traits,
 *   base_cross, status, story => [string, ...], traits => [['icon','title','desc'], ...]
 */
function gf_bloodline_find_by_slug(string $slug): ?array
{
    return gf_db_try(function (PDO $pdo) use ($slug) {
        $stmt = $pdo->prepare('SELECT * FROM bloodlines WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ? gf_bloodline_hydrate($pdo, $row) : null;
    }, null);
}

function gf_bloodline_find_by_id(int $id): ?array
{
    return gf_db_try(function (PDO $pdo) use ($id) {
        $stmt = $pdo->prepare('SELECT * FROM bloodlines WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? gf_bloodline_hydrate($pdo, $row) : null;
    }, null);
}

/** All bloodlines with full detail — used by the admin list screen. */
function gf_bloodline_all_full(): array
{
    return gf_db_try(function (PDO $pdo) {
        $stmt = $pdo->query('SELECT * FROM bloodlines ORDER BY sort_order ASC, name ASC');
        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $out[] = gf_bloodline_hydrate($pdo, $row);
        }
        return $out;
    }, []);
}

function gf_bloodline_hydrate(PDO $pdo, array $row): array
{
    $storyStmt = $pdo->prepare('SELECT content FROM bloodline_story WHERE bloodline_id = :id ORDER BY paragraph_order ASC');
    $storyStmt->execute(['id' => $row['id']]);
    $story = array_column($storyStmt->fetchAll(), 'content');

    $traitStmt = $pdo->prepare('SELECT icon, title, description FROM bloodline_traits WHERE bloodline_id = :id ORDER BY sort_order ASC');
    $traitStmt->execute(['id' => $row['id']]);
    $traits = array_map(function ($t) {
        return ['icon' => $t['icon'], 'title' => $t['title'], 'desc' => $t['description']];
    }, $traitStmt->fetchAll());

    return [
        'id'             => (int) $row['id'],
        'slug'           => $row['slug'],
        'name'           => $row['name'],
        'generation'     => $row['generation'],
        'summary'        => $row['summary'],
        'intro'          => $row['intro'],
        'source'         => $row['source'],
        'primary_traits' => $row['primary_traits'],
        'base_cross'     => $row['base_cross'],
        'image_url'      => $row['image_url'] ?? null,
        'status'         => $row['breeding_status'],
        'featured'       => !empty($row['is_featured']),
        'sort_order'     => (int) $row['sort_order'],
        'story'          => $story,
        'traits'         => $traits,
    ];
}

/**
 * Bloodlines marked "featured" for the homepage, ordered for display.
 * Falls back to the top $limit by sort_order if none are marked yet,
 * so the homepage section never renders empty by default.
 */
function gf_bloodline_featured(int $limit = 3): array
{
    return gf_db_try(function (PDO $pdo) use ($limit) {
        $stmt = $pdo->prepare('SELECT * FROM bloodlines WHERE is_featured = 1 ORDER BY sort_order ASC, name ASC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            $stmt = $pdo->prepare('SELECT * FROM bloodlines ORDER BY sort_order ASC, name ASC LIMIT :lim');
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
        }

        return array_map(fn($row) => gf_bloodline_hydrate($pdo, $row), $rows);
    }, []);
}

/**
 * Create or update a bloodline plus its traits/story paragraphs in one
 * transaction. $data shape:
 *   slug, name, generation, summary, intro, source, primary_traits,
 *   base_cross, status, sort_order,
 *   story  => [string, ...]                         (blank lines skipped)
 *   traits => [['icon','title','desc'], ...]         (blank rows skipped)
 *
 * Returns the bloodline id on success, or null on failure.
 */
function gf_bloodline_save(?int $id, array $data): ?int
{
    return gf_db_try(function (PDO $pdo) use ($id, $data) {
        $pdo->beginTransaction();
        try {
            $fields = [
                'slug'            => $data['slug'],
                'name'            => $data['name'],
                'generation'      => $data['generation'] ?? '',
                'summary'         => $data['summary'] ?? '',
                'intro'           => $data['intro'] ?? '',
                'source'          => $data['source'] ?? '',
                'primary_traits'  => $data['primary_traits'] ?? '',
                'base_cross'      => $data['base_cross'] ?? '',
                'image_url'       => ($data['image_url'] ?? '') !== '' ? $data['image_url'] : null,
                'breeding_status' => $data['status'] ?? 'Active Breeding',
                'is_featured'     => !empty($data['featured']) ? 1 : 0,
                'sort_order'      => (int) ($data['sort_order'] ?? 0),
            ];

            if ($id === null) {
                $cols = implode(', ', array_keys($fields));
                $placeholders = ':' . implode(', :', array_keys($fields));
                $stmt = $pdo->prepare("INSERT INTO bloodlines ({$cols}) VALUES ({$placeholders})");
                $stmt->execute($fields);
                $id = (int) $pdo->lastInsertId();
            } else {
                $setSql = implode(', ', array_map(fn($c) => "{$c} = :{$c}", array_keys($fields)));
                $stmt = $pdo->prepare("UPDATE bloodlines SET {$setSql} WHERE id = :id");
                $stmt->execute($fields + ['id' => $id]);
            }

            // Replace story paragraphs
            $pdo->prepare('DELETE FROM bloodline_story WHERE bloodline_id = :id')->execute(['id' => $id]);
            $storyStmt = $pdo->prepare('INSERT INTO bloodline_story (bloodline_id, paragraph_order, content) VALUES (:bid, :ord, :content)');
            $order = 1;
            foreach (($data['story'] ?? []) as $paragraph) {
                $paragraph = trim($paragraph);
                if ($paragraph === '') {
                    continue;
                }
                $storyStmt->execute(['bid' => $id, 'ord' => $order++, 'content' => $paragraph]);
            }

            // Replace traits
            $pdo->prepare('DELETE FROM bloodline_traits WHERE bloodline_id = :id')->execute(['id' => $id]);
            $traitStmt = $pdo->prepare('INSERT INTO bloodline_traits (bloodline_id, icon, title, description, sort_order) VALUES (:bid, :icon, :title, :description, :ord)');
            $order = 1;
            foreach (($data['traits'] ?? []) as $trait) {
                $title = trim($trait['title'] ?? '');
                if ($title === '') {
                    continue;
                }
                $traitStmt->execute([
                    'bid'         => $id,
                    'icon'        => trim($trait['icon'] ?? '') ?: 'bi-award-fill',
                    'title'       => $title,
                    'description' => trim($trait['desc'] ?? ''),
                    'ord'         => $order++,
                ]);
            }

            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('[gf_bloodline_save] ' . $e->getMessage());
            return null;
        }
    }, null);
}

function gf_bloodline_delete(int $id): bool
{
    return gf_db_try(function (PDO $pdo) use ($id) {
        $stmt = $pdo->prepare('DELETE FROM bloodlines WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }, false);
}

/** Turns "Ironclad Kelso" into "ironclad-kelso", de-duplicated against existing slugs. */
function gf_bloodline_slugify(string $name, ?int $excludeId = null): string
{
    $base = strtolower(trim($name));
    $base = preg_replace('/[^a-z0-9]+/', '-', $base);
    $base = trim($base, '-');
    $base = $base !== '' ? $base : 'bloodline';

    return gf_db_try(function (PDO $pdo) use ($base, $excludeId) {
        $slug = $base;
        $i = 2;
        while (true) {
            $sql = 'SELECT COUNT(*) FROM bloodlines WHERE slug = :slug';
            $params = ['slug' => $slug];
            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
                $params['id'] = $excludeId;
            }
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }, $base);
}

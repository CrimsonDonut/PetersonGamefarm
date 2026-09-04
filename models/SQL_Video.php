<?php
/**
 * Video data access — MySQL/MariaDB-backed, replaces
 * includes/video-store.php (which wrote to data/videos.json).
 *
 * Return shape matches the old JSON store so public/videos.php and
 * public/admin/videos.php needed minimal changes:
 *   ['brooding' => [...], 'ranging' => [...], 'training' => [...], 'shorts' => [...]]
 * where each entry is ['id','permalink','title','thumb','meta','time','added_at']
 */

require_once __DIR__ . '/../config/db.php';

const VIDEO_CATEGORIES = ['brooding', 'ranging', 'training', 'shorts'];

function gf_video_all_by_category(): array
{
    return gf_db_try(function (PDO $pdo) {
        $rails = array_fill_keys(VIDEO_CATEGORIES, []);
        $stmt = $pdo->query('SELECT * FROM videos ORDER BY added_at DESC');
        foreach ($stmt->fetchAll() as $row) {
            if (!isset($rails[$row['category']])) {
                continue; // ignore any unexpected category value
            }
            $rails[$row['category']][] = [
                'id'        => (string) $row['id'],
                'permalink' => $row['permalink'],
                'title'     => $row['title'],
                'thumb'     => $row['thumb_url'],
                'meta'      => $row['meta_label'],
                'time'      => $row['duration'],
            ];
        }
        return $rails;
    }, array_fill_keys(VIDEO_CATEGORIES, []));
}

/** $entry: permalink, title, thumb, meta, time */
function gf_video_add(string $category, array $entry): bool
{
    if (!in_array($category, VIDEO_CATEGORIES, true)) {
        return false;
    }
    return gf_db_try(function (PDO $pdo) use ($category, $entry) {
        $stmt = $pdo->prepare(
            'INSERT INTO videos (category, permalink, title, thumb_url, meta_label, duration)
             VALUES (:category, :permalink, :title, :thumb, :meta, :time)'
        );
        return $stmt->execute([
            'category'  => $category,
            'permalink' => $entry['permalink'],
            'title'     => $entry['title'] ?: 'Untitled video',
            'thumb'     => $entry['thumb'] ?: null,
            'meta'      => $entry['meta'] ?? '',
            'time'      => $entry['time'] ?? '',
        ]);
    }, false);
}

function gf_video_delete(string $category, string $id): bool
{
    return gf_db_try(function (PDO $pdo) use ($category, $id) {
        $stmt = $pdo->prepare('DELETE FROM videos WHERE id = :id AND category = :category');
        $stmt->execute(['id' => $id, 'category' => $category]);
        return $stmt->rowCount() > 0;
    }, false);
}

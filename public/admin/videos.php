<?php
session_start();
require '../../includes/admin-auth.php';
require '../../models/SQL_Video.php';
require '../../includes/facebook-oembed.php';

gf_admin_require_login();

$message = '';
$messageType = 'success'; // 'success' | 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';

    if (!gf_csrf_check($token)) {
        $message = 'Your session expired — please try again.';
        $messageType = 'error';
    } elseif (($_POST['action'] ?? '') === 'logout') {
        gf_admin_logout();
        header('Location: login.php');
        exit;
    } elseif (($_POST['action'] ?? '') === 'add') {
        $url      = trim($_POST['url'] ?? '');
        $category = $_POST['category'] ?? '';
        $title    = trim($_POST['title'] ?? '');
        $meta     = trim($_POST['meta'] ?? '');
        $time     = trim($_POST['time'] ?? '');

        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL) || strpos($url, 'facebook.com') === false) {
            $message = 'Please paste a valid facebook.com video URL.';
            $messageType = 'error';
        } elseif (!in_array($category, VIDEO_CATEGORIES, true)) {
            $message = 'Please choose a category.';
            $messageType = 'error';
        } else {
            $oembed = gf_facebook_oembed($url);

            $entry = [
                'permalink' => $url,
                'title'     => $title !== '' ? $title : ($oembed['title'] ?? 'Untitled video'),
                'thumb'     => $oembed['thumbnail_url'] ?? null,
                'meta'      => $meta,
                'time'      => $time,
            ];

            if (gf_video_add($category, $entry)) {
                $message = 'Video added to "' . $category . '".';
                if ($oembed === null) {
                    $message .= ' (No thumbnail found — check FB_APP_ID / FB_APP_SECRET are set, or the video is public.)';
                }
            } else {
                $message = 'Something went wrong saving that video.';
                $messageType = 'error';
            }
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $category = $_POST['category'] ?? '';
        $id       = $_POST['id'] ?? '';
        gf_video_delete($category, $id);
        $message = 'Video removed.';
    }
}

$videos = gf_video_all_by_category();

$category_labels = [
    'brooding' => 'Brooding',
    'ranging'  => 'Ranging',
    'training' => 'Training',
    'shorts'   => 'Shorts',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Manage Videos | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link rel="icon" type="image" href="../assets/images/favicon.png">
</head>
<body style="background:#191919;">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
            <h1 class="gf-heading h2 text-white mb-0">Manage Videos</h1>
            <form method="post">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="gf-btn-outline gf-btn" style="background:transparent;">Log Out</button>
            </form>
        </div>

        <?php if ($message): ?>
        <div class="mb-4" style="padding:1rem 1.25rem; border-radius:.4rem; background:<?php echo $messageType === 'error' ? 'rgba(252,23,42,.12)' : 'rgba(40,167,69,.12)'; ?>; border:1px solid <?php echo $messageType === 'error' ? 'var(--gf-red)' : '#28a745'; ?>; color:#fff;">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Add video -->
        <div class="gf-panel mb-5">
            <h3 class="h6">Add a Video</h3>
            <form method="post" class="row g-3">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                <input type="hidden" name="action" value="add">

                <div class="col-12">
                    <label class="form-label text-light" style="opacity:.8;">Facebook Video URL</label>
                    <input type="url" name="url" class="form-control" placeholder="https://www.facebook.com/PetersonGamefarm/videos/..."
                           required style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
                </div>

                <div class="col-md-4">
                    <label class="form-label text-light" style="opacity:.8;">Category</label>
                    <select name="category" class="form-select" required style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
                        <?php foreach ($category_labels as $key => $label): ?>
                            <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label text-light" style="opacity:.8;">Title (optional — auto-filled if left blank)</label>
                    <input type="text" name="title" class="form-control" style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-light" style="opacity:.8;">Meta label (e.g. "Week 1 Protocols" or "1.2M Views")</label>
                    <input type="text" name="meta" class="form-control" style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-light" style="opacity:.8;">Duration label (e.g. "04:20")</label>
                    <input type="text" name="time" class="form-control" style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
                </div>

                <div class="col-12">
                    <button type="submit" class="gf-btn">Add Video <i class="bi bi-plus-lg"></i></button>
                </div>
            </form>
        </div>

        <!-- Existing videos, grouped by category -->
        <?php foreach ($category_labels as $key => $label): ?>
        <div class="mb-5">
            <h3 class="gf-heading h5 text-white mb-3"><?php echo htmlspecialchars($label); ?> <span style="opacity:.5; font-weight:400;">(<?php echo count($videos[$key]); ?>)</span></h3>

            <?php if (empty($videos[$key])): ?>
                <p class="text-light" style="opacity:.5;">No videos yet.</p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($videos[$key] as $v): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="gf-panel d-flex gap-3 align-items-start" style="padding:1rem;">
                            <div class="gf-frame flex-shrink-0" style="width:90px; height:60px;">
                                <?php if (!empty($v['thumb'])): ?>
                                    <img src="<?php echo htmlspecialchars($v['thumb']); ?>" alt="">
                                <?php else: ?>
                                    <i class="bi bi-film" style="font-size:1.2rem;"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="text-white text-truncate" style="font-size:.9rem; font-weight:600;"><?php echo htmlspecialchars($v['title']); ?></div>
                                <a href="<?php echo htmlspecialchars($v['permalink']); ?>" target="_blank" rel="noopener" class="text-truncate d-block" style="font-size:.78rem; color:var(--gf-red);">View on Facebook</a>
                                <form method="post" class="mt-2">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($key); ?>">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($v['id']); ?>">
                                    <button type="submit" class="btn btn-sm" style="color:var(--gf-red); background:transparent; border:1px solid var(--gf-red); font-size:.75rem;"
                                            onclick="return confirm('Remove this video?');">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>

<?php
session_start();
require '../../includes/admin-auth.php';
require '../../models/SQL_Bloodline.php';
require '../../includes/image-upload.php';

gf_admin_require_login();

$message = '';
$messageType = 'success';
$editing = null; // full record being edited, or null for "add new"

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';

    if (!gf_csrf_check($token)) {
        $message = 'Your session expired — please try again.';
        $messageType = 'error';
    } elseif (($_POST['action'] ?? '') === 'logout') {
        gf_admin_logout();
        header('Location: login.php');
        exit;
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $toDelete = gf_bloodline_find_by_id($id);
        gf_bloodline_delete($id);
        if ($toDelete) {
            gf_delete_uploaded_image($toDelete['image_url'] ?? null, 'bloodlines');
        }
        $message = 'Bloodline removed.';
    } elseif (($_POST['action'] ?? '') === 'save') {
        $id   = !empty($_POST['id']) ? (int) $_POST['id'] : null;
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        if ($name === '') {
            $message = 'Name is required.';
            $messageType = 'error';
        } else {
            $slug = $slug !== '' ? gf_bloodline_slugify($slug, $id) : gf_bloodline_slugify($name, $id);

            $story = array_filter(array_map('trim', $_POST['story'] ?? []), fn($p) => $p !== '');

            $traits = [];
            $icons = $_POST['trait_icon'] ?? [];
            $titles = $_POST['trait_title'] ?? [];
            $descs = $_POST['trait_desc'] ?? [];
            foreach ($titles as $i => $t) {
                if (trim($t) === '') {
                    continue;
                }
                $traits[] = [
                    'icon' => $icons[$i] ?? '',
                    'title' => $t,
                    'desc' => $descs[$i] ?? '',
                ];
            }

            // Image: keep the existing one by default (edits), unless a new
            // file was uploaded or "Remove image" was checked.
            $existingImageUrl = ($id !== null) ? (gf_bloodline_find_by_id($id)['image_url'] ?? null) : null;
            $imageUrl = $existingImageUrl;

            $upload = gf_handle_image_upload($_FILES['image'] ?? [], 'bloodlines');
            if (!$upload['ok']) {
                $message = $upload['error'];
                $messageType = 'error';
            } elseif ($upload['path'] !== null) {
                // A new file was uploaded — swap it in and clean up the old one.
                gf_delete_uploaded_image($existingImageUrl, 'bloodlines');
                $imageUrl = $upload['path'];
            } elseif (!empty($_POST['remove_image'])) {
                gf_delete_uploaded_image($existingImageUrl, 'bloodlines');
                $imageUrl = null;
            }

            if ($messageType === 'error') {
                // Upload itself failed validation — stop here, don't save.
            } else {
                $data = [
                    'slug'           => $slug,
                    'name'           => $name,
                    'generation'     => trim($_POST['generation'] ?? ''),
                    'summary'        => trim($_POST['summary'] ?? ''),
                    'intro'          => trim($_POST['intro'] ?? ''),
                    'source'         => trim($_POST['source'] ?? ''),
                    'primary_traits' => trim($_POST['primary_traits'] ?? ''),
                    'base_cross'     => trim($_POST['base_cross'] ?? ''),
                    'image_url'      => $imageUrl ?? '',
                    'status'         => trim($_POST['status'] ?? 'Active Breeding'),
                    'featured'       => !empty($_POST['featured']),
                    'sort_order'     => (int) ($_POST['sort_order'] ?? 0),
                    'story'          => array_values($story),
                    'traits'         => $traits,
                ];

                $savedId = gf_bloodline_save($id, $data);
                if ($savedId !== null) {
                    $message = ($id === null ? 'Bloodline added.' : 'Bloodline updated.');
                } else {
                    $message = 'Something went wrong saving that bloodline. (Is the slug unique? Is the database reachable?)';
                    $messageType = 'error';
                }
            }
        }
    }
}

// Editing an existing record? (?edit=ID) — repopulate the form.
if (isset($_GET['edit'])) {
    $editing = gf_bloodline_find_by_id((int) $_GET['edit']);
}

$bloodlines = gf_bloodline_all_full();
$formTraits = $editing['traits'] ?? [];
$formStory  = $editing['story'] ?? [];
if (empty($formTraits)) {
    $formTraits = [['icon' => '', 'title' => '', 'desc' => '']];
}
if (empty($formStory)) {
    $formStory = [''];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Manage Bloodlines | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link rel="icon" type="image" href="../assets/images/favicon.png">
    <style>
        .admin-field { background:#141414; border-color:rgba(255,255,255,.15); color:#fff; }
        .admin-field:focus { background:#141414; color:#fff; border-color:var(--gf-red); box-shadow:none; }
        .admin-label { color:#fff; opacity:.75; font-size:.85rem; }
        .row-remove { color:var(--gf-red); background:transparent; border:1px solid var(--gf-red); font-size:.75rem; }
    </style>
</head>
<body style="background:#191919;">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <a href="index.php" class="gf-link-arrow" style="opacity:.7;"><i class="bi bi-arrow-left"></i> Dashboard</a>
                <h1 class="gf-heading h2 text-white mb-0 mt-2">Manage Bloodlines</h1>
            </div>
            <form method="post">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="gf-btn" style="background:transparent; border:1px solid rgba(255,255,255,.3);">Log Out</button>
            </form>
        </div>

        <?php if ($message): ?>
        <div class="mb-4" style="padding:1rem 1.25rem; border-radius:.4rem; background:<?php echo $messageType === 'error' ? 'rgba(252,23,42,.12)' : 'rgba(40,167,69,.12)'; ?>; border:1px solid <?php echo $messageType === 'error' ? 'var(--gf-red)' : '#28a745'; ?>; color:#fff;">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Add / Edit form -->
        <div class="gf-panel mb-5">
            <h3 class="h6"><?php echo $editing ? 'Edit "' . htmlspecialchars($editing['name']) . '"' : 'Add a Bloodline'; ?></h3>

            <form method="post" class="row g-3" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($editing['id'] ?? ''); ?>">

                <div class="col-md-6">
                    <label class="admin-label form-label">Name</label>
                    <input type="text" name="name" class="form-control admin-field" required
                           value="<?php echo htmlspecialchars($editing['name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="admin-label form-label">Slug (leave blank to auto-generate)</label>
                    <input type="text" name="slug" class="form-control admin-field"
                           placeholder="e.g. ironclad-kelso"
                           value="<?php echo htmlspecialchars($editing['slug'] ?? ''); ?>">
                </div>

                <div class="col-md-3">
                    <label class="admin-label form-label">Generation</label>
                    <input type="text" name="generation" class="form-control admin-field"
                           placeholder="Generation V" value="<?php echo htmlspecialchars($editing['generation'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="admin-label form-label">Status</label>
                    <input type="text" name="status" class="form-control admin-field"
                           placeholder="Active Breeding" value="<?php echo htmlspecialchars($editing['status'] ?? 'Active Breeding'); ?>">
                </div>
                <div class="col-md-3">
                    <label class="admin-label form-label">Base Cross</label>
                    <input type="text" name="base_cross" class="form-control admin-field"
                           placeholder="Kelso x Hatch" value="<?php echo htmlspecialchars($editing['base_cross'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="admin-label form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control admin-field"
                           value="<?php echo htmlspecialchars($editing['sort_order'] ?? 0); ?>">
                </div>

                <div class="col-md-8">
                    <label class="admin-label form-label">Photo <span style="opacity:.5;">(JPG, PNG, WEBP, or GIF — max 5MB. Used on the Bloodlines grid, detail page, and homepage)</span></label>

                    <?php if (!empty($editing['image_url'])): ?>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="../<?php echo htmlspecialchars($editing['image_url']); ?>" alt="Current photo"
                             style="width:80px; height:80px; object-fit:cover; border-radius:.4rem; border:1px solid rgba(255,255,255,.15);">
                        <div class="form-check">
                            <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove-image-check">
                            <label class="form-check-label admin-label" for="remove-image-check">Remove current photo</label>
                        </div>
                    </div>
                    <?php endif; ?>

                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control admin-field">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured-check"
                               <?php echo !empty($editing['featured']) ? 'checked' : ''; ?>>
                        <label class="form-check-label admin-label" for="featured-check">Show as Featured on Homepage</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="admin-label form-label">Source</label>
                    <input type="text" name="source" class="form-control admin-field"
                           placeholder="Original Peterson Stock" value="<?php echo htmlspecialchars($editing['source'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="admin-label form-label">Primary Traits (comma-separated)</label>
                    <input type="text" name="primary_traits" class="form-control admin-field"
                           placeholder="Power, Intelligence, Endurance" value="<?php echo htmlspecialchars($editing['primary_traits'] ?? ''); ?>">
                </div>

                <div class="col-12">
                    <label class="admin-label form-label">Summary <span style="opacity:.5;">(short blurb — used on the grid card)</span></label>
                    <textarea name="summary" class="form-control admin-field" rows="2"><?php echo htmlspecialchars($editing['summary'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="admin-label form-label">Intro <span style="opacity:.5;">(longer intro — used on the detail page hero)</span></label>
                    <textarea name="intro" class="form-control admin-field" rows="2"><?php echo htmlspecialchars($editing['intro'] ?? ''); ?></textarea>
                </div>

                <!-- Story paragraphs -->
                <div class="col-12 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="admin-label form-label mb-0">Story Paragraphs</label>
                        <button type="button" class="gf-btn" style="padding:.4rem .9rem; font-size:.7rem;" id="add-story-row">+ Add Paragraph</button>
                    </div>
                    <div id="story-rows" class="d-flex flex-column gap-2">
                        <?php foreach ($formStory as $paragraph): ?>
                        <div class="d-flex gap-2 align-items-start story-row">
                            <textarea name="story[]" class="form-control admin-field" rows="2"><?php echo htmlspecialchars($paragraph); ?></textarea>
                            <button type="button" class="row-remove btn btn-sm flex-shrink-0" onclick="this.closest('.story-row').remove()">Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Traits -->
                <div class="col-12 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="admin-label form-label mb-0">Performance Traits <span style="opacity:.5;">(icon uses a Bootstrap Icons class, e.g. bi-lightning-charge-fill)</span></label>
                        <button type="button" class="gf-btn" style="padding:.4rem .9rem; font-size:.7rem;" id="add-trait-row">+ Add Trait</button>
                    </div>
                    <div id="trait-rows" class="d-flex flex-column gap-2">
                        <?php foreach ($formTraits as $trait): ?>
                        <div class="row g-2 align-items-start trait-row">
                            <div class="col-md-2">
                                <input type="text" name="trait_icon[]" class="form-control admin-field" placeholder="bi-award-fill" value="<?php echo htmlspecialchars($trait['icon']); ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="trait_title[]" class="form-control admin-field" placeholder="Trait title" value="<?php echo htmlspecialchars($trait['title']); ?>">
                            </div>
                            <div class="col-md-6">
                                <textarea name="trait_desc[]" class="form-control admin-field" rows="1" placeholder="Trait description"><?php echo htmlspecialchars($trait['desc']); ?></textarea>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="row-remove btn btn-sm w-100" onclick="this.closest('.trait-row').remove()">✕</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12 mt-4 d-flex gap-2">
                    <button type="submit" class="gf-btn"><?php echo $editing ? 'Save Changes' : 'Add Bloodline'; ?> <i class="bi bi-check-lg"></i></button>
                    <?php if ($editing): ?>
                        <a href="bloodlines.php" class="gf-btn" style="background:transparent; border:1px solid rgba(255,255,255,.3);">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- List -->
        <h3 class="gf-heading h5 text-white mb-3">All Bloodlines (<?php echo count($bloodlines); ?>)</h3>
        <?php if (empty($bloodlines)): ?>
            <p class="text-light" style="opacity:.5;">No bloodlines yet — add one above.</p>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($bloodlines as $bl): ?>
            <div class="col-md-6 col-lg-4">
                <div class="gf-panel" style="padding:1.25rem;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-white" style="font-weight:600;"><?php echo htmlspecialchars($bl['name']); ?></div>
                            <div style="font-size:.78rem; color:var(--gf-red);"><?php echo htmlspecialchars($bl['generation']); ?></div>
                        </div>
                        <?php if (!empty($bl['featured'])): ?>
                            <span style="font-size:.68rem; padding:.2rem .55rem; border-radius:.25rem; background:rgba(255,209,4,.12); color:var(--gf-gold); border:1px solid rgba(255,209,4,.4); white-space:nowrap;">★ Featured</span>
                        <?php endif; ?>
                    </div>
                    <p style="font-size:.85rem; opacity:.65; color:#fff;" class="mb-3"><?php echo htmlspecialchars($bl['summary']); ?></p>
                    <div class="d-flex gap-2">
                        <a href="?edit=<?php echo $bl['id']; ?>" class="gf-btn" style="padding:.4rem .9rem; font-size:.72rem;">Edit</a>
                        <form method="post" onsubmit="return confirm('Delete this bloodline? This cannot be undone.');">
                            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $bl['id']; ?>">
                            <button type="submit" class="row-remove btn btn-sm" style="padding:.4rem .9rem;">Delete</button>
                        </form>
                        <a href="../bloodline-detail.php?slug=<?php echo urlencode($bl['slug']); ?>" target="_blank" class="ms-auto" style="font-size:.72rem; color:rgba(255,255,255,.5); align-self:center;">View live <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
        document.getElementById('add-story-row').addEventListener('click', function () {
            var container = document.getElementById('story-rows');
            var row = document.createElement('div');
            row.className = 'd-flex gap-2 align-items-start story-row';
            row.innerHTML = '<textarea name="story[]" class="form-control admin-field" rows="2"></textarea>' +
                '<button type="button" class="row-remove btn btn-sm flex-shrink-0" onclick="this.closest(\'.story-row\').remove()">Remove</button>';
            container.appendChild(row);
        });

        document.getElementById('add-trait-row').addEventListener('click', function () {
            var container = document.getElementById('trait-rows');
            var row = document.createElement('div');
            row.className = 'row g-2 align-items-start trait-row';
            row.innerHTML =
                '<div class="col-md-2"><input type="text" name="trait_icon[]" class="form-control admin-field" placeholder="bi-award-fill"></div>' +
                '<div class="col-md-3"><input type="text" name="trait_title[]" class="form-control admin-field" placeholder="Trait title"></div>' +
                '<div class="col-md-6"><textarea name="trait_desc[]" class="form-control admin-field" rows="1" placeholder="Trait description"></textarea></div>' +
                '<div class="col-md-1"><button type="button" class="row-remove btn btn-sm w-100" onclick="this.closest(\'.trait-row\').remove()">✕</button></div>';
            container.appendChild(row);
        });
    </script>
</body>
</html>

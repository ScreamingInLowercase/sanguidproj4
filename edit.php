<?php
declare(strict_types=1);

require_once 'config.php';

$errors = [];
$record = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawId = isset($_POST['id']) ? trim((string)$_POST['id']) : '';
    if ($rawId !== '' && ctype_digit($rawId) && (int)$rawId > 0) {
        $id = (int)$rawId;
        $checkStmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
        $checkStmt->execute([':id' => $id]);
        $existing = $checkStmt->fetch();

        if ($existing) {
            $record = ['id' => $id];
            $record['service_name'] = isset($_POST['service_name']) ? trim((string)$_POST['service_name']) : '';
    $record['category'] = isset($_POST['category']) ? trim((string)$_POST['category']) : '';
    $record['fee'] = isset($_POST['fee']) ? trim((string)$_POST['fee']) : '';
    $record['available_slots'] = isset($_POST['available_slots']) ? trim((string)$_POST['available_slots']) : '';

    if ($record['service_name'] === '') {
        $errors[] = 'Service Name is required.';
    } elseif (mb_strlen($record['service_name']) > 100) {
        $errors[] = 'Service Name must be 100 characters or fewer.';
    }
    if ($record['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (mb_strlen($record['category']) > 50) {
        $errors[] = 'Category must be 50 characters or fewer.';
    }
    if ($record['fee'] === '') {
        $errors[] = 'Fee (PHP) is required.';
    } elseif (!preg_match('/^(0|[1-9][0-9]*)(\.[0-9]{1,2})?$/', $record['fee'])) {
        $errors[] = 'Fee (PHP) must be 0 or greater with at most 2 decimal places.';
    }
    if ($record['available_slots'] === '') {
        $errors[] = 'Available Slots is required.';
    } elseif (!preg_match('/^(0|[1-9][0-9]*)$/', $record['available_slots'])) {
        $errors[] = 'Available Slots must be a whole number of 0 or greater.';
    }

            if (empty($errors)) {
                $updateStmt = $pdo->prepare('UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id = :id');
                $updateStmt->execute([
            ':service_name' => $record['service_name'],
            ':category' => $record['category'],
            ':fee' => number_format((float)$record['fee'], 2, '.', ''),
            ':available_slots' => (int)$record['available_slots'],
                    ':id' => $id,
                ]);
                header('Location: index.php');
                exit;
            }
        }
    }
} else {
    $rawId = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
    if ($rawId !== '' && ctype_digit($rawId) && (int)$rawId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->execute([':id' => (int)$rawId]);
        $found = $stmt->fetch();
        if ($found) {
            $record = $found;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Service Information System</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

:root {
    --skyDeep: #0f1f42;
    --skyCobalt: #1f4488;
    --butterBg: #fff9e6;
    --canvasPaper: #fffdf5;
    --sunGold: #eab308;
    --sunOchre: #b45309;
    --inkDark: #261c12;
    --inkMuted: #5c4b37;
    --borderSoft: #e6d5a3;
    --dangerInk: #991b1b;
    --dangerBg: #fef2f2;
    --dangerBorder: #fca5a5;
}

* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    background:
        radial-gradient(circle at 12% 8%, rgba(234, 179, 8, 0.16), transparent 34%),
        radial-gradient(circle at 88% 12%, rgba(31, 68, 136, 0.10), transparent 36%),
        var(--butterBg);
    color: var(--inkDark);
    line-height: 1.55;
    min-height: 100vh;
}

/* Starry Night Top Header Band */
.atelierHeader {
    background: linear-gradient(125deg, #0b1730 0%, #173468 58%, #244f99 100%);
    color: #fff8dc;
    padding: 24px 20px 28px;
    border-bottom: 4px solid var(--sunGold);
}

.headerInner, .pageShell {
    max-width: 1040px;
    margin: 0 auto;
}

.headerRow {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.brandTitle {
    margin: 0;
    font-family: 'Dancing Script', cursive;
    font-size: clamp(2rem, 4vw, 2.7rem);
    font-weight: 700;
    color: #fde047;
    line-height: 1.1;
}

.brandSub {
    margin: 4px 0 0;
    font-size: 0.92rem;
    color: #dbeafe;
}

.navActionGroup {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.pageShell {
    padding: 28px 20px 48px;
}

/* Canvas Card Panel */
.canvasCard {
    background: var(--canvasPaper);
    border: 1.5px solid var(--borderSoft);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 28px rgba(38, 28, 18, 0.08);
}

.sectionHeading {
    margin: 0 0 16px;
    font-size: 1.35rem;
    color: var(--skyDeep);
    border-bottom: 2px dashed var(--borderSoft);
    padding-bottom: 10px;
}

/* Buttons & Links */
.btnPrimary, .btnSecondary, .btnDanger, .btnGhostLight {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 18px;
    border-radius: 999px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    border: 1.5px solid transparent;
    cursor: pointer;
    transition: transform 150ms ease, background-color 150ms ease, border-color 150ms ease;
}

.btnPrimary {
    background: var(--skyDeep);
    color: #fff8dc;
}
.btnPrimary:hover { background: var(--skyCobalt); transform: translateY(-1px); }

.btnSecondary {
    background: #fef3c7;
    color: var(--inkDark);
    border-color: #d9a520;
}
.btnSecondary:hover { background: #fde68a; transform: translateY(-1px); }

.btnDanger {
    background: #b91c1c;
    color: #ffffff;
}
.btnDanger:hover { background: #991b1b; transform: translateY(-1px); }

.btnGhostLight {
    background: rgba(255, 248, 220, 0.12);
    color: #fff8dc;
    border-color: rgba(253, 224, 71, 0.45);
}
.btnGhostLight:hover { background: rgba(253, 224, 71, 0.22); }

a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
    outline: 3px solid var(--sunOchre);
    outline-offset: 2px;
}

/* Data Table */
.tableWrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--borderSoft);
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

th, td {
    padding: 12px 14px;
    text-align: left;
    border-bottom: 1px solid #f2e8c9;
    font-size: 0.92rem;
}

th {
    background: #fef6d8;
    color: var(--skyDeep);
    font-weight: 700;
    white-space: nowrap;
}

tr:hover td {
    background: #fffdf2;
}

.rowActions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    white-space: nowrap;
}

.actionLink {
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    padding: 4px 10px;
    border-radius: 999px;
}
.actionView { background: #e0ecff; color: #163770; }
.actionEdit { background: #fef3c7; color: #854d0e; }
.actionDelete { background: #fee2e2; color: #991b1b; }
.actionLink:hover { filter: brightness(0.95); }

/* Form Styling */
.formGrid {
    display: grid;
    gap: 16px;
    max-width: 640px;
}

.fieldGroup {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.fieldGroup label {
    font-weight: 600;
    font-size: 0.92rem;
    color: var(--skyDeep);
}

.fieldGroup input, .fieldGroup select {
    width: 100%;
    padding: 11px 14px;
    border-radius: 10px;
    border: 1.5px solid #d7c38a;
    background: #ffffff;
    color: var(--inkDark);
    font: inherit;
}

.errorBox {
    background: var(--dangerBg);
    border: 1.5px solid var(--dangerBorder);
    color: var(--dangerInk);
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 18px;
}
.errorBox ul { margin: 6px 0 0; padding-left: 20px; }

.detailList {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 14px;
    margin: 0 0 22px;
}

.detailItem {
    background: #fffbeb;
    border: 1px solid var(--borderSoft);
    border-radius: 12px;
    padding: 14px;
}

.detailItem dt {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--inkMuted);
    margin-bottom: 4px;
}

.detailItem dd {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--inkDark);
}

.emptyNotice {
    padding: 28px;
    text-align: center;
    background: #fffbeb;
    border: 1.5px dashed #d9a520;
    border-radius: 12px;
    color: var(--inkMuted);
    font-weight: 600;
}

.confirmBox {
    background: #fff7ed;
    border: 1.5px solid #f59e0b;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 20px;
}

.buttonRow {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 8px;
}

@media (prefers-reduced-motion: reduce) {
    .btnPrimary, .btnSecondary, .btnDanger, .btnGhostLight { transition: none; }
}
    </style>
</head>
<body>
    <header class="atelierHeader">
        <div class="headerInner headerRow">
            <div>
                <h1 class="brandTitle">Service Information System</h1>
                <p class="brandSub">Service Offerings, Pricing & Slot Availability (Norhaya Sanguid)</p>
            </div>
            <nav class="navActionGroup" aria-label="System navigation">
                <a class="btnGhostLight" href="index.php">Back to List</a>
                <a class="btnGhostLight" href="../../mini-projects.php">Back to Showcase</a>
            </nav>
        </div>
    </header>
    <main class="pageShell">
        <section class="canvasCard">
            <h2 class="sectionHeading">Edit Record</h2>
            <?php if ($record === null): ?>
                <div class="emptyNotice">Record not found.</div>
                <div class="buttonRow" style="margin-top: 16px;">
                    <a class="btnPrimary" href="index.php">Back to List</a>
                </div>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="errorBox" role="alert">
                        <strong>Please fix the following issues:</strong>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="edit.php" class="formGrid" novalidate>
                    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
                <div class="fieldGroup">
                    <label for="service_name">Service Name</label>
                    <input type="text" id="service_name" name="service_name" maxlength="100" required value="<?php echo htmlspecialchars((string)$record['service_name'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="fieldGroup">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" maxlength="50" required value="<?php echo htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="fieldGroup">
                    <label for="fee">Fee (PHP)</label>
                    <input type="number" id="fee" name="fee" min="0" step="0.01" required value="<?php echo htmlspecialchars((string)$record['fee'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="fieldGroup">
                    <label for="available_slots">Available Slots</label>
                    <input type="number" id="available_slots" name="available_slots" min="0" step="1" required value="<?php echo htmlspecialchars((string)$record['available_slots'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                    <div class="buttonRow">
                        <button type="submit" class="btnPrimary">Update Record</button>
                        <a class="btnSecondary" href="index.php">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
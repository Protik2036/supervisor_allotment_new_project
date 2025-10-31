<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    die("Access denied.");
}
include 'db.php';

$TEACHER_LIMIT = 2; // max groups per teacher (Pending+Accepted load)

$alloc_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action   = isset($_GET['action']) ? $_GET['action'] : '';

if (!$alloc_id || !in_array($action, ['accept','reject'], true)) {
    die("Invalid request. <a href='dashboard_teacher.php'>Back</a>");
}

/* Fetch current allocation row */
$alloc_sql = "SELECT group_id, teacher_id, status FROM allocations WHERE id=$alloc_id AND teacher_id={$_SESSION['id']} LIMIT 1";
$alloc_res = mysqli_query($conn, $alloc_sql);
if (!$alloc_res || mysqli_num_rows($alloc_res) !== 1) {
    die("Allocation not found or not yours. <a href='dashboard_teacher.php'>Back</a>");
}
$alloc = mysqli_fetch_assoc($alloc_res);
$group_id    = (int)$alloc['group_id'];
$current_tid = (int)$alloc['teacher_id'];

if ($action === 'accept') {
    mysqli_query($conn, "UPDATE allocations SET status='Accepted' WHERE id=$alloc_id");
    header("Location: dashboard_teacher.php?msg=accepted");
    exit;
}

/* ---------- Reject flow with auto-reassign ---------- */

//
// Build teacher load (Pending + Accepted)
//
$load = [];
$load_res = mysqli_query($conn,"
    SELECT teacher_id, COUNT(*) AS c
    FROM allocations
    WHERE status IN ('Pending','Accepted')
    GROUP BY teacher_id
");
while ($r = mysqli_fetch_assoc($load_res)) {
    $load[(int)$r['teacher_id']] = (int)$r['c'];
}

//
// Ensure all teachers exist in load map
//
$teacher_res = mysqli_query($conn,"
    SELECT id, designation
    FROM teachers
    ORDER BY FIELD(designation,'Professor','Associate Professor','Assistant Professor','Lecturer')
");
$teacher_rank = [];
while ($t = mysqli_fetch_assoc($teacher_res)) {
    $tid = (int)$t['id'];
    if (!isset($load[$tid])) $load[$tid] = 0;
    $teacher_rank[] = $tid; // will use fallback ranking
}

//
// Get this group's preference list (DB teacher IDs)
//
$prefs_res = mysqli_query($conn,"
    SELECT teacher_id FROM preferences
    WHERE group_id=$group_id
    ORDER BY preference_order ASC
");

$new_tid = null;
if ($prefs_res && mysqli_num_rows($prefs_res) > 0) {
    while ($p = mysqli_fetch_assoc($prefs_res)) {
        $pref_tid = (int)$p['teacher_id'];
        if ($pref_tid === $current_tid) continue; // skip rejected teacher
        if ($load[$pref_tid] < $TEACHER_LIMIT) {
            $new_tid = $pref_tid;
            break;
        }
    }
}

//
// Fallback: pick next best teacher by designation order
//
if ($new_tid === null) {
    foreach ($teacher_rank as $tid) {
        if ($tid === $current_tid) continue; // skip rejecting teacher
        if ($load[$tid] < $TEACHER_LIMIT) {
            $new_tid = $tid;
            break;
        }
    }
}

if ($new_tid !== null) {
    // Reassign same row to new teacher, reset status Pending
    $upd = "UPDATE allocations SET teacher_id=$new_tid, status='Pending' WHERE id=$alloc_id";
    if (mysqli_query($conn, $upd)) {
        header("Location: dashboard_teacher.php?msg=reassigned");
        exit;
    } else {
        echo "DB error reassigning: " . mysqli_error($conn);
        exit;
    }
} else {
    // No one available → mark as Rejected (final)
    mysqli_query($conn, "UPDATE allocations SET status='Rejected' WHERE id=$alloc_id");
    header("Location: dashboard_teacher.php?msg=finalreject");
    exit;
}
?>

<?php
include "../../../Controller/executive/membersController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Member Management</title>
    <link rel="stylesheet" href="../../Design/executive/members.css">
</head>
<body>

    <div class="navbar">
        <div class="nav-brand">
            <span class="logo">ClubKit</span>
            <span class="badge">Executive Portal</span>
        </div>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="members.php" class="nav-item active">Members</a>
            <a href="announcements.php" class="nav-item">Announcements</a>
            <a href="budget_request.php" class="nav-item">Budget Request</a>
        </div>
        <div class="nav-user">
            <a href="../../../Controller/executive/logoutController.php" class="nav-logout">Sign Out</a>
        </div>
    </div>

    <div class="members-container">

        <!-- Pending Executive Approvals -->
        <div class="box">
            <div class="section-header">
                <div>
                    <h2>Pending Executive Approvals</h2>
                    <p class="section-desc">Approve newly registered executives</p>
                </div>
                <span class="badge-count"><?= count($pendingExecs) ?> Pending</span>
            </div>

            <?php if ($ExecMsg !== ""): ?>
                <p style="text-align: center; font-weight: bold; margin-bottom: 12px; color: green;">
                    <?= htmlspecialchars($ExecMsg) ?>
                </p>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="data-table">
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Club</th>
                        <th>Action</th>
                    </tr>
                    <?php if (empty($pendingExecs)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No pending executive requests.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pendingExecs as $exec): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($exec["name"]) ?></strong></td>
                                <td><?= htmlspecialchars($exec["identifier"]) ?></td>
                                <td><?= htmlspecialchars($exec["email"]) ?></td>
                                <td><?= htmlspecialchars($exec["club_name"]) ?></td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="approve_exec">
                                        <input type="hidden" name="account_id" value="<?= (int) $exec["id"] ?>">
                                        <button type="submit" class="btn-action btn-approve">Approve</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Active Club Members -->
        <div class="box" style="margin-top: 25px;">
            <div class="section-header">
                <div>
                    <h2>Active Club Members</h2>
                    <p class="section-desc">Search members and update their club positions</p>
                </div>
                <div class="filter-box">
                    <input type="text" id="search_box" placeholder="Search name or ID..." onkeyup="search_member()">
                </div>
            </div>

            <?php if ($RoleMsg !== ""): ?>
                <p style="text-align: center; font-weight: bold; margin-bottom: 12px; color: green;">
                    <?= htmlspecialchars($RoleMsg) ?>
                </p>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="data-table" id="member_table">
                    <tr>
                        <th>Member ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Current Role</th>
                        <th>Change Role</th>
                    </tr>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No active members found for your club.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($members as $m): ?>
                            <tr>
                                <td><?= htmlspecialchars($m["club_member_id"]) ?></td>
                                <td><?= htmlspecialchars($m["student_id"]) ?></td>
                                <td><?= htmlspecialchars($m["full_name"]) ?></td>
                                <td><?= htmlspecialchars($m["department"]) ?></td>
                                <td>
                                    <span class="role-pill <?= getRolePillClass($m["current_role"]) ?>">
                                        <?= htmlspecialchars($m["current_role"]) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="change_role">
                                        <input type="hidden" name="membership_id" value="<?= (int) $m["membership_id"] ?>">
                                        <select name="new_role" class="role-select" onchange="this.form.submit();">
                                            <?php foreach ($ValidRoles as $roleOption): ?>
                                                <option value="<?= htmlspecialchars($roleOption) ?>" <?= $m["current_role"] === $roleOption ? "selected" : "" ?>>
                                                    <?= htmlspecialchars($roleOption) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>
        </div>

    </div>

    <script src="../../js/pages/executive/members.js"></script>
</body>
</html>
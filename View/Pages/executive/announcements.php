<?php
include "../../../Controller/executive/announcementsController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Announcements</title>
    <link rel="stylesheet" href="../../Design/executive/announcements.css">
</head>
<body>

    <div class="navbar">
        <div class="nav-brand">
            <span class="logo">ClubKit</span>
            <span class="badge">Executive Portal</span>
        </div>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="members.php" class="nav-item">Members</a>
            <a href="announcements.php" class="nav-item active">Announcements</a>
            <a href="budget_request.php" class="nav-item">Budget Request</a>
        </div>
        <div class="nav-user">
            <a href="../../../Controller/executive/logoutController.php" class="nav-logout">Sign Out</a>
        </div>
    </div>

    <div class="announcements-container">

        <div class="box">
            <div class="section-header">
                <h2>Send New Announcement</h2>
            </div>

            <?php if ($Message !== ""): ?>
                <p style="text-align: center; font-weight: bold; margin-bottom: 12px; color: <?= $MessageType === 'success' ? 'green' : 'red' ?>;">
                    <?= htmlspecialchars($Message) ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return handleSendNotice()">
                <fieldset class="form-fieldset">
                    <legend>Compose Message</legend>

                    <div class="form-group">
                        <label for="noticeAudience">Forward To:</label>
                        <select id="noticeAudience" name="noticeAudience">
                            <option value="">-- Select Recipient Tier --</option>
                            <option value="All Members">All Members</option>
                            <option value="Volunteers Only">Volunteers Only</option>
                            <option value="Senior Members (President, VP, GS)">Senior Members (President, VP, GS)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="noticeTitle">Notice Title / Subject:</label>
                        <input type="text" id="noticeTitle" name="noticeTitle" maxlength="150" placeholder="e.g. Schedule for Lab 3201 Workshop Setup">
                    </div>

                    <div class="form-group">
                        <label for="noticeBody">Message:</label>
                        <textarea id="noticeBody" name="noticeBody" rows="5" placeholder="Write your notice message here..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Send Announcement</button>
                        <button type="reset" class="btn-secondary">Clear</button>
                    </div>
                </fieldset>
            </form>
        </div>

        <div class="box history-box" style="margin-top: 25px;">
            <div class="section-header">
                <h2>Previously Sent Notices</h2>
            </div>

            <div id="noticeHistoryList" class="history-list">
                <?php if (empty($announcements)): ?>
                    <p style="text-align: center;">No announcements sent yet.</p>
                <?php else: ?>
                    <?php foreach ($announcements as $notice): ?>
                        <div class="history-card">
                            <div class="card-top">
                                <span class="audience-tag">To: <?= htmlspecialchars($notice["audience"]) ?></span>
                                <span class="send-date">
                                    <?= htmlspecialchars(date("M d, Y - h:i A", strtotime($notice["created_at"]))) ?>
                                    <?php if (!empty($notice["fullName"])): ?>
                                        &middot; By <?= htmlspecialchars($notice["fullName"]) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <h3><?= htmlspecialchars($notice["title"]) ?></h3>
                            <p><?= nl2br(htmlspecialchars($notice["body"])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="../../js/pages/executive/announcements.js"></script>
</body>
</html>
<!-- views/wall.php -->

<h1 class="formLabel">Üzenőfal</h1>

<?php if (isset($feedback)): ?>
    <p class="msg"><?php echo htmlspecialchars($feedback); ?></p>
<?php endif; ?>

<?php if (isset($_SESSION['user_id'])): ?>
    <form class="form" method="POST" action="index.php?page=postMessage">
        <textarea name="message" required placeholder="Írj egy üzenetet..."></textarea>
        <button type="submit">Küldés</button>
    </form>
<?php else: ?>
    <p class="msg">Jelentkezz be, hogy üzenetet írhass!</p>
<?php endif; ?>

<h1 class="formLabel">Üzenetek:</h1>
<?php if (!empty($messages)): ?>
    <div class="msgLayout">
        <?php foreach ($messages as $msg): ?>
            <div class="msgContainer">
                <div class="info">
                    <img src="icons/user.png" alt="Cím" width="16" height="16">
                    <p><?php echo htmlspecialchars($msg['username']); ?></p>
                </div>
                <div class="info">
                    <img src="icons/date.png" alt="Cím" width="16" height="16">
                    <p><?php echo $msg['created_at']; ?></p>
                </div>
                <div class="info">
                    <p><?php echo $msg['message']; ?></p>
                </div>


            </div>

        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="msg">Még nincsenek üzenetek.</p>
<?php endif; ?>
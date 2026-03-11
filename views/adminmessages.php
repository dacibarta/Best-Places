<h1 class="formLabel">Adminnnak üzenetek:</h1>
<?php if (isset($messages) && count($messages) > 0): ?>
    <div class="msgLayout">
        <?php foreach ($messages as $message): ?>
            <div class="msgContainer">
                <div class="info">
                    <img src="icons/mail.png" alt="Cím" width="16" height="16">
                    <p><?php echo htmlspecialchars($message['email']); ?></p>
                </div>
                <div class="info">
                    <img src="icons/phone.png" alt="Cím" width="16" height="16">
                    <p><?php echo htmlspecialchars($message['phone'] ?? 'N/A'); ?></p>
                </div>
                <div class="info">
                    <img src="icons/date.png" alt="Cím" width="16" height="16">
                    <p><?php echo htmlspecialchars($message['created_at']); ?></p>
                </div>
                <div class="info">
                    <p><?php echo htmlspecialchars($message['message']); ?></p>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="msg">Nincs elérhető üzenet.</p>
<?php endif; ?>
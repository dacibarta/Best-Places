<h1 class="formLabel">Feltöltés</h1>

<?php if (isset($feedback)): ?>
    <p class="msg"><?php echo htmlspecialchars($feedback); ?></p>
<?php endif; ?>

<?php if (isset($_SESSION['user_id'])): ?>
    <form class="form" method="POST" action="index.php?page=upload" enctype="multipart/form-data">
        <input type="text" name="name" required placeholder="Hely neve">
        <textarea name="address" required placeholder="Hely címe"></textarea>
        <label for="image" class="upload">Fájl kiválasztása</label>
        <input type="file" name="image" id="image" required>
        <button type="submit">Feltöltés</button>
    </form>
<?php else: ?>
    <p>Jelentkezz be, hogy helyet tölthess fel!</p>
<?php endif; ?>
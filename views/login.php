<div>
    <h1 class="formLabel">Bejelentkezés</h1>
    <?php if (isset($error)): ?>
        <p class="msg"><?php echo $error; ?></p>
    <?php endif; ?>
    <form class="form" action="index.php?page=login" method="POST">
        <div>
            <label for="username">Felhasználónév:</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div>
            <label for="password">Jelszó:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit">Bejelentkezés</button>


    </form>
</div>
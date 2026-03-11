<!-- views/register.php -->
<h1 class="formLabel">Regisztráció</h1>

<?php if (!empty($message)) {
    echo "<p class='msg'>$message</p>";
} ?>

<form class="form" method="POST" action="">
    <div><label for="username">Felhasználónév:</label>
        <input type="text" name="username" id="username" required>
    </div>
    <div><label for="password">Jelszó:</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div>
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required>
    </div>
    <button type="submit" value="Regisztrálok">Regisztrálok</button>
</form>
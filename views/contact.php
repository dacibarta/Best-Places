<!-- views/contact.php -->

<h1 class="formLabel">Kapcsolatfelvétel</h1>

<?php if (isset($feedback)): ?>
    <p><?php echo htmlspecialchars($feedback); ?></p>
<?php endif; ?>

<form class="form" method="POST" action="index.php?page=contact">
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
    </div>
    <div> <label for="phone">Telefon:</label>
        <input type="text" name="phone" id="phone">
    </div>
    <div> <label for="message">Üzenet:</label>
        <textarea name="message" id="message" required></textarea>
    </div>





    <button type="submit">Küldés</button>
</form>
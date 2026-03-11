<!-- views/places.php -->



<h1 class="formLabel">Feltöltött helyek</h1>
<?php if (!empty($places)): ?>
    <div class="container">
        <?php foreach ($places as $place): ?>
            <div class="placeContainer">
                <div class="place">
                    <div class="img"><img src="uploads/<?php echo htmlspecialchars($place['image']); ?>" alt="<?php echo htmlspecialchars($place['name']); ?>"></div>

                    <p class="name"><?php echo htmlspecialchars($place['name']); ?> </p>
                    <div class="info">
                        <img src="icons/location.png" alt="Cím" width="16" height="16">
                        <p><?php echo htmlspecialchars($place['address']); ?></p>
                    </div>
                    <div class="info">
                        <img src="icons/user.png" alt="Cím" width="16" height="16">
                        <p><?php echo htmlspecialchars($place['username']); ?></p>
                    </div>
                    <div class="info">
                        <img src="icons/date.png" alt="Cím" width="16" height="16">
                        <p><?php echo $place['created_at']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Még nincsenek helyek feltöltve.</p>
<?php endif; ?>

<div>
    <h1>Könyvek listája</h1>
    <ul>
        <?php foreach ($books as $book): ?>
            <li>
                <strong><?php echo $book['title']; ?></strong> -
                <?php echo $book['author']; ?>
                (<?php echo $book['price']; ?> Ft)
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php
/**
 * Left-hand photo panel for the login, register and forgot-password pages.
 * Hidden on small screens (see auth.css).
 *
 * Set $authVisual before including this file:
 *   'photo'      => 'register' | 'login'   (chooses the background photo in auth.css)
 *   'title'      => big heading text
 *   'text'       => (optional) paragraph under the heading
 *   'benefits'   => (optional) list of ['icon' => ..., 'text' => ...]
 *   'showRating' => (optional) true to show the star rating badge
 */
$authVisual += ['text' => '', 'benefits' => [], 'showRating' => false];
?>
<aside class="auth__visual auth__visual--<?= e($authVisual['photo']) ?>" aria-label="About Book Easy">
    <a class="logo logo--on-dark" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
        <span class="logo__mark"><?= icon('logo') ?></span>
        <span>Book<span class="logo__accent">Easy</span></span>
    </a>

    <div>
        <p class="auth__visual-title"><?= e($authVisual['title']) ?></p>

        <?php if ($authVisual['text'] !== ''): ?>
            <p class="auth__visual-text"><?= e($authVisual['text']) ?></p>
        <?php endif; ?>

        <?php if ($authVisual['benefits']): ?>
            <ul class="auth__benefits">
                <?php foreach ($authVisual['benefits'] as $benefit): ?>
                    <li><span class="icon-box"><?= icon($benefit['icon']) ?></span><?= e($benefit['text']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($authVisual['showRating']): ?>
            <p class="auth__rating">
                <span class="auth__stars" aria-hidden="true"><?= str_repeat(icon('star'), 5) ?></span>
                Rated 4.9/5 by 2,000+ travellers
            </p>
        <?php endif; ?>
    </div>
</aside>

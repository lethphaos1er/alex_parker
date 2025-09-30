<div class="col-md-12 blog-post row">
    <div class="post-title">
        <h1><?php echo $posts['title']; ?></h1>
    </div>
    <div class="post-info">
        <span><?php echo $posts['created_at']; ?></span> | <span>Life style</span>
    </div>
    <p><?php echo $posts['text']; ?></p>
    <?php if (!empty($posts['image'])): ?>
        <img src="../public/images/uploads/<?php echo $posts['image']; ?>" alt="<?php echo $posts['title']; ?>" />
    <?php endif; ?>
    <?php if (!empty($posts['quote'])): ?>
        <blockquote><?php echo $posts['quote']; ?></blockquote>
    <?php endif; ?>
    <a href="?" class="button button-style button-anim fa fa-long-arrow-left">
        <span>Back to Home</span>
    </a>
</div>

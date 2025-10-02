<?php
// S'assure qu'on a bien un tableau $post pour éviter d'autres notices
$post = isset($post) && is_array($post) ? $post : [];
?>

<div class="col-md-12 blog-post">

  <div class="post-title">
    <h1><?php echo $post['title'] ?? ''; ?></h1>
  </div>

  <div class="post-info">
    <span><?php echo !empty($post['created_at']) ? date('d/m/Y', strtotime($post['created_at'])) : ''; ?></span> |
    <span>Life style</span>
  </div>

  <?php if (!empty($post['image'])): ?>
    <div class="post-image">
      <img src="images/uploads/<?php echo $post['image']; ?>" alt="">
    </div>
  <?php endif; ?>

  <p><?php echo $post['text'] ?? ''; ?></p>

  <?php if (!empty($post['quote'])): ?>
    <blockquote><?php echo $post['quote']; ?></blockquote>
  <?php endif; ?>

  <div class="post-actions" style="margin-top:20px;">
    <a class="button button-style button-anim fa fa-long-arrow-right"
       href="index.php?posts=edit&id=<?php echo $post['id'] ?? 0; ?>">
      <span>Edit</span>
    </a>

    <a class="button button-style button-anim fa fa-long-arrow-right"
       href="index.php?posts=delete&id=<?php echo $post['id'] ?? 0; ?>"
       onclick="return confirm('Delete this post?');">
      <span>Delete</span>
    </a>
  </div>

</div>

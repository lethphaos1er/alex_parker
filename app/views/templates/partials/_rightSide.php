<div class="col-md-9">
            <div class="col-md-12 page-body">
              <div class="row">
                <div class="col-md-12 content-page">
                  <!-- ADD A POST -->
                  <a href="index.php?posts=add" type="button" class="btn btn-primary">
                    Add a Post
                  </a>

                  <!-- ADD A POST END -->

                  <!-- Blog Post Start -->
                  <?php echo $content; ?>
                  <!-- Blog Post End -->

          <!-- right sidebar end -->
          <?php include '_pagesCounter.php';?>

            <!-- Footer Start -->
            <?php include '_footer.php';?>

<?php
declare(strict_types=1);
/** @var string $content HTML principale */
/** @var string $pageTitle */
/** @var string|null $activeNav */
/** @var string|null $metaDescription */

require __DIR__ . '/head.php';
require __DIR__ . '/header.php';

$cedimMasthead = cedim_masthead_from_context(
    $mastheadTitle ?? null,
    $mastheadImage ?? null,
    $mastheadDescription ?? null,
    $activeNav ?? null,
    $pageTitle ?? null,
    $mastheadArticleType ?? null,
    $mastheadArticleSlug ?? null,
);
echo cedim_render_masthead_block($cedimMasthead);
?>
<main class="page-main">
  <div class="container page-inner-wrap">
    <div class="row">
      <div class="col-md-9 page-inner-main">
        <div class="cedim-article blog">
          <?php echo $content; ?>
        </div>
      </div>
      <aside class="col-md-3 page-inner-sidebar">
        <?php require __DIR__ . '/sidebar-chiamaci.php'; ?>
        <?php require __DIR__ . '/sidebar-articles.php'; ?>
      </aside>
    </div>
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>

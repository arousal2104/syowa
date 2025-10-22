<!-- サイドメニュー -->
<aside class="side-nav">

  <!-- <div class="search">
    <form action="<?php echo home_url('/'); ?>" class="search__form">
      <input name="s" class="search__input" type="search" placeholder="キーワードから探す">
      <input type="hidden" name="post_type" value="column">
      <button accesskey="f" class="search__btn" type="submit"><img src="<?php echo assets_path() ?>img/common/icon-search.svg"></button>
    </form>
  </div> -->

  <?php
  $args = array(
    'taxonomy' => 'news_category',
  );
  $categories = get_categories($args);
  if (!empty($categories)) :
  ?>

    <div class="catSearch">
      <h3 class="ttl-tertiary">カテゴリで探す</h3>
      <ul class="catSearch__list">
        <?php foreach ((array)$categories as $category) : ?>
          <li><a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php endif; ?>

  <div class="sticky">
    <a href="<?php echo esc_url(home_url('/')); ?>contact/" class="bnr-contact"><img src="<?php echo assets_path() ?>img/common/bnr-contact.png" alt="お問い合わせ" loading="lazy" decoding="async" width="300" height="107"></a>
    <a href="<?php echo esc_url(home_url('/')); ?>catalog/zeus-inbest/" class="bnr-catalog"><img src="<?php echo assets_path() ?>img/common/bnr-catalog.png" alt="サービス資料" loading="lazy" decoding="async" width="300" height="110"></a>
  </div>

</aside>
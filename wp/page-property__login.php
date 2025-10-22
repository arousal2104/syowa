<?php
if (isset($_POST['act']) and $_POST['act'] == "login") {
  // print_r($_POST);
  $err_flg = "none";
  // if (empty($_POST['email'])) {
  //   $err_flg = "done";
  // }
  // if (empty($_POST['password'])) {
  //   $err_flg = "done";
  // }
  $args = array(
    'post_type' => 'approval',
    'posts_per_page' => -1,
  );
  $my_query = new WP_Query($args);
  if ($my_query->have_posts()) {
    while ($my_query->have_posts()) : $my_query->the_post();
      $post_id = get_the_ID();
      $id = get_post_meta($post_id, "id", true);
      $password = get_post_meta($post_id, "password", true);
      // echo "<p>" . $id . "</p>";
      // echo "<p>" . $_POST['id'] . "</p>";
      // echo "<p>" . $password . "</p>";
      // echo "<p>" . $_POST['password'] . "</p>";
      if ($id == $_POST['id'] and $password == $_POST['password']) {
        $err_flg = "done";
      }
    endwhile;
  }
  if ($err_flg == "done") {
    $_SESSION['detail_view'] = "ok";
    if (!empty($_GET['v3'])) {
      $permalink_10 = get_permalink($_GET['v3']);
    } else {
      $permalink_10 = "/property/";
    }
    header("Location:" . esc_url($permalink_10));
    exit;
    // print_r($_SESSION);
    // print_r($permalink_10);
  }
}
?>
<?php get_header(); ?>

<main class="arc-property bg-G">

  <section class="hero-m core">
    <div class="containers">
      <div class="hero-m__box">
        <h1 class="ttl-primary-lower">ログイン</h1>
        <div class="hero-m__box--lead">関東県内の事業用不動産をお探しの方へ<br>ZEUS INBESTでお取り扱いの物件をご紹介いたします。</div>
      </div>
    </div>
  </section>

  <section class="login">
    <div class="containers">
      <div class="login__had">
        <p>非公開物件の詳細を見るにはログインが必要です。<br>ID/パスワードを入力してください。<br>初めてログインする方、パスワードを忘れた方は、ユーザー登録してください。</p>
      </div>
      <h1 class="login__ttl"><img src="<?php echo assets_path() ?>img/common/logo.svg" alt="ZEUS INBEST" loading="lazy" decoding="async" width="273" height="70"></h1>

      <form action="" class="form" method="post">
        <div class="form__ttl">ログイン</div>
        <div class="form__box">
          <?php if ($err_flg == "none") : ?>
            <div class="form__error">IDまたはパスワードに誤りがあります。</div>
          <?php endif;
          // echo "<p>" . $err_flg . "ppp</p>";
          // print_r($_SERVER['HTTP_REFERER']);

          ?>
          <div class="form__group">
            <label for="email">ID</label>
            <input type="text" id="id" name="id" value="<?php echo $_POST['id'] ?? ""; ?>">
          </div>
          <div class="form__group">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" value="<?php echo $_POST['password'] ?? ""; ?>">
          </div>
          <!-- <div class="form__forget"><a href="<?php echo esc_url(home_url('/')); ?>property/register/" class="txt-link">パスワードをお忘れの方</a></div> -->
          <div><button type="submit" class="submit">ログイン</button></div>
        </div>
        <input type="hidden" name="act" value="login">
      </form>

      <div class="login__had">
        <p>初めてログインする方はユーザー登録を行ってください。<br>パスワードを忘れた方も、お手数ですが再度ユーザー登録をお願いいたします。</p>
      </div>

      <a href="<?php echo esc_url(home_url('/')); ?>property/register/?v3=<?php echo $_GET['v3']; ?>" class="entry">ユーザー登録</a>
    </div>
  </section>

  <?php get_template_part('template-parts/floating-bnr'); ?>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
        <li>ログイン</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>
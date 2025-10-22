<?php get_header(); ?>

<main class="thanks">

  <section class="">
    <div class="containers">
      <h1 class="ttl-primary-lower">ユーザー登録完了</h1>
      <div class="lead">登録されたメールアドレスにID/パスワードを送付いたしました。<br>
      ご確認の上、ログイン画面にてログインしてください。<br><br>
      <small>※自動でログイン画面に切り替わります。<br>切り替わらない場合、下記ボタンをクリックしてください。</small>
      </div>
      <a href="<?php echo esc_url(home_url('/')); ?>property/login/" class="more">ログイン</a>
    </div>
  </section>

</main>

<?php get_footer(); ?>
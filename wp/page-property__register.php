<?php get_header(); ?>

<main class="arc-property bg-LP">

  <section class="hero-m core">
    <div class="containers">
      <div class="hero-m__box">
        <h1 class="ttl-primary-lower">ユーザー登録</h1>
        <div class="hero-m__box--lead">関東県内の事業用不動産をお探しの方へ<br>ZEUS INBESTでお取り扱いの物件をご紹介いたします。</div>
      </div>
    </div>
  </section>

  <section class="form">
    <div class="containers">
      <div class="form__note">
        <p>● ユーザー登録をしていただきますと、非公開物件の詳細をご覧いただけます。</p>
      </div>
      
      <div class="mkto">
        <div class="form__ttl">ユーザー登録フォーム</div>
        <script src="//showa.renoxia.com/js/forms2/js/forms2.min.js"></script>
        <form id="mktoForm_740"></form>
        <script>MktoForms2.loadForm("//showa.renoxia.com", "546-DCB-412", 740);</script>
      </div>


      <div class="register">
        <h2 class="register__ttl">登録済みの方はこちら</h2>
        <a href="<?php echo esc_url(home_url('/')); ?>property/login/" class="entry">ログイン</a>
      </div>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
        <li>ユーザー登録</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>
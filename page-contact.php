<?php
/**
 * お問い合わせページ用テンプレート
 * スラッグ「contact」の固定ページに自動適用される（page-contact.php命名規則）
 * デザインの contact.dc.html を移植
 */

get_header();
?>

  <section class="page-intro">
    <div class="eyebrow">Contact</div>
    <h1 class="section-title">ご予約・お問い合わせ</h1>
    <p class="page-intro__lead">ご予約・ご質問はお気軽にどうぞ。お問い合わせいただいてから2営業日以内にご返信いたします。</p>
  </section>

  <section class="contact-form-section">
    <div class="contact-form">
      <?php echo do_shortcode( '[contact-form-7 id="0941d0d" title="Lumiere予約フォーム"]' ); ?>
    </div>
  </section>

<?php
get_footer();

<?php
/**
 * フッターテンプレート
 * 全ページ共通のフッター部分（デザインのfooter要素を移植）
 */
?>
  </main>

  <footer class="site-footer">
    <div class="site-footer__inner">
      <div class="site-footer__logo">Lumiere</div>
      <div class="site-footer__info">
        <div>営業時間：10:00 - 19:00（月曜定休）</div>
        <div>住所：ご住所をご記入ください</div>
        <div>TEL：000-0000-0000</div>
      </div>
      <div class="site-footer__social">
        <a href="#">Instagram</a>
        <a href="#">LINE</a>
      </div>
      <div class="site-footer__copyright">&copy; <?php echo esc_html( date( 'Y' ) ); ?> Lumiere Hair Salon</div>
    </div>
  </footer>

<?php // enqueueしたJS等の出力に必須。削除しないこと ?>
<?php wp_footer(); ?>
</body>
</html>

<?php
/**
 * メニューページ用テンプレート
 * スラッグ「menu」の固定ページに自動適用される（page-menu.php命名規則）
 * デザインの menu.dc.html を移植
 */

get_header();
?>

  <section class="page-intro">
    <div class="eyebrow">Menu</div>
    <h1 class="section-title">メニュー</h1>
    <p class="page-intro__lead">お客様のなりたいイメージに合わせて、最適なメニューをご提案します。料金はすべて税込です。</p>
  </section>

  <section class="menu-table-section">
    <h2 class="menu-table-section__title">カットメニュー</h2>
    <table class="menu-table">
      <tr>
        <th>メニュー</th>
        <th>内容</th>
        <th class="menu-table__price-col">料金</th>
      </tr>
      <tr>
        <td class="menu-table__name">カット</td>
        <td class="menu-table__detail">シャンプー・ブロー込み</td>
        <td class="menu-table__price-col menu-table__price">¥5,500〜</td>
      </tr>
      <tr>
        <td class="menu-table__name">カット＋トリートメント</td>
        <td class="menu-table__detail">シャンプー・ブロー込み</td>
        <td class="menu-table__price-col menu-table__price">¥8,250〜</td>
      </tr>
    </table>
  </section>

  <section class="menu-table-section">
    <h2 class="menu-table-section__title">カラーメニュー</h2>
    <table class="menu-table">
      <tr>
        <th>メニュー</th>
        <th>内容</th>
        <th class="menu-table__price-col">料金</th>
      </tr>
      <tr>
        <td class="menu-table__name">全体カラー</td>
        <td class="menu-table__detail">リタッチ〜毛先まで</td>
        <td class="menu-table__price-col menu-table__price">¥8,800〜</td>
      </tr>
      <tr>
        <td class="menu-table__name">ハイライト</td>
        <td class="menu-table__detail">部分的な明るさをプラス</td>
        <td class="menu-table__price-col menu-table__price">¥11,000〜</td>
      </tr>
      <tr>
        <td class="menu-table__name">グレイカラー</td>
        <td class="menu-table__detail">白髪カバー対応</td>
        <td class="menu-table__price-col menu-table__price">¥9,900〜</td>
      </tr>
    </table>
  </section>

  <section class="menu-table-section">
    <h2 class="menu-table-section__title">パーマ・トリートメント</h2>
    <table class="menu-table">
      <tr>
        <th>メニュー</th>
        <th>内容</th>
        <th class="menu-table__price-col">料金</th>
      </tr>
      <tr>
        <td class="menu-table__name">パーマ</td>
        <td class="menu-table__detail">全体パーマ（シャンプー込み）</td>
        <td class="menu-table__price-col menu-table__price">¥11,000〜</td>
      </tr>
      <tr>
        <td class="menu-table__name">縮毛矯正</td>
        <td class="menu-table__detail">くせ毛・広がりを抑える</td>
        <td class="menu-table__price-col menu-table__price">¥16,500〜</td>
      </tr>
      <tr>
        <td class="menu-table__name">トリートメント</td>
        <td class="menu-table__detail">ダメージ補修・ツヤだし</td>
        <td class="menu-table__price-col menu-table__price">¥3,300〜</td>
      </tr>
    </table>
    <p class="menu-table-section__note">注記：料金はスタイリストのランクや髪の長さにより異なります。詳細はお問い合わせください。</p>
  </section>

  <section class="cta cta--soft">
    <h2 class="cta__title cta__title--dark">ご予約はこちらから</h2>
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button">ご予約はこちら</a>
  </section>

<?php
get_footer();

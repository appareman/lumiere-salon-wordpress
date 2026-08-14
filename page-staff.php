<?php
/**
 * スタッフページ用テンプレート
 * スラッグ「staff」の固定ページに自動適用される（page-staff.php命名規則）
 * デザインの staff.dc.html を移植
 */

get_header();
?>

  <section class="page-intro">
    <div class="eyebrow">Staff</div>
    <h1 class="section-title">スタッフ</h1>
    <p class="page-intro__lead">経験豊富なスタッフが、お客様のなりたいを全力でサポートします。</p>
  </section>

  <section class="staff-detail-grid">
    <div class="staff-detail-card" id="staff-yamada">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff-yamada.jpg' ); ?>" alt="山田 さくら" class="staff-detail-card__image img-placeholder img-placeholder--34">
      <div class="staff-detail-card__body">
        <div class="staff-detail-card__name">山田 さくら</div>
        <div class="staff-detail-card__role">オーナースタイリスト</div>
        <div class="staff-detail-card__bio">
          <div><span class="staff-detail-card__label">経歴：</span>美容師歴15年。都内有名サロンでのキャリアを経て独立。</div>
          <div><span class="staff-detail-card__label">得意：</span>骨格に合わせたカット・ヘアセット</div>
        </div>
        <div class="staff-detail-card__comment">お客様一人ひとりの骨格や生活スタイルに合ったヘアスタイルをご提案します。</div>
      </div>
    </div>

    <div class="staff-detail-card" id="staff-tanaka">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff-tanaka.jpg' ); ?>" alt="田中 りな" class="staff-detail-card__image img-placeholder img-placeholder--34">
      <div class="staff-detail-card__body">
        <div class="staff-detail-card__name">田中 りな</div>
        <div class="staff-detail-card__role">カラーリスト</div>
        <div class="staff-detail-card__bio">
          <div><span class="staff-detail-card__label">経歴：</span>美容師歴8年。カラーの資格を複数保有。</div>
          <div><span class="staff-detail-card__label">得意：</span>ダメージレスカラー・外国人風カラー</div>
        </div>
        <div class="staff-detail-card__comment">トレンドを取り入れながらも、ダメージを最小限に抑えたカラーが得意です。</div>
      </div>
    </div>

    <div class="staff-detail-card" id="staff-suzuki">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff-suzuki.jpg' ); ?>" alt="鈴木 けいた" class="staff-detail-card__image img-placeholder img-placeholder--34">
      <div class="staff-detail-card__body">
        <div class="staff-detail-card__name">鈴木 けいた</div>
        <div class="staff-detail-card__role">スタイリスト</div>
        <div class="staff-detail-card__bio">
          <div><span class="staff-detail-card__label">経歴：</span>美容師歴5年。メンズスタイルを中心に幅広く対応。</div>
          <div><span class="staff-detail-card__label">得意：</span>メンズカット・ビジネスヘア</div>
        </div>
        <div class="staff-detail-card__comment">メンズカットからレディースまで幅広く対応。お気軽にご相談ください。</div>
      </div>
    </div>
  </section>

  <section class="cta cta--soft">
    <h2 class="cta__title cta__title--dark">ご指名でのご予約も承っております</h2>
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button">ご予約はこちら</a>
  </section>

<?php
get_footer();

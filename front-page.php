<?php
/**
 * フロントページテンプレート（トップページ）
 * デザインの index.dc.html を移植
 */

get_header();
?>

    <!-- HERO -->
    <section class="hero">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>" alt="サロン内装・施術中の様子" class="hero__image img-placeholder">
      <div class="hero__overlay"></div>
      <div class="hero__content">
        <div class="hero__title">Lumiere</div>
        <p class="hero__desc">あなたらしさが輝くヘアスタイルを</p>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button">ご予約はこちら</a>
      </div>
    </section>

    <!-- FEATURE -->
    <section class="feature">
      <div class="eyebrow">Feature</div>
      <h2 class="section-title">特徴</h2>
      <div class="feature__grid">
        <div class="feature-card">
          <div class="feature-card__icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="6" cy="6" r="3"></circle>
              <circle cx="6" cy="18" r="3"></circle>
              <line x1="20" y1="4" x2="8.12" y2="15.88"></line>
              <line x1="14.47" y1="14.48" x2="20" y2="20"></line>
              <line x1="8.12" y1="8.12" x2="12" y2="12"></line>
            </svg>
          </div>
          <div class="feature-card__title">経験豊富なスタイリスト</div>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path>
            </svg>
          </div>
          <div class="feature-card__title">完全個室・プライベート空間</div>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
          </div>
          <div class="feature-card__title">天然由来のカラー剤使用</div>
        </div>
      </div>
    </section>

    <!-- MENU PREVIEW -->
    <section class="menu-preview">
      <div class="menu-preview__inner">
        <div class="eyebrow">Menu</div>
        <h2 class="section-title">メニュー</h2>
        <div class="menu-preview__grid">
          <div class="menu-preview-card">
            <div class="menu-preview-card__name">カット</div>
            <div class="menu-preview-card__price">¥5,500〜</div>
          </div>
          <div class="menu-preview-card">
            <div class="menu-preview-card__name">カラー</div>
            <div class="menu-preview-card__price">¥8,800〜</div>
          </div>
          <div class="menu-preview-card">
            <div class="menu-preview-card__name">パーマ</div>
            <div class="menu-preview-card__price">¥11,000〜</div>
          </div>
        </div>
        <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="button button--outline">メニュー一覧を見る</a>
      </div>
    </section>

    <!-- STAFF PREVIEW -->
    <section class="staff-preview">
      <div class="eyebrow">Staff</div>
      <h2 class="section-title">スタッフ</h2>
      <div class="staff-preview__grid">
        <div class="staff-preview-card">
          <a href="<?php echo esc_url( home_url( '/staff/#staff-yamada' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff-yamada.jpg' ); ?>" alt="山田 さくら" class="staff-preview-card__image img-placeholder img-placeholder--34">
          </a>
          <div class="staff-preview-card__name">山田 さくら</div>
          <div class="staff-preview-card__role">オーナースタイリスト</div>
        </div>
        <div class="staff-preview-card">
          <a href="<?php echo esc_url( home_url( '/staff/#staff-tanaka' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff-tanaka.jpg' ); ?>" alt="田中 りな" class="staff-preview-card__image img-placeholder img-placeholder--34">
          </a>
          <div class="staff-preview-card__name">田中 りな</div>
          <div class="staff-preview-card__role">カラーリスト</div>
        </div>
        <div class="staff-preview-card">
          <a href="<?php echo esc_url( home_url( '/staff/#staff-suzuki' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/staff3.jpg' ); ?>" alt="鈴木 けいた" class="staff-preview-card__image img-placeholder img-placeholder--34">
          </a>
          <div class="staff-preview-card__name">鈴木 けいた</div>
          <div class="staff-preview-card__role">スタイリスト</div>
        </div>
      </div>
      <a href="<?php echo esc_url( home_url( '/staff/' ) ); ?>" class="button button--outline">スタッフ一覧を見る</a>
    </section>

    <!-- CTA -->
    <section class="cta">
      <h2 class="cta__title">ご予約・お問い合わせはこちら</h2>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button">予約する</a>
    </section>

<?php
get_footer();

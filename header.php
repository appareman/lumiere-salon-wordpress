<?php
/**
 * ヘッダーテンプレート
 * 全ページ共通のヘッダー部分（デザインのheader要素を移植）
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<?php // enqueueしたCSS・フォント等の出力に必須。削除しないこと ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <header class="site-header">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo">Lumiere</a>

    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="nav-menu">
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="screen-reader-text">メニューを開く</span>
    </button>

    <nav class="nav-menu" id="nav-menu">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">トップ</a>
      <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="<?php echo is_page( 'menu' ) ? 'is-active' : ''; ?>">メニュー</a>
      <a href="<?php echo esc_url( home_url( '/staff/' ) ); ?>" class="<?php echo is_page( 'staff' ) ? 'is-active' : ''; ?>">スタッフ</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'is-active' : ''; ?>">お問い合わせ</a>
    </nav>
  </header>

  <main>

<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Contact extends YS_Base {
	public function get_title() { return 'Yanelle Contact'; }
	public function get_icon() { return 'eicon-form-horizontal'; }
	protected function schema() {
		return [ 'Content' => [
			'title' => [ 'text', 'Heading', 'Want a website like this?' ], 'text' => [ 'area', 'Text', 'Yanelle Studio Architecture is a design concept. Contact me to have a site like it built for you.', 'Change the email address in Settings > Yanelle Studio.' ],
			'site' => [ 'text', 'Portfolio link', 'https://yanellegit.github.io/personal_portfolio_yanelle/' ], 'sitelabel' => [ 'text', 'Portfolio link text', 'my personal portfolio' ],
			'image' => [ 'image', 'Picture', 'corner.webp' ], 'alt' => [ 'text', 'Picture description', 'The cantilevered corner of The Pavilion above its stone terrace' ],
		], 'Form' => [ 'where' => [ 'text', 'Third field', 'Your business or current website' ], 'ask' => [ 'text', 'Choice question', 'What do you need?' ], 'choices' => [ 'area', 'Choices, one per line (four fit best)', "Landing page\nFull website\nRedesign\nNot sure yet" ], 'note' => [ 'text', 'Message field', 'Tell me more' ] ] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display(); $mail = ys_email(); $send = ys_sends(); $privacy = ys_page_url( 'privacy' );
		$choices = array_values( array_filter( array_map( 'trim', explode( "\n", $s['choices'] ) ) ) ); ?>
<div class="ys">
<section id="contact">
  <div class="pic"><img src="<?php echo $this->img( $s['image'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" loading="lazy"></div>
  <div class="in"><h2><?php echo $this->t( $s['title'] ); ?></h2><p><?php echo $this->t( $s['text'] ); ?></p>
  <p class="direct">Email <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a><?php if ( $s['site'] ) echo ' or visit <a href="' . esc_url( $s['site'] ) . '">' . esc_html( $s['sitelabel'] ) . '</a>'; ?>.</p>
  <form id="form" novalidate data-email="<?php echo esc_attr( $mail ); ?>" data-send="<?php echo $send ? esc_url( rest_url( 'yanelle/v1/enquiry' ) ) : ''; ?>">
    <div class="f"><input id="f-name" autocomplete="name" placeholder=" " required><label for="f-name">Your name</label></div>
    <div class="f"><input id="f-mail" type="email" autocomplete="email" placeholder=" " required><label for="f-mail">Email</label></div>
    <div class="f full"><input id="f-where" placeholder=" "><label for="f-where"><?php echo esc_html( $s['where'] ); ?></label></div>
    <?php if ( $choices ) : ?><fieldset class="full"><legend><?php echo esc_html( $s['ask'] ); ?></legend><div class="opts">
      <?php foreach ( $choices as $i => $c ) echo '<input type="radio" name="kind" id="k-' . $i . '" value="' . esc_attr( $c ) . '"' . ( $i ? '' : ' checked' ) . '><label for="k-' . $i . '">' . esc_html( $c ) . '</label>'; ?>
    </div></fieldset><?php endif; ?>
    <div class="f full"><textarea id="f-note" rows="3" placeholder=" "></textarea><label for="f-note"><?php echo esc_html( $s['note'] ); ?></label></div>
    <?php if ( $send ) : ?><div hidden><label for="f-fax">Leave this empty</label><input id="f-fax" tabindex="-1" autocomplete="off"></div><?php endif; ?>
    <p class="full consent"><?php echo $send ? 'This form emails your answers to me.' : 'This form prepares an email for you to send.'; ?> I use your details only to reply.<?php if ( $privacy ) echo ' See the <a href="' . esc_url( $privacy ) . '">privacy policy</a>.'; ?></p>
    <button class="btn full" type="submit"><span id="send"><?php echo $send ? 'Send enquiry' : 'Prepare my email'; ?></span><svg width="22" height="12" viewBox="0 0 22 12" aria-hidden="true"><path d="M0 6h20M15 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
    <p class="full" id="msg" role="status"></p>
  </form></div>
</section>
</div>
<?php }
}

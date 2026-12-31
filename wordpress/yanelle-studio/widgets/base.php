<?php
if ( ! defined( 'ABSPATH' ) ) exit;
use Elementor\Controls_Manager as C;

/** Each widget lists its fields in schema(); this class turns that list into Elementor's side panel. */
abstract class YS_Base extends \Elementor\Widget_Base {
	abstract protected function schema(); // [ 'Panel title' => [ 'key' => [ type, label, default, extra ] ] ]

	public function get_name() { return 'yanelle-' . strtolower( substr( static::class, 3 ) ); }
	public function get_categories() { return [ 'yanelle' ]; }
	public function get_style_depends(): array { return [ 'yanelle-studio' ]; }
	public function get_script_depends(): array { return [ 'yanelle-studio' ]; }
	public function has_widget_inner_wrapper(): bool { return false; }

	private function field( $f ) {
		[ $type, $label, $default ] = $f;
		$types = [ 'text' => C::TEXT, 'area' => C::TEXTAREA, 'html' => C::WYSIWYG, 'image' => C::MEDIA, 'color' => C::COLOR, 'yes' => C::SWITCHER ];
		$out   = [ 'label' => $label, 'type' => $types[ $type ], 'label_block' => $type !== 'yes' && $type !== 'color' ];
		$out['default'] = $type === 'image' ? [ 'url' => $default ? YS_URL . 'assets/' . $default : '' ] : $default;
		if ( ! empty( $f[3] ) ) $out['description'] = $f[3];
		return $out;
	}

	protected function register_controls() {
		$n = 0;
		foreach ( $this->schema() as $title => $fields ) {
			$this->start_controls_section( 's' . $n++, [ 'label' => $title ] );
			foreach ( $fields as $key => $f ) {
				if ( $f[0] !== 'list' ) { $this->add_control( $key, $this->field( $f ) ); continue; }
				$rep = new \Elementor\Repeater();
				foreach ( $f[3] as $k => $sub ) $rep->add_control( $k, $this->field( $sub ) );
				$rows = array_map( function ( $row ) use ( $f ) {
					foreach ( $f[3] as $k => $sub ) if ( $sub[0] === 'image' ) $row[ $k ] = [ 'url' => YS_URL . 'assets/' . $row[ $k ] ];
					return $row;
				}, $f[2] );
				$this->add_control( $key, [ 'label' => $f[1], 'type' => C::REPEATER, 'fields' => $rep->get_controls(), 'default' => $rows, 'title_field' => '{{{ title }}}' ] );
			}
			$this->end_controls_section();
		}
	}

	/** Text that is safe to print; line breaks are kept. */
	protected function t( $v ) { return nl2br( esc_html( $v ) ); }
	protected function img( $v ) { return esc_url( $v['url'] ?? '' ); }
}

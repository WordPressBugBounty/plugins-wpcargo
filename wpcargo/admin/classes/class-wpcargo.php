<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCargo
{
	public $status;
	public $settings;
	public $logo;
	public $mail_status;
	public $admin_mail_status;
	public $mail_cc;
	public $mail_bcc;
	public $client_mail_subject;
	public $admin_mail_subject;
	public $client_mail_to;
	public $admin_mail_to;
	public $client_mail_settings;
	public $client_mail_active;
	public $admin_mail_active;
	public $client_mail_body;
	public $admin_mail_body;
	public $client_mail_footer;
	public $admin_mail_footer;
	//public $agents;
	public $prefix;
	public $suffix;
	public $users;
	public $time_format;
	public $date_format;
	public $datetime_format;
	public $autogenerate_title;
	public $tax;
	public $number_digit;
	public $barcode_type;
	public $barcode_size;

	function __construct()
	{
		$this->status 		= $this->status();
		$this->settings 	= $this->settings();
		$this->logo 		= $this->logo();
		$this->mail_status 	= $this->mail_status();
		$this->admin_mail_status 	= $this->admin_mail_status();
		$this->mail_cc 				= $this->mail_cc();
		$this->mail_bcc 			= $this->mail_bcc();
		$this->client_mail_subject 	= $this->client_mail_subject();
		$this->admin_mail_subject 	= $this->admin_mail_subject();
		$this->client_mail_to 		= $this->client_mail_to();
		$this->admin_mail_to 		= $this->admin_mail_to();
		$this->client_mail_settings = $this->client_mail_settings();
		$this->client_mail_active 	= $this->client_mail_active();
		$this->admin_mail_active 	= $this->admin_mail_active();
		$this->client_mail_body 	= $this->client_mail_body();
		$this->admin_mail_body 		= $this->admin_mail_body();
		$this->client_mail_footer 	= $this->client_mail_footer();
		$this->admin_mail_footer 	= $this->admin_mail_footer();
		//$this->agents  		= $this->agents();
		$this->prefix  		= $this->prefix();
		$this->suffix  		= $this->suffix();
		// $this->users 		= $this->all_wpcargo_users();
		$this->time_format 	= $this->time_format();
		$this->date_format 	= $this->date_format();
		$this->datetime_format 	= $this->datetime_format();
		$this->tax 			= $this->tax();
		$this->number_digit = $this->number_digit();
		$this->barcode_type = $this->barcode_type();
		$this->barcode_size = $this->barcode_size();
		$this->autogenerate_title();
	}

	/*
	** Public Functions
	*/
	public function history($shipment_id)
	{
		$history =  maybe_unserialize(get_post_meta($shipment_id, 'wpcargo_shipments_update', true));
		if (!is_array($history)) {
			return array();
		}
		return $history;
	}
	public function barcode_type()
	{
		return apply_filters('wpcargo_barcode_type', 'code128');
	}
	public function barcode_size()
	{
		return apply_filters('wpcargo_barcode_size', 60);
	}
	public function barcode($shipment_id, $html = false, $width = 180, $height = 50)
	{
		$barcode 		= $this->barcode_url($shipment_id);
		if ($html) {
			$barcode 	= '<img class="wpcargo_shipment_barcode1" src="' . esc_attr($barcode) . '" alt="' . esc_attr(get_the_title($shipment_id)) . '" />';
		}
		return $barcode;
	}
	public function barcode_url($shipment_id, $barcode_size = '', $barcode_type = '', $orientation = '')
	{
		$shipment_number = get_the_title($shipment_id);
		$is_qrcode 	 	 = apply_filters('wpcargo_qrcode_enable', false);
		$base64_data 	 = $is_qrcode ? wpcargo_generate_qrcode($shipment_number) : wpcargo_generate_barcodecode($shipment_number);
		return apply_filters('wpcargo_barcode_url', $base64_data, $shipment_id);
	}
	/*
	** Protected Functions
	*/
	function status()
	{
		$status = array();
		if (did_action('init')) {
			$status = wpcargo_default_status();
		}
		$wpcargo_option_settings 	= $this->settings();
		if ($wpcargo_option_settings) {
			if (array_key_exists('settings_shipment_status', $wpcargo_option_settings)) {
				$get_all_status 	= trim((string) $wpcargo_option_settings['settings_shipment_status']);
				if ($get_all_status) {
					$status = array_map('trim', explode(",", $get_all_status));
				}
			}
		}
		return apply_filters('wpcargo_status_option', $status);
	}
	protected function settings()
	{
		$settings = get_option('wpcargo_option_settings');
		return is_array($settings) ? $settings : array();
	}
	protected function logo()
	{
		$wpcargo_option_settings 	= $this->settings();
		$logo = '';
		if ($wpcargo_option_settings) {
			if (array_key_exists('settings_shipment_ship_logo', $wpcargo_option_settings)) {
				$logo 	= $wpcargo_option_settings['settings_shipment_ship_logo'];
			}
		}
		return $logo;
	}
	protected function mail_status()
	{
		$status 		= array();
		$mail_status 	=  get_option('wpcargo_mail_status');
		if ($mail_status) {
			$status = (array) $mail_status;
		}
		return $status;
	}
	protected function admin_mail_status()
	{
		$status 		= array();
		$mail_status 	=  get_option('wpcargo_admin_mail_status');
		if ($mail_status) {
			$status = (array) $mail_status;
		}
		return $status;
	}
	protected function mail_cc()
	{
		return get_option('wpcargo_email_cc');
	}
	protected function mail_bcc()
	{
		return get_option('wpcargo_email_bcc');
	}
	protected function client_mail_settings()
	{
		$settings = get_option('wpcargo_mail_settings');
		return is_array($settings) ? $settings : array();
	}
	protected function client_mail_active()
	{
		$mail_active = false;
		$wpcargo_mail_settings = $this->client_mail_settings();
		if (!empty($wpcargo_mail_settings) && array_key_exists('wpcargo_active_mail', $wpcargo_mail_settings)) {
			$mail_active =  true;
		}
		return $mail_active;
	}
	protected function admin_mail_active()
	{
		return get_option('wpcargo_admin_mail_active');
	}
	protected function client_mail_subject()
	{
		$subject = '';
		$settings = $this->client_mail_settings();
		if (!empty($settings) && array_key_exists('wpcargo_mail_subject', $settings)) {
			$subject =  $settings['wpcargo_mail_subject'];
		}
		return $subject;
	}
	protected function admin_mail_subject()
	{
		$subject = 'Shipment Notification';
		if (did_action('init')) {
			$subject = esc_html__('Shipment Notification', 'wpcargo');
		}

		if (!empty(trim((string) get_option('wpcargo_admin_mail_subject')))) {
			$subject = get_option('wpcargo_admin_mail_subject');
		}
		return $subject;
	}
	protected function client_mail_to()
	{
		$mail_to = '';
		$settings = $this->client_mail_settings();
		if (!empty($settings) && array_key_exists('wpcargo_mail_to', $settings)) {
			$mail_to =  $settings['wpcargo_mail_to'];
		}
		return $mail_to;
	}
	protected function admin_mail_to()
	{
		$mail_to = '';
		if (!empty(trim((string) get_option('wpcargo_admin_mail_to')))) {
			$mail_to =  get_option('wpcargo_admin_mail_to');
		}
		return $mail_to;
	}
	protected function client_mail_body()
	{
		$mail_body = wpcargo_default_client_email_body();
		$wpcargo_mail_settings = $this->client_mail_settings();
		if (!empty($wpcargo_mail_settings) && array_key_exists('wpcargo_mail_message', $wpcargo_mail_settings) && !empty(trim((string) $wpcargo_mail_settings['wpcargo_mail_message']))) {
			$mail_body =  $wpcargo_mail_settings['wpcargo_mail_message'];
		}
		return $mail_body;
	}
	protected function admin_mail_body()
	{
		$mail_body = wpcargo_default_admin_email_body();
		if (!empty(trim((string) get_option('wpcargo_admin_mail_body')))) {
			$mail_body =  get_option('wpcargo_admin_mail_body');
		}
		return $mail_body;
	}
	protected function client_mail_footer()
	{
		$mail_footer = wpcargo_default_email_footer();
		$wpcargo_mail_settings = $this->client_mail_settings();
		if (!empty($wpcargo_mail_settings) && array_key_exists('wpcargo_mail_footer', $wpcargo_mail_settings) && !empty(trim((string) $wpcargo_mail_settings['wpcargo_mail_footer']))) {
			$mail_footer =  $wpcargo_mail_settings['wpcargo_mail_footer'];
		}
		return $mail_footer;
	}
	protected function admin_mail_footer()
	{
		$mail_footer = wpcargo_default_email_footer();
		if (!empty(trim((string) get_option('wpcargo_admin_mail_footer')))) {
			$mail_footer = get_option('wpcargo_admin_mail_footer');
		}
		return $mail_footer;
	}
	public function user_time($userID)
	{
		if (!get_option('wpcargo_user_timezone')) {
			return current_time($this->time_format());
		}

		$timezone = get_user_meta($userID, 'wpc_user_timezone', true);

		// fallback to WP timezone if none set or invalid
		if (empty($timezone)) {
			return current_time($this->time_format());
		}

		try {
			$tz = new DateTimeZone($timezone);
		} catch (Exception $e) {
			$tz = wp_timezone();
		}

		$dt = new DateTimeImmutable('now', $tz);

		return wp_date($this->time_format(), $dt->getTimestamp(), $tz);
	}
	public function user_date($userID)
	{
		if (!get_option('wpcargo_user_timezone')) {
			return current_time($this->date_format());
		}

		$timezone = get_user_meta($userID, 'wpc_user_timezone', true);

		// fallback to WP timezone if not set
		if (empty($timezone)) {
			return current_time($this->date_format());
		}

		// If UTC-like value, just use WP default behavior
		if (stripos($timezone, 'UTC') !== false) {
			return current_time($this->date_format());
		}

		try {
			$tz = new DateTimeZone($timezone);
		} catch (Exception $e) {
			$tz = wp_timezone();
		}

		return wp_date(
			$this->date_format(),
			current_time('timestamp'),
			$tz
		);
	}
	public function agents()
	{
		// Only fetch the two columns needed instead of joining every row of usermeta.
		$users  = array();
		$agents = get_users(array(
			'role'    => 'cargo_agent',
			'fields'  => array('ID', 'display_name'),
			'orderby' => 'display_name',
		));
		foreach ($agents as $agent) {
			$users[(int) $agent->ID] = $agent->display_name;
		}
		return $users;
	}

	function get_shipment_agent($shipmentID)
	{
		$agent = (int)get_post_meta($shipmentID, 'agent_fields', true);
		if (!is_numeric($agent)) {
			$agent = $this->agent_id('display_name', $agent);
		}
		return $agent;
	}
	function agent_display_name($userID)
	{
		$display_name = $userID;
		if (is_numeric($userID)) {
			$user = get_userdata((int) $userID);
			$display_name = $user ? $user->display_name : null;
		}
		return $display_name;
	}
	function user_fullname($userID)
	{
		$user_fullname = '';
		$user = get_userdata((int)$userID);
		if (!empty($user)) {
			$user_fullname = $user->display_name;
			if (!empty($user->first_name) && !empty($user->last_name)) {
				$user_fullname = $user->first_name . ' ' . $user->last_name;
			}
		}
		return esc_html($user_fullname);
	}
	function agent_id( $value, string $field = 'display_name' ) {
		global $wpdb;

		$allowed_fields = array(
			'ID',
			'user_login',
			'user_nicename',
			'user_email',
			'user_url',
			'display_name',
		);

		if ( ! in_array( $field, $allowed_fields, true ) ) {
			$field = 'display_name';
		}

		// $field is restricted to the whitelist above, so interpolating the column name is safe.
		return $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->users} WHERE {$field} LIKE %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$value
			)
		);
	}
	function time_format()
	{
		$time_format = apply_filters('wpcargo_time_format', 'H:i a');
		return $time_format;
	}
	function date_format()
	{
		$date_format = apply_filters('wpcargo_date_format', 'Y-m-d');
		return $date_format;
	}
	function datetime_format()
	{
		$datetime_format = apply_filters('wpcargo_datetime_format', 'Y-m-d H:i a');
		return $datetime_format;
	}
	protected function all_wpcargo_users()
	{
		$wpcargo_args 	= apply_filters('all_wpcargo_users', array(
			'role__in'     => wpcargo_user_roles_list()
		));

		$all_wpcargo_users = get_users($wpcargo_args);
		return $all_wpcargo_users;
	}
	public function prefix()
	{
		$options 	= $this->settings();
		$prefix 	= '';
		if (array_key_exists('wpcargo_title_prefix', $options)) {
			$prefix = trim((string) $options['wpcargo_title_prefix']);
		}
		return apply_filters('wpcargo_prefix', $prefix);
	}
	public function suffix()
	{
		$suffix = get_option('wpcargo_title_suffix');
		return apply_filters('wpcargo_suffix', $suffix);
	}
	protected function tax()
	{
		$options = $this->settings();
		$tax 	 = 0;
		if (array_key_exists('wpcargo_tax', $options)) {
			$tax = floatval($options['wpcargo_tax']);
		}
		return $tax;
	}
	protected function autogenerate_title()
	{
		$options 	= $this->settings();
		$autogenerate 	= false;
		if (array_key_exists('wpcargo_title_prefix_action', $options)) {
			$autogenerate = true;
		}
		$this->autogenerate_title = $autogenerate;
	}
	protected function number_digit()
	{
		$digits = (int) get_option('wpcargo_title_numdigit');
		return $digits > 0 ? min(18, $digits) : 12;
	}
	public function create_shipment_number()
	{
		// Clamp to 1–18 digits so the random range always fits a 64-bit integer.
		$numdigit = min(18, max(1, (int) $this->number_digit));
		$max      = (int) str_repeat('9', max(1, $numdigit - 1));
		if (! function_exists('post_exists')) {
			require_once(ABSPATH . 'wp-admin/includes/post.php');
		}
		$restrict = get_option('wpcargo_restrict_duplicate');
		$attempts = 0;
		do {
			$rand_number    = str_pad((string) wp_rand(0, $max), $numdigit, '0', STR_PAD_LEFT);
			$prefix_extra   = apply_filters('wpcargo_prefix_extra', $this->prefix);
			$suffix_extra   = apply_filters('wpcargo_suffix_extra', $this->suffix);
			$shipment_title = $prefix_extra . $rand_number . $suffix_extra;
			$shipment_title = apply_filters('wpcargo_generated_shipment_number', $shipment_title, $rand_number);
			$attempts++;
		} while ($restrict && $attempts < 20 && post_exists($shipment_title));
		return esc_html($shipment_title);
	}
	public function is_title_exist($title = '')
	{
		global $wpdb;
		$sql 	= $wpdb->prepare("SELECT COUNT(*) FROM `{$wpdb->posts}` WHERE `post_type` = 'wpcargo_shipment' AND `post_status` IN ('publish', 'pending', 'draft') AND `post_title` = %s", $title);
		$sql  	= apply_filters('wpcargo_is_title_exist_sql', $sql, $title);
		if (! is_string($sql) || '' === $sql) {
			return 0;
		}
		// $sql was built with $wpdb->prepare() above; the filter is kept for add-on compatibility.
		$result =  $wpdb->get_var($sql); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return $result;
	}
}

$wpcargo = new WPCargo();

<?php
/**
 * Facebook OAuth Provider
 *
 * @package ForWP\Account\Providers
 */

namespace ForWP\Account\Providers;

use ForWP\Account\Auth\OAuthState;
use ForWP\Account\Auth\OAuthUrls;
use ForWP\Account\Auth\ProviderSettings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Facebook provider class
 */
class Facebook extends BaseProvider {

	/**
	 * Provider instance
	 *
	 * @var Facebook
	 */
	private static $instance = null;

	/**
	 * Graph API version.
	 */
	const GRAPH_VERSION = 'v23.0';

	/**
	 * Authorization endpoint
	 *
	 * @var string
	 */
	protected $authorization_endpoint = 'https://www.facebook.com/' . self::GRAPH_VERSION . '/dialog/oauth';

	/**
	 * Token endpoint
	 *
	 * @var string
	 */
	protected $token_endpoint = 'https://graph.facebook.com/' . self::GRAPH_VERSION . '/oauth/access_token';

	/**
	 * User info endpoint
	 *
	 * @var string
	 */
	protected $user_info_endpoint = 'https://graph.facebook.com/' . self::GRAPH_VERSION . '/me';

	/**
	 * Facebook Login for Business configuration ID (optional).
	 *
	 * @var string
	 */
	protected $config_id = '';

	/**
	 * Get provider instance
	 *
	 * @return Facebook
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->provider_id   = 'facebook';
		$this->provider_name = 'Facebook';
		$this->client_id     = $this->get_option( 'app_id' );
		$this->client_secret = $this->get_option( 'app_secret' );
		$this->config_id     = trim( (string) $this->get_option( 'config_id' ) );
		$this->redirect_uri  = $this->get_redirect_uri();
		$this->scopes        = [ 'email', 'public_profile' ];
	}

	/**
	 * Check if provider is enabled
	 *
	 * @return bool
	 */
	public function is_enabled() {
		if ( ! ProviderSettings::is_enabled( $this->provider_id ) ) {
			return false;
		}

		return ! empty( $this->client_id ) && ! empty( $this->client_secret );
	}

	/**
	 * Get authorization URL
	 *
	 * @return string
	 */
	public function get_authorization_url() {
		$state = OAuthState::create( $this->provider_id );

		$params = [
			'client_id'     => $this->client_id,
			'redirect_uri'  => $this->redirect_uri,
			'response_type' => 'code',
			'state'         => $state,
		];

		// Facebook Login for Business: permissions come from the configuration.
		// Facebook Login (consumer): permissions come from scope.
		if ( '' !== $this->config_id ) {
			$params['config_id'] = $this->config_id;
		} else {
			$params['scope'] = implode( ',', $this->scopes );
		}

		return $this->authorization_endpoint . '?' . http_build_query( $params );
	}

	/**
	 * Handle OAuth callback
	 *
	 * @param string $code Authorization code.
	 * @param string $state State parameter.
	 * @return array|WP_Error
	 */
	public function handle_callback( $code, $state = '' ) {
		// State verified in Routes::handle_callback() before this runs.

		// Exchange code for token
		$token_response = $this->exchange_code_for_token( $code );

		if ( is_wp_error( $token_response ) ) {
			return $token_response;
		}

		$access_token = $token_response['access_token'];

		// Get user info
		$user_info = $this->get_user_info( $access_token );

		if ( is_wp_error( $user_info ) ) {
			return $user_info;
		}

		if ( empty( $user_info['id'] ) ) {
			return new \WP_Error( 'api_error', __( 'Facebook did not return a user ID.', '4wp-account' ) );
		}

		// Create or update user
		$user_data = [
			'id'         => $user_info['id'],
			'email'      => ! empty( $user_info['email'] ) ? $user_info['email'] : $this->placeholder_email( (string) $user_info['id'] ),
			'name'       => $user_info['name'] ?? '',
			'first_name' => $user_info['first_name'] ?? '',
			'last_name'  => $user_info['last_name'] ?? '',
			'avatar'     => $this->get_user_picture( $access_token, $user_info['id'] ),
		];

		$user_id = $this->create_or_update_user( $user_data );

		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		$this->login_user( (int) $user_id );

		return [
			'user_id' => $user_id,
			'user_data' => $user_data,
		];
	}

	/**
	 * Exchange authorization code for access token
	 *
	 * @param string $code Authorization code.
	 * @return array|WP_Error
	 */
	protected function exchange_code_for_token( $code ) {
		$redirect_uri = $this->redirect_uri;
		$url = add_query_arg(
			[
				'client_id'     => $this->client_id,
				'client_secret' => $this->client_secret,
				'redirect_uri'  => $redirect_uri,
				'code'          => $code,
			],
			$this->token_endpoint
		);

		$response = wp_remote_get( $url );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( isset( $body['error'] ) ) {
			return new \WP_Error( 'oauth_error', $body['error']['message'] ?? 'OAuth error' );
		}

		return $body;
	}

	/**
	 * Get user info from provider
	 *
	 * @param string $access_token Access token.
	 * @return array|WP_Error
	 */
	protected function get_user_info( $access_token ) {
		$url = add_query_arg(
			[
				'fields'       => 'id,name,email,first_name,last_name',
				'access_token' => $access_token,
			],
			$this->user_info_endpoint
		);

		$response = wp_remote_get( $url );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( isset( $body['error'] ) ) {
			return new \WP_Error( 'api_error', $body['error']['message'] ?? 'Unknown error' );
		}

		return $body;
	}

	/**
	 * Get user picture URL
	 *
	 * @param string $access_token Access token.
	 * @param string $user_id User ID.
	 * @return string
	 */
	protected function get_user_picture( $access_token, $user_id ) {
		$url = add_query_arg(
			[
				'type'         => 'large',
				'access_token' => $access_token,
			],
			'https://graph.facebook.com/' . self::GRAPH_VERSION . '/' . rawurlencode( (string) $user_id ) . '/picture'
		);

		$response = wp_remote_get( $url, [ 'redirection' => 0 ] );

		if ( ! is_wp_error( $response ) ) {
			$location = wp_remote_retrieve_header( $response, 'location' );
			if ( $location ) {
				return $location;
			}
		}

		return '';
	}

	/**
	 * Get redirect URI
	 *
	 * @return string
	 */
	protected function get_redirect_uri() {
		return OAuthUrls::callback_url( $this->provider_id );
	}

	/**
	 * Email may be missing (phone-only account or permission declined) — keep a stable unique address.
	 *
	 * @param string $facebook_id App-scoped Facebook user ID.
	 */
	private function placeholder_email( string $facebook_id ): string {
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		$host = is_string( $host ) && '' !== $host ? $host : 'example.com';
		$hash = substr( md5( $facebook_id ), 0, 16 );

		return 'facebook-' . $hash . '@' . $host;
	}
}

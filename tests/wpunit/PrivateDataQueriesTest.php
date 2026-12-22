<?php

use QL_Events\Test\TestCase\QLEventsTestCase;
use WPGraphQL\QL_Events\Core_Schema_Filters;

class PrivateDataQueriesTest extends QLEventsTestCase {
	/**
	 * Every TEC post type paired with every status an anonymous visitor must not see.
	 *
	 * @return Generator<string, array{0: string, 1: string}>
	 */
	public static function data_provider_non_public_post(): Generator {
		foreach ( [ 'event', 'venue', 'organizer' ] as $type ) {
			foreach ( [ 'private', 'draft', 'pending' ] as $status ) {
				yield "{$type} {$status}" => [ $type, $status ];
			}
		}
	}

	/**
	 * Every TEC post type, keyed by its GraphQL root field.
	 *
	 * @return Generator<string, array{0: string}>
	 */
	public static function data_provider_post_type(): Generator {
		yield 'event' => [ 'event' ];
		yield 'venue' => [ 'venue' ];
		yield 'organizer' => [ 'organizer' ];
	}

	/**
	 * WPGraphQL resolves a non-public TEC post to null for a visitor who is not logged in.
	 *
	 * @dataProvider data_provider_non_public_post
	 *
	 * @param string $type   The factory and GraphQL root field name.
	 * @param string $status The post status to create the post with.
	 */
	public function testAnonymousCannotReadNonPublicPost( string $type, string $status ): void {
		$post_id = $this->factory->{$type}->create( [ 'post_status' => $status ] );

		$this->logout();
		$response = $this->graphql( $this->single_post_request( $type, $post_id ) );

		$this->assertQuerySuccessful( $response, [ $this->expectedField( $type, self::IS_NULL ) ] );
	}

	/**
	 * Published events, venues and organizers stay readable, including where a post type is not public.
	 *
	 * @dataProvider data_provider_post_type
	 *
	 * @param string $type The factory and GraphQL root field name.
	 */
	public function testAnonymousCanReadPublishedPost( string $type ): void {
		$post_id = $this->factory->{$type}->create( [ 'post_status' => 'publish' ] );

		$this->logout();
		$response = $this->graphql( $this->single_post_request( $type, $post_id ) );

		$this->assertQuerySuccessful( $response, [ $this->expectedField( "{$type}.databaseId", $post_id ) ] );
	}

	/**
	 * WPGraphQL's capability check still lets a user who can read private posts see them.
	 *
	 * @dataProvider data_provider_post_type
	 *
	 * @param string $type The factory and GraphQL root field name.
	 */
	public function testAdminCanReadPrivatePost( string $type ): void {
		$post_id = $this->factory->{$type}->create( [ 'post_status' => 'private' ] );

		$this->loginAs( 1 ); // User 1 is the admin the WordPress test install creates.
		$response = $this->graphql( $this->single_post_request( $type, $post_id ) );

		$this->assertQuerySuccessful( $response, [ $this->expectedField( "{$type}.databaseId", $post_id ) ] );
	}

	/**
	 * The filter runs for every model, so a user or term whose ID matches a TEC post's ID must
	 * not inherit that post's visibility.
	 */
	public function testNonPostModelKeepsItsPrivacy(): void {
		$event_id = $this->factory->event->create( [ 'post_status' => 'publish' ] );
		$user     = new WP_User( $this->factory->user->create() );
		$user->ID = $event_id;

		$this->assertTrue( Core_Schema_Filters::is_cpt_private( true, 'UserObject', $user, null, null, wp_get_current_user() ) );
	}

	/**
	 * Builds a request for a single TEC post by its global ID.
	 *
	 * @param string $type    The GraphQL root field name.
	 * @param int    $post_id The post ID.
	 *
	 * @return array{query: string, variables: array{id: string}}
	 */
	private function single_post_request( string $type, int $post_id ): array {
		return [
			'query'     => "query( \$id: ID! ) { {$type}( id: \$id ) { databaseId } }",
			'variables' => [ 'id' => $this->toRelayId( 'post', $post_id ) ],
		];
	}
}

<?php
/**
 * Old function names still work and are reported as deprecated.
 * Delete together with helpers/deprecated.php.
 *
 * @package The_Tribal_Plugin
 */

class Test_Deprecated extends TTT_TestCase {

	/** Old name, new name, arguments, and a call that first gives the function something to change or return. */
	public function oldNames() {
		$names = [
			[ 'ttt_str_contains', 'the_tribal_plugin_str_contains', [ 'abc', 'b' ] ],
			[ 'tttResetDownloadStatusStartEnd', 'the_tribal_plugin_reset_download_status_start_end', [], [ 'the_tribal_plugin_start_import' ] ],
			[ 'tttIsKeyActive', 'the_tribal_plugin_is_key_active' ],
			[ 'tttSetKeyActive', 'the_tribal_plugin_set_key_active', [ 0 ] ],
			[ 'tttGetNextCronTime', 'the_tribal_plugin_get_next_cron_time', [ 'ttt_user_cron_hook' ], [ 'the_tribal_plugin_init_cron_job' ] ],
			[ 'tttGetNextCronTimeDate', 'the_tribal_plugin_get_next_cron_time_date', [], [ 'the_tribal_plugin_init_cron_job' ] ],
			[ 'tttStartImport', 'the_tribal_plugin_start_import' ],
			[ 'tttEndImport', 'the_tribal_plugin_end_import' ],
			[ 'tttLastDownload', 'the_tribal_plugin_last_download' ],
			[ 'tttLastChecked', 'the_tribal_plugin_last_checked' ],
			[ 'tttLastCheckedStatus', 'the_tribal_plugin_last_checked_status', [ 'success', 'ok' ] ],
			[ 'tttLogReturn', 'the_tribal_plugin_log_return', [ [ 'code' => 'success' ] ] ],
			[ 'tttImportJobVia', 'the_tribal_plugin_import_job_via', [ 'Test' ] ],
			[ 'tttVerifyChecked', 'the_tribal_plugin_verify_checked', [ 'error', 'reason' ] ],
			[ 'tttLastVerifyError', 'the_tribal_plugin_last_verify_error', [], [ 'the_tribal_plugin_verify_checked', 'error', 'saved reason' ] ],
			[ 'tttRemoveInDbOptions', 'the_tribal_plugin_remove_in_db_options' ],
			[ 'tttInitCronJob', 'the_tribal_plugin_init_cron_job' ],
			[ 'tttRemoveCronJob', 'the_tribal_plugin_remove_cron_job', [], [ 'the_tribal_plugin_init_cron_job' ] ],
			[ 'tttThrowGeneralErrorMsg', 'the_tribal_plugin_throw_general_error_msg' ],
			[ 'tttGetAPIVerbage', 'the_tribal_plugin_get_api_verbage' ],
			[ 'tttCustomLogsDelete', 'the_tribal_plugin_custom_logs_delete', [], [ 'the_tribal_plugin_init_cron_job' ] ],
			[ 'tttAllowedAdminAssetInclude', 'the_tribal_plugin_allowed_admin_asset_include' ],
			[ 'tttc_get_plugin_dir', 'the_tribal_plugin_get_plugin_dir' ],
			[ 'tttc_get_plugin_dir_url', 'the_tribal_plugin_get_plugin_dir_url' ],
			[ 'activate_the_tribal_plugin', 'the_tribal_plugin_activate' ],
			[ 'deactivate_the_tribal_plugin', 'the_tribal_plugin_deactivate' ],
		];

		return array_combine( array_column( $names, 0 ), $names );
	}

	/** @dataProvider oldNames */
	public function test_an_old_name_does_the_same_as_its_replacement( $old, $new, $args = [], $first = [] ) {
		$this->setExpectedDeprecated( $old );
		set_current_screen( 'toplevel_page_the-tribal-plugin' );
		$replacement = null;
		add_action( 'deprecated_function_run', function ( $function, $use ) use ( &$replacement ) {
			$replacement = $use;
		}, 10, 2 );

		if ( $first ) {
			call_user_func_array( array_shift( $first ), $first );
		}
		$before  = $this->state();
		$fromNew = [ call_user_func_array( $new, $args ), $this->state( true ) ];
		$this->restore( $before );
		$fromOld = [ call_user_func_array( $old, $args ), $this->state( true ) ];

		$this->assertSame( $new, $replacement );
		$this->assertSame( $fromNew, $fromOld );
		$this->assertSame( ( new ReflectionFunction( $new ) )->getNumberOfRequiredParameters(), ( new ReflectionFunction( $old ) )->getNumberOfRequiredParameters() );
	}

	public function test_the_other_old_names_still_work() {
		foreach ( [ 'tttCustomLogs', 'tttc_get_plugin_details', 'ttt_init_client', 'run_the_tribal_plugin' ] as $old ) {
			$this->setExpectedDeprecated( $old );
		}

		tttCustomLogs( 'text entry' );
		tttCustomLogs( [ 'a' => 'array entry' ] );
		ttt_init_client();

		$this->assertStringContainsString( 'text entry', $this->logContents() );
		$this->assertStringContainsString( 'array entry', $this->logContents() );
		$this->assertSame( THE_TRIBAL_PLUGIN_VERSION, tttc_get_plugin_details()['Version'] );
		$this->assertSame( THE_TRIBAL_PLUGIN_LOG_FILE_NAME, TTT_LOG_FILE_NAME );

		remove_all_actions( 'admin_menu' );
		run_the_tribal_plugin();
		$this->assertTrue( has_action( 'admin_menu' ) );
	}

	/** The plugin's saved options (without times), the next import and whether there is a log. */
	private function state( $ignoreTime = false ) {
		$options = [];
		foreach ( wp_load_alloptions( true ) as $name => $value ) {
			if ( 0 === strpos( $name, 'ttt_' ) ) {
				$options[ $name ] = preg_replace( '~\d{4}/\d\d/\d\d \d\d:\d\d:\d\d~', 'TIME', $value );
			}
		}
		ksort( $options );
		$next = wp_next_scheduled( 'ttt_user_cron_hook' );

		return [ $options, $ignoreTime ? (bool) $next : $next, is_dir( $this->uploadDir . '/ttt-logs' ) ];
	}

	private function restore( $state ) {
		foreach ( array_keys( $this->state()[0] ) as $name ) {
			delete_option( $name );
		}
		foreach ( $state[0] as $name => $value ) {
			update_option( $name, maybe_unserialize( $value ) );
		}
		wp_clear_scheduled_hook( 'ttt_user_cron_hook' );
		if ( $state[1] ) {
			wp_schedule_event( $state[1], 'daily', 'ttt_user_cron_hook' );
		}
		if ( $state[2] ) {
			wp_mkdir_p( $this->uploadDir . '/ttt-logs' );
		} else {
			\TheTribalPlugin\Logger::get_instance()->deleteAll();
		}
	}
}

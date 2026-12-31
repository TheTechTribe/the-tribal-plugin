<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<form action="<?php echo esc_url( admin_url( 'admin.php?page=the-tribal-plugin#import' ) );?>" method="post" class="dashboard-form-import">

    <p>Your website will automatically check for new blog posts approximately every 24 hours. If you want to run a manual import, simply smash the <b>START MANUAL IMPORT</b> button below.</p>
    <div id="apiHelp" class="ttt-form-text">
        <div class="container-ttt-content">
            <div class="row">
                <div class="col-md-3">Last Check: </div>
                <div class="col-md-8"><span class="last-check"><?php echo esc_html( mysql2date( 'd F Y h:i A', $lastChecked, false ) );?></span></div>
            </div>
            <div class="row">
                <div class="col-md-3">Next Scheduled Check: </div>
                <div class="col-md-8"><?php echo esc_attr($nextScheduleCron);?> </div>
            </div>
            <div class="row">
                <div class="col-md-3">Last Successful Import: </div>
                <div class="col-md-8"><span class="last-success-import"><?php echo esc_html( mysql2date( 'd F Y h:i A', $lastDownload, false ) );?></span></div>
            </div>

            <div class="import-ajax-status"></div>

        </div>
    </div>
    
    <input type="hidden" name="action" value="ttt_force_import">
    <?php wp_nonce_field( 'ttt_client_update_plugin' ); ?>
    <button type="submit" class="btn btn-primary btn-import">START MANUAL IMPORT</button>
</form> 
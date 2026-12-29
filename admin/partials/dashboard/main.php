<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wrap">
    <div class="bootstrap-iso">
        <h1>The Tech Tribe</h1>
        <div class="form form-dashboard-user col-md-8">
            <div class="dashboard-alert">
                
                <?php 
                    if($retUpdate) {
                        \TheTribalPlugin\ShowAlert::get_instance()->show($alertArgs); 
                    }
                ?>
            </div>

            <ul class="nav nav-tabs" id="tttUserDashboard" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="api-key-tab" data-bs-toggle="tab" data-bs-target="#api-key" type="button" role="tab" aria-controls="home" aria-selected="true">API Key</button>
                </li>
                <?php if(the_tribal_plugin_is_key_active()) : ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link " id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="home" aria-selected="true">Settings</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="import-tab" data-bs-toggle="tab" data-bs-target="#import" type="button" role="tab" aria-controls="contact" aria-selected="false">Import Status</button>
                    </li>
                <?php endif; ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs" type="button" role="tab" aria-controls="logs" aria-selected="false">Logs</button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fadex show active" id="api-key" role="tabpanel" aria-labelledby="api-key-tab">
                    <div class="wrap">
                        <?php 
                            if ( is_file( $partTemplateApi ) ) {
                                require_once $partTemplateApi;
                            }
                        ?>
                    </div>
                </div>
                <?php if(the_tribal_plugin_is_key_active()) : ?>
                    <div class="tab-pane fadex " id="settings" role="tabpanel" aria-labelledby="settings-tab">
                        <div class="wrap">
                            <?php 
                                if ( is_file( $partTemplateSettings ) ) {
                                    require_once $partTemplateSettings;
                                }
                            ?>
                        </div>
                    </div>
                    <div class="tab-pane fadex" id="import" role="tabpanel" aria-labelledby="import-tab">
                        
                        <div class="wrap">
                             <?php 
                                if ( is_file( $partTemplateImport ) ) {
                                    require_once $partTemplateImport;
                                }
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="tab-pane fadex" id="logs" role="tabpanel" aria-labelledby="logs-tab">
                    <div class="wrap">
                        <?php
                            if ( is_file( $partTemplateLogs ) ) {
                                require_once $partTemplateLogs;
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
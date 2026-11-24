<?php defined('ABSPATH') or exit; ?>

<div style="display:flex; flex-wrap:wrap;">
    <div style="flex:1 0 0; width:100%">
        <h2><?php esc_html_e('Order info', 'ry-woocommerce-tools-pro'); ?></h2>
        <p>
            <strong><?php esc_html_e('Trade no', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Data_id); ?>
        </p>
        <p>
            <strong><?php esc_html_e('Service provider trade no', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Smseid); ?>
        </p>
        <p>
            <strong><?php esc_html_e('Service provider trade date', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Process_date . ' ' . (string) $info->Process_time); ?>
        </p>
        <p>
            <strong><?php esc_html_e('Trade amount', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Purchamt); ?>
        </p>
    </div>

    <div style="flex:1 0 0; width:100%">
        <h2><?php esc_html_e('Payment info', 'ry-woocommerce-tools-pro'); ?></h2>
        <p>
            <strong><?php esc_html_e('Payment type', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html(rywtp_smilepay_PaymentType_name((string) $info->Classif)); ?>
        </p>
        <p>
            <strong><?php esc_html_e('Payment amount', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Amount); ?>
        </p>

        <?php if ((string) $info->Classif === 'A') { ?>
        <p>
            <strong><?php esc_html_e('Card no', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html('**** ' . (string) $info->LastPan); ?>
        </p>
        <p>
            <strong><?php esc_html_e('Auth code', 'ry-woocommerce-tools-pro'); ?></strong><br>
            <?php echo esc_html((string) $info->Auth_code); ?>
        </p>
        <?php } ?>
    </div>
</div>

<?php

defined('ABSPATH') or exit;

final class RY_WTP_WC_SmilePay_Gateway_Admin_ajax
{
    private static ?self $_instance = null;

    public static function instance(): RY_WTP_WC_SmilePay_Gateway_Admin_ajax
    {
        if (null === self::$_instance) {
            self::$_instance = new self();
            self::$_instance->do_init();
        }
        return self::$_instance;
    }

    protected function do_init(): void
    {
        add_action('wp_ajax_RY_payment_info', [$this, 'get_payment_info']);
    }

    public function get_payment_info()
    {
        check_ajax_referer('get-payment-info');

        $order = wc_get_order(intval($_POST['orderid'] ?? ''));
        if ($order) {
            $payment_method = $order->get_payment_method();
            if (str_starts_with($payment_method, 'ry_smilepay_')) {
                $data = [
                    'order_number' => $order->get_order_number(),
                ];

                $info = RY_WT_WC_SmilePay_Gateway_Api::instance()->get_info($order);
                if (empty($info)) {
                    $data['info_html'] = esc_html__('Can not get info from SmilePay.', 'ry-woocommerce-tools-pro');
                } elseif ((string) $info->Status != '1') {
                    $data['info_html'] = esc_html__('Unknow trade info.', 'ry-woocommerce-tools-pro');
                } else {
                    ob_start();
                    include RY_WTP_PLUGIN_DIR . 'woocommerce/gateways/smilepay/includes/view/payment-info.php';
                    $data['info_html'] = ob_get_clean();
                }

                wp_send_json_success($data);
            }
        }
    }
}

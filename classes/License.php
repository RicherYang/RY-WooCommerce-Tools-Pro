<?php

namespace RY\WooCommerce\Pro;

defined('ABSPATH') or exit;

use RY\Paid\V20261201\AbstractLicense;

final class License extends AbstractLicense
{
    public static string $main_class = Main::class;

    private static ?self $_instance = null;

    public static function instance(): License
    {
        if (null === self::$_instance) {
            self::$_instance = new self();
            self::$_instance->do_init();
        }

        return self::$_instance;
    }

    protected function do_init(): void
    {
        $this->valid_key();
    }

    public function activate_key()
    {
        return LinkServer::instance()->activate_key($this->get_license_key());
    }

    public function get_version_info()
    {
        $version_info = Main::get_transient('version_info');
        if (empty($version_info)) {
            $version_info = LinkServer::instance()->check_version();
            if (is_array($version_info)) {
                Main::set_transient('version_info', $version_info, HOUR_IN_SECONDS);
            }
        }

        return $version_info;
    }

    public function check_expire(): void
    {
        $expire_data = LinkServer::instance()->expire_data();
        if (is_array($expire_data)) {
            if (!empty($expire_data['data'])) {
                $this->set_license_data($expire_data['data']);
                Main::delete_transient('expire_link_error');
            } else {
                $this->delete_license();
            }
        } else {
            $link_error = (int) Main::get_transient('expire_link_error');
            if ($link_error > 3) {
                $this->delete_license();
            } else {
                if ($link_error <= 0) {
                    $link_error = 0;
                }
                $link_error += 1;
                Main::set_transient('expire_link_error', $link_error);
            }
        }
    }
}

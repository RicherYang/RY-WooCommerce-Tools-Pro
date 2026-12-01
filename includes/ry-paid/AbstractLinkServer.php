<?php

namespace RY\Paid\V20261201;

defined('ABSPATH') or exit;

use RY\General\V20261201\AbstractLinkServer as GeneralAbstractLinkServer;

abstract class AbstractLinkServer extends GeneralAbstractLinkServer
{
    public function check_version()
    {
        @set_time_limit(30);

        $response = wp_remote_get($this->api_url . 'products/' . $this->plugin_slug, [
            'timeout' => 20,
            'httpversion' => '1.1',
            'user-agent' => apply_filters('http_headers_useragent', 'RY/' . date('Y.m')),
        ]);

        return $this->decode_response($response);
    }

    public function get_info()
    {
        @set_time_limit(30);

        $response = wp_remote_get($this->api_url . 'products/info/' . $this->plugin_slug, [
            'timeout' => 20,
            'httpversion' => '1.1',
            'user-agent' => apply_filters('http_headers_useragent', 'RY/' . date('Y.m')),
        ]);

        return $this->decode_response($response);
    }

    public function expire_data()
    {
        @set_time_limit(30);

        $response = wp_remote_post($this->api_url . 'license/expire/' . $this->plugin_slug, [
            'timeout' => 20,
            'httpversion' => '1.1',
            'user-agent' => apply_filters('http_headers_useragent', 'RY/' . date('Y.m')),
            'headers' => [
                'Content-Type' => 'application/json;charset=' . get_bloginfo('charset'),
            ],
            'body' => wp_json_encode([
                'domain' => get_option('siteurl'),
                'base_info' => $this->get_base_info(),
            ]),
        ]);

        return $this->decode_response($response);
    }

    public function activate_key(string $key)
    {
        @set_time_limit(30);

        $response = wp_remote_post($this->api_url . 'license/activate/' . $this->plugin_slug, [
            'timeout' => 20,
            'httpversion' => '1.1',
            'user-agent' => apply_filters('http_headers_useragent', 'RY/' . date('Y.m')),
            'headers' => [
                'Content-Type' => 'application/json;charset=' . get_bloginfo('charset'),
            ],
            'body' => wp_json_encode([
                'license_key' => $key,
                'domain' => get_option('siteurl'),
                'base_info' => $this->get_base_info(),
            ]),
        ]);

        return $this->decode_response($response);
    }

    private function decode_response($response = [])
    {
        if (is_wp_error($response)) {
            return $response->get_error_message();
        }

        if (wp_remote_retrieve_response_code($response) != 200) {
            return 'Http code ' . wp_remote_retrieve_response_code($response);
        }

        $data = wp_remote_retrieve_body($response);
        if (empty($data)) {
            return 'Empty response';
        }

        $data = json_decode($data, true);
        if (empty($data)) {
            return 'Decode error';
        }

        return $data;
    }
}

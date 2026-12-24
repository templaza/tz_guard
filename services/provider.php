<?php

/**
 * @package   TZ Guard
 * @author    TemPlaza https://www.templaza.com
 * @copyright Copyright (C) 2011-2026 TemPlaza. All rights reserved.
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use TemPlaza\Plugin\System\TZ_Guard\Extension\Guard;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(PluginInterface::class, static function () {
            $plugin = new Guard((array) PluginHelper::getPlugin('system', 'tz_guard'));
            $plugin->setApplication(Factory::getApplication());

            return $plugin;
        });
    }
};

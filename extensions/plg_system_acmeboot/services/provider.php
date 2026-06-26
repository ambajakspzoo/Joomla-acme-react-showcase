<?php
defined('_JEXEC') or die;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Acme\Plugin\System\Acmeboot\Extension\Acmeboot;
return new class () implements ServiceProviderInterface {
    public function register(Container $container): void {
        $container->set(PluginInterface::class, function (Container $container) {
            $plugin = new Acmeboot((array) PluginHelper::getPlugin('system', 'acmeboot'));
            $plugin->setApplication(Factory::getApplication());
            return $plugin;
        });
    }
};

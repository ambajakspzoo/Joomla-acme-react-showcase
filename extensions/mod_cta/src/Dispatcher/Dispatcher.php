<?php
namespace Acme\Module\Cta\Site\Dispatcher;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
defined('_JEXEC') or die;
class Dispatcher extends AbstractModuleDispatcher {
    protected function getLayoutData(): array {
        $data = parent::getLayoutData();
        $data['value'] = $data['params']->get('button_text', 'Get started');
        return $data;
    }
}

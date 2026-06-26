<?php
namespace Acme\Module\Partners\Site\Dispatcher;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
defined('_JEXEC') or die;
class Dispatcher extends AbstractModuleDispatcher {
    protected function getLayoutData(): array {
        $data = parent::getLayoutData();
        $data['value'] = $data['params']->get('title', 'Our partners');
        return $data;
    }
}

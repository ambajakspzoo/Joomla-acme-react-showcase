<?php
namespace Acme\Module\Hours\Site\Dispatcher;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
defined('_JEXEC') or die;
class Dispatcher extends AbstractModuleDispatcher {
    protected function getLayoutData(): array {
        $data = parent::getLayoutData();
        $data['value'] = $data['params']->get('title', 'Business hours');
        return $data;
    }
}

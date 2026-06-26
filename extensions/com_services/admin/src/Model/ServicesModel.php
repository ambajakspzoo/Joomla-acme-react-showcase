<?php
namespace Acme\Component\Services\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class ServicesModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'Our services item 1', 'summary' => 'Service offerings — sample entry one.'],
            (object) ['title' => 'Our services item 2', 'summary' => 'Service offerings — sample entry two.'],
            (object) ['title' => 'Our services item 3', 'summary' => 'Service offerings — sample entry three.'],
        ];
    }
}

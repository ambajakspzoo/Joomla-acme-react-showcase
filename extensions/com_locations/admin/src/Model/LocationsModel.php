<?php
namespace Acme\Component\Locations\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class LocationsModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'Where to find us item 1', 'summary' => 'Office locations — sample entry one.'],
            (object) ['title' => 'Where to find us item 2', 'summary' => 'Office locations — sample entry two.'],
            (object) ['title' => 'Where to find us item 3', 'summary' => 'Office locations — sample entry three.'],
        ];
    }
}

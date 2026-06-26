<?php
namespace Acme\Component\Pricing\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class PricingModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'Plans and pricing item 1', 'summary' => 'Pricing tiers — sample entry one.'],
            (object) ['title' => 'Plans and pricing item 2', 'summary' => 'Pricing tiers — sample entry two.'],
            (object) ['title' => 'Plans and pricing item 3', 'summary' => 'Pricing tiers — sample entry three.'],
        ];
    }
}

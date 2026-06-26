<?php
namespace Acme\Component\Hero\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class HeroModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'Welcome to Acme Corp item 1', 'summary' => 'Landing hero section — sample entry one.'],
            (object) ['title' => 'Welcome to Acme Corp item 2', 'summary' => 'Landing hero section — sample entry two.'],
            (object) ['title' => 'Welcome to Acme Corp item 3', 'summary' => 'Landing hero section — sample entry three.'],
        ];
    }
}

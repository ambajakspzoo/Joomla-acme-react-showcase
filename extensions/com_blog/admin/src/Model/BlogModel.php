<?php
namespace Acme\Component\Blog\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class BlogModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'Latest from our blog item 1', 'summary' => 'Company blog posts — sample entry one.'],
            (object) ['title' => 'Latest from our blog item 2', 'summary' => 'Company blog posts — sample entry two.'],
            (object) ['title' => 'Latest from our blog item 3', 'summary' => 'Company blog posts — sample entry three.'],
        ];
    }
}

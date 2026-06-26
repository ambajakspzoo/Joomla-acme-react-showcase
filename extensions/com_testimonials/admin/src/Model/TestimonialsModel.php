<?php
namespace Acme\Component\Testimonials\Administrator\Model;
use Joomla\CMS\MVC\Model\BaseModel;
defined('_JEXEC') or die;
class TestimonialsModel extends BaseModel {
    public function getItems(): array {
        return [
            (object) ['title' => 'What clients say item 1', 'summary' => 'Customer testimonials — sample entry one.'],
            (object) ['title' => 'What clients say item 2', 'summary' => 'Customer testimonials — sample entry two.'],
            (object) ['title' => 'What clients say item 3', 'summary' => 'Customer testimonials — sample entry three.'],
        ];
    }
}

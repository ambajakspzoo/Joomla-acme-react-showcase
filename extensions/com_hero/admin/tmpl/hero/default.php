<?php defined('_JEXEC') or die; use Joomla\CMS\Language\Text; ?>
<div class="com-hero">
    <h1><?php echo Text::_('COM_HERO_HEADING'); ?></h1>
    <ul><?php foreach ($this->items as $item) : ?><li><strong><?php echo $this->escape($item->title); ?></strong> — <?php echo $this->escape($item->summary); ?></li><?php endforeach; ?></ul>
</div>

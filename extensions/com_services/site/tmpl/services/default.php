<?php defined('_JEXEC') or die; use Joomla\CMS\Language\Text; ?>
<div class="com-services">
    <h2><?php echo Text::_('COM_SERVICES_HEADING'); ?></h2>
    <ul><?php foreach ($this->items as $item) : ?><li><strong><?php echo $this->escape($item->title); ?></strong> — <?php echo $this->escape($item->summary); ?></li><?php endforeach; ?></ul>
</div>

    <?php
    namespace Acme\Plugin\Content\Acmegallery\Extension;
    use Joomla\CMS\Language\Text;
use Joomla\Event\Event;
use Joomla\CMS\Plugin\CMSPlugin;
    use Joomla\Event\SubscriberInterface;
    defined('_JEXEC') or die;
    class Acmegallery extends CMSPlugin implements SubscriberInterface {
        protected $autoloadLanguage = true;
                public static function getSubscribedEvents(): array { return ['onContentPrepare' => 'onContentPrepare']; }
        public function onContentPrepare(Event $event): void {
            $context = $event->getArgument('0');
            $article = $event->getArgument('1');
            if (!\is_object($article) || !isset($article->text) || $context !== 'com_content.article') return;
            $article->text .= '<p class="acme-acmegallery"><em>' . Text::_('PLG_CONTENT_ACMEGALLERY_MSG') . '</em></p>';
        }
    }

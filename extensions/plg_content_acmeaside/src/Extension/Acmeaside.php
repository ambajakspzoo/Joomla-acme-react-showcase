    <?php
    namespace Acme\Plugin\Content\Acmeaside\Extension;
    use Joomla\CMS\Language\Text;
use Joomla\Event\Event;
use Joomla\CMS\Plugin\CMSPlugin;
    use Joomla\Event\SubscriberInterface;
    defined('_JEXEC') or die;
    class Acmeaside extends CMSPlugin implements SubscriberInterface {
        protected $autoloadLanguage = true;
                public static function getSubscribedEvents(): array { return ['onContentPrepare' => 'onContentPrepare']; }
        public function onContentPrepare(Event $event): void {
            $context = $event->getArgument('0');
            $article = $event->getArgument('1');
            if (!\is_object($article) || !isset($article->text) || $context !== 'com_content.article') return;
            $article->text .= '<p class="acme-acmeaside"><em>' . Text::_('PLG_CONTENT_ACMEASIDE_MSG') . '</em></p>';
        }
    }

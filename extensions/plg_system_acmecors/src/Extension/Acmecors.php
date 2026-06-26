    <?php
    namespace Acme\Plugin\System\Acmecors\Extension;
    use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Plugin\CMSPlugin;
    use Joomla\Event\SubscriberInterface;
    defined('_JEXEC') or die;
    class Acmecors extends CMSPlugin implements SubscriberInterface {
        protected $autoloadLanguage = true;
                public static function getSubscribedEvents(): array { return ['onAfterInitialise' => 'onAfterInitialise']; }
        public function onAfterInitialise(): void {
            $app = $this->getApplication();
            if (!$app instanceof CMSApplicationInterface || !$app->isClient('site')) return;
            $app->setHeader('X-Acme-Plugin', 'acmecors', true);
        }
    }

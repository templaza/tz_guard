<?php

/**
 * @package   TZ Guard
 * @author    TemPlaza https://www.templaza.com
 * @copyright Copyright (C) 2011-2026 TemPlaza. All rights reserved.
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
 */

namespace TemPlaza\Plugin\System\TZ_Guard\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;

/**
 * Turns away banned addresses and, if set, bots, and hides the administrator login
 * from visitors who do not add the security code to the address (/administrator/?code).
 */
final class Guard extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onAfterDispatch' => 'guard'];
    }

    public function guard(): void
    {
        $app = $this->getApplication();

        if (!$this->params->get('bot_enable', 1) && $this->isBot()) {
            die('Anti-Bot from ' . $app->get('sitename'));
        }

        $address = $this->visitorAddress();
        foreach (preg_split('/\R/', (string) $this->params->get('black_ip', ''), -1, PREG_SPLIT_NO_EMPTY) as $banned) {
            if ($this->matches($address, trim($banned))) {
                die('(' . htmlspecialchars($address, ENT_QUOTES) . ') Your IP has been banned. Please contact customer support if this is in error. ' . $app->get('mailfrom'));
            }
        }

        $code = (string) $this->params->get('securitycode', '');
        if ($code !== '' && $app->isClient('administrator') && $app->getIdentity()?->guest !== 0 && $app->getInput()->getString($code) === null) {
            $app->redirect(Uri::root());
        }
    }

    /** Whether an address fits a banned one, where * stands for any part (203.0.113.*). */
    private function matches(string $address, string $banned): bool
    {
        if ($banned === '') {
            return false;
        }

        $parts = explode('.', $address);
        foreach (explode('.', $banned) as $i => $part) {
            if (isset($parts[$i]) && $part !== '*' && $part !== $parts[$i]) {
                return false;
            }
        }

        return true;
    }

    private function visitorAddress(): string
    {
        return ($_SERVER['HTTP_CLIENT_IP'] ?? '') ?: ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '') ?: ($_SERVER['REMOTE_ADDR'] ?? '');
    }

    private function isBot(): bool
    {
        require_once \dirname(__DIR__, 2) . '/tz_guard/browser_detection.php';

        return \in_array((new \TZ_Guard_Browser_Detect())->browser_detection('type'), ['bot', 'dow', 'lib'], true);
    }
}

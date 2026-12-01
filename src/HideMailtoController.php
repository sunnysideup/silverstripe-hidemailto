<?php

namespace Sunnysideup\HideMailto;

use SilverStripe\Core\Convert;
use SilverStripe\Security\Member;
use Sunnysideup\HideMailto\HideMailto;
use SilverStripe\Control\Director;
use SilverStripe\Control\HTTPResponse;
use SilverStripe\Control\HTTPResponse_Exception;
use SilverStripe\CMS\Controllers\ContentController;

/**
 * Generates obfusticated links, and also holds the method called when /mailto/
 * is called via the URL. As noted above, take a look at the _config.php file to
 * see how mailto/ maps to this class.
 */
class HideMailtoController extends ContentController
{
    /**
     * The list of allowed domains to create a mailto: link to. By default, allow
     * all domains.
     *
     * TODO Maybe the default should be to allow the current domain only?
     */
    private static $allowed_domains = '*';

    private static $default_redirect_back_url = '';

    private $redirectBackURL = '';

    public function index()
    {
        $request = $this->getRequest();
        $name = $request->param('Name');
        if (is_numeric($name)) {
            $member = Member::get()->byID((int) $name);
            if (!$member || !strpos((string) $member->Email, '@')) {
                throw new HTTPResponse_Exception('No member found', 404);
            }
            [$user, $domain] = explode('@', (string) $member->Email, 2);
            $subject = (string) $request->param('URL');
        } else {
            $user = urldecode((string) $name);
            $domain = urldecode((string) $request->param('URL'));
            $subject = urldecode((string) $request->param('Subject'));
        }
        if (!preg_match('/^[A-Za-z0-9._%+-]+$/', $user) || !preg_match('/^[A-Za-z0-9.-]+$/', $domain)) {
            throw new HTTPResponse_Exception('Invalid email address', 400);
        }
        $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
        $allowed = $this->config()->get('allowed_domains');
        if ((!is_string($allowed) || $allowed !== '*') && (!is_array($allowed) || !in_array($domain, $allowed, true))) {
            throw new HTTPResponse_Exception("We're not allowed to redirect to this domain", 403);
        }
        $emailString = 'mailto:' . $user . '@' . $domain;
        if ($subject !== '') {
            $emailString .= '?subject=' . rawurlencode($subject);
        }
        $html = $this->customise([
            'RedirectBackURL' => $this->RedirectBackURL(),
            'Email' => $this->makeMailtoString($user, $domain, $subject),
        ])->renderWith(HideMailto::class);
        $response = HTTPResponse::create((string) $html);
        $response->addHeader('Location', $emailString);
        $response->addHeader('Refresh', '0; url=' . $emailString);
        return $response;
    }

    public function RedirectBackURL()
    {
        $url = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        if ($url === '' || preg_match('/["\'\\\\<>\s]/', $url) || !Director::is_site_url($url)) {
            $url = Director::absoluteBaseURL();
        }
        $this->redirectBackURL = $url;
        return $url;
    }

    protected function makeMailtoString($user, $domain, $subject = '')
    {
        $target = 'mailto:' . $user . '@' . $domain;
        if ($subject) {
            $target .= '?subject=' . Convert::raw2mailto($subject);
        }
        $target = str_replace(".", "&x2e;", $target);
        $target = str_replace("@", "&x40;", $target);
        return $target;
    }
}

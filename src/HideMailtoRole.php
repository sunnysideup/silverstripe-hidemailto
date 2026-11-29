<?php

namespace Sunnysideup\HideMailto;

use SilverStripe\Control\Email\Email;

use SilverStripe\Model\ModelData;
use SilverStripe\Core\Convert;
use SilverStripe\View\Requirements;
use SilverStripe\Core\Extension;
use SilverStripe\Security\Member;
use Sunnysideup\HideMailto\HideMailto;
use SilverStripe\Control\Director;
use SilverStripe\CMS\Controllers\ContentController;

class HideMailtoRole extends Extension
{

    //member link

    public function HideMailtoLink()
    {
        return "mailto/" . $this->getOwner()->ID;
    }
}

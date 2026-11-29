<?php

namespace Sunnysideup\HideMailto;

use SilverStripe\Control\Email\Email;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\View\ViewableData
  * NEW: SilverStripe\Model\ModelData ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\View\ViewableData - renamed to ModelData. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\ModelData;
use SilverStripe\Core\Convert;
use SilverStripe\View\Requirements;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\CMS\Model\SiteTreeExtension
  * NEW: SilverStripe\Core\Extension ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\CMS\Model\SiteTreeExtension - subclass SilverStripe\Core\Extension instead. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Core\Extension;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\DataExtension
  * NEW: SilverStripe\Core\Extension ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\DataExtension - subclass SilverStripe\Core\Extension instead. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Core\Extension;
use SilverStripe\Security\Member;
use Sunnysideup\HideMailto\HideMailto;
use SilverStripe\Control\Director;
use SilverStripe\CMS\Controllers\ContentController;

class HideMailtoRole extends DataExtension
{

    //member link

    public function HideMailtoLink()
    {
        return "mailto/" . $this->owner->ID;
    }
}

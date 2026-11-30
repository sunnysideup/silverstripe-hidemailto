<?php

declare(strict_types=1);

namespace Sunnysideup\HideMailto;

use SilverStripe\Core\Extension;

class HideMailtoRole extends Extension
{

    //member link

    public function HideMailtoLink()
    {
        return "mailto/" . $this->getOwner()->ID;
    }
}

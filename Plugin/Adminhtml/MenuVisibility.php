<?php

declare(strict_types=1);

namespace Del001\Core\Plugin\Adminhtml;

use Magento\Backend\Model\Menu\Item;

/** Restrict only the shared navigation item; never grant any ACL resource. */
class MenuVisibility
{
    public const MENU_ID = 'Del001_Core::del001';

    public function afterIsAllowed(Item $subject, bool $result): bool
    {
        if (!$result || $subject->getId() !== self::MENU_ID) {
            return $result;
        }
        return $this->hasAccessibleAction($subject);
    }

    private function hasAccessibleAction(Item $parent): bool
    {
        if (!$parent->hasChildren()) {
            return false;
        }
        foreach ($parent->getChildren() as $child) {
            if ($child->isDisabled() || !$child->isAllowed()) {
                continue;
            }
            if ($child->hasChildren() ? $this->hasAccessibleAction($child) : (bool) $child->getAction()) {
                return true;
            }
        }
        return false;
    }
}

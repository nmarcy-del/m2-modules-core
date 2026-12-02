<?php

declare(strict_types=1);

// Isolated test double: this is not Magento's actual ACL implementation.
namespace Magento\Backend\Model\Menu {
    class Item
    {
        public function __construct(
            private string $id,
            private bool $allowed = true,
            private bool $disabled = false,
            private ?string $action = null,
            private array $children = []
        ) {}
        public function getId(): string { return $this->id; }
        public function isAllowed(): bool { return $this->allowed; }
        public function isDisabled(): bool { return $this->disabled; }
        public function getAction(): ?string { return $this->action; }
        public function hasChildren(): bool { return $this->children !== []; }
        public function getChildren(): array { return $this->children; }
    }
}

namespace {
    use Del001\Core\Plugin\Adminhtml\MenuVisibility;
    use Magento\Backend\Model\Menu\Item;

    require dirname(__DIR__, 2) . '/Plugin/Adminhtml/MenuVisibility.php';
    $plugin = new MenuVisibility();
    $root = MenuVisibility::MENU_ID;
    $leaf = new Item('Del001_Test::view', action: 'test/index/index');
    $denied = new Item('Del001_Test::denied', allowed: false, action: 'test/index/index');
    $disabled = new Item('Del001_Test::disabled', disabled: true, action: 'test/index/index');
    $empty = new Item('Del001_Test::empty');
    $group = new Item('Del001_Test::group', children: [$leaf]);
    $deniedGroup = new Item('Del001_Test::group_denied', allowed: false, children: [$leaf]);
    $disabledGroup = new Item('Del001_Test::group_disabled', disabled: true, children: [$leaf]);
    $cases = [
        'unrelated allowed' => [new Item('Other_Module::menu'), true, true],
        'unrelated denied' => [new Item('Other_Module::menu'), false, false],
        'parent denied despite child grant' => [new Item($root, children: [$leaf]), false, false],
        'core alone' => [new Item($root), true, false],
        'one allowed extension' => [new Item($root, children: [$leaf]), true, true],
        'only denied child' => [new Item($root, children: [$denied]), true, false],
        'only disabled child' => [new Item($root, children: [$disabled]), true, false],
        'empty group' => [new Item($root, children: [$empty]), true, false],
        'mixed extensions' => [new Item($root, children: [$denied, $disabled, $leaf]), true, true],
        'nested visible action' => [new Item($root, children: [$group]), true, true],
        'nested denied group' => [new Item($root, children: [$deniedGroup]), true, false],
        'nested disabled group' => [new Item($root, children: [$disabledGroup]), true, false],
        'nested group with no visible action' => [new Item($root, children: [new Item('Test::group', children: [$denied])]), true, false],
    ];
    foreach ($cases as $label => [$item, $allowed, $expected]) {
        if ($plugin->afterIsAllowed($item, $allowed) !== $expected) {
            throw new RuntimeException('FAIL: ' . $label);
        }
        echo "PASS: $label\n";
    }
    echo 'PASS: ', count($cases), " isolated menu visibility cases\n";
}

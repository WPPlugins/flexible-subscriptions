<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Example\GhostObjectSkippedProperties;

use Closure;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Factory\LazyLoadingGhostFactory;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Proxy\GhostObjectInterface;
use ReflectionProperty;
require_once __DIR__ . '/../vendor/autoload.php';
class User
{
    private ?int $id = null;
    private ?string $username = null;
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUsername(): ?string
    {
        return $this->username;
    }
}
(static function (): void {
    $proxy = (new LazyLoadingGhostFactory())->createProxy(User::class, static function (GhostObjectInterface $proxy, string $method, array $parameters, ?Closure &$initializer, array $properties) {
        $initializer = null;
        var_dump('Triggered lazy-loading!');
        $properties["\x00ProxyManager\\Example\\GhostObjectSkippedProperties\\User\x00username"] = 'Ocramius';
        return \true;
    }, ['skippedProperties' => ["\x00User\x00id"]]);
    $idReflection = new ReflectionProperty(User::class, 'id');
    $idReflection->setAccessible(\true);
    $idReflection->setValue($proxy, 123);
    var_dump($proxy->getId());
    var_dump($proxy->getUsername());
})();

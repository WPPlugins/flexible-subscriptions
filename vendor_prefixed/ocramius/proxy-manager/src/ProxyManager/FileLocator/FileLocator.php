<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\FileLocator;

use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Exception\InvalidProxyDirectoryException;
use function realpath;
use function str_replace;
use const DIRECTORY_SEPARATOR;
class FileLocator implements FileLocatorInterface
{
    protected string $proxiesDirectory;
    /**
     * @throws InvalidProxyDirectoryException
     */
    public function __construct(string $proxiesDirectory)
    {
        $absolutePath = realpath($proxiesDirectory);
        if ($absolutePath === \false) {
            throw InvalidProxyDirectoryException::proxyDirectoryNotFound($proxiesDirectory);
        }
        $this->proxiesDirectory = $absolutePath;
    }
    public function getProxyFileName(string $className): string
    {
        return $this->proxiesDirectory . DIRECTORY_SEPARATOR . str_replace('\\', '', $className) . '.php';
    }
}

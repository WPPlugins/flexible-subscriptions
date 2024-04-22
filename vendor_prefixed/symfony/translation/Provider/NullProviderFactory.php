<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider;

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\UnsupportedSchemeException;
/**
 * @author Mathieu Santostefano <msantostefano@protonmail.com>
 */
final class NullProviderFactory extends \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\AbstractProviderFactory
{
    public function create(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\Dsn $dsn) : \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\ProviderInterface
    {
        if ('null' === $dsn->getScheme()) {
            return new \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\NullProvider();
        }
        throw new \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\UnsupportedSchemeException($dsn, 'null', $this->getSupportedSchemes());
    }
    protected function getSupportedSchemes() : array
    {
        return ['null'];
    }
}

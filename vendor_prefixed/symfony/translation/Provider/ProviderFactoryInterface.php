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

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\IncompleteDsnException;
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\UnsupportedSchemeException;
interface ProviderFactoryInterface
{
    /**
     * @throws UnsupportedSchemeException
     * @throws IncompleteDsnException
     */
    public function create(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\Dsn $dsn) : \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\ProviderInterface;
    public function supports(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Provider\Dsn $dsn) : bool;
}

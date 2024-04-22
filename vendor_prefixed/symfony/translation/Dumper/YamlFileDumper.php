<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Dumper;

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\LogicException;
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogue;
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Util\ArrayConverter;
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Yaml\Yaml;
/**
 * YamlFileDumper generates yaml files from a message catalogue.
 *
 * @author Michel Salib <michelsalib@hotmail.com>
 */
class YamlFileDumper extends \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Dumper\FileDumper
{
    private $extension;
    public function __construct(string $extension = 'yml')
    {
        $this->extension = $extension;
    }
    /**
     * {@inheritdoc}
     */
    public function formatCatalogue(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogue $messages, string $domain, array $options = [])
    {
        if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Yaml\Yaml::class)) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Exception\LogicException('Dumping translations in the YAML format requires the Symfony Yaml component.');
        }
        $data = $messages->all($domain);
        if (isset($options['as_tree']) && $options['as_tree']) {
            $data = \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Util\ArrayConverter::expandToTree($data);
        }
        if (isset($options['inline']) && ($inline = (int) $options['inline']) > 0) {
            return \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Yaml\Yaml::dump($data, $inline);
        }
        return \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Yaml\Yaml::dump($data);
    }
    /**
     * {@inheritdoc}
     */
    protected function getExtension()
    {
        return $this->extension;
    }
}

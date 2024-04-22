<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure;

use Closure;
use WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\InvalidSignatureException;
use WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\PhpVersionNotSupportedException;
use WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed;
use WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Signers\Hmac;
class SerializableClosure
{
    /**
     * The closure's serializable.
     *
     * @var \Laravel\SerializableClosure\Contracts\Serializable
     */
    protected $serializable;
    /**
     * Creates a new serializable closure instance.
     *
     * @param  \Closure  $closure
     * @return void
     */
    public function __construct(\Closure $closure)
    {
        if (\PHP_VERSION_ID < 70400) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\PhpVersionNotSupportedException();
        }
        $this->serializable = \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed::$signer ? new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed($closure) : new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Native($closure);
    }
    /**
     * Resolve the closure with the given arguments.
     *
     * @return mixed
     */
    public function __invoke()
    {
        if (\PHP_VERSION_ID < 70400) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\PhpVersionNotSupportedException();
        }
        return \call_user_func_array($this->serializable, \func_get_args());
    }
    /**
     * Gets the closure.
     *
     * @return \Closure
     */
    public function getClosure()
    {
        if (\PHP_VERSION_ID < 70400) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\PhpVersionNotSupportedException();
        }
        return $this->serializable->getClosure();
    }
    /**
     * Create a new unsigned serializable closure instance.
     *
     * @param  Closure  $closure
     * @return \Laravel\SerializableClosure\UnsignedSerializableClosure
     */
    public static function unsigned(\Closure $closure)
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\UnsignedSerializableClosure($closure);
    }
    /**
     * Sets the serializable closure secret key.
     *
     * @param  string|null  $secret
     * @return void
     */
    public static function setSecretKey($secret)
    {
        \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed::$signer = $secret ? new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Signers\Hmac($secret) : null;
    }
    /**
     * Sets the serializable closure secret key.
     *
     * @param  \Closure|null  $transformer
     * @return void
     */
    public static function transformUseVariablesUsing($transformer)
    {
        \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Native::$transformUseVariables = $transformer;
    }
    /**
     * Sets the serializable closure secret key.
     *
     * @param  \Closure|null  $resolver
     * @return void
     */
    public static function resolveUseVariablesUsing($resolver)
    {
        \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Native::$resolveUseVariables = $resolver;
    }
    /**
     * Get the serializable representation of the closure.
     *
     * @return array
     */
    public function __serialize()
    {
        return ['serializable' => $this->serializable];
    }
    /**
     * Restore the closure after serialization.
     *
     * @param  array  $data
     * @return void
     *
     * @throws \Laravel\SerializableClosure\Exceptions\InvalidSignatureException
     */
    public function __unserialize($data)
    {
        if (\WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed::$signer && !$data['serializable'] instanceof \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Serializers\Signed) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Laravel\SerializableClosure\Exceptions\InvalidSignatureException();
        }
        $this->serializable = $data['serializable'];
    }
}

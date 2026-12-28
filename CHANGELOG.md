# Change Log

## 2.5.0

* Fixed endless loop in `getContents()` of the response body when the server closes the connection before it sent as
  many bytes as announced in `Content-Length`. This now throws a `BrokenPipeException`.
* Fixed endless loop when reading the body of the response to a `HEAD` request or of a 204 or 304 response that has a
  `Content-Length` header. These responses now have an empty body.
* Fixed `eof()` of the response body to return true when the complete body has been read, even if the server keeps the
  connection open.
* Fixed the `timeout` option for values that are not whole seconds: When reading, the milliseconds were treated as
  microseconds, and when connecting, they were ignored.

## 2.4.0

* Allow installation with Symfony 8.
* Cleaned up testing and use the integration tests version 4.

## 2.3.0

 * Fixed compatibility with `psr/http-message` v2
 * The `Http\Client\Socket\Stream` has BC breaks if you extended it. It is not meant to be extended, declaring it as
   `@internal` now.

## 2.2.0

 * Allow installation with Symfony 7

## 2.1.1

 * Fixed constructor to work nicely with version 1 style arguments (e.g. HttplugBundle)
 * Fixed PHP 8 compatibility for stream timeouts
 * Renamed `master` branch to `2.x` for semantic branch naming.
 * Add Symfony 6 compatibility

## 2.1.0

 * Add php 8 compatibility

## 2.0.2

 * Fixed composer "provide" section to say that we provide `psr/http-client-implementation`

## 2.0.1

 * Fix wrong call to trigger_error

## 2.0.0

 * Remove response and stream factory, use direct implementation of nyholm/psr7
 * PSR18 and HTTPlug 2 support
 * Remove support for php 5.5, 5.6, 7.0 and 7.1
 * SSL Method now defaults to `STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT`

## 1.4.0

 * Support for Symfony 4

## 1.3.0

 * Make sure `Stream::__toString` never throws exception
 * Added more exception
   * `BrokenPipeException`
   * `ConnectionException`
   * `InvalidRequestException`
   * `SSLConnectionException`

## 1.2.0

 * Dropped PHP 5.4 support
 * Using stable version of `php-http/discovery`

## 1.1.0

 * Added discovery as hard dependency
 * Reading more bytes than expected in a stream now returns the remaining content instead of throwing an Error

## 1.0.0

Initial release

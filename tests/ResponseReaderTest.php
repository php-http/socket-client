<?php

namespace Http\Client\Socket\Tests;

use Http\Client\Socket\ResponseReader;
use Nyholm\Psr7\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

class ResponseReaderTest extends TestCase
{
    use ResponseReader;

    #[DataProvider('provideResponsesWithoutBody')]
    public function testContentLengthWithoutBody(RequestInterface $request, string $statusLine): void
    {
        [$socket, $server] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
        fwrite($server, $statusLine."\r\nContent-Length: 100\r\n\r\n");
        fclose($server);

        $response = $this->readResponse($request, $socket);

        $this->assertSame('100', $response->getHeaderLine('Content-Length'));
        $this->assertSame(0, $response->getBody()->getSize());
        $this->assertTrue($response->getBody()->eof());
        $this->assertSame('', $response->getBody()->getContents());
    }

    /**
     * @return iterable<string, array{RequestInterface, string}>
     */
    public static function provideResponsesWithoutBody(): iterable
    {
        yield 'HEAD request' => [new Request('HEAD', '/'), 'HTTP/1.1 200 OK'];
        yield 'no content' => [new Request('GET', '/'), 'HTTP/1.1 204 No Content'];
        yield 'not modified' => [new Request('GET', '/'), 'HTTP/1.1 304 Not Modified'];
    }
}
